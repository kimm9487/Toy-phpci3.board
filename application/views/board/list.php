<?php
$search_type    = isset($search_type) ? $search_type : '';
$search_keyword = isset($search_keyword) ? $search_keyword : '';
?>
<form class="search-bar" action="<?php echo site_url('board/search'); ?>" method="get">
	<select name="type" id="search-type">
		<option value="title"    <?php echo $search_type === 'title'    ? 'selected' : ''; ?>>제목</option>
		<option value="author"   <?php echo $search_type === 'author'   ? 'selected' : ''; ?>>작성자</option>
		<option value="category" <?php echo $search_type === 'category' ? 'selected' : ''; ?>>분류</option>
	</select>
	<span id="search-text-wrap" <?php echo $search_type === 'category' ? 'style="display:none"' : ''; ?>>
		<input type="text" name="keyword" id="search-keyword" value="<?php echo $search_type !== 'category' ? html_escape($search_keyword) : ''; ?>" placeholder="검색어를 입력하세요" maxlength="100" <?php echo $search_type === 'category' ? 'disabled' : ''; ?>>
	</span>
	<span id="search-category-wrap" <?php echo $search_type !== 'category' ? 'style="display:none"' : ''; ?>>
		<select name="keyword" id="search-category-val" <?php echo $search_type !== 'category' ? 'disabled' : ''; ?>>
			<option value="normal" <?php echo ($search_type === 'category' && $search_keyword !== 'notice') ? 'selected' : ''; ?>>일반</option>
			<option value="notice" <?php echo ($search_type === 'category' && $search_keyword === 'notice') ? 'selected' : ''; ?>>공지</option>
		</select>
	</span>
	<button type="submit" class="search-submit">검색</button>
	<?php if ($search_type): ?>
		<a class="btn secondary search-reset" href="<?php echo site_url('board'); ?>">초기화</a>
	<?php endif; ?>
</form>

<?php if ($search_type && ($search_keyword !== '' || $search_type === 'category')): ?>
	<div class="search-result-info">
		<?php
		$label = array('title' => '제목', 'author' => '작성자', 'category' => '분류');
		$val   = $search_type === 'category' ? ($search_keyword === 'notice' ? '공지' : '일반') : html_escape($search_keyword);
		?>
		<strong><?php echo $label[$search_type]; ?></strong> &ldquo;<?php echo $val; ?>&rdquo; 검색 결과 &mdash; <?php echo count($posts) > 0 ? count($posts).'건 이상' : '결과 없음'; ?>
	</div>
<?php endif; ?>

<section class="panel">
	<table class="table">
		<thead>
			<tr>
				<th class="num">번호</th>
				<th class="kind">분류</th>
				<th>제목</th>
				<th class="author">작성자</th>
				<th class="date">작성일</th>
				<th class="views">조회</th>
			</tr>
		</thead>
		<tbody>
		<?php if (empty($posts)): ?>
			<tr>
				<td colspan="6" style="text-align:center; padding:42px;">
					<?php echo $search_type ? '검색 결과가 없습니다.' : '등록된 글이 없습니다.'; ?>
				</td>
			</tr>
		<?php else: ?>
			<?php foreach ($posts as $post): ?>
				<tr>
					<td class="num"><?php echo (int) $post->id; ?></td>
					<td class="kind"><span class="tag <?php echo (int) $post->is_notice === 1 ? 'tag-notice' : ''; ?>"><?php echo (int) $post->is_notice === 1 ? '공지' : '일반'; ?></span></td>
					<td>
						<a class="title-link" href="<?php echo site_url('board/view/'.$post->id); ?>">
							<?php echo html_escape($post->title); ?>
						</a>
						<?php if ((int) $post->reply_count > 0): ?>
							<span class="reply-count">[<?php echo (int) $post->reply_count; ?>]</span>
						<?php endif; ?>
					</td>
					<td class="author"><?php echo html_escape($post->author); ?></td>
					<td class="date"><?php echo html_escape(date('m.d H:i', strtotime($post->created_at))); ?></td>
					<td class="views"><?php echo (int) $post->view_count; ?></td>
				</tr>
			<?php endforeach; ?>
		<?php endif; ?>
		</tbody>
	</table>
</section>

<?php if ( ! empty($pagination)): ?>
	<?php echo $pagination; ?>
<?php endif; ?>

<script>
(function () {
	var typeSelect   = document.getElementById('search-type');
	var textWrap     = document.getElementById('search-text-wrap');
	var catWrap      = document.getElementById('search-category-wrap');
	var keywordInput = document.getElementById('search-keyword');

	typeSelect.addEventListener('change', function () {
		var isCategory = this.value === 'category';
		textWrap.style.display = isCategory ? 'none' : '';
		catWrap.style.display  = isCategory ? '' : 'none';
		keywordInput.disabled                                      = isCategory;
		document.getElementById('search-category-val').disabled   = ! isCategory;
		if ( ! isCategory) { keywordInput.focus(); }
	});
}());
</script>
