<section class="panel">
	<div class="tabs-custom">
		<ul class="nav nav-tabs">
			<li class="active">
				<a href="#list" data-toggle="tab"><i class="fas fa-list-ul"></i> <?= translate('programme_list') ?></a>
			</li>
			<?php if (get_permission('programmes', 'is_add')) : ?>
				<li>
					<a href="#create" data-toggle="tab"><i class="far fa-edit"></i> <?= translate('create_programme') ?></a>
				</li>
			<?php endif; ?>
		</ul>
		<div class="tab-content">
			<div id="list" class="tab-pane active">
				<div class="mb-md">
					<table class="table table-bordered table-hover table-condensed mb-none table-export">
						<thead>
							<tr>
								<th width="50"><?= translate('sl') ?></th>
								<th><?= translate('institution') ?></th>
								<th><?= translate('programme_name') ?></th>
								<th><?= translate('short_name') ?></th>
								<th class="no-sort"><?= translate('action') ?></th>
							</tr>
						</thead>
						<tbody>
							<?php
							$count = 1;
							if (count($programmelist)) {
								foreach ($programmelist as $row) :
							?>
									<tr>
										<td><?php echo $count++; ?></td>
										<td><?php echo $row['branch_name']; ?></td>
										<td><?php echo $row['name']; ?></td>
										<td><?php echo $row['short_name']; ?></td>
										<td class="min-w-c">
											<?php if (get_permission('programmes', 'is_edit')) : ?>
												<a class="btn btn-default btn-circle icon" href="javascript:void(0);" onclick="getProgrammeDetails('<?= $row['id'] ?>')">
													<i class="fas fa-pen-nib"></i>
												</a>
											<?php endif; ?>
											<?php if (get_permission('programmes', 'is_delete')) : ?>
												<?php echo btn_delete('programmes/delete/' . $row['id']); ?>
											<?php endif; ?>
										</td>
									</tr>
							<?php
								endforeach;
							} else {
								echo '<tr><td colspan="5"><h5 class="text-danger text-center">' . translate('no_information_available') . '</td></tr>';
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
			<div class="tab-pane" id="create">
				<?php echo form_open($this->uri->uri_string(), array('class' => 'form-horizontal form-bordered validate')); ?>
				<div class="form-group mt-md">
					<?php if (is_superadmin_loggedin()) : ?>
						<label class="col-md-3 control-label"><?= translate('institution') ?> <span class="required">*</span></label>
						<div class="col-md-6">
							<?php
							$arrayBranch = $this->app_lib->getSelectList('branch');
							echo form_dropdown("branch_id", $arrayBranch, set_value('branch_id'), "class='form-control' id='branch_id'
							data-plugin-selectTwo data-width='100%' data-minimum-results-for-search='Infinity'");
							?>
							<span class="error"><?= form_error('branch_id') ?></span>
						</div>
					<?php endif; ?>
				</div>
				<div class="form-group">
					<label class="col-md-3 control-label"><?= translate('programme_name') ?> <span class="required">*</span></label>
					<div class="col-md-6">
						<input type="text" class="form-control" name="name" value="<?= set_value('name') ?>" />
						<span class="error"><?= form_error('name') ?></span>
					</div>
				</div>
				<div class="form-group">
					<label class="col-md-3 control-label"><?= translate('short_name') ?> <span class="required">*</span></label>
					<div class="col-md-6 mb-md">
						<input type="text" class="form-control" name="short_name" value="<?= set_value('short_name') ?>" placeholder="e.g. EYP" />
						<span class="error"><?= form_error('short_name') ?></span>
					</div>
				</div>
				<footer class="panel-footer mt-lg">
					<div class="row">
						<div class="col-md-2 col-md-offset-3">
							<button type="submit" class="btn btn-default btn-block" name="submit" value="save">
								<i class="fas fa-plus-circle"></i> <?= translate('save') ?>
							</button>
						</div>
					</div>
				</footer>
				<?php echo form_close(); ?>
			</div>
		</div>
	</div>
</section>

<?php if (get_permission('programmes', 'is_edit')) : ?>
<div class="zoom-anim-dialog modal-block modal-block-primary mfp-hide" id="modal">
	<section class="panel">
		<header class="panel-heading">
			<h4 class="panel-title"><i class="far fa-edit"></i> <?= translate('edit_programme') ?></h4>
		</header>
		<?php echo form_open('programmes/edit', array('class' => 'frm-submit')); ?>
			<div class="panel-body">
				<input type="hidden" name="programme_id" id="eprogramme_id" value="" />
				<?php if (is_superadmin_loggedin()) : ?>
					<div class="form-group mb-md">
						<label class="control-label"><?= translate('institution') ?> <span class="required">*</span></label>
						<?php
							$arrayBranch = $this->app_lib->getSelectList('branch');
							echo form_dropdown("branch_id", $arrayBranch, set_value('branch_id'), "class='form-control' id='ebranch_id'
							data-plugin-selectTwo data-width='100%' data-minimum-results-for-search='Infinity'");
						?>
						<span class="error"></span>
					</div>
				<?php endif; ?>
				<div class="form-group mb-md">
					<label class="control-label"><?= translate('programme_name') ?> <span class="required">*</span></label>
					<input type="text" class="form-control" value="" name="name" id="ename" />
					<span class="error"></span>
				</div>
				<div class="form-group mb-md">
					<label class="control-label"><?= translate('short_name') ?> <span class="required">*</span></label>
					<input type="text" class="form-control" value="" name="short_name" id="eshort_name" />
					<span class="error"></span>
				</div>
			</div>
			<footer class="panel-footer">
				<div class="row">
					<div class="col-md-12 text-right">
						<button type="submit" class="btn btn-default" data-loading-text="<i class='fas fa-spinner fa-spin'></i> Processing">
							<i class="fas fa-plus-circle"></i> <?= translate('update') ?>
						</button>
						<button class="btn btn-default modal-dismiss"><?= translate('cancel') ?></button>
					</div>
				</div>
			</footer>
		<?php echo form_close(); ?>
	</section>
</div>
<?php endif; ?>

<script type="text/javascript">
	function getProgrammeDetails(id) {
		$.ajax({
			url: base_url + 'ajax/programme_details',
			type: 'POST',
			data: { 'id': id },
			dataType: 'json',
			success: function(data) {
				$('.error').html("");
				$('#eprogramme_id').val(data.id);
				$('#ename').val(data.name);
				$('#eshort_name').val(data.short_name);
				if ($('#ebranch_id').length) {
					$('#ebranch_id').val(data.branch_id).trigger('change');
				}
				mfp_modal('#modal');
			}
		});
	}
</script>
