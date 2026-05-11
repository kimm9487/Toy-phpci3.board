<section class="panel">
	<table class="table">
		<thead>
			<tr>
				<th class="num">상태</th>
				<th>회원</th>
				<th class="author">아이디</th>
				<th class="date">로그인</th>
				<th class="date">마지막 활동</th>
				<th class="date">로그아웃</th>
			</tr>
		</thead>
		<tbody>
		<?php if (empty($sessions)): ?>
			<tr>
				<td colspan="6" style="text-align:center; padding:42px;">저장된 접속 기록이 없습니다.</td>
			</tr>
		<?php else: ?>
			<?php foreach ($sessions as $row): ?>
				<tr>
					<td class="num"><?php echo (int) $row->is_active === 1 ? '접속' : '종료'; ?></td>
					<td><?php echo html_escape($row->display_name); ?></td>
					<td class="author"><?php echo html_escape($row->username); ?></td>
					<td class="date"><?php echo html_escape($row->login_at); ?></td>
					<td class="date"><?php echo html_escape($row->last_activity_at); ?></td>
					<td class="date"><?php echo $row->logout_at ? html_escape($row->logout_at) : '-'; ?></td>
				</tr>
				<tr>
					<td></td>
					<td colspan="5" style="font-size:12px; color:#697586;">
						IP <?php echo html_escape($row->ip_address); ?> /
						Session <?php echo html_escape($row->session_id); ?> /
						<?php echo html_escape($row->user_agent); ?>
					</td>
				</tr>
			<?php endforeach; ?>
		<?php endif; ?>
		</tbody>
	</table>
</section>
