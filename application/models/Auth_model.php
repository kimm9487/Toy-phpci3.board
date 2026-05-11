<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		
	}

	//유저명으로 단건 조회 로그인 중복 확인이나 회원가입 시 유저명 중복 확인할 때 사용
	public function find_by_username($username)
	{
		return $this->db
			->where('username', $username)
			->get('users')
			->row();
	}

	//회원가입 처리
	public function register($data)
	{
		$insert = array(
			'username' => $data['username'],
			'display_name' => $data['display_name'],
			'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
		);

		$this->db->insert('users', $insert);
		return (int) $this->db->insert_id();
	}

	//로그인 인증 처리, 이름조회, 비번확인, 차단여부확인
	public function verify($username, $password)
	{
		$user = $this->find_by_username($username);
		if ( ! $user || ! password_verify($password, $user->password_hash))
		{
			return NULL;
		}

		if (isset($user->is_banned) && (int) $user->is_banned === 1)
		{
			return 'banned';
		}

		return $user;
	}

	//로그인시 유저세션테이블에 기록 인서트, 세션 중복 방지
	public function start_user_session($user)
	{
		$session_id = session_id();
		$now = date('Y-m-d H:i:s');

		$row = array(
			'session_id' => $session_id,
			'user_id' => (int) $user->id,
			'username' => $user->username,
			'display_name' => $user->display_name,
			'ip_address' => $this->input->ip_address(),
			'user_agent' => substr((string) $this->input->user_agent(), 0, 255),
			'login_at' => $now,
			'last_activity_at' => $now,
			'logout_at' => NULL,
			'is_active' => 1,
		);

		$this->db->replace('user_sessions', $row);
	}

	//현재 세션 id+ 유저id 로 마지막 활동시간 업데이트 로그인 안되어있으면 그대로 리턴
	public function touch_user_session()
	{
		$user_id = (int) $this->session->userdata('user_id');
		$session_id = session_id();

		if ($user_id <= 0 || ! $session_id)
		{
			return;
		}

		$this->db
			->where('session_id', $session_id)
			->where('user_id', $user_id)
			->update('user_sessions', array(
				'last_activity_at' => date('Y-m-d H:i:s'),
				'is_active' => 1,
			));
	}

	//로그아웃시 세션 종료
	public function end_user_session()
	{
		$session_id = session_id();
		if ( ! $session_id)
		{
			return;
		}

		$this->db
			->where('session_id', $session_id)
			->update('user_sessions', array(
				'logout_at' => date('Y-m-d H:i:s'),
				'is_active' => 0,
			));
	}

	
    //전체 접속 기록 조회
	public function get_user_sessions($limit = 100, $offset = 0)
	{
		return $this->db
			->select('user_sessions.*, users.created_at AS user_created_at')
			->from('user_sessions')
			->join('users', 'users.id = user_sessions.user_id', 'left')
			->order_by('is_active', 'DESC')
			->order_by('last_activity_at', 'DESC')
			->limit((int) $limit, (int) $offset)
			->get()
			->result();
	}

	//구글 로그인 후 최신 유저 정보 재조회에서 씀
	public function find_by_id($id)
	{
		return $this->db->where('id', (int) $id)->get('users')->row();
	}

	//구글 고유식별자 기존 연동 계정 조회
	public function find_by_google_id($google_id)
	{
		return $this->db->where('google_id', $google_id)->get('users')->row();
	}

	//이메일로 유저 조회하고 구글 로그인시 구글 아이디가 없어도 이메일이 같으면 알아서 기존 계정 연동
	public function find_by_email($email)
	{
		return $this->db->where('email', $email)->get('users')->row();
	}

	//구글 신규회원 자동 생성
	public function register_google_user($data)
	{
		$this->db->insert('users', array(
			'username'      => $data['username'],
			'display_name'  => $data['display_name'],
			'password_hash' => '',
			'email'         => $data['email'],
			'google_id'     => $data['google_id'],
		));
		return (int) $this->db->insert_id();
	}

	//기존 일반회원 계정에 구글 아이디 연동하고 이메일 업데이트해서 덮어쓰기 방지
	public function link_google_id($user_id, $google_id, $email = NULL)
	{
		$update = array('google_id' => $google_id);
		if ($email)
		{
			$existing = $this->find_by_id($user_id);
			if ($existing && ! $existing->email)
			{
				$update['email'] = $email;
			}
		}
		$this->db->where('id', (int) $user_id)->update('users', $update);
	}

	//구글 토큰 검증 요청
	public function verify_google_token($id_token)
	{
		$url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($id_token);

		if (function_exists('curl_init'))
		{
			$ch = curl_init($url);
			curl_setopt_array($ch, array(
				CURLOPT_RETURNTRANSFER => TRUE,
				CURLOPT_TIMEOUT        => 6,
				CURLOPT_SSL_VERIFYPEER => TRUE,
			));
			$response = curl_exec($ch);
			curl_close($ch);
		}
		else
		{
			$ctx      = stream_context_create(array('http' => array('timeout' => 6)));
			$response = @file_get_contents($url, FALSE, $ctx);
		}

		if ( ! $response) return NULL;
		$data = json_decode($response, TRUE);
		if (empty($data['sub'])) return NULL;
		return $data;
	}



}
