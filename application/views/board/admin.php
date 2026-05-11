<?php
$max_traffic = 1;
foreach ($traffic as $day)
{
	$max_traffic = max($max_traffic, (int) $day->count);
}
$mobile = (int) $devices->mobile;
$pc = (int) $devices->pc;
$device_total = max(1, $mobile + $pc);
$mobile_pct = (int) round(($mobile / $device_total) * 100);
?>
<section class="dash-page">
	<div class="dash-title-row">
		<div>
			<h2>관리자 대시보드</h2>
			<p>게시판 현황을 모니터링하고 회원과 콘텐츠를 관리합니다.</p>
		</div>
		<?php echo form_open(site_url('admin/action')); ?>
			<input type="hidden" name="action" value="spam_block">
		<?php echo form_close(); ?>
	</div>

	<?php if ($message): ?><div class="notice"><?php echo html_escape($message); ?></div><?php endif; ?>

	<div class="kpi-grid">
		<div class="kpi-card"><div class="kpi-label">오늘 게시글</div><div class="kpi-value"><?php echo (int) $kpi->today_posts; ?></div></div>
		<div class="kpi-card"><div class="kpi-label">오늘 댓글</div><div class="kpi-value"><?php echo (int) $kpi->today_comments; ?></div></div>
		<div class="kpi-card"><div class="kpi-label">오늘 가입</div><div class="kpi-value"><?php echo (int) $kpi->today_signups; ?></div></div>
		<div class="kpi-card"><div class="kpi-label">총 회원</div><div class="kpi-value"><?php echo (int) $kpi->total_users; ?></div></div>
		<div class="kpi-card"><div class="kpi-label">총 게시글</div><div class="kpi-value"><?php echo (int) $kpi->total_posts; ?></div></div>
	</div>

	<div class="dash-grid chart-row">
		<section class="chart-box">
			<div class="chart-title">일별 트래픽 - 최근 14일 로그인 세션 수</div>
			<div class="bar-chart">
				<?php foreach ($traffic as $day): ?>
					<div class="bar-item">
						<div class="bar-value" style="height: <?php echo max(2, ((int) $day->count / $max_traffic) * 100); ?>px;"></div>
						<div class="bar-label"><?php echo html_escape(date('m.d', strtotime($day->date))); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
		<section class="chart-box device-box">
			<div class="chart-title">접속 기기 비율</div>
			<div class="device-donut" style="background: conic-gradient(#2f567b 0 <?php echo $mobile_pct; ?>%, #e0332f <?php echo $mobile_pct; ?>% 100%);">
				<span><?php echo $mobile_pct; ?>%</span>
			</div>
			<div class="device-legend">
				<div><i class="pc"></i> 모바일 <?php echo $mobile_pct; ?>% (<?php echo $mobile; ?>)</div>
				<div><i class="mobile"></i> PC <?php echo 100 - $mobile_pct; ?>% (<?php echo $pc; ?>)</div>
				<div class="muted">최근 30일 기준</div>
			</div>
		</section>
	</div>

	<div class="dash-grid two">
		<section class="admin-section">
			<div class="admin-section-head">최신 게시글 목록</div>
			<?php $this->load->view('board/partials/admin_posts_table', array('rows' => $latest_posts, 'rank' => FALSE)); ?>
		</section>
		<section class="admin-section">
			<div class="admin-section-head">신고된 게시글/댓글 빠른 확인 <span class="red"><?php echo count($reports); ?></span></div>
			<table class="admin-table">
				<thead><tr><th>대상</th><th style="width:80px;">신고자</th><th style="width:58px;">처리</th></tr></thead>
				<tbody>
				<?php if (empty($reports)): ?>
					<tr><td colspan="3" class="empty-row">미처리 신고가 없습니다.</td></tr>
				<?php else: ?>
					<?php foreach ($reports as $report): ?>
						<tr>
							<td>
								<a href="<?php echo site_url('board/view/'.($report->parent_id ? $report->parent_id : $report->post_id)); ?>"><?php echo html_escape($report->post_title); ?></a>
								<div class="muted"><?php echo html_escape($report->reason); ?></div>
							</td>
							<td><?php echo html_escape($report->reporter_name); ?></td>
							<td>
								<button
									class="action-btn"
									type="button"
									data-report-handle
									data-report-id="<?php echo (int) $report->id; ?>"
									data-report-title="<?php echo html_escape($report->post_title); ?>"
									data-report-reason="<?php echo html_escape($report->reason); ?>"
									data-report-reporter="<?php echo html_escape($report->reporter_name); ?>"
								>처리</button>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
				</tbody>
			</table>
		</section>
	</div>

	<div class="dash-grid two">
		<section class="admin-section">
			<div class="admin-section-head">인기 게시글 순위</div>
			<?php $this->load->view('board/partials/admin_posts_table', array('rows' => $popular_posts, 'rank' => TRUE)); ?>
		</section>
		<section class="admin-section">
			<div class="admin-section-head">활동 많은 사용자 (상위 10명)</div>
			<table class="admin-table">
				<thead><tr><th>닉네임</th><th style="width:58px;">게시글</th><th style="width:58px;">댓글</th><th style="width:58px;">상태</th></tr></thead>
				<tbody>
				<?php foreach (array_slice($users, 0, 10) as $user): ?>
					<tr>
						<td><?php echo html_escape($user->display_name); ?> <span class="muted">@<?php echo html_escape($user->username); ?></span></td>
						<td><?php echo (int) $user->post_count; ?></td>
						<td><?php echo (int) $user->comment_count; ?></td>
						<td><span class="tag <?php echo (int) $user->is_banned ? 'tag-banned' : 'tag-active'; ?>"><?php echo (int) $user->is_banned ? '차단' : '정상'; ?></span></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</section>

	</div>

	<section class="admin-section member-section">
		<div class="admin-section-head">회원 관리</div>
		<table class="admin-table member-table">
			<thead>
				<tr>
					<th style="width:54px;">ID</th>
					<th style="width:110px;">아이디</th>
					<th>닉네임</th>
					<th style="width:58px;">게시글</th>
					<th style="width:58px;">댓글</th>
					<th style="width:110px;">가입일</th>
					<th style="width:58px;">상태</th>
					<th style="width:92px;">관리</th>
				</tr>
			</thead>
			<tbody>
			<?php foreach ($users as $user): ?>
				<tr>
					<td><?php echo (int) $user->id; ?></td>
					<td><?php echo html_escape($user->username); ?></td>
					<td><?php echo html_escape($user->display_name); ?></td>
					<td><?php echo (int) $user->post_count; ?></td>
					<td><?php echo (int) $user->comment_count; ?></td>
					<td><?php echo html_escape(date('Y-m-d', strtotime($user->created_at))); ?></td>
					<td><span class="tag <?php echo (int) $user->is_banned ? 'tag-banned' : 'tag-active'; ?>"><?php echo (int) $user->is_banned ? '차단' : '정상'; ?></span></td>
					<td>
						<?php if ($user->username !== 'admin'): ?>
							<?php echo form_open(site_url('admin/action')); ?>
								<input type="hidden" name="action" value="<?php echo (int) $user->is_banned ? 'unban_user' : 'ban_user'; ?>">
								<input type="hidden" name="user_id" value="<?php echo (int) $user->id; ?>">
								<button class="action-btn <?php echo (int) $user->is_banned ? '' : 'danger'; ?>" type="submit"><?php echo (int) $user->is_banned ? '차단 해제' : '차단'; ?></button>
							<?php echo form_close(); ?>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</section>

	<div class="dash-grid two">
		<section class="admin-section">
			<div class="admin-section-head">금칙어 설정</div>
			<?php echo form_open(site_url('admin/action'), array('class' => 'admin-form-row')); ?>
				<input type="hidden" name="action" value="add_word">
				<input name="word" maxlength="100" placeholder="추가할 금칙어">
				<button type="submit">추가</button>
			<?php echo form_close(); ?>
			<div class="word-list">
				<?php foreach ($blocked_words as $word): ?>
					<?php echo form_open(site_url('admin/action'), array('class' => 'word-chip')); ?>
						<?php echo html_escape($word->word); ?>
						<input type="hidden" name="action" value="delete_word">
						<input type="hidden" name="word_id" value="<?php echo (int) $word->id; ?>">
						<button type="submit">&times;</button>
					<?php echo form_close(); ?>
				<?php endforeach; ?>
				<?php if (empty($blocked_words)): ?><span class="muted">등록된 금칙어가 없습니다.</span><?php endif; ?>
			</div>
		</section>
		<section class="admin-section">
			<div class="admin-section-head">공지사항 등록</div>
			<?php echo form_open_multipart(site_url('admin/action'), array('class' => 'notice-form')); ?>
				<input type="hidden" name="action" value="notice">
				<input name="title" maxlength="200" placeholder="공지 제목" required>
				<textarea name="content" rows="5" placeholder="공지 내용" required></textarea>
				<label class="file-picker">
					<span>이미지 첨부</span>
					<input name="image" type="file" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif">
				</label>
				<button type="submit">공지사항 등록</button>
			<?php echo form_close(); ?>
		</section>
	</div>

</section>

<div class="modal-backdrop" id="admin-report-modal" aria-hidden="true">
	<div class="plain-modal" role="dialog" aria-modal="true" aria-labelledby="admin-report-title">
		<div class="plain-modal-head">
			<h2 id="admin-report-title">신고 처리</h2>
			<button type="button" data-admin-report-close>&times;</button>
		</div>
		<div class="plain-modal-body">
			<div><strong id="admin-report-post"></strong></div>
			<div class="muted">신고자: <span id="admin-report-reporter"></span></div>
			<div class="report-box" id="admin-report-reason"></div>
		</div>
		<div class="plain-modal-actions">
			<?php echo form_open(site_url('admin/action'), array('id' => 'admin-report-reject-form')); ?>
				<input type="hidden" name="action" value="resolve_report">
				<input type="hidden" name="decision" value="reject">
				<input type="hidden" name="report_id" value="">
				<button class="btn secondary" type="submit">반려</button>
			<?php echo form_close(); ?>
			<?php echo form_open(site_url('admin/action'), array('id' => 'admin-report-approve-form', 'onsubmit' => "return confirm('신고를 승인하고 대상을 삭제하시겠습니까?');")); ?>
				<input type="hidden" name="action" value="resolve_report">
				<input type="hidden" name="decision" value="approve">
				<input type="hidden" name="report_id" value="">
				<button class="btn danger" type="submit">승인(삭제)</button>
			<?php echo form_close(); ?>
		</div>
	</div>
</div>

<script>
	(function () {
		var modal = document.getElementById('admin-report-modal');
		var rejectForm = document.getElementById('admin-report-reject-form');
		var approveForm = document.getElementById('admin-report-approve-form');
		document.addEventListener('click', function (event) {
			var trigger = event.target.closest('[data-report-handle]');
			if (trigger) {
				var id = trigger.getAttribute('data-report-id');
				document.getElementById('admin-report-post').textContent = trigger.getAttribute('data-report-title') || '';
				document.getElementById('admin-report-reporter').textContent = trigger.getAttribute('data-report-reporter') || '';
				document.getElementById('admin-report-reason').textContent = trigger.getAttribute('data-report-reason') || '신고 사유 없음';
				rejectForm.querySelector('[name="report_id"]').value = id;
				approveForm.querySelector('[name="report_id"]').value = id;
				modal.classList.add('is-open');
				modal.setAttribute('aria-hidden', 'false');
				return;
			}
			if (event.target.matches('[data-admin-report-close]') || event.target === modal) {
				modal.classList.remove('is-open');
				modal.setAttribute('aria-hidden', 'true');
			}
		});
	}());
</script>
