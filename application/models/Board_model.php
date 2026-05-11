<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Board_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		
	}

	//삭제되지 않은 루트 게시글
	public function count_roots()
	{
		return (int) $this->db
			->where('parent_id IS NULL', NULL, FALSE)
			->where('is_deleted', 0)
			->count_all_results('board_posts');
	}

	//공지사항이 제일 상단에 나오고, 나머지는 최신순으로 오더 바이 desc로 내림차순 정렬
	public function get_roots($limit, $offset)
	{
		return $this->db
			->select('board_posts.id, board_posts.user_id, board_posts.parent_id, board_posts.thread_id, board_posts.depth, board_posts.author, board_posts.password_hash, board_posts.title, board_posts.content, board_posts.image_name, board_posts.image_mime, board_posts.view_count, board_posts.is_deleted, board_posts.is_notice, board_posts.created_at, board_posts.updated_at')
			->select('(SELECT COUNT(*) FROM board_posts replies WHERE replies.thread_id = board_posts.id AND replies.parent_id IS NOT NULL AND replies.is_deleted = 0) AS reply_count', FALSE)
			->where('board_posts.parent_id IS NULL', NULL, FALSE)
			->where('board_posts.is_deleted', 0)
			->order_by('board_posts.is_notice', 'DESC')
			->order_by('board_posts.id', 'DESC')
			->limit($limit, $offset)
			->get('board_posts')
			->result();
	}


	//게시글의 모든 댓글 정렬하고 계층구조로 만들어서 반환
	public function get_replies($thread_id)
	{
		$posts = $this->db
			->select('board_posts.id, board_posts.user_id, board_posts.parent_id, board_posts.thread_id, board_posts.depth, board_posts.author, board_posts.password_hash, board_posts.title, board_posts.content, board_posts.image_name, board_posts.image_mime, board_posts.view_count, board_posts.is_deleted, board_posts.is_notice, board_posts.created_at, board_posts.updated_at')
			->select('(SELECT COUNT(*) FROM reply_likes WHERE reply_likes.post_id = board_posts.id) AS like_count', FALSE)
			->where('board_posts.thread_id', (int) $thread_id)
			->where('board_posts.parent_id IS NOT NULL', NULL, FALSE)
			->order_by('board_posts.parent_id', 'ASC')
			->order_by('board_posts.id', 'ASC')
			->get('board_posts')
			->result();

		return $this->flatten_replies($posts);
	}

	//본인이 좋아요 눌렀는지 확인
	public function get_user_liked_replies($thread_id, $user_id)
	{
		$rows = $this->db->query(
			'SELECT rl.post_id FROM reply_likes rl
			 INNER JOIN board_posts bp ON bp.id = rl.post_id
			 WHERE bp.thread_id = ? AND rl.user_id = ?',
			array((int) $thread_id, (int) $user_id)
		)->result();

		$liked = array();
		foreach ($rows as $row)
		{
			$liked[(int) $row->post_id] = TRUE;
		}
		return $liked;
	}


	//좋아요 테이블에서 확인하고 좋아요 토글하고, 좋아요 수 반환
	public function toggle_reply_like($post_id, $user_id)
	{
		$exists = (int) $this->db
			->where('post_id', (int) $post_id)
			->where('user_id', (int) $user_id)
			->count_all_results('reply_likes');

		if ($exists)
		{
			$this->db->where('post_id', (int) $post_id)
				->where('user_id', (int) $user_id)
				->delete('reply_likes');
			$liked = FALSE;
		}
		else
		{
			$this->db->insert('reply_likes', array(
				'post_id' => (int) $post_id,
				'user_id' => (int) $user_id,
			));
			$liked = TRUE;
		}

		$count = (int) $this->db
			->where('post_id', (int) $post_id)
			->count_all_results('reply_likes');

		return array('liked' => $liked, 'count' => $count);
	}

	//id로 게시글 단건 조회
	public function find($id)
	{
		return $this->db
			->select('id, user_id, parent_id, thread_id, depth, author, password_hash, title, content, image_name, image_mime, view_count, is_deleted, is_notice, created_at, updated_at')
			->where('id', (int) $id)
			->get('board_posts')
			->row();
	}


	//이미지 단건 조회
	public function find_image($id)
	{
		return $this->db
			->select('id, image_name, image_mime, image_data')
			->where('id', (int) $id)
			->where('is_deleted', 0)
			->where('image_data IS NOT NULL', NULL, FALSE)
			->get('board_posts')
			->row();
	}


	//루트 게시글 조회하고 댓글이 아니라고 보장
	public function find_root($thread_id)
	{
		return $this->db
			->select('id, user_id, parent_id, thread_id, depth, author, password_hash, title, content, image_name, image_mime, view_count, is_deleted, is_notice, created_at, updated_at')
			->where('id', (int) $thread_id)
			->where('parent_id IS NULL', NULL, FALSE)
			->where('is_deleted', 0)
			->get('board_posts')
			->row();
	}


	//조회수 증가
	public function increase_view_count($id)
	{
		$this->db->set('view_count', 'view_count + 1', FALSE)
			->where('id', (int) $id)
			->update('board_posts');
	}


	//글쓰기
	public function create($data)
	{
		$insert = array(
			'user_id' => (int) $data['user_id'],
			'parent_id' => NULL,
			'thread_id' => NULL,
			'depth' => 0,
			'author' => $data['author'],
			'password_hash' => '',
			'title' => $data['title'],
			'content' => $data['content'],
			'is_notice' => isset($data['is_notice']) ? (int) $data['is_notice'] : 0,
			'image_name' => $data['image_name'],
			'image_mime' => $data['image_mime'],
			'image_data' => $data['image_data'],
		);

		$this->db->insert('board_posts', $insert);
		$id = (int) $this->db->insert_id();
		$this->db->where('id', $id)->update('board_posts', array('thread_id' => $id));

		return $id;
	}


	//댓글이랑 대댓글 depth로 구분하고 댓글은 parent_id로 구분해서 계층구조로 만들어서 반환
	public function reply($parent, $data)
	{
		$thread_id = $parent->thread_id ? (int) $parent->thread_id : (int) $parent->id;

		$insert = array(
			'user_id' => (int) $data['user_id'],
			'parent_id' => (int) $parent->id,
			'thread_id' => $thread_id,
			'depth' => min((int) $parent->depth + 1, 20),
			'author' => $data['author'],
			'password_hash' => '',
			'title' => $data['title'],
			'content' => $data['content'],
			'image_name' => $data['image_name'],
			'image_mime' => $data['image_mime'],
			'image_data' => $data['image_data'],
		);

		$this->db->insert('board_posts', $insert);
		return (int) $this->db->insert_id();
	}


	//글 수정, 이미지 변경사항 반영
	public function update_post($id, $data)
	{
		$update = array(
			'title' => $data['title'],
			'content' => $data['content'],
		);

		if ($data['remove_image'])
		{
			$update['image_name'] = NULL;
			$update['image_mime'] = NULL;
			$update['image_data'] = NULL;
		}
		elseif ($data['image_data'] !== NULL)
		{
			$update['image_name'] = $data['image_name'];
			$update['image_mime'] = $data['image_mime'];
			$update['image_data'] = $data['image_data'];
		}

		return $this->db
			->where('id', (int) $id)
			->update('board_posts', $update);
	}


	//소프트삭제 데이터 남김
	public function soft_delete($id)
	{
		return $this->db
			->where('id', (int) $id)
			->update('board_posts', array(
				'is_deleted' => 1,
				'title' => '삭제된 글입니다.',
				'content' => '',
				'image_name' => NULL,
				'image_mime' => NULL,
				'image_data' => NULL,
			));
	}


	//금칙어 확인
	public function find_blocked_word($text)
	{
		$words = $this->db
			->order_by('word', 'ASC')
			->get('blocked_words')
			->result();

		foreach ($words as $word)
		{
			if ($word->word !== '' && stripos($text, $word->word) !== FALSE)
			{
				return $word->word;
			}
		}

		return NULL;
	}


	//중복 신고 차단
	public function report_post($post_id, $reporter_id, $reason)
	{
		$exists = $this->db
			->where('post_id', (int) $post_id)
			->where('reporter_id', (int) $reporter_id)
			->where('is_resolved', 0)
			->count_all_results('reports');

		if ($exists)
		{
			return FALSE;
		}

		return $this->db->insert('reports', array(
			'post_id' => (int) $post_id,
			'reporter_id' => (int) $reporter_id,
			'reason' => $reason,
		));
	}


	//마이페이지 내가 작성한 게시글 보기
	public function get_my_posts($user_id)
	{
		return $this->db
			->select('p.id, p.title, p.view_count, p.is_notice, p.created_at')
			->select('(SELECT COUNT(*) FROM board_posts r WHERE r.thread_id = p.id AND r.parent_id IS NOT NULL AND r.is_deleted = 0) AS reply_count', FALSE)
			->from('board_posts p')
			->where('p.user_id', (int) $user_id)
			->where('p.parent_id IS NULL', NULL, FALSE)
			->where('p.is_deleted', 0)
			->order_by('p.created_at', 'DESC')
			->get()
			->result();
	}


	//마이페이지 내가 작성한 댓글이 달린 게시글 보기
	public function get_my_commented_posts($user_id)
	{
		return $this->db
			->select('p.id, p.title, p.author, p.view_count, p.created_at')
			->select('COUNT(c.id) AS my_comment_count', FALSE)
			->from('board_posts p')
			->join('board_posts c', 'c.thread_id = p.id AND c.parent_id IS NOT NULL AND c.user_id = '.(int) $user_id.' AND c.is_deleted = 0', 'inner')
			->where('p.parent_id IS NULL', NULL, FALSE)
			->where('p.is_deleted', 0)
			->group_by('p.id, p.title, p.author, p.view_count, p.created_at')
			->order_by('MAX(c.created_at)', 'DESC', FALSE)
			->get()
			->result();
	}

	//관리자 대시보드 kpi
	public function get_admin_kpi()
	{
		return $this->db->query(
			'SELECT
				(SELECT COUNT(*) FROM board_posts WHERE parent_id IS NULL AND DATE(created_at) = CURDATE() AND is_deleted = 0) AS today_posts,
				(SELECT COUNT(*) FROM board_posts WHERE parent_id IS NOT NULL AND DATE(created_at) = CURDATE() AND is_deleted = 0) AS today_comments,
				(SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()) AS today_signups,
				(SELECT COUNT(*) FROM users WHERE is_banned = 0) AS total_users,
				(SELECT COUNT(*) FROM board_posts WHERE parent_id IS NULL AND is_deleted = 0) AS total_posts'
		)->row();
	}

	//관리자 대시보드 최근 14일 트래픽
	public function get_traffic_days()
	{
		$rows = $this->db->query(
			'SELECT DATE(login_at) AS visit_date, COUNT(*) AS count
			 FROM user_sessions
			 WHERE login_at >= DATE_SUB(CURDATE(), INTERVAL 13 DAY)
			 GROUP BY DATE(login_at)
			 ORDER BY visit_date ASC'
		)->result();

		$map = array();
		foreach ($rows as $row)
		{
			$map[$row->visit_date] = (int) $row->count;
		}

		$days = array();
		for ($i = 13; $i >= 0; $i--)
		{
			$date = date('Y-m-d', strtotime('-'.$i.' days'));
			$days[] = (object) array('date' => $date, 'count' => isset($map[$date]) ? $map[$date] : 0);
		}

		return $days;
	}


	//관리자 대시보드 최든 한달간 모바일이나 PC 접속 비율
	public function get_device_stats()
	{
		return $this->db->query(
			'SELECT
				SUM(CASE WHEN user_agent REGEXP "(Mobile|Android|iPhone|iPad|iPod|webOS)" THEN 1 ELSE 0 END) AS mobile,
				SUM(CASE WHEN user_agent NOT REGEXP "(Mobile|Android|iPhone|iPad|iPod|webOS)" THEN 1 ELSE 0 END) AS pc
			 FROM user_sessions
			 WHERE login_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)'
		)->row();
	}


	//최신 게시글 반환
	public function get_admin_latest_posts()
	{
		return $this->admin_post_query()
			->order_by('p.created_at', 'DESC')
			->limit(8)
			->get()
			->result();
	}

	//조회수 탑 8
	public function get_admin_popular_posts()
	{
		return $this->admin_post_query()
			->order_by('p.view_count', 'DESC')
			->order_by('reply_count', 'DESC')
			->limit(8)
			->get()
			->result();
	}


	//미처리 신고 확인, 보드포스트랑 유저 조인해서 신고된 게시글 제목이랑 신고자 이름 같이 반환
	public function get_reports()
	{
		return $this->db
			->select('reports.*, p.title AS post_title, p.parent_id, u.display_name AS reporter_name')
			->from('reports')
			->join('board_posts p', 'p.id = reports.post_id', 'left')
			->join('users u', 'u.id = reports.reporter_id', 'left')
			->where('reports.is_resolved', 0)
			->order_by('reports.created_at', 'DESC')
			->limit(20)
			->get()
			->result();
	}


	//신고처리하고 타임스태프 기록
	public function resolve_report($id)
	{
		return $this->db
			->where('id', (int) $id)
			->update('reports', array('is_resolved' => 1, 'resolved_at' => date('Y-m-d H:i:s')));
	}

	//신고 단건 조회, 처리전 존재 확인용
	public function find_report($id)
	{
		return $this->db
			->where('id', (int) $id)
			->get('reports')
			->row();
	}


	//전체 유저목록 100명이랑 활동랑 DESC로 정렬
	public function get_active_users()
	{
		return $this->db
			->select('u.id, u.username, u.display_name, u.created_at, u.is_banned')
			->select('SUM(CASE WHEN p.parent_id IS NULL AND p.is_deleted = 0 THEN 1 ELSE 0 END) AS post_count', FALSE)
			->select('SUM(CASE WHEN p.parent_id IS NOT NULL AND p.is_deleted = 0 THEN 1 ELSE 0 END) AS comment_count', FALSE)
			->from('users u')
			->join('board_posts p', 'p.user_id = u.id', 'left')
			->group_by('u.id, u.username, u.display_name, u.created_at, u.is_banned')
			->order_by('(SUM(CASE WHEN p.parent_id IS NULL AND p.is_deleted = 0 THEN 1 ELSE 0 END) + SUM(CASE WHEN p.parent_id IS NOT NULL AND p.is_deleted = 0 THEN 1 ELSE 0 END))', 'DESC', FALSE)
			->order_by('u.created_at', 'DESC')
			->limit(100)
			->get()
			->result();
	}


	//유저 차단/해제, admin 계정은 차단 못하게
	public function set_user_banned($user_id, $banned)
	{
		return $this->db
			->where('id', (int) $user_id)
			->where('username !=', 'admin')
			->update('users', array(
				'is_banned' => $banned ? 1 : 0,
				'banned_at' => $banned ? date('Y-m-d H:i:s') : NULL,
			));
	}

	//금칙어 CRUD
	public function get_blocked_words()
	{
		return $this->db
			->order_by('created_at', 'DESC')
			->get('blocked_words')
			->result();
	}

	//금칙어 중복검사 후 인서트
	public function add_blocked_word($word)
	{
		$exists = $this->db->where('word', $word)->count_all_results('blocked_words');
		if ($exists)
		{
			return FALSE;
		}

		return $this->db->insert('blocked_words', array('word' => $word));
	}

	//금칙어 삭제
	public function delete_blocked_word($id)
	{
		return $this->db->where('id', (int) $id)->delete('blocked_words');
	}


	//검색 조건 적용 후 게시글 수 반환 apply_search_filters 에 필터위임
	public function count_search($type, $keyword)
	{
		$this->apply_search_filters($type, $keyword);
		return (int) $this->db
			->where('parent_id IS NULL', NULL, FALSE)
			->where('is_deleted', 0)
			->count_all_results('board_posts');
	}

	//검색 결과 게시글 목록 반환
	public function search_roots($limit, $offset, $type, $keyword)
	{
		$this->apply_search_filters($type, $keyword);
		return $this->db
			->select('board_posts.id, board_posts.user_id, board_posts.parent_id, board_posts.thread_id, board_posts.depth, board_posts.author, board_posts.password_hash, board_posts.title, board_posts.content, board_posts.image_name, board_posts.image_mime, board_posts.view_count, board_posts.is_deleted, board_posts.is_notice, board_posts.created_at, board_posts.updated_at')
			->select('(SELECT COUNT(*) FROM board_posts replies WHERE replies.thread_id = board_posts.id AND replies.parent_id IS NOT NULL AND replies.is_deleted = 0) AS reply_count', FALSE)
			->where('board_posts.parent_id IS NULL', NULL, FALSE)
			->where('board_posts.is_deleted', 0)
			->order_by('board_posts.is_notice', 'DESC')
			->order_by('board_posts.id', 'DESC')
			->limit($limit, $offset)
			->get('board_posts')
			->result();
	}


	//쿼리에 검색 WHERE 조건 추가. category 타입은 is_notice 값으로, title/author는 LIKE로 처리.
	private function apply_search_filters($type, $keyword)
	{
		if ($type === 'category')
		{
			$this->db->where('is_notice', $keyword === 'notice' ? 1 : 0);
		}
		elseif ($type === 'title' && $keyword !== '')
		{
			$this->db->like('title', $keyword);
		}
		elseif ($type === 'author' && $keyword !== '')
		{
			$this->db->like('author', $keyword);
		}
	}

	//관리자용 게시글 공통 쿼리 반환
	private function admin_post_query()
	{
		return $this->db
			->select('p.id, p.title, p.author, p.view_count, p.is_notice, p.created_at')
			->select('(SELECT COUNT(*) FROM board_posts r WHERE r.thread_id = p.id AND r.parent_id IS NOT NULL AND r.is_deleted = 0) AS reply_count', FALSE)
			->from('board_posts p')
			->where('p.parent_id IS NULL', NULL, FALSE)
			->where('p.is_deleted', 0);
	}

	
	//DB에서 받은 댓글 배열 계층 순서로 재정렬(DFS)
	private function flatten_replies($posts)
	{
		$children = array();
		$ids = array();

		foreach ($posts as $post)
		{
			$ids[(int) $post->id] = TRUE;
			$key = (int) $post->parent_id;
			if ( ! isset($children[$key]))
			{
				$children[$key] = array();
			}
			$children[$key][] = $post;
		}

		$ordered = array();
		foreach ($posts as $post)
		{
			if ( ! isset($ids[(int) $post->parent_id]))
			{
				$this->append_reply_children($post, $children, $ordered);
			}
		}

		return $ordered;
	}

	//재귀 DFS 깊이우선탐색으로 부모 바로 아래 자식이 위치하는 계층구조
	private function append_reply_children($post, $children, &$ordered)
	{
		$ordered[] = $post;
		$id = (int) $post->id;

		if (empty($children[$id]))
		{
			return;
		}

		foreach ($children[$id] as $child)
		{
			$this->append_reply_children($child, $children, $ordered);
		}
	}

	private function ensure_reply_likes_table()
	{
		if ( ! $this->db->table_exists('reply_likes'))
		{
			$this->db->query(
				'CREATE TABLE reply_likes (
					id INT UNSIGNED NOT NULL AUTO_INCREMENT,
					post_id INT UNSIGNED NOT NULL,
					user_id INT UNSIGNED NOT NULL,
					created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
					PRIMARY KEY (id),
					UNIQUE KEY uq_reply_like (post_id, user_id),
					CONSTRAINT fk_reply_likes_post
						FOREIGN KEY (post_id) REFERENCES board_posts (id)
						ON DELETE CASCADE,
					CONSTRAINT fk_reply_likes_user
						FOREIGN KEY (user_id) REFERENCES users (id)
						ON DELETE CASCADE
				) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
			);
		}
	}

	private function ensure_image_columns()
	{
		if ( ! $this->db->field_exists('image_name', 'board_posts'))
		{
			$this->db->query('ALTER TABLE board_posts ADD image_name VARCHAR(255) NULL AFTER content');
		}

		if ( ! $this->db->field_exists('image_mime', 'board_posts'))
		{
			$this->db->query('ALTER TABLE board_posts ADD image_mime VARCHAR(50) NULL AFTER image_name');
		}

		if ( ! $this->db->field_exists('image_data', 'board_posts'))
		{
			$this->db->query('ALTER TABLE board_posts ADD image_data LONGBLOB NULL AFTER image_mime');
		}
	}

	private function ensure_admin_columns()
	{
		if ( ! $this->db->field_exists('is_notice', 'board_posts'))
		{
			$this->db->query('ALTER TABLE board_posts ADD is_notice TINYINT(1) NOT NULL DEFAULT 0 AFTER is_deleted');
		}
	}

	private function ensure_admin_tables()
	{
		if ( ! $this->db->table_exists('reports'))
		{
			$this->db->query(
				'CREATE TABLE reports (
					id INT UNSIGNED NOT NULL AUTO_INCREMENT,
					reporter_id INT UNSIGNED NOT NULL,
					post_id INT UNSIGNED NOT NULL,
					reason VARCHAR(500) NOT NULL DEFAULT \'\',
					created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
					is_resolved TINYINT(1) NOT NULL DEFAULT 0,
					resolved_at DATETIME NULL,
					PRIMARY KEY (id),
					KEY idx_reports_post_id (post_id),
					KEY idx_reports_reporter_id (reporter_id),
					KEY idx_reports_resolved (is_resolved, created_at),
					CONSTRAINT fk_reports_reporter
						FOREIGN KEY (reporter_id) REFERENCES users (id)
						ON DELETE CASCADE,
					CONSTRAINT fk_reports_post
						FOREIGN KEY (post_id) REFERENCES board_posts (id)
						ON DELETE CASCADE
				) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
			);
		}
		else
		{
			$this->ensure_reports_fk();
		}

		if ( ! $this->db->table_exists('blocked_words'))
		{
			$this->db->query(
				'CREATE TABLE blocked_words (
					id INT UNSIGNED NOT NULL AUTO_INCREMENT,
					word VARCHAR(100) NOT NULL,
					created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
					PRIMARY KEY (id),
					UNIQUE KEY uq_blocked_word (word)
				) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
			);
		}
	}

	private function ensure_reports_fk()
	{
		$db_name = $this->db->database;

		$has_reporter_fk = $this->db->query(
			'SELECT COUNT(*) AS cnt FROM information_schema.TABLE_CONSTRAINTS
			 WHERE CONSTRAINT_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = ?',
			array($db_name, 'reports', 'fk_reports_reporter', 'FOREIGN KEY')
		)->row()->cnt;

		if ( ! $has_reporter_fk)
		{
			$this->db->query(
				'ALTER TABLE reports
				 ADD CONSTRAINT fk_reports_reporter
				 FOREIGN KEY (reporter_id) REFERENCES users (id) ON DELETE CASCADE'
			);
		}

		$has_post_fk = $this->db->query(
			'SELECT COUNT(*) AS cnt FROM information_schema.TABLE_CONSTRAINTS
			 WHERE CONSTRAINT_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = ?',
			array($db_name, 'reports', 'fk_reports_post', 'FOREIGN KEY')
		)->row()->cnt;

		if ( ! $has_post_fk)
		{
			$this->db->query(
				'ALTER TABLE reports
				 ADD CONSTRAINT fk_reports_post
				 FOREIGN KEY (post_id) REFERENCES board_posts (id) ON DELETE CASCADE'
			);
		}
	}
}
