<?php $widget = (is_superadmin_loggedin() ? 3 : 4); ?>
<style>
	.homework-workspace {
		--homework-ink: #17324d;
		--homework-muted: #718096;
		--homework-line: #e5edf3;
		--homework-accent: #0f9d8a;
		--homework-accent-dark: #087568;
	}

	.homework-workspace .homework-hero {
		position: relative;
		overflow: hidden;
		margin-bottom: 18px;
		padding: 24px 28px;
		background: linear-gradient(120deg, #17324d 0%, #225b68 58%, #0f9d8a 100%);
		border-radius: 6px;
		box-shadow: 0 8px 20px rgba(23, 50, 77, .14);
		color: #fff;
	}

	.homework-workspace .homework-hero:after {
		content: '';
		position: absolute;
		right: -55px;
		top: -75px;
		width: 220px;
		height: 220px;
		border: 32px solid rgba(255, 255, 255, .1);
		border-radius: 50%;
	}

	.homework-workspace .homework-hero h2 {
		position: relative;
		z-index: 1;
		margin: 0 0 5px;
		font-size: 24px;
		font-weight: 600;
	}

	.homework-workspace .homework-hero p {
		position: relative;
		z-index: 1;
		margin: 0;
		color: rgba(255, 255, 255, .78);
	}

	.homework-workspace .hero-icon {
		position: relative;
		z-index: 1;
		float: right;
		margin-top: 4px;
		font-size: 38px;
		color: rgba(255, 255, 255, .8);
	}

	.homework-workspace .panel {
		border: 1px solid var(--homework-line);
		border-radius: 6px;
		box-shadow: 0 4px 14px rgba(23, 50, 77, .05);
	}

	.homework-workspace .panel-heading {
		padding: 17px 20px;
		border-bottom: 1px solid var(--homework-line);
		background: #fff;
	}

	.homework-workspace .panel-title {
		color: var(--homework-ink);
		font-weight: 600;
	}

	.homework-workspace .filter-panel .panel-title i,
	.homework-workspace .list-panel .panel-title i {
		margin-right: 7px;
		color: var(--homework-accent);
	}

	.homework-workspace .filter-panel .panel-body {
		padding: 20px 20px 4px;
	}

	.homework-workspace .control-label {
		color: var(--homework-muted);
		font-size: 12px;
		font-weight: 600;
		letter-spacing: .02em;
		text-transform: uppercase;
	}

	.homework-workspace .form-control,
	.homework-workspace .select2-container .select2-selection--single {
		border-color: #d9e4eb;
		border-radius: 4px;
		box-shadow: none;
	}

	.homework-workspace .panel-footer {
		padding: 14px 20px;
		border-top: 1px solid var(--homework-line);
		background: #f8fbfc;
	}

	.homework-workspace .filter-button {
		border: 0;
		background: var(--homework-accent);
		color: #fff;
		font-weight: 600;
		transition: background .2s ease, transform .2s ease;
	}

	.homework-workspace .filter-button:hover,
	.homework-workspace .filter-button:focus {
		background: var(--homework-accent-dark);
		color: #fff;
		transform: translateY(-1px);
	}

	.homework-workspace .table-wrap {
		overflow-x: auto;
	}

	.homework-workspace .table {
		margin-bottom: 0;
		min-width: 980px;
	}

	.homework-workspace .table > thead > tr > th {
		padding: 12px 10px;
		border-bottom: 2px solid var(--homework-line);
		background: #f8fbfc;
		color: var(--homework-muted);
		font-size: 11px;
		font-weight: 700;
		letter-spacing: .04em;
		text-transform: uppercase;
		white-space: nowrap;
	}

	.homework-workspace .table > tbody > tr > td {
		padding: 13px 10px;
		border-color: #edf2f5;
		vertical-align: middle;
	}

	.homework-workspace .table > tbody > tr:hover {
		background: #f5fbfa;
	}

	.homework-workspace .date-cell {
		color: var(--homework-ink);
		font-weight: 600;
		white-space: nowrap;
	}

	.homework-workspace .status-pill {
		border: 0;
		border-radius: 12px;
		font-size: 11px;
		font-weight: 600;
		padding: 4px 9px;
	}

	.homework-workspace .action .btn {
		margin: 0 2px;
		border-color: #d8e4ea;
		color: var(--homework-ink);
	}

	.homework-workspace .action .btn:hover {
		border-color: var(--homework-accent);
		background: var(--homework-accent);
		color: #fff;
	}

	@media (max-width: 767px) {
		.homework-workspace .homework-hero {
			padding: 20px;
		}
		.homework-workspace .homework-hero h2 {
			font-size: 20px;
		}
		.homework-workspace .hero-icon {
			display: none;
		}
		.homework-workspace .panel-heading,
		.homework-workspace .filter-panel .panel-body,
		.homework-workspace .panel-footer {
			padding-left: 15px;
			padding-right: 15px;
		}
	}
</style>

<div class="row homework-workspace">
	<div class="col-md-12">
		<div class="homework-hero">
			<i class="fas fa-book-open hero-icon"></i>
			<h2><?=translate('assignment')?></h2>
			<p><?=translate('select_ground')?>, then review and manage classroom assignments.</p>
		</div>

		<section class="panel filter-panel">
		<?php echo form_open($this->uri->uri_string(), array('class' => 'validate'));?>
			<header class="panel-heading">
				<h4 class="panel-title"><i class="fas fa-sliders-h"></i><?=translate('select_ground')?></h4>
			<?php if (get_permission('homework', 'is_add')): ?>
				<div class="panel-btn">
					<a href="<?=base_url('homework/add')?>" id="addLeave" class="btn btn-default btn-circle" >
						<i class="fas fa-plus-circle"></i> <?=translate('add') . " " . translate('assignment')?>
					</a>
				</div>
			<?php endif; ?>
			</header>
			<div class="panel-body">
				<div class="row mb-sm">
					<?php if (is_superadmin_loggedin()): ?>
					<div class="col-md-3 mb-sm">
						<div class="form-group">
							<label class="control-label"><?=translate('institution')?> <span class="required">*</span></label>
							<?php
								$arrayBranch = $this->app_lib->getSelectList('branch');
								echo form_dropdown("branch_id", $arrayBranch, set_value('branch_id'), "class='form-control' id='branch_id'
								data-plugin-selectTwo data-width='100%' data-minimum-results-for-search='Infinity'");
							?>
						</div>
					</div>
					<?php endif; ?>
					<div class="col-md-<?php echo $widget; ?> mb-sm">
						<div class="form-group">
							<label class="control-label"><?=translate('class')?> <span class="required">*</span></label>
							<?php
								$arrayClass = $this->app_lib->getClass($branch_id);
								echo form_dropdown("class_id", $arrayClass, set_value('class_id'), "class='form-control' id='class_id' onchange='getSectionByClass(this.value,0)'
								required data-plugin-selectTwo data-width='100%' data-minimum-results-for-search='Infinity' ");
							?>
						</div>
					</div>
					<div class="col-md-<?php echo $widget; ?> mb-sm">
						<div class="form-group">
							<label class="control-label"><?=translate('section')?> <span class="required">*</span></label>
							<?php
								$arraySection = $this->app_lib->getSections(set_value('class_id'), false);
								echo form_dropdown("section_id", $arraySection, set_value('section_id'), "class='form-control' id='section_id' required
								data-plugin-selectTwo data-width='100%' data-minimum-results-for-search='Infinity' ");
							?>
						</div>
					</div>
					<div class="col-md-<?php echo $widget; ?>">
						<div class="form-group">
							<label class="control-label"><?=translate('subject')?> <span class="required">*</span></label>
							<?php
								if(!empty(set_value('class_id'))) {
									$arraySubject = array("" => translate('select'));
									$query = $this->subject_model->getSubjectByClassSection(set_value('class_id'), set_value('section_id'));
									$subjects = $query->result_array();
									foreach ($subjects as $row){
										$subjectID = $row['subject_id'];
										$arraySubject[$subjectID] = $row['subjectname'];
									}
								} else {
									$arraySubject = array("" => translate('select_class_first'));
								}
								echo form_dropdown("subject_id", $arraySubject, set_value('subject_id'), "class='form-control' id='subject_id' required
								data-plugin-selectTwo data-width='100%' data-minimum-results-for-search='Infinity' ");
							?>
						</div>
					</div>
				</div>
			</div>

			<footer class="panel-footer">
				<div class="row">
					<div class="col-md-offset-10 col-md-2">
						<button type="submit" name="search" value="1" class="btn filter-button btn-block"> <i class="fas fa-filter"></i> <?=translate('filter')?></button>
					</div>
				</div>
			</footer>
			<?php echo form_close();?>
		</section>

		<?php if (isset($homeworklist)): ?>
		<section class="panel list-panel appear-animation" data-appear-animation="<?php echo $global_config['animations'];?>" data-appear-animation-delay="100">
			<header class="panel-heading">
				<h4 class="panel-title"><i class="fas fa-list"></i> <?=translate('assignment')?></h4>

			</header>
			<div class="panel-body table-wrap">
				<table class="table table-bordered table-export">
					<thead>

						<tr>
							<th><?=translate('sl')?></th>
							<th><?=translate('subject')?></th>
							<th><?=translate('assignment_type')?></th>
							<th><?=translate('class')?></th>
							<th><?=translate('section')?></th>
							<th><?=translate('date_of_assignment')?></th>
							<th><?=translate('date_of_submission')?></th>
							<th><?=translate('sms_notification')?></th>
							<th><?=translate('status')?></th>
							<th><?=translate('scheduled_at')?></th>
							<th><?=translate('created_by')?></th>
							<th><?=translate('action')?></th>
						</tr>
					</thead>
					<tbody>
						<?php $count = 1; foreach ($homeworklist as $row) { ?>
						<tr>
							<td><?php echo $count++; ?></td>
							<td><?php echo $row['subject_name']; ?></td>
							<td><span class="label label-info-custom"><?php echo html_escape($row['assignment_type'] ?: 'Assignment'); ?></span></td>
							<td><?php echo $row['class_name']; ?></td>
							<td><?php echo $row['section_name']; ?></td>
							<td class="date-cell"><?php echo _d($row['date_of_homework']); ?></td>
							<td class="date-cell"><?php echo _d($row['date_of_submission']); ?></td>
							<td><?php 
							if ($row['sms_notification'] == 1) {
								$status = translate('yes');
								$labelmode = 'label-success-custom';
							} else {
								$labelmode = 'label-info-custom';
								$status = translate('no');
							}
							echo "<span class='value label status-pill " . $labelmode . " '>" . $status . "</span>";
							 ?></td>
							<td><?php 
							if ($row['status'] == 0) {
								$status = translate('published');
								$labelmode = 'label-success-custom';
							} else {
								$labelmode = 'label-info-custom';
								$status = translate('pending');
							}
							echo "<span class='value label status-pill " . $labelmode . " '>" . $status . "</span>";
							 ?></td>
							<td><?php echo empty(_d($row['schedule_date']))  ? "N/A" : _d($row['schedule_date']); ?></td>
							<td><?php echo $row['creator_name']; ?></td>
							<td class="action">
								<a href="javascript:void(0);" class="btn btn-circle btn-default icon" data-toggle="tooltip" data-original-title="<?=translate('evaluate')?>" onclick="getEvaluate(<?=$row['id']?>)" >
									<i class="fas fa-bars"></i>
								</a>
							<?php if (get_permission('homework', 'is_edit')) { ?>
								<a href="<?php echo base_url('homework/edit/' . $row['id']); ?>" class="btn btn-circle btn-default icon">
									<i class="fas fa-pen-nib"></i>
								</a>
							<?php } if (get_permission('homework', 'is_delete')) { ?>
								<?php echo btn_delete('homework/delete/' . $row['id']); ?>
							<?php } ?>
							</td>
						</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
			<?php echo form_close(); ?>
		</section>
		<?php endif; ?>
	</div>
</div>

<div class="zoom-anim-dialog modal-block modal-block-lg mfp-hide" id="modal">
	<section class="panel">
		<header class="panel-heading">
			<h4 class="panel-title"><i class="fas fa-bars"></i> <?php echo translate('evaluate'); ?></h4>
		</header>
		<div class="panel-body">
			<div id='quick_view'></div>
		</div>
		<footer class="panel-footer">
			<div class="row">
				<div class="col-md-12 text-right">
					<button class="btn btn-default modal-dismiss"><?php echo translate('close'); ?></button>
				</div>
			</div>
		</footer>
	</section>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		$('#branch_id').on('change', function() {
			var branchID = $(this).val();
			getClassByBranch(branchID);
			$('#subject_id').html('').append('<option value=""><?=translate("select")?></option>');
		});

		$('#section_id').on('change', function() {
			var classID = $('#class_id').val();
			var sectionID =$(this).val();
			$.ajax({
				url: base_url + 'subject/getByClassSection',
				type: 'POST',
				data: {
					classID: classID,
					sectionID: sectionID
				},
				success: function (data) {
					$('#subject_id').html(data);
				}
			});
		});
	});

	// get details
	function getEvaluate(id) {
	    $.ajax({
	        url: base_url + 'homework/evaluateModal',
	        type: 'POST',
	        data: {'homework_id': id},
	        dataType: "html",
	        success: function (data) {
	            $('#quick_view').html(data);
	            mfp_modal('#modal');
	        }
	    });
	}
</script>	