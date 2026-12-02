<?php $widget = (is_superadmin_loggedin() ? "col-md-6" : "col-md-offset-3 col-md-6"); ?>
<section class="panel">
	<header class="panel-heading">
		<h4 class="panel-title"><?=translate('select_ground')?></h4>
	</header>
	<?php echo form_open($this->uri->uri_string(), array('class' => 'validate')); ?>
	<div class="panel-body">
		<div class="row mb-sm">
			<?php if (is_superadmin_loggedin()): ?>
			<div class="col-md-6 mb-sm">
				<div class="form-group">
					<label class="control-label"><?=translate('institution')?> <span class="required">*</span></label>
					<?php
						$arrayBranch = $this->app_lib->getSelectList('branch');
						echo form_dropdown("branch_id", $arrayBranch, set_value('branch_id'), "class='form-control' required onchange='getStaffListRole(this.value, 3)'
						data-width='100%' data-plugin-selectTwo data-minimum-results-for-search='Infinity'");
					?>
				</div>
			</div>
			<?php endif; ?>
			<div class="<?php echo $widget; ?> mb-sm">
				<div class="form-group">
					<label class="control-label"><?=translate('teacher')?> <span class="required">*</span></label>
					<?php
						$arrayStaff = $this->app_lib->getStaffList($branch_id, 'subject_teacher');
						echo form_dropdown("staff_id", $arrayStaff, set_value('staff_id'), "class='form-control' id='staff_id' onchange='getSectionByClass(this.value,0)'
						required data-plugin-selectTwo data-width='100%' data-minimum-results-for-search='Infinity' ");
					?>
				</div>
			</div>
		</div>
	</div>
	<footer class="panel-footer">
		<div class="row">
			<div class="col-md-offset-10 col-md-2">
				<button type="submit" class="btn btn btn-default btn-block"> <i class="fas fa-filter"></i> <?=translate('filter')?></button>
			</div>
		</div>
	</footer>
	<?php echo form_close();?>
</section>

<?php if(isset($timetables)): ?>
	<section class="panel appear-animation mt-sm" data-appear-animation="<?php echo $global_config['animations'];?>" data-appear-animation-delay="100">
		<header class="panel-heading">
			<div class="panel-btn">
				<button onclick="fn_printElem('printResult')" class="btn btn-default btn-circle icon"><i class="fas fa-print"></i></button>
			</div>
			<h4 class="panel-title"><i class="fas fa-user-clock"></i> <?=translate('schedule') . " " . translate('list')?></h4>
		</header>
		<div class="panel-body">
			<div id="teacher_schedule_calendar"></div>
			<?php if (count($timetables) === 0) {
				echo '<div class="alert alert-subl mt-md text-center"><strong>Oops!</strong> No Schedule Was Made !</div>';
			} ?>
		</div>
	</section>
	

<?php
$dayOffsets = array(
	'monday' => 0,
	'tuesday' => 1,
	'wednesday' => 2,
	'thursday' => 3,
	'friday' => 4,
	'saturday' => 5,
	'sunday' => 6,
);
$weekStart = strtotime('monday this week');
$calendarEvents = array();
if (isset($timetables)) {
	foreach ($timetables as $timetable) {
		$eventDate = date('Y-m-d', strtotime('+' . $dayOffsets[strtolower($timetable->day)] . ' days', $weekStart));
		$isBreak = (int) $timetable->break === 1;
		$subjectName = $isBreak ? 'BREAK' : get_type_name_by_id('subject', $timetable->subject_id);
		$className = $isBreak ? '' : get_type_name_by_id('class', $timetable->class_id);
		$sectionName = $isBreak ? '' : get_type_name_by_id('section', $timetable->section_id);
		$teacherName = $isBreak ? '' : get_type_name_by_id('staff', $timetable->teacher_id);
		$room = !empty($timetable->class_room) ? $timetable->class_room : '';
		$calendarEvents[] = array(
			'title' => $subjectName,
			'start' => $eventDate . 'T' . $timetable->time_start,
			'end' => $eventDate . 'T' . $timetable->time_end,
			'description' => $teacherName,
			'class_name' => $className,
			'section_name' => $sectionName,
			'room' => $room,
			'className' => $isBreak ? 'schedule-break' : 'schedule-subject',
		);
	}
}
?>
<script type="application/javascript">
	(function($) {
		"use strict";
		$('#teacher_schedule_calendar').fullCalendar({
			defaultView: 'agendaWeek',
			firstDay: 1,
			height: 720,
			header: {
				left: 'prev,next today',
				center: 'title',
				right: 'agendaWeek,listWeek'
			},
			allDaySlot: false,
			nowIndicator: true,
			eventLimit: true,
			events: <?=json_encode($calendarEvents)?>,
			eventRender: function(event, element) {
			var title = element.find('.fc-title');
			if (event.class_name || event.section_name) {
				title.append('<br><small>Class: ' + $('<div>').text(event.class_name + (event.section_name ? ' - ' + event.section_name : '')).html() + '</small>');
			}
			if (event.description) {
				title.append('<br><small><?=translate('teacher')?>: ' + $('<div>').text(event.description).html() + '</small>');
			}
			if (event.room) {
				title.append('<br><small><?=translate('class_room')?>: ' + $('<div>').text(event.room).html() + '</small>');
			}
		}
		});
	})(jQuery);
</script>
	<div class="zoom-anim-dialog modal-block modal-block-primary mfp-hide" id="modal">
		<section class="panel">
			<div class="panel-heading">
				<h4 class="panel-title">
					<i class="fas fa-pen-nib"></i> <?=translate('schedule') . ' ' . translate('edit')?>
				</h4>
			</div>
			<?php echo form_open('timetable/update_classwise', array('target' => '_blank', 'class' => ' validate')); ?>
			<div class="panel-body">
				<div class="form-group mt-sm mb-lg">
					<label class="control-label"><?=translate('day')?> <span class="required">*</span></label>
					<?php
						$arrayDay = array(
							"sunday" => "Sunday",
							"monday" => "Monday",
							"tuesday" => "Tuesday",
							"wednesday" => "Wednesday",
							"thursday" => "Thursday",
							"friday" => "Friday",
							"saturday" => "Saturday"
						);
						echo form_dropdown("day", $arrayDay, set_value('day'), "class='form-control' required
						data-plugin-selectTwo data-width='100%' data-minimum-results-for-search='Infinity' ");
					?>
				</div>
				<?php 
					$data = array(
						'branch_id' => $branch_id,
						'class_id' => $class_id,
						'section_id' => $section_id
					);
					echo form_hidden($data);
				?>
			</div>
			<footer class="panel-footer">
				<div class="text-right">
					<button type="submit" id="submit" class="btn btn-default"><?=translate('done')?></button>
					<button class="btn btn-default modal-dismiss"><?=translate('cancel')?></button>
				</div>
			</footer>
			<?php echo form_close();?>
		</section>
	</div>
<?php endif;?>