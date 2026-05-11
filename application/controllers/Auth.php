<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{

	//보드 모델, 인증 모델,  검증, 페이지네이션 라이브러리 초기화, 유저세션 접속시간 갱신
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Auth_model', 'auth');
		$this->load->library('form_validation');
		$this->auth->touch_user_session();
	}

	//회원가입
	public function register()
	{
		if ($this->session->userdata('user_id'))
		{
			redirect('board');
		}

		$this->form_validation->set_rules('username', '아이디', 'trim|required|min_length[4]|max_length[30]|alpha_numeric|is_unique[users.username]');
		$this->form_validation->set_rules('display_name', '닉네임', 'trim|required|max_length[50]');
		$this->form_validation->set_rules('password', '비밀번호', 'trim|required|min_length[4]');
		$this->form_validation->set_rules('password_confirm', '비밀번호 확인', 'trim|required|matches[password]');

		if ($this->form_validation->run() === FALSE)
		{
			if ($this->input->method() === 'post' && $this->input->post('auth_modal', TRUE))
			{
				$this->redirect_auth_modal('register', validation_errors('<div class="alert">', '</div>'));
				return;
			}

			$this->render('auth/register', array('error' => ''));
			return;
		}

		$user_id = $this->auth->register(array(
			'username' => $this->input->post('username', TRUE),
			'display_name' => $this->input->post('display_name', TRUE),
			'password' => $this->input->post('password', TRUE),
		));

		$user = $this->auth->find_by_username($this->input->post('username', TRUE));
		$this->session->set_userdata(array(
			'user_id' => $user_id,
			'username' => $user->username,
			'display_name' => $user->display_name,
		));
		$this->auth->start_user_session($user);

		redirect($this->auth_redirect_target());
	}

	//로그인
	public function login()
	{
		if ($this->session->userdata('user_id'))
		{
			redirect('board');
		}

		$error = '';
		$this->form_validation->set_rules('username', '아이디', 'trim|required');
		$this->form_validation->set_rules('password', '비밀번호', 'trim|required');

		if ($this->input->method() === 'post' && $this->form_validation->run() === TRUE)
		{
			$user = $this->auth->verify(
				$this->input->post('username', TRUE),
				$this->input->post('password', TRUE)
			);

			if ($user === 'banned')
			{
				$error = '차단된 계정입니다. 관리자한테 문의하세요.';
			}
			elseif ($user)
			{
				$this->session->sess_regenerate(TRUE);
				$this->session->set_userdata(array(
					'user_id' => (int) $user->id,
					'username' => $user->username,
					'display_name' => $user->display_name,
				));
				$this->auth->start_user_session($user);
				redirect($this->auth_redirect_target());
			}
			else
			{
				$error = '아이디 또는 비밀번호가 맞지 않습니다.';
			}
		}

		if ($this->input->method() === 'post' && $this->input->post('auth_modal', TRUE))
		{
			$this->redirect_auth_modal('login', $error ?: validation_errors('<div class="alert">', '</div>'));
			return;
		}

		$this->render('auth/login', array('error' => $error));
	}

	//소셜로그인
	public function google_login()
	{
		if ($this->input->method() !== 'post')
		{
			show_404();
		}

		$id_token = $this->input->post('credential', TRUE);
		if ( ! $id_token)
		{
			$this->output->set_content_type('application/json')
				->set_output(json_encode(array('error' => '인증 정보가 없습니다.')));
			return;
		}

		$google = $this->auth->verify_google_token($id_token);
		if ( ! $google)
		{
			$this->output->set_content_type('application/json')
				->set_output(json_encode(array('error' => 'Google 인증에 실패했습니다.')));
			return;
		}

		$client_id = '438630186064-m189lup864er9nbpr8e9tbtkfo6i9skj.apps.googleusercontent.com';
		if (empty($google['aud']) || $google['aud'] !== $client_id)
		{
			$this->output->set_content_type('application/json')
				->set_output(json_encode(array('error' => '유효하지 않은 인증입니다.')));
			return;
		}

		$google_id = $google['sub'];
		$email     = ! empty($google['email_verified']) && $google['email_verified'] === 'true'
		             ? (string) $google['email'] : '';
		$name      = isset($google['name']) ? (string) $google['name'] : '사용자';

		$user = $this->auth->find_by_google_id($google_id);

		if ( ! $user && $email)
		{
			$user = $this->auth->find_by_email($email);
			if ($user)
			{
				$this->auth->link_google_id((int) $user->id, $google_id, $email);
				$user = $this->auth->find_by_id((int) $user->id);
			}
		}

		if ( ! $user)
		{
			$username = $this->generate_google_username($email, $name);
			$user_id  = $this->auth->register_google_user(array(
				'username'     => $username,
				'display_name' => mb_substr($name, 0, 50),
				'email'        => $email,
				'google_id'    => $google_id,
			));
			$user = $this->auth->find_by_id($user_id);
		}

		if ( ! $user)
		{
			$this->output->set_content_type('application/json')
				->set_output(json_encode(array('error' => '사용자 정보를 가져올 수 없습니다.')));
			return;
		}

		if (isset($user->is_banned) && (int) $user->is_banned === 1)
		{
			$this->output->set_content_type('application/json')
				->set_output(json_encode(array('error' => '차단된 계정입니다. 관리자한테 문의하세요.')));
			return;
		}

		$this->session->sess_regenerate(TRUE);
		$this->session->set_userdata(array(
			'user_id'      => (int) $user->id,
			'username'     => $user->username,
			'display_name' => $user->display_name,
		));
		$this->auth->start_user_session($user);

		$redirect = $this->input->post('redirect_to', TRUE);
		if ( ! $redirect || strpos($redirect, site_url()) !== 0)
		{
			$redirect = site_url('board');
		}

		$this->output->set_content_type('application/json')
			->set_output(json_encode(array('success' => TRUE, 'redirect' => $redirect)));
	}


	//로그아웃
	public function logout()
	{
		$this->auth->end_user_session();
		$this->session->sess_destroy();
		redirect('board');
	}


	//세션 기록 조회, 관리자 대시보드
	public function sessions()
	{
		if ( ! $this->session->userdata('user_id'))
		{
			redirect('login');
		}

		if ($this->session->userdata('username') !== 'admin')
		{
			show_error('관리자만 접속관리 화면을 볼 수 있습니다.', 403);
		}

		$this->render('auth/sessions', array(
			'sessions' => $this->auth->get_user_sessions(),
		));
	}


	//소셜로그인용 아이디 자동생성 이메일 앞부분 @ 이전에 있는 영숫자 추출
	private function generate_google_username($email, $name)
	{
		$base = preg_replace('/[^a-z0-9]/i', '', explode('@', $email . '@')[0]);
		if (strlen($base) < 4)
		{
			$base = preg_replace('/[^a-z0-9]/i', '', $name);
		}
		$base = strtolower(substr($base, 0, 20));
		if (strlen($base) < 4)
		{
			$base = 'user';
		}

		$username = $base;
		$attempts = 0;
		while ($this->auth->find_by_username($username) && $attempts++ < 20)
		{
			$username = $base . rand(100, 9999);
		}
		return $username;
	}


	//뷰렌더링
	private function render($view, $data = array())
	{
		$this->load->view('board/layout/header');
		$this->load->view($view, $data);
		$this->load->view('board/layout/footer');
	}


	//인증할때 에러나면 모달로 전달
	private function redirect_auth_modal($modal, $error)
	{
		$this->session->set_flashdata('auth_modal', $modal);
		$this->session->set_flashdata('auth_error', $error);
		redirect($this->auth_redirect_target());
	}


	//로그인 후 리다이렉트할 URL 검증, 내부면 그쪽으로 보내고 아니면 보드로
	private function auth_redirect_target()
	{
		$target = $this->input->post('redirect_to', TRUE);
		if ($target && strpos($target, site_url()) === 0)
		{
			return $target;
		}

		return 'board';
	}
}
