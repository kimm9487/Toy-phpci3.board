# CLAUDE.md

## 프로젝트 개요

CodeIgniter 3 기반 한국어 커뮤니티 게시판. 회원 인증, 계층형 댓글, 이미지 첨부, 관리자 패널, Google OAuth 로그인을 포함한 풀스택 웹 애플리케이션.

---

## 기술 스택

| 항목 | 내용 |
|------|------|
| 서버 프레임워크 | CodeIgniter 3 (PHP >= 5.3.7) |
| 언어 | PHP (서버), 바닐라 JS (클라이언트, 인라인) |
| DB | MySQL 5.7+ / MariaDB — 데이터베이스명 `ci3_board` |
| DB 드라이버 | MySQLi, 문자셋 `utf8mb4`, 콜레이션 `utf8mb4_unicode_ci` |
| 세션 | CI 데이터베이스 세션 (`ci_sessions` 테이블) |
| 인증 | bcrypt 해싱(`password_hash`), Google OAuth (JWT 직접 검증) |
| CSS | 인라인 스타일 (외부 CSS 파일 없음) |
| 의존성 관리 | Composer (codeigniter/framework) |
| 환경 | 기본 `development` — `CI_ENV` 환경변수로 제어 |

---

## 프로젝트 구조

```
c:\php3\
├── index.php                        # 진입점 — ENVIRONMENT, 경로 설정
├── database.sql                     # 스키마 + 시드 데이터
├── composer.json
├── .editorconfig                    # 탭 들여쓰기, UTF-8, LF
│
├── application/
│   ├── config/
│   │   ├── config.php               # 타임존(Asia/Seoul), 세션, CSRF, 암호화키
│   │   ├── database.php             # DB 접속 정보
│   │   ├── autoload.php             # 자동 로드: database, session, url/form/html 헬퍼
│   │   └── routes.php               # URL 라우팅 (기본 컨트롤러: board)
│   │
│   ├── controllers/
│   │   ├── Board.php                # 게시판 CRUD, 검색, 이미지, 신고, 좋아요
│   │   ├── Auth.php                 # 회원가입, 로그인, 로그아웃, Google OAuth
│   │   └── Dashboard.php            # 마이페이지, 관리자 패널
│   │
│   ├── models/
│   │   ├── Board_model.php          # 게시글/댓글 CRUD, 좋아요, 검색, 관리 기능
│   │   └── Auth_model.php           # 유저 인증, 세션 추적, Google 계정 연동
│   │
│   └── views/
│       ├── board/
│       │   ├── layout/
│       │   │   ├── header.php       # 공통 헤더 (네비게이션, 다크 테마, 인증 모달)
│       │   │   └── footer.php       # 공통 푸터
│       │   ├── list.php             # 게시글 목록 + 검색 + 페이지네이션
│       │   ├── view.php             # 게시글 상세 + 계층형 댓글 + 좋아요
│       │   ├── form.php             # 글쓰기/수정 폼 (이미지 업로드 포함)
│       │   ├── delete.php           # 삭제 확인
│       │   ├── mypage.php           # 내 게시글 목록
│       │   ├── admin.php            # 관리자 대시보드
│       │   └── partials/
│       │       └── admin_posts_table.php
│       └── auth/
│           ├── login.php
│           ├── register.php
│           └── sessions.php         # 접속 기록 (관리자 전용)
│
└── system/                          # CI3 프레임워크 코어 — 수정 금지
```

---

## 데이터베이스 스키마

| 테이블 | 설명 |
|--------|------|
| `users` | id, username(unique), display_name, password_hash, email, google_id, is_banned |
| `ci_sessions` | CI 기본 세션 테이블 |
| `user_sessions` | 로그인 이력 추적 (ip, user_agent, 활동시간) |
| `board_posts` | 게시글+댓글 통합 테이블 (parent_id/thread_id/depth로 계층 구조) |
| `reports` | 신고 내역 (reporter_id, post_id, reason, is_resolved) |
| `blocked_words` | 금칙어 목록 |
| `reply_likes` | 댓글 좋아요 (post_id, user_id) |

`board_posts`의 계층 구조:
- 루트 게시글: `parent_id IS NULL`
- 댓글/답글: `parent_id` = 부모 글 id, `thread_id` = 루트 글 id, `depth` = 깊이
- `image_data` 컬럼은 `LONGBLOB` — 이미지를 DB에 직접 저장

---

## 코딩 컨벤션

### 네이밍

| 대상 | 규칙 | 예시 |
|------|------|------|
| 컨트롤러 클래스 | PascalCase | `Board`, `Auth`, `Dashboard` |
| 모델 클래스 | PascalCase + `_model` 접미사 | `Board_model`, `Auth_model` |
| 뷰 파일 | snake_case | `board/list.php`, `board/view.php` |
| DB 테이블/컬럼 | snake_case | `board_posts`, `user_id`, `is_deleted` |
| PHP 변수/메서드 | snake_case | `$per_page`, `require_login()` |
| private 메서드 | snake_case, 접두사 없음 | `require_post()`, `render()` |

### 들여쓰기 및 포맷

- 탭 들여쓰기 (`.editorconfig` 기준)
- 중괄호는 항상 새 줄에 (`Allman 스타일`)
- 비교 연산자: `===` 사용 (느슨한 비교 지양)
- 배열: `array()` 문법 (short syntax `[]` 미사용)

```php
// 올바른 스타일
public function view($id)
{
    $post = $this->require_post($id);
    if ( ! $post)
    {
        show_404();
    }
}
```

### 컨트롤러 패턴

모든 컨트롤러는 아래 구조를 따른다:

```php
class Board extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Board_model', 'board');
        $this->load->library(array('form_validation', 'pagination'));
        $this->auth->touch_user_session();  // 세션 갱신 (항상 호출)
    }

    private function render($view, $data = array())
    {
        $this->load->view('board/layout/header');
        $this->load->view($view, $data);
        $this->load->view('board/layout/footer');
    }

    private function require_login()
    {
        if ( ! $this->session->userdata('user_id'))
        {
            redirect('login');
        }
    }
}
```

### 모델 패턴

Query Builder 메서드 체이닝 사용:

```php
return $this->db
    ->select('id, title, author')
    ->where('is_deleted', 0)
    ->order_by('id', 'DESC')
    ->limit($limit, $offset)
    ->get('board_posts')
    ->result();
```

### 입력 처리

- GET/POST 입력: `$this->input->post('field', TRUE)` — XSS 필터 활성화
- 이미지 등 바이너리: `$this->input->post('field', FALSE)` — XSS 필터 비활성화
- 정수 캐스팅 필수: `(int) $this->session->userdata('user_id')`

### JSON 응답

AJAX 엔드포인트 패턴:

```php
$this->output->set_content_type('application/json')
    ->set_output(json_encode(array('error' => '메시지')));
return;
```

### 이미지 출력

이미지 바이너리 응답 시 출력 버퍼를 반드시 비운 후 직접 출력:

```php
while (ob_get_level() > 0)
{
    ob_end_clean();
}
header('Content-Type: '.$image->image_mime);
echo $image->image_data;
exit;
```

CI의 `Output::_display()` 를 이미지 응답에 사용하지 않는다 — 버퍼에 섞인 PHP 노티스 등이 이미지를 오염시킨다.

### 뷰 출력 이스케이프

- 텍스트 출력: 항상 `html_escape()` 사용
- 줄바꿈 포함 텍스트: `nl2br(html_escape($var))`
- URL 생성: `site_url('board/view/'.$id)`

### 소프트 삭제

게시글은 물리 삭제하지 않고 `is_deleted = 1`로 표시. 조회 시 항상 `->where('is_deleted', 0)` 조건 포함.

### 폼 유효성 검사

한국어 레이블 사용:

```php
$this->form_validation->set_rules('title', '제목', 'trim|required|max_length[200]');
$this->form_validation->set_rules('content', '내용', 'trim');
```

---

## 주요 URL 라우팅

| URL | 컨트롤러#메서드 | 설명 |
|-----|-----------------|------|
| `/` or `/board` | `Board#index` | 게시글 목록 |
| `/board/page/:num` | `Board#index` | 페이지네이션 |
| `/board/view/:num` | `Board#view` | 게시글 상세 |
| `/board/write` | `Board#write` | 글쓰기 |
| `/board/reply/:num` | `Board#reply` | 댓글 작성 |
| `/board/image/:num` | `Board#image` | 첨부 이미지 출력 |
| `/board/like/:num` | `Board#like` | 댓글 좋아요 (AJAX POST) |
| `/login` | `Auth#login` | 로그인 |
| `/register` | `Auth#register` | 회원가입 |
| `/auth/google_login` | `Auth#google_login` | Google OAuth (AJAX POST) |
| `/mypage` | `Dashboard#mypage` | 내 게시글 |
| `/admin` | `Dashboard#admin` | 관리자 패널 |

---

## 보안 설정

- CSRF 보호: 활성화 (`csrf_regenerate = TRUE`)
- 세션: 데이터베이스 드라이버, 만료 7200초
- 비밀번호: PHP `password_hash()` / `password_verify()` (bcrypt)
- 암호화 키: `config.php`의 `encryption_key` — 프로덕션 배포 전 반드시 변경
- 금칙어 필터: `Board_model::find_blocked_word()`로 제목+내용 검사

---

## 로컬 개발 환경

```bash
# DB 초기화
mysql -u root ci3_board < database.sql

# 환경변수 (개발 시 기본값 development)
# CI_ENV=development  # 에러 출력 ON, display_errors=1
# CI_ENV=production   # 에러 출력 OFF
```

기본 관리자 계정은 `database.sql` 시드 데이터에 포함되어 있다.
