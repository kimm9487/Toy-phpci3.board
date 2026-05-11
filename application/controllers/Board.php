<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Board extends CI_Controller
{
	//페이지당 게시글 수
	private $per_page = 10;
	private $input_error = '';

	//보드 모델, 인증 모델,  검증, 페이지네이션 라이브러리 초기화, 유저세션 접속시간 갱신
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Board_model', 'board');
		$this->load->model('Auth_model', 'auth');
		$this->load->library(array('form_validation', 'pagination'));
		$this->auth->touch_user_session();
	}

	//게시글 목록
	public function index($page = 0)
	{
		$config = array(
			'base_url' => site_url('board/page'),
			'total_rows' => $this->board->count_roots(),
			'per_page' => $this->per_page,
			'uri_segment' => 3,
			'use_page_numbers' => FALSE,
			'full_tag_open' => '<nav class="pagination">',
			'full_tag_close' => '</nav>',
			'cur_tag_open' => '<strong>',
			'cur_tag_close' => '</strong>',
		);
		$this->pagination->initialize($config);

		$this->render('board/list', array(
			'posts'          => $this->board->get_roots($this->per_page, (int) $page),
			'pagination'     => $this->pagination->create_links(),
			'search_type'    => '',
			'search_keyword' => '',
		));
	}

	//검색 결과 목록
	public function search()
	{
		$type    = $this->input->get('type', TRUE);
		$keyword = trim($this->input->get('keyword', TRUE));
		$allowed = array('title', 'author', 'category');
		if ( ! in_array($type, $allowed, TRUE))
		{
			$type = 'title';
		}

		$page  = max(0, (int) $this->input->get('page', TRUE));
		$total = $this->board->count_search($type, $keyword);

		$config = array(
			'base_url'             => site_url('board/search'),
			'total_rows'           => $total,
			'per_page'             => $this->per_page,
			'page_query_string'    => TRUE,
			'query_string_segment' => 'page',
			'reuse_query_string'   => TRUE,
			'full_tag_open'        => '<nav class="pagination">',
			'full_tag_close'       => '</nav>',
			'cur_tag_open'         => '<strong>',
			'cur_tag_close'        => '</strong>',
		);
		$this->pagination->initialize($config);

		$this->render('board/list', array(
			'posts'          => $this->board->search_roots($this->per_page, $page, $type, $keyword),
			'pagination'     => $this->pagination->create_links(),
			'search_type'    => $type,
			'search_keyword' => $keyword,
		));
	}


	//게시글 상세
	public function view($id)
	{
		$post = $this->require_post($id);
		$thread_id = $post->thread_id ? (int) $post->thread_id : (int) $post->id;
		$reply_parent = $post;
		$reply_to = (int) $this->input->get('reply_to', TRUE);

		if ($reply_to > 0)
		{
			$candidate = $this->board->find($reply_to);
			if ($candidate && (int) $candidate->is_deleted === 0 && (int) $candidate->thread_id === $thread_id)
			{
				$reply_parent = $candidate;
			}
		}

		$this->board->increase_view_count($id);
		$post->view_count++;

		$current_user_id = (int) $this->session->userdata('user_id');
		$replies = $this->board->get_replies($thread_id);
		$user_likes = $current_user_id ? $this->board->get_user_liked_replies($thread_id, $current_user_id) : array();

		$this->render('board/view', array(
			'post'         => $post,
			'replies'      => $replies,
			'user_likes'   => $user_likes,
			'reply_parent' => $reply_parent,
			'reply_error'  => '',
		));
	}

	//게시글 좋아요
	public function like($id)
	{
		$user_id = (int) $this->session->userdata('user_id');
		if ( ! $user_id)
		{
			$this->output->set_content_type('application/json')
				->set_output(json_encode(array('error' => 'login_required')));
			return;
		}

		$post = $this->board->find($id);
		if ( ! $post || (int) $post->is_deleted === 1 || $post->parent_id === NULL)
		{
			$this->output->set_content_type('application/json')
				->set_output(json_encode(array('error' => 'not_found')));
			return;
		}

		$result = $this->board->toggle_reply_like((int) $id, $user_id);
		$result['csrf_hash'] = $this->security->get_csrf_hash();
		$this->output->set_content_type('application/json')
			->set_output(json_encode($result));
	}


	//글쓰기
	public function write()
	{
		$this->require_login();
		$this->save_rules();

		if ($this->form_validation->run() === FALSE)
		{
			$this->render('board/form', array(
				'mode' => 'write',
				'action' => site_url('board/write'),
				'post' => NULL,
				'error' => '',
			));
			return;
		}

		$data = $this->input_data();
		if ($this->input_error)
		{
			$this->render('board/form', array(
				'mode' => 'write',
				'action' => site_url('board/write'),
				'post' => NULL,
				'error' => $this->input_error,
			));
			return;
		}

		$id = $this->board->create($data);
		redirect('board/view/'.$id);
	}

	//리플(댓글이나 대댓글)
	public function reply($id)
	{
		$this->require_login();
		$parent = $this->require_post($id);
		$thread_id = $parent->thread_id ? (int) $parent->thread_id : (int) $parent->id;
		$root = $this->board->find_root($thread_id);
		if ( ! $root)
		{
			show_404();
		}

		$this->save_reply_rules();

		if ($this->form_validation->run() === FALSE)
		{
			$cur_uid = (int) $this->session->userdata('user_id');
			$replies = $this->board->get_replies($thread_id);
			$this->render('board/view', array(
				'post'         => $root,
				'replies'      => $replies,
				'user_likes'   => $this->board->get_user_liked_replies($thread_id, $cur_uid),
				'reply_parent' => $parent,
				'reply_error'  => validation_errors(),
			));
			return;
		}

		$data = $this->input_data();
		if ($this->input_error)
		{
			$cur_uid = (int) $this->session->userdata('user_id');
			$replies = $this->board->get_replies($thread_id);
			$this->render('board/view', array(
				'post'         => $root,
				'replies'      => $replies,
				'user_likes'   => $this->board->get_user_liked_replies($thread_id, $cur_uid),
				'reply_parent' => $parent,
				'reply_error'  => '<div class="alert">'.html_escape($this->input_error).'</div>',
			));
			return;
		}

		$reply_id = $this->board->reply($parent, $data);
		redirect('board/view/'.$thread_id.'#reply-'.$reply_id);
	}


	//게시글 수정
	public function edit($id)
	{
		$this->require_login();
		$post = $this->require_post($id);
		$this->require_owner($post);
		$this->save_rules(TRUE);

		if ($this->form_validation->run() === FALSE)
		{
			$this->render('board/form', array(
				'mode' => 'edit',
				'action' => site_url('board/edit/'.$id),
				'post' => $post,
				'error' => '',
			));
			return;
		}

		$data = $this->input_data($post);
		if ($this->input_error)
		{
			$this->render('board/form', array(
				'mode' => 'edit',
				'action' => site_url('board/edit/'.$id),
				'post' => $post,
				'error' => $this->input_error,
			));
			return;
		}

		$this->board->update_post($id, $data);
		redirect('board/view/'.$id);
	}


	//게시글 삭제
	public function delete($id)
	{
		$this->require_login();
		$post = $this->require_post($id);
		$this->require_owner($post);

		if ($this->input->method() === 'post')
		{
			$this->board->soft_delete($id);
			redirect('board');
		}

		$this->render('board/delete', array('post' => $post, 'error' => ''));
	}


	//첨부 이미지 출력, BLOB 조회해서 없우면 404, 있으면 Content-Type 헤더랑 Content-Disposition 헤더 달아서 출력
	public function image($id)
	{
		$image = $this->board->find_image($id);
		if ( ! $image)
		{
			show_404();
		}

		while (ob_get_level() > 0)
		{
			ob_end_clean();
		}
		header('Content-Type: '.$image->image_mime);
		header('Content-Disposition: inline; filename="'.str_replace('"', '', $image->image_name).'"');
		header('Content-Length: '.strlen($image->image_data));
		echo $image->image_data;
		exit;
	}


	//게시글이나 댓글 대댓글 신고, 신고 후 원래 상세페이지로 리다이렉트
	public function report($id)
	{
		$this->require_login();
		$post = $this->require_post($id);
		$reason = $this->input->post('reason', TRUE);
		$this->board->report_post($post->id, (int) $this->session->userdata('user_id'), $reason ?: '사용자 신고');
		$thread_id = $post->thread_id ? (int) $post->thread_id : (int) $post->id;
		redirect('board/view/'.$thread_id);
	}


	//글쓰기, 댓글, 대댓글 입력값 검증
	//제목은 필수고 내용은 trim(내용 없으면 이미지와 별도 검사)
	private function save_rules($editing = FALSE)
	{
		$this->form_validation->set_rules('title', '제목', 'trim|required|max_length[200]');
		$this->form_validation->set_rules('content', '내용', 'trim');
	}


	//댓글 대댓글 입력값 검증
	private function save_reply_rules()
	{
		$this->form_validation->set_rules('content', '내용', 'trim');
	}


	//제목이나 내용 이미지 파싱
	//내용이랑 이미지 둘다 없거나 금칙어 있으면 안됨
	private function input_data($post = NULL)
	{
		$title = $this->input->post('title', TRUE);
		$content = $this->input->post('content', FALSE);
		$image = $this->image_input();

		if ($this->input_error)
		{
			return array();
		}

		$keeps_existing_image = $post && $post->image_mime && ! $image['remove_image'] && $image['image_data'] === NULL;
		if (trim($content) === '' && ! $image['image_data'] && ! $keeps_existing_image)
		{
			$this->input_error = '내용이나 이미지를 입력해 주세요.';
			return array();
		}

		$blocked_word = $this->board->find_blocked_word($title.' '.$content);
		if ($blocked_word)
		{
			$this->input_error = '금칙어가 포함되어 있습니다: '.$blocked_word;
			return array();
		}

		return array(
			'user_id' => (int) $this->session->userdata('user_id'),
			'author' => $this->session->userdata('display_name'),
			'title' => $title ?: '(제목 없음)',
			'content' => $content,
			'image_name' => $image['image_name'],
			'image_mime' => $image['image_mime'],
			'image_data' => $image['image_data'],
			'remove_image' => $image['remove_image'],
		);
	}


	//이미지 파일 없으면 빈 배열
	private function image_input()
	{
		$image = array(
			'image_name' => NULL,
			'image_mime' => NULL,
			'image_data' => NULL,
			'remove_image' => (bool) $this->input->post('remove_image', TRUE),
		);

		if (empty($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE)
		{
			return $image;
		}

		if ($_FILES['image']['error'] !== UPLOAD_ERR_OK)
		{
			$this->input_error = '이미지 업로드에 실패했습니다.';
			return $image;
		}

		if ((int) $_FILES['image']['size'] > 5 * 1024 * 1024)
		{
			$this->input_error = '이미지는 5MB 이하만 업로드할 수 있습니다.';
			return $image;
		}

		$info = getimagesize($_FILES['image']['tmp_name']);
		$allowed = array('image/jpeg', 'image/png', 'image/gif');
		if ( ! $info || ! in_array($info['mime'], $allowed, TRUE))
		{
			$this->input_error = 'jpg, png, gif 이미지만 업로드할 수 있습니다.';
			return $image;
		}

		$image['image_name'] = basename($_FILES['image']['name']);
		$image['image_mime'] = $info['mime'];
		$image['image_data'] = file_get_contents($_FILES['image']['tmp_name']);
		$image['remove_image'] = FALSE;

		return $image;
	}


	//게시글 또는 댓글 존재 여부, 삭제 여부 검사, 게시글이면 리턴, 댓글이면 부모 게시글 리턴
	//게시글이나 댓글이 없거나 삭제됐으면 404
	private function require_post($id)
	{
		$post = $this->board->find($id);
		if ( ! $post || (int) $post->is_deleted === 1)
		{
			show_404();
		}
		return $post;
	}


	//세션검사해서 로그인 안되어있으면 로그인화면 리다이렉트
	private function require_login()
	{
		if ( ! $this->session->userdata('user_id'))
		{
			redirect('login');
		}
	}


	//본인이 쓴 글인지 아닌지 검증
	private function require_owner($post)
	{
		if ((int) $post->user_id !== (int) $this->session->userdata('user_id'))
		{
			show_error('본인이 작성한 글만 수정/삭제할 수 있습니다.', 403);
		}
	}


	//뷰 렌더링, 헤더 푸터 고정
	private function render($view, $data = array())
	{
		$this->load->view('board/layout/header');
		$this->load->view($view, $data);
		$this->load->view('board/layout/footer');
	}
}


