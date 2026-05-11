<?php
$is_edit = $mode === 'edit';
$heading = $is_edit ? '글 수정' : '글쓰기';
$title = set_value('title', $post ? $post->title : '');
$content = set_value('content', $post ? $post->content : '');
?>
<section class="panel">
	<div class="form">
		<h2><?php echo $heading; ?></h2>
		<?php if ($error): ?>
			<div class="alert"><?php echo html_escape($error); ?></div>
		<?php endif; ?>
		<?php echo validation_errors('<div class="alert">', '</div>'); ?>
		<?php echo form_open_multipart($action); ?>
			<div class="field">
				<label>작성자</label>
				<input value="<?php echo html_escape($this->session->userdata('display_name')); ?>" disabled>
			</div>
			<div class="field">
				<label for="title">제목</label>
				<input id="title" name="title" maxlength="200" value="<?php echo html_escape($title); ?>" required>
			</div>
			<div class="field">
				<label for="content">내용</label>
				<textarea id="content" name="content"><?php echo html_escape($content); ?></textarea>
			</div>
			<div class="field">
				<label for="image">이미지</label>
				<input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif">
				<?php if ($is_edit && $post && $post->image_mime): ?>
					<div class="attached-image">
						<img src="<?php echo site_url('board/image/'.$post->id); ?>" alt="<?php echo html_escape($post->image_name); ?>">
					</div>
					<label class="check-field">
						<input type="checkbox" name="remove_image" value="1">
						기존 이미지 삭제
					</label>
				<?php endif; ?>
			</div>
			<div class="actions">
				<button class="btn" type="submit">저장</button>
				<a class="btn secondary" href="<?php echo site_url('board'); ?>">취소</a>
			</div>
		<?php echo form_close(); ?>
	</div>
</section>
