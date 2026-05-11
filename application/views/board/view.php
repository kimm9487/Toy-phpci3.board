<?php
$current_user_id = (int) $this->session->userdata('user_id');

// 좋아요가 가장 많은 댓글 (삭제되지 않은 것, 1개 이상일 때만)
$best_reply = NULL;
$max_likes  = 0;
foreach ($replies as $r)
{
	if ((int) $r->is_deleted === 0 && (int) $r->like_count > $max_likes)
	{
		$max_likes  = (int) $r->like_count;
		$best_reply = $r;
	}
}
if ($max_likes < 1) $best_reply = NULL;
?>
<section class="panel">
	<div class="view-head">
		<h2 class="view-title"><?php echo html_escape($post->title); ?></h2>
		<div class="meta">
			<span>작성자 <?php echo html_escape($post->author); ?></span>
			<span>작성일 <?php echo html_escape($post->created_at); ?></span>
			<span>조회 <?php echo (int) $post->view_count; ?></span>
		</div>
	</div>
	<div class="content"><?php echo nl2br(html_escape($post->content)); ?><?php if ($post->image_mime): ?><div class="attached-image">
			<img src="<?php echo site_url('board/image/'.$post->id); ?>" alt="<?php echo html_escape($post->image_name); ?>">
		</div><?php endif; ?></div>
</section>

<div class="actions">
	<a class="btn secondary" href="<?php echo site_url('board'); ?>">목록</a>
	<?php if ($current_user_id && (int) $post->user_id === $current_user_id): ?>
	<a class="btn secondary" href="<?php echo site_url('board/edit/'.$post->id); ?>">수정</a>
	<a class="btn danger" href="<?php echo site_url('board/delete/'.$post->id); ?>">삭제</a>
	<?php endif; ?>
	<?php if ($current_user_id && (int) $post->user_id !== $current_user_id): ?>
	<button class="btn secondary" type="button" data-report-url="<?php echo site_url('board/report/'.$post->id); ?>" data-report-title="<?php echo html_escape($post->title); ?>">신고</button>
	<?php endif; ?>
</div>

<section class="panel reply-panel">
	<div class="reply-title">댓글 <?php echo count($replies); ?></div>

	<?php if ($best_reply): ?>
	<div class="best-reply-box">
		<div class="best-reply-hd">
			<span class="best-badge-large">&#9733; BEST 댓글</span>
			<span class="best-reply-meta">
				<strong><?php echo html_escape($best_reply->author); ?></strong>
				<span><?php echo html_escape(date('Y.m.d H:i', strtotime($best_reply->created_at))); ?></span>
				<button class="like-btn<?php echo isset($user_likes[(int) $best_reply->id]) ? ' liked' : ''; ?>" data-id="<?php echo (int) $best_reply->id; ?>">&#9829; <span class="like-count"><?php echo (int) $best_reply->like_count; ?></span></button>
			</span>
		</div>
		<div class="best-reply-body"><?php echo nl2br(html_escape($best_reply->content)); ?><?php if ($best_reply->image_mime): ?><div class="attached-image"><img src="<?php echo site_url('board/image/'.$best_reply->id); ?>" alt="<?php echo html_escape($best_reply->image_name); ?>" style="max-width:180px;max-height:120px;"></div><?php endif; ?></div>
		<div class="best-reply-ft"><a href="#reply-<?php echo (int) $best_reply->id; ?>" class="best-reply-goto">댓글로 이동 &#8595;</a></div>
	</div>
	<?php endif; ?>

	<?php if (empty($replies)): ?>
		<div class="reply-empty">아직 댓글이 없습니다.</div>
	<?php else: ?>
		<ul class="reply-list">
		<?php foreach ($replies as $reply):
			$is_best    = $best_reply && (int) $reply->id === (int) $best_reply->id;
			$is_deleted = (int) $reply->is_deleted === 1;
		?>
			<li id="reply-<?php echo (int) $reply->id; ?>" class="reply-item<?php echo $is_best ? ' is-best' : ''; ?><?php echo $is_deleted ? ' is-deleted-reply' : ''; ?>" style="margin-left: <?php echo max(0, ((int) $reply->depth - 1) * 18); ?>px;">
				<?php if ($is_deleted): ?>
				<div class="reply-deleted-msg">삭제된 댓글입니다.</div>
				<?php else: ?>
				<div class="reply-meta">
					<?php if ($is_best): ?><span class="best-badge">BEST</span><?php endif; ?>
					<strong><?php echo html_escape($reply->author); ?></strong>
					<span><?php echo html_escape(date('Y.m.d H:i', strtotime($reply->created_at))); ?></span>
					<button class="like-btn<?php echo isset($user_likes[(int) $reply->id]) ? ' liked' : ''; ?>" data-id="<?php echo (int) $reply->id; ?>">&#9829; <span class="like-count"><?php echo (int) $reply->like_count; ?></span></button>
					<a href="<?php echo site_url('board/view/'.$post->id.'?reply_to='.$reply->id.'#reply-form'); ?>">답글</a>
					<?php if ($current_user_id && (int) $reply->user_id === $current_user_id): ?>
					<a href="<?php echo site_url('board/edit/'.$reply->id); ?>">수정</a>
					<a href="<?php echo site_url('board/delete/'.$reply->id); ?>">삭제</a>
					<?php endif; ?>
					<?php if ($current_user_id && (int) $reply->user_id !== $current_user_id): ?>
					<button class="link-button-muted" type="button" data-report-url="<?php echo site_url('board/report/'.$reply->id); ?>" data-report-title="<?php echo html_escape($reply->author); ?>님의 댓글">신고</button>
					<?php endif; ?>
				</div>
				<div class="reply-content"><?php echo nl2br(html_escape($reply->content)); ?><?php if ($reply->image_mime): ?><div class="attached-image">
						<img src="<?php echo site_url('board/image/'.$reply->id); ?>" alt="<?php echo html_escape($reply->image_name); ?>">
					</div><?php endif; ?></div>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<div id="reply-form" class="reply-form">
		<?php if ( ! $this->session->userdata('user_id')): ?>
			<div class="alert">댓글을 작성하려면 <a href="<?php echo site_url('login'); ?>" data-auth-modal="login">로그인</a>이 필요합니다.</div>
		<?php else: ?>
		<?php if ((int) $reply_parent->id !== (int) $post->id): ?>
			<div class="alert">
				<strong><?php echo html_escape($reply_parent->author); ?></strong>님의 댓글에 답장합니다.
				<a href="<?php echo site_url('board/view/'.$post->id.'#reply-form'); ?>">취소</a>
			</div>
		<?php endif; ?>
		<?php if ($reply_error): ?>
			<div class="alert"><?php echo $reply_error; ?></div>
		<?php endif; ?>
		<?php echo form_open_multipart(site_url('board/reply/'.$reply_parent->id)); ?>
			<div class="reply-fields">
				<input value="<?php echo html_escape($this->session->userdata('display_name')); ?>" disabled>
			</div>
			<input type="hidden" name="title" value="Re: <?php echo html_escape($reply_parent->title); ?>">
			<textarea name="content" placeholder="댓글을 입력하세요."><?php echo html_escape(set_value('content')); ?></textarea>
			<div class="field">
				<label for="reply-image">이미지</label>
				<input id="reply-image" name="image" type="file" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif">
			</div>
			<div class="actions">
				<button class="btn" type="submit">댓글 등록</button>
			</div>
		<?php echo form_close(); ?>
		<?php endif; ?>
	</div>
</section>

<div class="modal-backdrop" id="report-modal" aria-hidden="true">
	<div class="plain-modal" role="dialog" aria-modal="true" aria-labelledby="report-modal-title">
		<div class="plain-modal-head">
			<h2 id="report-modal-title">신고하기</h2>
			<button type="button" data-modal-close>&times;</button>
		</div>
		<?php echo form_open('', array('id' => 'report-form')); ?>
			<div class="plain-modal-body">
				<div class="muted" id="report-target"></div>
				<label class="field">
					<span>신고 사유</span>
					<textarea name="reason" rows="5" maxlength="500" placeholder="신고 사유를 입력하세요." required></textarea>
				</label>
			</div>
			<div class="plain-modal-actions">
				<button class="btn secondary" type="button" data-modal-close>취소</button>
				<button class="btn danger" type="submit">신고 접수</button>
			</div>
		<?php echo form_close(); ?>
	</div>
</div>

<script>
(function () {
	/* ── 좋아요 ── */
	var likeBase   = '<?php echo site_url('board/like'); ?>/';
	var loggedIn   = <?php echo $current_user_id ? 'true' : 'false'; ?>;
	var csrfName   = '<?php echo $this->security->get_csrf_token_name(); ?>';
	var csrfHash   = '<?php echo $this->security->get_csrf_hash(); ?>';

	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.like-btn[data-id]');
		if (btn) {
			if (!loggedIn) {
				var loginLink = document.querySelector('[data-auth-modal="login"]');
				if (loginLink) { loginLink.click(); } else { alert('로그인이 필요합니다.'); }
				return;
			}
			btn.disabled = true;
			var pid = btn.getAttribute('data-id');
			var xhr = new XMLHttpRequest();
			xhr.open('POST', likeBase + pid, true);
			xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
			xhr.onload = function () {
				btn.disabled = false;
				if (xhr.status !== 200) return;
				var res; try { res = JSON.parse(xhr.responseText); } catch(ex) { return; }
				if (res.error) return;
				if (res.csrf_hash) csrfHash = res.csrf_hash;
				document.querySelectorAll('.like-btn[data-id="' + pid + '"]').forEach(function (b) {
					if (res.liked) b.classList.add('liked'); else b.classList.remove('liked');
					var el = b.querySelector('.like-count');
					if (el) el.textContent = res.count;
				});
			};
			xhr.onerror = function () { btn.disabled = false; };
			xhr.send(csrfName + '=' + encodeURIComponent(csrfHash));
			return;
		}

		/* ── 신고 모달 ── */
		var modal  = document.getElementById('report-modal');
		var form   = document.getElementById('report-form');
		var target = document.getElementById('report-target');

		var trigger = e.target.closest('[data-report-url]');
		if (trigger) {
			form.setAttribute('action', trigger.getAttribute('data-report-url'));
			target.textContent = trigger.getAttribute('data-report-title') || '';
			modal.classList.add('is-open');
			modal.setAttribute('aria-hidden', 'false');
			form.querySelector('textarea').focus();
			return;
		}
		if (e.target.matches('[data-modal-close]') || e.target === modal) {
			modal.classList.remove('is-open');
			modal.setAttribute('aria-hidden', 'true');
		}
	});
}());
</script>
