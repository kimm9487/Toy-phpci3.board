<section class="panel">
	<div class="form">
		<h2>로그인</h2>
		<?php if ($error): ?>
			<div class="alert"><?php echo html_escape($error); ?></div>
		<?php endif; ?>
		<?php echo validation_errors('<div class="alert">', '</div>'); ?>
		<?php echo form_open(site_url('login')); ?>
			<div class="field">
				<label for="username">아이디</label>
				<input id="username" name="username" value="<?php echo html_escape(set_value('username')); ?>" required>
			</div>
			<div class="field">
				<label for="password">비밀번호</label>
				<input id="password" name="password" type="password" required>
			</div>
			<div class="actions">
				<button class="btn" type="submit">로그인</button>
				<a class="btn secondary" href="<?php echo site_url('register'); ?>">회원가입</a>
			</div>
		<?php echo form_close(); ?>
	</div>
</section>
