<section class="panel">
	<div class="form">
		<h2>회원가입</h2>
		<?php echo validation_errors('<div class="alert">', '</div>'); ?>
		<?php echo form_open(site_url('register')); ?>
			<div class="field">
				<label for="username">아이디</label>
				<input id="username" name="username" maxlength="30" value="<?php echo html_escape(set_value('username')); ?>" required>
			</div>
			<div class="field">
				<label for="display_name">닉네임</label>
				<input id="display_name" name="display_name" maxlength="50" value="<?php echo html_escape(set_value('display_name')); ?>" required>
			</div>
			<div class="field">
				<label for="password">비밀번호</label>
				<input id="password" name="password" type="password" minlength="4" required>
			</div>
			<div class="field">
				<label for="password_confirm">비밀번호 확인</label>
				<input id="password_confirm" name="password_confirm" type="password" minlength="4" required>
			</div>
			<div class="actions">
				<button class="btn" type="submit">가입</button>
				<a class="btn secondary" href="<?php echo site_url('login'); ?>">로그인</a>
			</div>
		<?php echo form_close(); ?>
	</div>
</section>
