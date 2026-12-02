<section class="panel">
	<header class="panel-heading">
		<h4 class="panel-title">
			<i class="fas fa-user-clock"></i> <?=translate('schedule') . " " . translate('list');?>
		</h4>
		<div class="panel-btn">
			<button onclick="fn_printElem('printResult')" class="btn btn-default btn-circle icon"><i class="fas fa-print"></i></button>
		</div>
	</header>
	<div class="panel-body">
		<?php $timetables = isset($timetables) ? $timetables : array(); ?>
		<div id="class_schedule_calendar"></div>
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
foreach ($timetables as $timetable) {
	$eventDate = date('Y-m-d', strtotime('+' . $dayOffsets[strtolower($timetable->day)] . ' days', $weekStart));
	$isBreak = (int) $timetable->break === 1;
	$subjectName = $isBreak ? 'BREAK' : get_type_name_by_id('subject', $timetable->subject_id);
	$teacherName = $isBreak ? '' : get_type_name_by_id('staff', $timetable->teacher_id);
	$room = !empty($timetable->class_room) ? $timetable->class_room : '';
	$calendarEvents[] = array(
		'title' => $subjectName,
		'start' => $eventDate . 'T' . $timetable->time_start,
		'end' => $eventDate . 'T' . $timetable->time_end,
		'description' => $teacherName,
		'room' => $room,
		'className' => $isBreak ? 'schedule-break' : 'schedule-subject',
	);
}
?>
<script type="application/javascript">
	(function($) {
		"use strict";
		$('#class_schedule_calendar').fullCalendar({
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
			if (event.description) {
				element.find('.fc-title').append('<br><small><?=translate('teacher')?>: ' + $('<div>').text(event.description).html() + '</small>');
			}
			if (event.room) {
				element.find('.fc-title').append('<br><small><?=translate('class_room')?>: ' + $('<div>').text(event.room).html() + '</small>');
			}
		}
		});
	})(jQuery);
</script>