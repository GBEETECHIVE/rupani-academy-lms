<div class="row">
	<div class="col-md-12">
		<section class="panel">
			<header class="panel-heading">
				<h4 class="panel-title"><?=html_escape($plan->original_name)?></h4>
			</header>
			<div class="panel-body">
				<p><strong>Class:</strong> <?=html_escape(get_type_name_by_id('class', $plan->class_id))?></p>
				<p><strong>Subject:</strong> <?=html_escape($plan->subject_name)?></p>
				<?php if ($can_preview) { ?>
					<iframe src="<?=base_url('lesson_plan/preview/' . (int) $plan->id)?>" title="Lesson plan PDF preview" style="width:100%;height:75vh;border:1px solid #ddd;"></iframe>
				<?php } else { ?>
					<div class="alert alert-info">Preview is not available for this file type. Download the file to view it.</div>
				<?php } ?>
				<a href="<?=base_url('lesson_plan/download/' . (int) $plan->id)?>" class="btn btn-primary"><i class="fas fa-download"></i> Download</a>
				<a href="<?=base_url('lesson_plan')?>" class="btn btn-default">Back to My Lesson Plans</a>
			</div>
		</section>
	</div>
</div>
