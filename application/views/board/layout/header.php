<!doctype html>
<html lang="ko">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>통합 게시판</title>
	<style>
		* { box-sizing: border-box; }
		body { margin: 0; font-family: Arial, "Malgun Gothic", sans-serif; color: #252a31; background: #e9edf3; font-size: 14px; }
		a { color: #1d4f91; text-decoration: none; }
		a:hover { color: #c43f2f; text-decoration: underline; }
		.site-header { background: #1f344d; border-bottom: 3px solid #cf4b3c; color: #fff; }
		.header-inner { max-width: 1120px; margin: 0 auto; padding: 16px 18px 12px; }
		.brand-row { display: flex; justify-content: space-between; align-items: center; gap: 16px; }
		.brand { margin: 0; font-size: 24px; letter-spacing: 0; }
		.brand a { color: #fff; }
		.brand-sub { margin-top: 4px; color: #bfd0e1; font-size: 12px; }
		.nav-tabs { display: flex; gap: 2px; margin-top: 14px; overflow-x: auto; }
		.nav-tabs a { min-width: 82px; padding: 9px 12px; background: #2d4664; color: #dce8f5; text-align: center; border: 1px solid #3c5878; border-bottom: 0; }
		.nav-tabs a.active { background: #fff; color: #1f344d; font-weight: 700; }
		.wrap { max-width: 1120px; margin: 14px auto 34px; padding: 0 18px; }
		.board-head { display: flex; justify-content: space-between; align-items: end; gap: 14px; margin-bottom: 8px; }
		.board-title { margin: 0; font-size: 20px; color: #172033; }
		.board-desc { margin-top: 5px; color: #626d7a; font-size: 13px; }
		.hotline { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; padding: 9px 12px; border: 1px solid #d3d8df; background: #fff; }
		.hotline strong { color: #c43f2f; }
		.panel { background: #fff; border: 1px solid #bfc7d1; }
		.btn { display: inline-flex; align-items: center; justify-content: center; min-height: 32px; padding: 0 12px; border: 1px solid #26435f; background: #2f567b; color: #fff; font-weight: 700; cursor: pointer; font-size: 13px; }
		.btn:hover { color: #fff; text-decoration: none; background: #244966; }
		.btn.secondary { background: #fff; color: #2f567b; border-color: #9eacbc; }
		.btn.secondary:hover { color: #2f567b; background: #f3f6fa; }
		.btn.danger { border-color: #9d2f24; background: #b63d31; }
		.table { width: 100%; border-collapse: collapse; table-layout: fixed; }
		.table th, .table td { padding: 8px 10px; border-bottom: 1px solid #e5e8ed; vertical-align: middle; }
		.table th { background: #f3f5f8; color: #4c5968; font-size: 12px; text-align: center; border-top: 2px solid #53677f; }
		.table tr:hover td { background: #fbfcfe; }
		.table .num { width: 64px; text-align: center; color: #697586; }
		.table .kind { width: 72px; text-align: center; }
		.table .author { width: 120px; text-align: center; }
		.table .date { width: 132px; text-align: center; color: #697586; font-size: 12px; }
		.table .views { width: 70px; text-align: center; color: #697586; }
		.tag { display: inline-flex; min-width: 44px; justify-content: center; padding: 2px 6px; border: 1px solid #cdd5df; background: #f8fafc; color: #59677a; font-size: 12px; }
		.title-link { color: #202a36; }
		.reply-count { margin-left: 5px; color: #e0332f; font-size: 12px; font-weight: 700; }
		.meta { display: flex; flex-wrap: wrap; gap: 12px; color: #667085; font-size: 13px; }
		.view-head { padding: 15px 18px; border-top: 2px solid #53677f; border-bottom: 1px solid #dde2e8; background: #fbfcfe; }
		.view-title { margin: 0 0 9px; font-size: 20px; color: #172033; }
		.content { min-height: 260px; padding: 22px 20px; line-height: 1.75; white-space: pre-wrap; background: #fff; }
		.form { padding: 18px; }
		.form h2 { margin: 0 0 14px; font-size: 19px; color: #172033; }
		.field { margin-bottom: 13px; }
		.field label { display: block; margin-bottom: 6px; font-weight: 700; color: #344054; }
		input, textarea { width: 100%; border: 1px solid #bcc6d2; padding: 9px 10px; font: inherit; background: #fff; }
		input:focus, textarea:focus { outline: 2px solid #c8ddf1; border-color: #2f567b; }
		textarea { min-height: 260px; resize: vertical; }
		.attached-image { margin-top: 12px; }
		.attached-image img { display: block; max-width: 100%; height: auto; border: 1px solid #d5dbe4; }
		.check-field { display: inline-flex; align-items: center; gap: 7px; margin-top: 8px; color: #59677a; font-weight: 400; }
		.check-field input { width: auto; }
		.actions { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 12px; }
		.inline-form { display: inline; margin: 0; }
		.inline-form button { width: auto; border: 0; background: transparent; color: #59677a; cursor: pointer; padding: 0; font-size: 12px; }
		.link-button-muted { width: auto; border: 0; background: transparent; color: #59677a; cursor: pointer; padding: 0; font-size: 12px; }
		.alert { margin-bottom: 12px; padding: 10px 12px; background: #fff7df; border: 1px solid #e9c56b; color: #694100; }
		.pagination { display: flex; gap: 4px; justify-content: center; margin-top: 14px; }
		.pagination a, .pagination strong { padding: 6px 10px; border: 1px solid #bfc7d1; background: #fff; color: #344054; }
		.pagination strong { background: #2f567b; color: #fff; border-color: #2f567b; }
		.reply-panel { margin-top: 14px; }
		.reply-title { padding: 10px 14px; border-top: 2px solid #53677f; border-bottom: 1px solid #dde2e8; background: #f3f5f8; font-weight: 700; color: #172033; }
		.reply-empty { padding: 22px 14px; color: #697586; text-align: center; }
		.reply-list { margin: 0; padding: 0; list-style: none; }
		.reply-item { padding: 13px 14px; border-bottom: 1px solid #e5e8ed; background: #fff; }
		.reply-item:hover { background: #fbfcfe; }
		.reply-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 9px; color: #697586; font-size: 12px; margin-bottom: 7px; }
		.reply-meta strong { color: #2f3b4a; font-size: 13px; }
		.reply-meta a { color: #59677a; }
		.reply-content { line-height: 1.65; white-space: pre-wrap; }
		.reply-content .attached-image img { width: auto; max-width: 180px; max-height: 120px; height: auto; object-fit: contain; }
		.reply-form { padding: 14px; background: #f8fafc; border-top: 1px solid #dde2e8; }
		.reply-fields { display: grid; grid-template-columns: 160px 160px 1fr; gap: 8px; margin-bottom: 8px; }
		.reply-form textarea { min-height: 92px; }
		.auth-links { display: flex; align-items: center; gap: 8px; color: #dce8f5; }
		.auth-links a { color: #fff; }
		.auth-name { color: #bfd0e1; font-size: 13px; }
		.auth-modal-backdrop { position: fixed; inset: 0; z-index: 1000; display: none; align-items: center; justify-content: center; padding: 18px; background: rgba(15, 23, 42, .58); }
		.auth-modal-backdrop.is-open { display: flex; }
		.auth-modal { width: min(420px, 100%); max-height: calc(100vh - 36px); overflow: auto; background: #fff; border: 1px solid #9eacbc; box-shadow: 0 18px 50px rgba(15, 23, 42, .28); }
		.auth-modal-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 16px; border-top: 2px solid #53677f; border-bottom: 1px solid #dde2e8; background: #f3f5f8; }
		.auth-modal-head h2 { margin: 0; font-size: 18px; color: #172033; }
		.auth-modal-close { width: 30px; height: 30px; border: 1px solid #bfc7d1; background: #fff; color: #344054; cursor: pointer; font-size: 20px; line-height: 1; }
		.auth-modal .form { padding: 16px; }
		.auth-modal-switch { margin-top: 12px; color: #626d7a; font-size: 13px; }
		.social-divider { display: flex; align-items: center; gap: 10px; color: #8a96a4; font-size: 12px; margin: 16px 0 12px; }
		.social-divider::before, .social-divider::after { content: ''; flex: 1; border-top: 1px solid #dde2e8; }
		.google-btn-wrap { display: flex; justify-content: center; min-height: 44px; }
		.dash-page { margin-top: 4px; }
		.dash-title-row { display: flex; justify-content: space-between; align-items: flex-end; gap: 14px; margin-bottom: 14px; }
		.dash-title-row h2 { margin: 0 0 6px; font-size: 21px; color: #172033; }
		.dash-title-row p, .muted { margin: 0; color: #626d7a; font-size: 12px; }
		.dash-grid { display: grid; gap: 12px; margin-bottom: 12px; }
		.dash-grid.two { grid-template-columns: 1fr 1fr; }
		.mypage-tabs { display: flex; margin: 18px 0 8px; }
		.mypage-tab { min-height: 37px; padding: 0 19px; border: 1px solid #bfc7d1; border-right: 0; background: #fff; color: #2f567b; font-weight: 800; cursor: pointer; }
		.mypage-tab:last-child { border-right: 1px solid #bfc7d1; }
		.mypage-tab.active { background: #2f4b74; border-color: #2f4b74; color: #fff; }
		.mypage-panel { display: none; }
		.mypage-panel.active { display: block; }
		.mypage-table-frame { background: #fff; border: 1px solid #bfc7d1; border-top: 3px solid #4a5f7e; }
		.kpi-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; margin-bottom: 14px; }
		.kpi-card { background: #fff; border: 1px solid #bfc7d1; border-top: 3px solid #2f567b; padding: 14px 16px 16px; }
		.kpi-label { color: #626d7a; font-size: 11px; font-weight: 700; margin-bottom: 8px; }
		.kpi-value { color: #1f344d; font-size: 26px; font-weight: 800; line-height: 1; }
		.chart-row { grid-template-columns: 1fr 260px; }
		.chart-box, .admin-section { background: #fff; border: 1px solid #bfc7d1; }
		.chart-box { padding: 13px 16px 12px; }
		.chart-title { color: #1f344d; font-size: 13px; font-weight: 700; margin-bottom: 10px; }
		.bar-chart { display: flex; align-items: end; gap: 8px; min-height: 142px; border-bottom: 1px solid #bfc7d1; padding: 8px 0 0; }
		.bar-item { flex: 1; display: grid; justify-items: center; align-items: end; gap: 4px; }
		.bar-value { width: 70%; min-height: 2px; background: #2f567b; }
		.bar-label { color: #626d7a; font-size: 10px; }
		.device-box { display: grid; justify-items: center; }
		.device-donut { width: 112px; height: 112px; border-radius: 50%; position: relative; margin: 2px 0 10px; }
		.device-donut:after { content: ""; position: absolute; inset: 28px; background: #fff; border-radius: 50%; }
		.device-donut span { position: absolute; inset: 0; z-index: 1; display: grid; place-items: center; color: #1f344d; font-weight: 800; }
		.device-legend { color: #344054; font-size: 12px; line-height: 2; }
		.device-legend i { display: inline-block; width: 10px; height: 10px; margin-right: 6px; border-radius: 2px; background: #e0332f; }
		.device-legend i.pc { background: #2f567b; }
		.admin-section-head { background: #f3f5f8; border-bottom: 1px solid #dde2e8; color: #172033; font-size: 13px; font-weight: 700; padding: 9px 14px; }
		.admin-table { width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 12px; }
		.admin-table th, .admin-table td { border-bottom: 1px solid #e5e8ed; height: 34px; padding: 0 10px; text-align: left; vertical-align: middle; }
		.admin-table th { background: #f8fafc; color: #4c5968; font-size: 11px; }
		.admin-table tr:last-child td { border-bottom: 0; }
		.admin-table .subject { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
		.empty-row { text-align: center; color: #697586; height: 54px; }
		.tag-notice { background: #fff3e0; border-color: #f5a623; color: #9a5c00; margin-right: 4px; }
		.tag-banned { background: #fef0f0; border-color: #f5c0b8; color: #b63d31; }
		.member-section { margin-bottom: 12px; overflow-x: auto; }
		.member-table td, .member-table th { text-align: left; }
		.red { color: #e0332f; }
		.action-btn { min-height: 24px; padding: 0 8px; border: 1px solid #bfc7d1; background: #fff; color: #2f567b; font-size: 11px; font-weight: 700; cursor: pointer; }
		.action-btn.danger { border-color: #e8bbb4; color: #b63d31; }
		.admin-form-row { display: flex; gap: 8px; padding: 10px 14px; border-bottom: 1px solid #e5e8ed; }
		.admin-form-row button, .notice-form button { width: auto; min-height: 32px; padding: 0 13px; border: 1px solid #203d63; background: #2f567b; color: #fff; font-weight: 800; }
		.word-list { display: flex; flex-wrap: wrap; gap: 8px; min-height: 42px; padding: 10px 14px; }
		.word-chip { display: inline-flex; align-items: center; gap: 6px; padding: 4px 8px; border: 1px solid #bfc7d1; background: #f3f6fa; font-size: 12px; }
		.word-chip button { width: auto; border: 0; background: transparent; color: #b63d31; font-weight: 800; cursor: pointer; }
		.notice-form { display: grid; gap: 8px; padding: 12px 14px; }
		.notice-form button { justify-self: end; }
		.file-picker { display: grid; gap: 6px; padding: 8px 10px; border: 1px dashed #bfc7d1; color: #344054; font-size: 12px; font-weight: 700; }
		.tag-active { background: #edf7f1; border-color: #b4ddc6; color: #2e7d4f; }
		.modal-backdrop { position: fixed; inset: 0; z-index: 1100; display: none; align-items: center; justify-content: center; padding: 18px; background: rgba(15, 23, 42, .58); }
		.modal-backdrop.is-open { display: flex; }
		.plain-modal { width: min(460px, 100%); background: #fff; border: 1px solid #9eacbc; box-shadow: 0 18px 50px rgba(15, 23, 42, .28); }
		.plain-modal-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 13px 16px; border-top: 2px solid #53677f; border-bottom: 1px solid #dde2e8; background: #f3f5f8; }
		.plain-modal-head h2 { margin: 0; font-size: 18px; color: #172033; }
		.plain-modal-head button { width: 30px; height: 30px; border: 1px solid #bfc7d1; background: #fff; color: #344054; cursor: pointer; font-size: 20px; line-height: 1; }
		.plain-modal-body { display: grid; gap: 10px; padding: 16px; }
		.plain-modal-body textarea { min-height: 110px; }
		.plain-modal-actions { display: flex; justify-content: flex-end; gap: 7px; padding: 0 16px 16px; }
		.plain-modal-actions form { display: inline-flex; }
		.report-box { min-height: 64px; padding: 10px 12px; border: 1px solid #dde2e8; background: #f8fafc; color: #344054; line-height: 1.6; white-space: pre-wrap; }
		.search-bar { display: flex; align-items: center; gap: 6px; padding: 10px 12px; border-bottom: 1px solid #e5e8ed; background: #f8fafc; flex-wrap: wrap; }
		.search-bar select { width: auto; flex: 0 0 auto; border: 1px solid #bcc6d2; padding: 6px 8px; font: inherit; background: #fff; height: 34px; }
		.search-bar input[type="text"] { flex: 1 1 160px; min-width: 120px; width: auto; border: 1px solid #bcc6d2; padding: 6px 8px; font: inherit; background: #fff; height: 34px; }
		.search-bar #search-text-wrap,
		.search-bar #search-category-wrap { display: contents; }
		.search-submit { min-height: 34px; padding: 0 16px; border: 1px solid #26435f; background: #2f567b; color: #fff; font-weight: 700; cursor: pointer; font-size: 13px; white-space: nowrap; }
		.search-submit:hover { background: #244966; }
		.search-reset { min-height: 34px; padding: 0 12px; font-size: 13px; }
		.search-result-info { padding: 7px 14px; background: #f0f4fa; border-bottom: 1px solid #dde4ee; color: #344054; font-size: 13px; }
		.like-btn { display: inline-flex; align-items: center; gap: 3px; border: 1px solid #d3d8df; background: #fff; color: #8a96a4; font-size: 12px; padding: 2px 7px; cursor: pointer; line-height: 1.5; vertical-align: middle; }
		.like-btn:hover:not(:disabled) { border-color: #e0332f; color: #e0332f; }
		.like-btn.liked { border-color: #e0332f; background: #fef0f0; color: #e0332f; }
		.like-btn:disabled { opacity: 0.6; cursor: default; }
		.best-reply-box { padding: 14px 16px; background: #fffbea; border-left: 3px solid #f0c040; border-bottom: 1px solid #e9c56b; }
		.best-reply-hd { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 9px; }
		.best-badge-large { color: #92610a; font-size: 12px; font-weight: 800; letter-spacing: 0.5px; }
		.best-reply-meta { display: flex; align-items: center; gap: 8px; color: #697586; font-size: 12px; }
		.best-reply-meta strong { color: #2f3b4a; font-size: 13px; }
		.best-reply-body { line-height: 1.65; white-space: pre-wrap; color: #252a31; }
		.best-reply-ft { margin-top: 8px; }
		.best-reply-goto { font-size: 12px; color: #59677a; }
		.best-badge { display: inline-flex; align-items: center; padding: 1px 5px; background: #f0a500; color: #fff; font-size: 10px; font-weight: 800; letter-spacing: 0.3px; }
		.reply-item.is-best { background: #fffdf2; border-left: 3px solid #f0c040; padding-left: 11px; }
		.reply-item.is-deleted-reply { background: #f8f9fa; }
		.reply-deleted-msg { color: #a0aab4; font-size: 13px; font-style: italic; padding: 2px 0; }
		@media (max-width: 760px) {
			.header-inner, .wrap { padding-left: 12px; padding-right: 12px; }
			.brand-row, .board-head { align-items: flex-start; flex-direction: column; }
			.table .date, .table .views, .table .kind { display: none; }
			.table .num { width: 48px; }
			.table .author { width: 82px; }
			.nav-tabs a { min-width: 72px; }
			.reply-fields { grid-template-columns: 1fr; }
			.dash-title-row { align-items: flex-start; flex-direction: column; }
			.dash-grid.two, .chart-row, .kpi-grid { grid-template-columns: 1fr; }
			.admin-section { overflow-x: auto; }
			.admin-table { min-width: 620px; }
		}
	</style>
</head>
<body>
	<header class="site-header">
		<div class="header-inner">
			<div class="brand-row">
				<div>
					<h1 class="brand"><a href="<?php echo site_url('board'); ?>">BOARD</a></h1>
				</div>
				<div class="auth-links">
					<?php if ($this->session->userdata('user_id')): ?>
						<span class="auth-name"><?php echo html_escape($this->session->userdata('display_name')); ?>님</span>
						<a href="<?php echo site_url('mypage'); ?>">마이페이지</a>
						<?php if ($this->session->userdata('username') === 'admin'): ?>
							<a href="<?php echo site_url('admin'); ?>">관리자</a>
						<?php endif; ?>
						<a href="<?php echo site_url('logout'); ?>">로그아웃</a>
					<?php else: ?>
						<a href="<?php echo site_url('login'); ?>" data-auth-modal="login">로그인</a>
						<a href="<?php echo site_url('register'); ?>" data-auth-modal="register">회원가입</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</header>
	<?php if ( ! $this->session->userdata('user_id')): ?>
		<?php
		$auth_modal = $this->session->flashdata('auth_modal');
		$auth_error = $this->session->flashdata('auth_error');
		$auth_redirect_to = current_url();
		?>
		<div class="auth-modal-backdrop" id="login-modal" aria-hidden="true">
			<div class="auth-modal" role="dialog" aria-modal="true" aria-labelledby="login-modal-title">
				<div class="auth-modal-head">
					<h2 id="login-modal-title">로그인</h2>
					<button class="auth-modal-close" type="button" aria-label="닫기" data-auth-close>&times;</button>
				</div>
				<div class="form">
					<?php if ($auth_modal === 'login' && $auth_error): ?>
						<?php echo $auth_error; ?>
					<?php endif; ?>
					<?php echo form_open(site_url('login')); ?>
						<input type="hidden" name="auth_modal" value="login">
						<input type="hidden" name="redirect_to" value="<?php echo html_escape($auth_redirect_to); ?>">
						<div class="field">
							<label for="modal-login-username">아이디</label>
							<input id="modal-login-username" name="username" required>
						</div>
						<div class="field">
							<label for="modal-login-password">비밀번호</label>
							<input id="modal-login-password" name="password" type="password" required>
						</div>
						<div class="actions">
							<button class="btn" type="submit">로그인</button>
						</div>
						<div class="auth-modal-switch">
							아직 계정이 없나요?
							<a href="<?php echo site_url('register'); ?>" data-auth-modal="register">회원가입</a>
						</div>
					<?php echo form_close(); ?>
					<div class="social-divider">또는</div>
					<div id="google-btn-login" class="google-btn-wrap"></div>
				</div>
			</div>
		</div>
		<div class="auth-modal-backdrop" id="register-modal" aria-hidden="true">
			<div class="auth-modal" role="dialog" aria-modal="true" aria-labelledby="register-modal-title">
				<div class="auth-modal-head">
					<h2 id="register-modal-title">회원가입</h2>
					<button class="auth-modal-close" type="button" aria-label="닫기" data-auth-close>&times;</button>
				</div>
				<div class="form">
					<?php if ($auth_modal === 'register' && $auth_error): ?>
						<?php echo $auth_error; ?>
					<?php endif; ?>
					<?php echo form_open(site_url('register')); ?>
						<input type="hidden" name="auth_modal" value="register">
						<input type="hidden" name="redirect_to" value="<?php echo html_escape($auth_redirect_to); ?>">
						<div class="field">
							<label for="modal-register-username">아이디</label>
							<input id="modal-register-username" name="username" maxlength="30" required>
						</div>
						<div class="field">
							<label for="modal-register-display-name">닉네임</label>
							<input id="modal-register-display-name" name="display_name" maxlength="50" required>
						</div>
						<div class="field">
							<label for="modal-register-password">비밀번호</label>
							<input id="modal-register-password" name="password" type="password" minlength="4" required>
						</div>
						<div class="field">
							<label for="modal-register-password-confirm">비밀번호 확인</label>
							<input id="modal-register-password-confirm" name="password_confirm" type="password" minlength="4" required>
						</div>
						<div class="actions">
							<button class="btn" type="submit">가입</button>
						</div>
						<div class="auth-modal-switch">
							이미 계정이 있나요?
							<a href="<?php echo site_url('login'); ?>" data-auth-modal="login">로그인</a>
						</div>
					<?php echo form_close(); ?>
					<div class="social-divider">또는</div>
					<div id="google-btn-register" class="google-btn-wrap"></div>
				</div>
			</div>
		</div>
		<script src="https://accounts.google.com/gsi/client" async></script>
		<script>
			(function () {
				var G_CLIENT_ID = '438630186064-m189lup864er9nbpr8e9tbtkfo6i9skj.apps.googleusercontent.com';
				var G_LOGIN_URL = '<?php echo site_url('auth/google_login'); ?>';
				var G_CSRF_NAME = '<?php echo $this->security->get_csrf_token_name(); ?>';
				var G_CSRF_HASH = '<?php echo $this->security->get_csrf_hash(); ?>';
				var G_READY     = false;

				function gRender() {
					if (G_READY || !window.google || !google.accounts || !google.accounts.id) return;
					G_READY = true;
					google.accounts.id.initialize({
						client_id:              G_CLIENT_ID,
						callback:               gCallback,
						auto_select:            false,
						cancel_on_tap_outside:  true,
					});
					['google-btn-login', 'google-btn-register'].forEach(function (id) {
						var el = document.getElementById(id);
						if (el) google.accounts.id.renderButton(el, {
							theme: 'outline', size: 'large', locale: 'ko', width: 360,
						});
					});
				}

				function gCallback(resp) {
					var body = 'credential=' + encodeURIComponent(resp.credential)
					         + '&redirect_to=' + encodeURIComponent(window.location.href)
					         + '&' + G_CSRF_NAME + '=' + encodeURIComponent(G_CSRF_HASH);
					var xhr = new XMLHttpRequest();
					xhr.open('POST', G_LOGIN_URL, true);
					xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
					xhr.onload = function () {
						try {
							var res = JSON.parse(xhr.responseText);
							if (res.success) { window.location.href = res.redirect; return; }
							alert(res.error || '로그인에 실패했습니다.');
						} catch (e) { alert('오류가 발생했습니다.'); }
					};
					xhr.onerror = function () { alert('네트워크 오류가 발생했습니다.'); };
					xhr.send(body);
				}

				/* GSI 스크립트가 async 로드되므로 load 이후 또는 이미 로드된 경우 처리 */
				window.addEventListener('load', gRender);
				if (document.readyState === 'complete') gRender();
			}());
		</script>
		<script>
			(function () {
				var openModal = function (name) {
					var modal = document.getElementById(name + '-modal');
					if (!modal) return;
					document.querySelectorAll('.auth-modal-backdrop').forEach(function (item) {
						item.classList.remove('is-open');
						item.setAttribute('aria-hidden', 'true');
					});
					modal.classList.add('is-open');
					modal.setAttribute('aria-hidden', 'false');
					var firstInput = modal.querySelector('input');
					if (firstInput) firstInput.focus();
				};
				var closeModals = function () {
					document.querySelectorAll('.auth-modal-backdrop').forEach(function (modal) {
						modal.classList.remove('is-open');
						modal.setAttribute('aria-hidden', 'true');
					});
				};

				document.addEventListener('click', function (event) {
					var trigger = event.target.closest('[data-auth-modal]');
					if (trigger) {
						event.preventDefault();
						openModal(trigger.getAttribute('data-auth-modal'));
						return;
					}
					if (event.target.matches('[data-auth-close]') || event.target.classList.contains('auth-modal-backdrop')) {
						closeModals();
					}
				});
				document.addEventListener('keydown', function (event) {
					if (event.key === 'Escape') {
						closeModals();
					}
				});
				<?php if ($auth_modal === 'login' || $auth_modal === 'register'): ?>
					openModal('<?php echo $auth_modal; ?>');
				<?php endif; ?>
			}());
		</script>
	<?php endif; ?>
	<main class="wrap">
		<?php if (empty($hide_board_head)): ?>
		<div class="board-head">
			<div>
				<h2 class="board-title">자유 게시판</h2>
				<div class="board-desc">목록에는 일반 게시글만 표시하고, 댓글은 상세 화면 안에서 확인합니다.</div>
			</div>
			<?php if ($this->session->userdata('user_id')): ?>
				<a class="btn" href="<?php echo site_url('board/write'); ?>">새 글 등록</a>
			<?php else: ?>
				<a class="btn" href="<?php echo site_url('login'); ?>" data-auth-modal="login">로그인 후 글쓰기</a>
			<?php endif; ?>
		</div>
		<?php endif; ?>
