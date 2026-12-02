<div class="row">
	<div class="col-md-12">
		<section class="panel">
			<?=form_open_multipart($this->uri->uri_string(), array('class' => 'form-horizontal form-bordered'))?>
				<header class="panel-heading">
					<h4 class="panel-title"><?=$plan ? 'Edit Lesson Plan' : 'Upload Lesson Plan'?></h4>
				</header>
				<div class="panel-body">
					<div class="form-group">
						<label class="col-md-3 control-label">Class Name <span class="required">*</span></label>
						<div class="col-md-6">
							<?=form_dropdown('class_id', $classes, set_value('class_id', $plan ? $plan->class_id : ''), 'class="form-control" id="class_id" required data-plugin-selectTwo data-width="100%"')?>
						</div>
					</div>
					<div class="form-group">
						<label class="col-md-3 control-label">Subject Name <span class="required">*</span></label>
						<div class="col-md-6">
							<?php
								$subjectOptions = array('' => $classID ? translate('select') : translate('select_class_first'));
								foreach ($subjects as $subject) {
									$subjectOptions[$subject['id']] = $subject['name'];
								}
							?>
							<?=form_dropdown('subject_id', $subjectOptions, set_value('subject_id', $plan ? $plan->subject_id : ''), 'class="form-control" id="subject_id" required data-plugin-selectTwo data-width="100%"')?>
						</div>
					</div>
					<div class="form-group">
						<label class="col-md-3 control-label">Lesson Plan File <?=$plan ? '' : '<span class="required">*</span>'?></label>
						<div class="col-md-6">
							<div class="fileupload fileupload-new" data-provides="fileupload">
								<div class="input-append">
									<div class="uneditable-input"><i class="fas fa-file fileupload-exists"></i> <span class="fileupload-preview"></span></div>
									<span class="btn btn-default btn-file">
										<span class="fileupload-new">Select file</span>
										<span class="fileupload-exists">Change</span>
										<input type="file" name="lesson_file" accept=".pdf,.doc,.docx,.ppt,.pptx" <?=$plan ? '' : 'required'?>>
									</span>
									<a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Remove</a>
								</div>
							</div>
							<p class="help-block">Allowed formats: PDF, DOC, DOCX, PPT, PPTX. Maximum size: 10 MB.</p>
							<?php if ($plan) { ?><p>Current file: <?=html_escape($plan->original_name)?>. Leave the upload empty to keep it.</p><?php } ?>
						</div>
					</div>
				</div>
				<footer class="panel-footer">
					<div class="row">
						<div class="col-md-offset-3 col-md-6">
							<button type="submit" class="btn btn-primary">Save</button>
							<a href="<?=base_url('lesson_plan')?>" class="btn btn-default">Cancel</a>
						</div>
					</div>
				</footer>
			<?=form_close()?>
		</section>
	</div>
</div>
<script>
(function($) {
	$('#class_id').on('change', function() {
		var classID = $(this).val();
		var $subjects = $('#subject_id');
		$subjects.html('<option value="">' + (classID ? 'Loading subjects...' : '<?=html_escape(translate('select_class_first'))?>') + '</option>').trigger('change');
		if (!classID) {
			return;
		}
		$.getJSON('<?=base_url('lesson_plan/subjects/')?>' + encodeURIComponent(classID))
			.done(function(subjects) {
				$subjects.empty().append($('<option>').val('').text('<?=html_escape(translate('select'))?>'));
				$.each(subjects, function(_, subject) {
					$subjects.append($('<option>').val(subject.id).text(subject.name));
				});
				$subjects.trigger('change');
			})
			.fail(function() {
				$subjects.html('<option value="">Unable to load subjects</option>').trigger('change');
			});
	});
})(jQuery);
</script>
