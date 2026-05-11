<table class="admin-table">
	<thead>
		<tr>
			<th style="width:52px;"><?php echo $rank ? '순위' : '번호'; ?></th>
			<th>제목</th>
			<?php if ( ! $rank): ?>
			<th style="width:82px;">작성자</th>
			<?php endif; ?>
			<th style="width:52px;">조회</th>
			<th style="width:52px;">댓글</th>
			<?php if ( ! $rank): ?>
			<th style="width:58px;">관리</th>
			<?php endif; ?>
		</tr>
	</thead>
	<tbody>
	<?php if (empty($rows)): ?>
		<tr><td colspan="<?php echo $rank ? 4 : 6; ?>" class="empty-row">게시글이 없습니다.</td></tr>
	<?php else: ?>
		<?php foreach ($rows as $index => $row): ?>
			<tr>
				<td><?php echo $rank ? $index + 1 : (int) $row->id; ?></td>
				<td class="subject">
					<a href="<?php echo site_url('board/view/'.$row->id); ?>">
						<?php if ((int) $row->is_notice === 1): ?><span class="tag tag-notice">공지</span><?php endif; ?>
						<?php echo html_escape($row->title); ?>
					</a>
				</td>
				<?php if ( ! $rank): ?>
					<td><?php echo html_escape($row->author); ?></td>
				<?php endif; ?>
				<td><?php echo (int) $row->view_count; ?></td>
				<td><?php echo (int) $row->reply_count; ?></td>
				<?php if ( ! $rank): ?>
					<td>
						<?php echo form_open(site_url('admin/action'), array('onsubmit' => "return confirm('삭제하시겠습니까?');")); ?>
							<input type="hidden" name="action" value="delete_post">
							<input type="hidden" name="post_id" value="<?php echo (int) $row->id; ?>">
							<button class="action-btn danger" type="submit">삭제</button>
						<?php echo form_close(); ?>
					</td>
				<?php endif; ?>
			</tr>
		<?php endforeach; ?>
	<?php endif; ?>
	</tbody>
</table>
