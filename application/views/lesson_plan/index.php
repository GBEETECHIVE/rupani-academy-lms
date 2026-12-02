<div class="row">
	<div class="col-md-12">
		<section class="panel">
			<header class="panel-heading">
				<h4 class="panel-title">My Lesson Plans</h4>
				<div class="panel-btn">
					<a href="<?=base_url('lesson_plan/add')?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Upload Lesson Plan</a>
				</div>
			</header>
			<div class="panel-body">
				<div class="table-responsive">
					<table class="table table-bordered table-hover table-condensed mb-none">
						<thead>
							<tr>
								<th>Class</th>
								<th>Subject</th>
								<th>File</th>
								<th>Uploaded</th>
								<th class="text-right">Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php if (empty($plans)) { ?>
								<tr><td colspan="5" class="text-center">No lesson plans have been uploaded.</td></tr>
							<?php } else { foreach ($plans as $plan) { ?>
								<tr>
									<td><?=html_escape($plan->class_name)?></td>
									<td><?=html_escape($plan->subject_name)?></td>
									<td><?=html_escape($plan->original_name)?></td>
									<td><?=_d($plan->created_at)?></td>
									<td class="text-right">
										<a href="<?=base_url('lesson_plan/view/' . (int) $plan->id)?>" class="btn btn-primary btn-xs"><i class="fas fa-eye"></i> View</a>
										<a href="<?=base_url('lesson_plan/download/' . (int) $plan->id)?>" class="btn btn-default btn-xs"><i class="fas fa-download"></i> Download</a>
										<a href="<?=base_url('lesson_plan/edit/' . (int) $plan->id)?>" class="btn btn-info btn-xs"><i class="fas fa-edit"></i> Edit</a>
										<?=form_open('lesson_plan/delete/' . (int) $plan->id, array('class' => 'd-inline-block', 'onsubmit' => "return confirm('Delete this lesson plan?');"))?>
											<button type="submit" class="btn btn-danger btn-xs"><i class="fas fa-trash"></i> Delete</button>
										<?=form_close()?>
									</td>
								</tr>
							<?php } } ?>
						</tbody>
					</table>
				</div>
			</div>
		</section>
	</div>
</div>
