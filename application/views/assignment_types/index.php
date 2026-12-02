<div class="row">
	<?php if (get_permission('assignment_type', 'is_add')): ?>
	<div class="col-md-5">
		<section class="panel">
			<?php echo form_open($this->uri->uri_string()); ?>
			<header class="panel-heading">
				<h4 class="panel-title"><i class="far fa-edit"></i> <?=translate('add') . ' ' . translate('assignment_type')?></h4>
			</header>
			<div class="panel-body">
				<div class="form-group">
					<label class="control-label"><?=translate('assignment_type')?> <span class="required">*</span></label>
					<input type="text" class="form-control" name="name" value="<?=set_value('name')?>" required maxlength="100" />
					<span class="error"><?=form_error('name')?></span>
				</div>
			</div>
			<div class="panel-footer text-right">
				<button class="btn btn-default" type="submit" name="save" value="1">
					<i class="fas fa-plus-circle"></i> <?=translate('save')?>
				</button>
			</div>
			<?php echo form_close(); ?>
		</section>
	</div>
	<?php endif; ?>

	<?php if (get_permission('assignment_type', 'is_view')): ?>
	<div class="col-md-<?php echo get_permission('assignment_type', 'is_add') ? '7' : '12'; ?>">
		<section class="panel">
			<header class="panel-heading">
				<h4 class="panel-title"><i class="fas fa-list-ul"></i> <?=translate('assignment_type') . ' ' . translate('list')?></h4>
			</header>
			<div class="panel-body">
				<div class="table-responsive">
					<table class="table table-bordered table-hover table-condensed mb-none">
						<thead>
							<tr>
								<th>#</th>
								<th><?=translate('assignment_type')?></th>
								<th><?=translate('action')?></th>
							</tr>
						</thead>
						<tbody>
						<?php if (empty($type_list)): ?>
							<tr><td colspan="3"><h5 class="text-danger text-center"><?=translate('no_information_available')?></h5></td></tr>
						<?php else: $count = 1; foreach ($type_list as $type): ?>
							<tr>
								<td><?=$count++?></td>
								<td><?=html_escape($type['name'])?></td>
								<td>
								<?php if (get_permission('assignment_type', 'is_edit')): ?>
									<a class="btn btn-default btn-circle icon" href="javascript:void(0);" onclick="editAssignmentType(this)" data-id="<?=$type['id']?>" data-name="<?=html_escape($type['name'])?>">
										<i class="fas fa-pen-nib"></i>
									</a>
								<?php endif; if (get_permission('assignment_type', 'is_delete')): ?>
									<?=btn_delete('assignment_types/delete/' . $type['id'])?>
								<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</section>
	</div>
	<?php endif; ?>
</div>

<?php if (get_permission('assignment_type', 'is_edit')): ?>
<div class="zoom-anim-dialog modal-block modal-block-primary mfp-hide" id="assignment-type-modal">
	<section class="panel">
		<?php echo form_open('assignment_types/edit', array('class' => 'frm-submit')); ?>
		<input type="hidden" name="type_id" id="assignment_type_id" />
		<header class="panel-heading">
			<h4 class="panel-title"><i class="far fa-edit"></i> <?=translate('edit') . ' ' . translate('assignment_type')?></h4>
		</header>
		<div class="panel-body">
			<div class="form-group">
				<label class="control-label"><?=translate('assignment_type')?> <span class="required">*</span></label>
				<input type="text" class="form-control" name="name" id="assignment_type_name" required maxlength="100" />
				<span class="error"></span>
			</div>
		</div>
		<footer class="panel-footer text-right">
			<button type="submit" class="btn btn-default"><?=translate('update')?></button>
			<button type="button" class="btn btn-default modal-dismiss"><?=translate('cancel')?></button>
		</footer>
		<?php echo form_close(); ?>
	</section>
</div>
<script>
	function editAssignmentType(button) {
		$('#assignment_type_id').val($(button).data('id'));
		$('#assignment_type_name').val($(button).data('name'));
		$.magnificPopup.open({items: {src: '#assignment-type-modal'}, type: 'inline'});
	}
</script>
<?php endif; ?>
