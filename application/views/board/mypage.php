<section class="dash-page">
	<div class="dash-title-row">
		<div>
			<h2>마이페이지</h2>
			<p>내가 작성한 글과 댓글을 확인합니다.</p>
		</div>
		<a class="btn" href="<?php echo site_url('board'); ?>">게시판으로</a>
	</div>

	<div class="mypage-tabs" role="tablist">
		<button class="mypage-tab active" type="button" data-mypage-tab="posts">내 게시글 (<?php echo count($my_posts); ?>)</button>
		<button class="mypage-tab" type="button" data-mypage-tab="commented">댓글 단 게시글 (<?php echo count($commented_posts); ?>)</button>
	</div>

	<div class="mypage-table-frame mypage-panel active" data-mypage-panel="posts">
		<table class="admin-table">
			<thead>
				<tr>
					<th style="width:68px; text-align:center;">번호</th>
					<th style="width:96px; text-align:center;">분류</th>
					<th style="text-align:center;">제목</th>
					<th style="width:150px; text-align:center;">작성일</th>
					<th style="width:84px; text-align:center;">조회</th>
					<th style="width:84px; text-align:center;">댓글</th>
				</tr>
			</thead>
			<tbody>
			<?php if (empty($my_posts)): ?>
				<tr><td colspan="6" class="empty-row">작성한 게시글이 없습니다.</td></tr>
			<?php else: ?>
				<?php foreach ($my_posts as $row): ?>
					<tr>
						<td style="text-align:center;"><?php echo (int) $row->id; ?></td>
						<td style="text-align:center;"><span class="tag <?php echo (int) $row->is_notice === 1 ? 'tag-notice' : ''; ?>"><?php echo (int) $row->is_notice === 1 ? '공지' : '일반'; ?></span></td>
						<td class="subject" style="text-align:center;"><a href="<?php echo site_url('board/view/'.$row->id); ?>"><?php echo html_escape($row->title); ?></a></td>
						<td style="text-align:center;"><?php echo html_escape(date('Y-m-d', strtotime($row->created_at))); ?></td>
						<td style="text-align:center;"><?php echo (int) $row->view_count; ?></td>
						<td style="text-align:center;"><?php echo (int) $row->reply_count; ?></td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
			</tbody>
		</table>
	</div>

	<div class="mypage-table-frame mypage-panel" data-mypage-panel="commented">
		<table class="admin-table">
			<thead>
				<tr>
					<th style="width:68px; text-align:center;">번호</th>
					<th style="width:96px; text-align:center;">분류</th>
					<th style="text-align:center;">제목</th>
					<th style="width:120px; text-align:center;">작성자</th>
					<th style="width:150px; text-align:center;">작성일</th>
					<th style="width:84px; text-align:center;">내 댓글</th>
				</tr>
			</thead>
			<tbody>
			<?php if (empty($commented_posts)): ?>
				<tr><td colspan="6" class="empty-row">댓글을 남긴 게시글이 없습니다.</td></tr>
			<?php else: ?>
				<?php foreach ($commented_posts as $row): ?>
					<tr>
						<td style="text-align:center;"><?php echo (int) $row->id; ?></td>
						<td style="text-align:center;"><span class="tag">일반</span></td>
						<td class="subject" style="text-align:center;"><a href="<?php echo site_url('board/view/'.$row->id); ?>"><?php echo html_escape($row->title); ?></a></td>
						<td style="text-align:center;"><?php echo html_escape($row->author); ?></td>
						<td style="text-align:center;"><?php echo html_escape(date('Y-m-d', strtotime($row->created_at))); ?></td>
						<td style="text-align:center;"><strong class="red"><?php echo (int) $row->my_comment_count; ?></strong></td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
			</tbody>
		</table>
	</div>
</section>

<script>
	(function () {
		document.querySelectorAll('[data-mypage-tab]').forEach(function (button) {
			button.addEventListener('click', function () {
				var name = button.getAttribute('data-mypage-tab');
				document.querySelectorAll('[data-mypage-tab]').forEach(function (item) {
					item.classList.toggle('active', item === button);
				});
				document.querySelectorAll('[data-mypage-panel]').forEach(function (panel) {
					panel.classList.toggle('active', panel.getAttribute('data-mypage-panel') === name);
				});
			});
		});
	}());
</script>
