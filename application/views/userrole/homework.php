<style>
	.user-homework-page {
		--student-ink: #17324d;
		--student-muted: #718096;
		--student-line: #e3edf2;
		--student-accent: #0f9d8a;
		--student-accent-dark: #087568;
	}

	.user-homework-page .homework-banner {
		position: relative;
		overflow: hidden;
		margin-bottom: 18px;
		padding: 24px 28px;
		border-radius: 6px;
		background: linear-gradient(120deg, #17324d 0%, #225b68 58%, #0f9d8a 100%);
		box-shadow: 0 8px 20px rgba(23, 50, 77, .14);
		color: #fff;
	}

	.user-homework-page .homework-banner:after {
		content: '';
		position: absolute;
		right: -55px;
		top: -75px;
		width: 220px;
		height: 220px;
		border: 32px solid rgba(255, 255, 255, .1);
		border-radius: 50%;
	}

	.user-homework-page .homework-banner h2 {
		position: relative;
		z-index: 1;
		margin: 0 0 5px;
		font-size: 24px;
		font-weight: 600;
	}

	.user-homework-page .homework-banner p {
		position: relative;
		z-index: 1;
		margin: 0;
		color: rgba(255, 255, 255, .78);
	}

	.user-homework-page .banner-icon {
		position: relative;
		z-index: 1;
		float: right;
		margin-top: 3px;
		font-size: 38px;
		color: rgba(255, 255, 255, .8);
	}

	.user-homework-page > .col-md-12 > .panel {
		border: 1px solid var(--student-line);
		border-radius: 6px;
		box-shadow: 0 4px 14px rgba(23, 50, 77, .05);
	}

	.user-homework-page > .col-md-12 > .panel > .panel-heading {
		padding: 17px 20px;
		border-bottom: 1px solid var(--student-line);
		background: #fff;
	}

	.user-homework-page > .col-md-12 > .panel > .panel-heading .panel-title {
		color: var(--student-ink);
		font-weight: 600;
	}

	.user-homework-page > .col-md-12 > .panel > .panel-heading .panel-title i {
		margin-right: 7px;
		color: var(--student-accent);
	}

	.user-homework-page .panel-group {
		margin: 0;
	}

	.user-homework-page .assignment-card {
		margin-bottom: 12px;
		border: 1px solid var(--student-line);
		border-radius: 5px;
		box-shadow: none;
		transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
	}

	.user-homework-page .assignment-card:hover {
		border-color: rgba(15, 157, 138, .55);
		box-shadow: 0 5px 15px rgba(15, 157, 138, .1);
		transform: translateY(-1px);
	}

	.user-homework-page .assignment-card > .panel-heading {
		padding: 0;
		border: 0;
		background: #fff;
	}

	.user-homework-page .assignment-card .accordion-toggle {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 14px;
		padding: 16px 18px;
		color: var(--student-ink);
		font-weight: 600;
	}

	.user-homework-page .assignment-card .accordion-toggle:hover,
	.user-homework-page .assignment-card .accordion-toggle:focus {
		color: var(--student-accent-dark);
		text-decoration: none;
	}

	.user-homework-page .assignment-title {
		display: flex;
		align-items: center;
		gap: 10px;
		min-width: 0;
	}

	.user-homework-page .assignment-title i {
		flex: 0 0 auto;
		color: var(--student-accent);
		font-size: 17px;
	}

	.user-homework-page .assignment-title span {
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap;
	}

	.user-homework-page .assignment-date {
		flex: 0 0 auto;
		padding: 4px 9px;
		border-radius: 12px;
		background: #eef8f6;
		color: var(--student-accent-dark);
		font-size: 11px;
		font-weight: 600;
	}

	.user-homework-page .assignment-card .accordion-body {
		border-top: 1px solid var(--student-line);
	}

	.user-homework-page .assignment-card .accordion-body > .panel-body {
		padding: 20px;
	}

	.user-homework-page .assignment-description {
		min-height: 100px;
		padding: 16px 18px;
		border-left: 3px solid var(--student-accent);
		background: #f7fbfc;
		color: #526477;
		line-height: 1.7;
	}

	.user-homework-page .assignment-details {
		margin: 0;
		padding: 0;
		list-style: none;
	}

	.user-homework-page .assignment-details li {
		padding: 8px 0;
		border-bottom: 1px solid #edf2f5;
		color: var(--student-muted);
	}

	.user-homework-page .assignment-details li:last-child {
		border-bottom: 0;
	}

	.user-homework-page .assignment-details .text-weight-semibold {
		color: var(--student-ink);
	}

	.user-homework-page .status-pill {
		border: 0;
		border-radius: 12px;
		font-size: 11px;
		font-weight: 600;
		padding: 4px 9px;
	}

	.user-homework-page .detail-actions {
		margin-top: 12px;
		padding-top: 12px;
		border-top: 1px solid var(--student-line);
	}

	.user-homework-page .detail-actions .btn {
		border-color: #d8e4ea;
		color: var(--student-ink);
	}

	.user-homework-page .detail-actions .btn:hover,
	.user-homework-page .detail-actions .btn:focus {
		border-color: var(--student-accent);
		background: var(--student-accent);
		color: #fff;
	}

	.user-homework-page .assignment-upload {
		border: 0;
		background: var(--student-accent);
		color: #fff;
		font-weight: 600;
	}

	.user-homework-page .assignment-upload:hover,
	.user-homework-page .assignment-upload:focus {
		background: var(--student-accent-dark);
		color: #fff;
	}

	.user-homework-page .empty-homework {
		padding: 36px 20px;
		text-align: center;
		color: var(--student-muted);
	}

	@media (max-width: 767px) {
		.user-homework-page .homework-banner {
			padding: 20px;
		}
		.user-homework-page .homework-banner h2 {
			font-size: 20px;
		}
		.user-homework-page .banner-icon {
			display: none;
		}
		.user-homework-page .assignment-card .accordion-toggle {
			align-items: flex-start;
			flex-direction: column;
			gap: 8px;
		}
		.user-homework-page .assignment-card .accordion-body > .panel-body {
			padding: 15px;
		}
	}
</style>

<div class="row user-homework-page">
	<div class="col-md-12">
		<div class="homework-banner">
			<i class="fas fa-book-open banner-icon"></i>
			<h2><?=translate('homework')?> <?=translate('list')?></h2>
			<p><?=translate('assignment')?> &amp; <?=translate('evaluation')?></p>
		</div>

		<section class="panel homework-list-panel">
			<header class="panel-heading">
				<h4 class="panel-title"><i class="far fa-folder"></i>  <?php echo translate('homework') . "  " . translate('list'); ?></h4>
			</header>
			<div class="panel-body">
				<section class="panel-group mt-md" id="accordion">
				<?php if (empty($homeworklist)): ?>
					<div class="empty-homework"><i class="far fa-folder-open fa-2x"></i><br><?=translate('no_information_available')?></div>
				<?php endif; ?>
					<?php foreach ( $homeworklist as $key => $row ): ?>
					<div class="panel panel-accordion assignment-card">
						<div class="panel-heading">
							<h4 class="panel-title">
								<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#<?php echo $row['id']; ?>">
									<span class="assignment-title"><i class="far fa-sticky-note"></i><span><?php echo $row['subject_name']?></span></span>
									<span class="assignment-date"><?=_d($row['date_of_homework'])?></span>
								</a>
							</h4>
						</div>
						<div id="<?php echo $row['id']; ?>" class="accordion-body collapse">
							<div class="panel-body">
								<div class="row">
									<div class="col-md-8">
										<p class="assignment-description"><?php echo $row['description']; ?></p>
									</div>
									<div class="col-md-4">
										<ul class="assignment-details">
											<li><span class="text-weight-semibold"><?=translate('assignment_type')?></span> : <?=html_escape($row['assignment_type'] ?: 'Assignment')?></li>
											<li><i class="far fa-calendar"></i> <span class="text-weight-semibold"><?=translate('date_of_homework')?></span> : <?=_d($row['date_of_homework'])?></li>
											<li><i class="far fa-calendar"></i> <span class="text-weight-semibold"><?=translate('date_of_submission')?></span> : <?=_d($row['date_of_submission'])?></li>
											<li><i class="far fa-calendar"></i> <span class="text-weight-semibold"><?=translate('evaluation_date')?></span> : <?=$row['evaluation_date'] != null ? _d($row['evaluation_date']) : "N/A";?></li>
											<li><span class="text-weight-semibold"><?=translate('created_by')?></span> : <?=$row['created_by'] != null ? get_type_name_by_id('staff',$row['created_by']) : "N/A";?></li>
											<li><span class="text-weight-semibold"><?=translate('status')?></span> : <?php 
											if ($row['ev_status'] == 'u' || $row['ev_status'] == '') {
												$submitStatus = $this->db->select('id')->where(['student_id' => $row['student_id'], 'homework_id' => $row['id']])->get('homework_submit')->row();
												if (empty($submitStatus) || $row['ev_status'] == 'u') {
													$labelmode = 'label-danger-custom';
													$status = translate('incomplete');
												} else {
													$labelmode = 'label-info-custom';
													$status = translate('submitted');
												}
											} else {
												$status = translate('complete');
												$labelmode = 'label-success-custom';
											}
											echo "<span class='value label status-pill " . $labelmode . " '>" . $status . "</span>";
											 ?></li>
											<li><span class="text-weight-semibold"><?=translate('evaluated_by')?></span> : <?=!empty($row['evaluated_by']) ? get_type_name_by_id('staff',$row['evaluated_by']) : "N/A";?></li>
											<li><span class="text-weight-semibold"><?=translate('rank_out_of_5')?></span> : <?=!empty($row['rank']) ? $row['rank'] : "N/A";?></li>
											<li><span class="text-weight-semibold"><?=translate('remarks')?></span> : <?=!empty($row['ev_remarks']) ? $row['ev_remarks'] : "N/A";?></li>
										</ul>
										<ul class="assignment-details detail-actions">
											<li><span class="text-weight-semibold"><?=translate('subject')?></span> : <?=$row['subject_name']?></li>
											<li><span class="text-weight-semibold"><?=translate('class')?></span> : <?=$row['class_name']?></li>
											<li><span class="text-weight-semibold"><?=translate('section')?></span> : <?=$row['section_name']?></li>
											<li><span class="text-weight-semibold"><?=translate('documents')?></span> : <a href="<?=base_url('homework/download/' . $row['id'])?>" style="display: initial;" class="btn btn-default btn-circle icon" data-toggle="tooltip" data-original-title="<?=translate('download')?>"><i class="fas fa-cloud-download-alt"></i></a></li>
										</ul>
									<?php if (!empty($row['enc_name'])) { ?>
										<ul class="assignment-details detail-actions">
											<li><span class="text-weight-semibold"><?=translate('submitted_file')?></span> : <a href="<?=base_url('homework/download_submitted?file=' . $row['enc_name'])?>" style="display: initial;" class="btn btn-default btn-circle icon" data-toggle="tooltip" data-original-title="<?=translate('download')?>"><i class="fas fa-cloud-download-alt"></i></a></li>
										</ul>
									<?php 
										}
										$date_of_submission = strtotime($row['date_of_submission']);
										$today = strtotime(date('Y-m-d'));
										if($row['ev_status'] !== 'c' && $date_of_submission >= $today){
										?>
												<ul class="assignment-details detail-actions">
													<li><span class="text-weight-semibold"><?=translate('assignment')?></span> : <button onclick="showModal('<?php echo $row['id']?>')" class="btn assignment-upload btn-sm"><i class="fas fa-upload"></i> <?=translate('upload')?></button></li>
										</ul>
									<?php } ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endforeach; ?>
				</section>
			</div>
		</section>
	</div>
</div>

<div class="zoom-anim-dialog modal-block mfp-hide" id="modal">
	<section class="panel">
		<header class="panel-heading">
			<h4 class="panel-title"><i class="fas fa-bars"></i> <?php echo translate('assignment'); ?></h4>
		</header>
		<?php echo form_open_multipart('userrole/assignment_upload', array('class' => 'frm-submit-data'));?>
        <input type="hidden" id="homeworkID"  name="homework_id">
        <input type="hidden" id="assigmentID" name="assigment_id">
		<div class="panel-body">
			<div class="form-group">
				<label class="control-label"><?php echo translate('attachment_file') ?> <span class="required">*</span></label>
				<div class="row">
					<div class="col-md-12">
						<div class="fileupload fileupload-new" data-provides="fileupload">
							<div class="input-append">
								<div class="uneditable-input">
									<i class="fas fa-file fileupload-exists"></i>
									<span class="fileupload-preview"></span>
								</div>
								<span class="btn btn-default btn-file">
									<span class="fileupload-exists">Change</span>
									<span class="fileupload-new">Select file</span>
									<input type="file" name="attachment_file" value="ghgg.com" />
								</span>
								<a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Remove</a>
							</div>
						</div>
						<span class="error"></span>
					</div>
				</div>
				<input type="hidden" id="old_file" name="old_file">
			</div>
			<div class="form-group mb-md">
				<label class="control-label"><?php echo translate('message') ?></label>
				<textarea name="message" id="message" class="form-control"></textarea>
				<span class="error"></span>
			</div>
		</div>
		<footer class="panel-footer">
			<div class="row">
				<div class="col-md-12 text-right">
					<button type="submit" class="btn btn-default" data-loading-text="<i class='fas fa-spinner fa-spin'></i> Processing"><?php echo translate('submit'); ?></button>
					<button class="btn btn-default modal-dismiss"><?php echo translate('close'); ?></button>
				</div>
			</div>
		</footer>
		<?php echo form_close(); ?>
	</section>
</div>

<script type="text/javascript">
	function showModal(id)
	{
		$(".error").html("");
		$("#message").val("");
		$("#homeworkID").val(id);
		$.ajax({
			url: base_url + 'userrole/getHomeworkAssignment',
			type: 'POST',
			dataType: "json",
			data: { 'id': id },
			success: function (data) {
				$("#old_file").val(data.file_name);
				$("#assigmentID").val(data.id);
				$("#message").val(data.message);
			}
		});
		mfp_modal('#modal');
	}
</script>	
