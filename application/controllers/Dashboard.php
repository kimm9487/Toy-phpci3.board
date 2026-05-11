<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Board_model', 'board');
		$this->load->model('Auth_model', 'auth');
		$this->auth->touch_user_session();
	}


	//로그인 필수, 내가 쓴 글이나 댓글 조회
	public function mypage()
	{
		$this->require_login();
		$user_id = (int) $this->session->userdata('user_id');

		$this->render('board/mypage', array(
			'my_posts' => $this->board->get_my_posts($user_id),
			'commented_posts' => $this->board->get_my_commented_posts($user_id),
		));
	}


	//관리자 대시보드 admin 계정 검증하고 페이지 하나에서 한번에 조회가능
	public function admin()
	{
		$this->require_admin();

		$this->render('board/admin', array(
			'kpi' => $this->board->get_admin_kpi(),
			'traffic' => $this->board->get_traffic_days(),
			'devices' => $this->board->get_device_stats(),
			'latest_posts' => $this->board->get_admin_latest_posts(),
			'popular_posts' => $this->board->get_admin_popular_posts(),
			'reports' => $this->board->get_reports(),
			'users' => $this->board->get_active_users(),
			'blocked_words' => $this->board->get_blocked_words(),
			'message' => $this->session->flashdata('admin_message'),
		));
	}


	//관리자 액션 처리, 게시글 삭제, 회원 차단, 신고 처리, 금칙어 관리, 공지사항 등록
	public function action()
	{
		$this->require_admin();
		$action = $this->input->post('action', TRUE);

		if ($action === 'ban_user')
		{
			$this->board->set_user_banned((int) $this->input->post('user_id', TRUE), TRUE);
			$this->session->set_flashdata('admin_message', '회원이 차단 처리되었습니다.');
		}
		elseif ($action === 'unban_user')
		{
			$this->board->set_user_banned((int) $this->input->post('user_id', TRUE), FALSE);
			$this->session->set_flashdata('admin_message', '회원 차단이 해제되었습니다.');
		}
		elseif ($action === 'delete_post')//소프트삭제
		{
			$this->board->soft_delete((int) $this->input->post('post_id', TRUE));
			$this->session->set_flashdata('admin_message', '게시글이 삭제되었습니다.');
		}
		elseif ($action === 'resolve_report')
		{
			$report_id = (int) $this->input->post('report_id', TRUE);
			$decision = $this->input->post('decision', TRUE);
			$report = $this->board->find_report($report_id);
			if ($report && $decision === 'approve')
			{
				$this->board->soft_delete((int) $report->post_id);
				$this->board->resolve_report($report_id);
				$this->session->set_flashdata('admin_message', '신고가 승인되어 대상이 삭제되었습니다.');
			}
			elseif ($report)
			{
				$this->board->resolve_report($report_id);
				$this->session->set_flashdata('admin_message', '신고가 반려되었습니다.');
			}
		}
		elseif ($action === 'add_word')
		{
			$word = trim((string) $this->input->post('word', TRUE));
			if ($word !== '')
			{
				$this->board->add_blocked_word($word);
				$this->session->set_flashdata('admin_message', '금칙어가 추가되었습니다.');
			}
		}
		elseif ($action === 'delete_word')
		{
			$this->board->delete_blocked_word((int) $this->input->post('word_id', TRUE));
			$this->session->set_flashdata('admin_message', '금칙어가 삭제되었습니다.');
		}
		
		elseif ($action === 'notice')
		{
			$title = trim((string) $this->input->post('title', TRUE));
			$content = trim((string) $this->input->post('content', FALSE));
			$image = $this->notice_image_input();
			if ($title !== '' && $content !== '')
			{
				if (isset($image['error']))
				{
					$this->session->set_flashdata('admin_message', $image['error']);
					redirect('admin');
				}

				$this->board->create(array(
					'user_id' => (int) $this->session->userdata('user_id'),
					'author' => $this->session->userdata('display_name'),
					'title' => $title,
					'content' => $content,
					'is_notice' => 1,
					'image_name' => $image['image_name'],
					'image_mime' => $image['image_mime'],
					'image_data' => $image['image_data'],
				));
				$this->session->set_flashdata('admin_message', '공지사항이 등록되었습니다.');
			}
		}

		redirect('admin');
	}


	//로그인 
	private function require_login()
	{
		if ( ! $this->session->userdata('user_id'))
		{
			redirect('login');
		}
	}


	//공지사항 이미지
	private function notice_image_input()
	{
		$image = array(
			'image_name' => NULL,
			'image_mime' => NULL,
			'image_data' => NULL,
		);

		if (empty($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE)
		{
			return $image;
		}

		if ($_FILES['image']['error'] !== UPLOAD_ERR_OK)
		{
			return array('error' => '이미지 업로드에 실패했습니다.');
		}

		if ((int) $_FILES['image']['size'] > 5 * 1024 * 1024)
		{
			return array('error' => '이미지는 5MB 이하만 업로드할 수 있습니다.');
		}

		$info = getimagesize($_FILES['image']['tmp_name']);
		$allowed = array('image/jpeg', 'image/png', 'image/gif');
		if ( ! $info || ! in_array($info['mime'], $allowed, TRUE))
		{
			return array('error' => 'jpg, png, gif 이미지만 업로드할 수 있습니다.');
		}

		$image['image_name'] = basename($_FILES['image']['name']);
		$image['image_mime'] = $info['mime'];
		$image['image_data'] = file_get_contents($_FILES['image']['tmp_name']);

		return $image;
	}


	//관리자 계정만 대시보드 접속가능하게
	private function require_admin()
	{
		$this->require_login();
		if ($this->session->userdata('username') !== 'admin')
		{
			show_error('관리자만 접근할 수 있습니다.', 403);
		}
	}

	//하이드 true 해서 일반 사용자 못보고 관리자만 보여짐
	private function render($view, $data = array())
	{
		$data['hide_board_head'] = TRUE;
		$this->load->view('board/layout/header', $data);
		$this->load->view($view, $data);
		$this->load->view('board/layout/footer');
	}
}
