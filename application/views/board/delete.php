<section class="panel">
	<div class="form">
		<h2>글 삭제</h2>
		<p>삭제할 글: <strong><?php echo html_escape($post->title); ?></strong></p>
		<?php echo form_open(site_url('board/delete/'.$post->id)); ?>
			<div class="actions">
				<button class="btn danger" type="submit">삭제</button>
				<a class="btn secondary" href="<?php echo site_url('board/view/'.$post->id); ?>">취소</a>
			</div>
		<?php echo form_close(); ?>
	</div>
</section>
