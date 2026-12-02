<?php
$timetables = isset($timetables) ? $timetables : array();
$schedule_mode = isset($schedule_mode) ? $schedule_mode : 'teacher';
$dayNames = array('monday' => 'Mon', 'tuesday' => 'Tue', 'wednesday' => 'Wed', 'thursday' => 'Thu', 'friday' => 'Fri', 'saturday' => 'Sat', 'sunday' => 'Sun');
$dayOffsets = array('monday' => 0, 'tuesday' => 1, 'wednesday' => 2, 'thursday' => 3, 'friday' => 4, 'saturday' => 5, 'sunday' => 6);
$lessons = array();
$timeRows = array();
$subjects = array();
foreach ($timetables as $timetable) {
	$day = strtolower((string) $timetable->day);
	if (!isset($dayOffsets[$day])) {
		continue;
	}
	$start = substr((string) $timetable->time_start, 0, 5);
	$end = substr((string) $timetable->time_end, 0, 5);
	$isBreak = (int) $timetable->break === 1;
	$timeRows[$start . '-' . $end] = array('start' => $start, 'end' => $end, 'break' => $isBreak);
	if (!$isBreak && !empty($timetable->subject_name)) {
		$subjects[$timetable->subject_name] = true;
	}
	$lessons[] = array(
		'day' => $day,
		'dayIndex' => $dayOffsets[$day],
		'start' => $start,
		'end' => $end,
		'subject' => $isBreak ? strtoupper(translate('break')) : (string) $timetable->subject_name,
		'teacher' => $isBreak ? '' : (string) $timetable->teacher_name,
		'className' => $isBreak ? '' : trim((string) $timetable->class_name . ' ' . (string) $timetable->section_name),
		'room' => $isBreak ? '' : (string) $timetable->class_room,
		'break' => $isBreak,
	);
}
usort($timeRows, function ($first, $second) { return strcmp($first['start'], $second['start']); });
ksort($subjects);
?>
<style>
#my_schedule_app{--ms-bg:#f4f6fa;--ms-card:#fff;--ms-text:#172033;--ms-muted:#667085;--ms-border:#e3e8f0;--ms-primary:#1769aa;--ms-soft:#e8f2fb;--ms-shadow:0 10px 28px rgba(23,32,51,.06);color:var(--ms-text);background:var(--ms-bg);padding:18px;border-radius:8px}
#my_schedule_app *{box-sizing:border-box}#my_schedule_app .ms-head{display:flex;align-items:center;gap:12px;margin-bottom:16px}.ms-brand{display:flex;align-items:center;gap:10px;font-size:20px;font-weight:700}.ms-mark{display:grid;place-items:center;width:38px;height:38px;border-radius:10px;background:#1769aa;color:#fff;font-size:15px;font-weight:800}.ms-spacer{flex:1}.ms-chip{display:inline-flex;align-items:center;background:var(--ms-soft);color:var(--ms-primary);border-radius:20px;padding:7px 12px;font-size:12px;font-weight:700}.ms-switch{display:flex;gap:6px}.ms-button{border:1px solid var(--ms-border);background:var(--ms-card);color:var(--ms-text);border-radius:7px;padding:8px 12px;cursor:pointer}.ms-button.active{background:var(--ms-primary);border-color:var(--ms-primary);color:#fff}.ms-view{display:none}.ms-view.active{display:block}.ms-grid-wrap{overflow-x:auto}.ms-grid{display:grid;grid-template-columns:90px repeat(5,minmax(150px,1fr));gap:6px;min-width:850px}.ms-header{padding:8px;text-align:center;color:var(--ms-muted);font-size:12px;font-weight:700}.ms-header small{display:block;font-weight:400;margin-top:2px}.ms-header.today{color:var(--ms-primary)}.ms-time{display:flex;align-items:center;justify-content:center;color:var(--ms-muted);font-size:11px}.ms-cell{min-height:76px;border:1px solid var(--ms-border);border-radius:8px;padding:7px;background:var(--ms-card)}.ms-card{height:100%;border-left:4px solid #1769aa;border-radius:6px;background:#e8f2fb;padding:7px;cursor:pointer}.ms-card:hover{box-shadow:0 4px 12px rgba(23,105,170,.16)}.ms-card b{display:block;font-size:12px}.ms-card small{display:block;color:var(--ms-muted);font-size:10px;margin-top:3px}.ms-break{grid-column:2/-1;min-height:34px;text-align:center;background:repeating-linear-gradient(45deg,#f7f9fc 0 8px,#e8f2fb 8px 16px);color:var(--ms-muted);border-radius:7px;padding:8px;font-size:11px;font-weight:700}.ms-free{border-style:dashed;color:#98a2b3;text-align:center;padding-top:28px;font-size:11px}.ms-summary{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px}.ms-layout{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:14px}.ms-panel{background:var(--ms-card);border:1px solid var(--ms-border);border-radius:10px;padding:14px;box-shadow:var(--ms-shadow)}.ms-panel h3{margin:0 0 10px;font-size:15px}.ms-legend{display:flex;flex-wrap:wrap;gap:6px;margin-top:12px}.ms-legend button{border:1px solid var(--ms-border);border-left:4px solid #1769aa;background:var(--ms-card);border-radius:6px;padding:5px 9px;font-size:11px;cursor:pointer}.ms-legend button.active{background:var(--ms-soft)}.ms-calendar-head{display:flex;align-items:center;gap:8px;margin-bottom:12px}.ms-calendar-head h2{flex:1;margin:0;font-size:18px}.ms-month-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:4px}.ms-month-day-name{text-align:center;color:var(--ms-muted);font-size:11px;font-weight:700;padding:5px}.ms-day{min-height:92px;border:1px solid var(--ms-border);border-radius:7px;padding:5px;cursor:pointer;overflow:hidden}.ms-day.selected{outline:2px solid var(--ms-primary)}.ms-day.today{background:var(--ms-soft);border-color:var(--ms-primary)}.ms-day-number{font-size:11px;font-weight:700}.ms-dot{display:block;background:#1769aa;color:#fff;border-radius:4px;padding:2px 5px;margin-top:4px;font-size:10px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.ms-details{margin-top:14px}.ms-detail{border-left:4px solid #1769aa;background:var(--ms-bg);border-radius:6px;padding:7px 9px;margin:6px 0;font-size:12px}.ms-detail small{display:block;color:var(--ms-muted);margin-top:3px}.ms-modal{position:fixed;inset:0;display:none;place-items:center;background:rgba(15,23,42,.55);z-index:1000;padding:16px}.ms-modal.open{display:grid}.ms-modal-box{width:100%;max-width:400px;background:#fff;border-radius:12px;padding:20px}.ms-modal-box h3{margin:0 0 10px}.ms-modal-box p{margin:7px 0;color:#667085}@media(max-width:900px){.ms-layout{grid-template-columns:1fr}}@media(max-width:640px){#my_schedule_app{padding:10px}.ms-head{flex-wrap:wrap}.ms-brand{font-size:16px}.ms-spacer{display:none}.ms-switch{width:100%}.ms-button{flex:1}.ms-month-grid{gap:3px}.ms-day{min-height:58px;padding:4px}.ms-dot{width:8px;height:8px;padding:0;border-radius:50%;font-size:0}.ms-grid{grid-template-columns:58px repeat(5,minmax(130px,1fr));min-width:720px}}
</style>
<div id="my_schedule_app">
	<div class="ms-head"><div class="ms-brand"><span class="ms-mark">TT</span><?=translate('my_timetable')?></div><span class="ms-spacer"></span><span class="ms-chip"><?=count($timetables)?> <?=translate('lessons')?></span><div class="ms-switch"><button type="button" class="ms-button active" data-ms-view="timetable">Timetable</button><?php if ($schedule_mode !== 'class') { ?><button type="button" class="ms-button" data-ms-view="calendar">Calendar</button><?php } ?></div></div>
	<?php if (empty($timetables)) { ?><div class="alert alert-subl text-center"><?=translate('information')?>: <?= $schedule_mode === 'class' ? 'No class timetable is assigned to you for this session.' : 'No teaching timetable is assigned to you for this session.' ?></div><?php } ?>
	<div class="ms-view active" data-ms-panel="timetable">
		<div class="ms-summary"><span class="ms-chip"><?= $schedule_mode === 'class' ? 'Assigned class timetable' : 'Your assigned teaching periods' ?></span><span class="ms-chip"><?=count($subjects)?> subjects</span></div>
		<div class="ms-panel ms-grid-wrap"><div class="ms-grid"><div></div><?php foreach (array('monday','tuesday','wednesday','thursday','friday') as $day) { ?><div class="ms-header" data-ms-day="<?=$day?>"><?=$dayNames[$day]?><small><?=date('j M', strtotime('monday this week +' . $dayOffsets[$day] . ' days'))?></small></div><?php } ?>
		<?php foreach ($timeRows as $timeRow) { if ($timeRow['break']) { ?><div class="ms-time"><?=$timeRow['start']?> - <?=$timeRow['end']?></div><div class="ms-break"><?=strtoupper(translate('break'))?></div><?php continue; } ?><div class="ms-time"><?=$timeRow['start']?> - <?=$timeRow['end']?></div><?php foreach (array('monday','tuesday','wednesday','thursday','friday') as $day) { $found = null; foreach ($lessons as $lesson) { if (!$lesson['break'] && $lesson['day'] === $day && $lesson['start'] === $timeRow['start'] && $lesson['end'] === $timeRow['end']) { $found = $lesson; break; } } ?><div class="ms-cell"><?php if ($found) { ?><div class="ms-card" data-ms-lesson='<?=html_escape(json_encode($found))?>'><b><?=html_escape($found['subject'])?></b><small><?=$schedule_mode === 'class' ? html_escape($found['teacher']) : html_escape($found['className'])?></small><small><?=html_escape($found['room'])?></small></div><?php } else { ?><div class="ms-free">Free</div><?php } ?></div><?php } ?><?php } ?></div></div>
		<div class="ms-legend"><?php foreach (array_keys($subjects) as $subject) { ?><button type="button" data-ms-subject="<?=html_escape($subject)?>"><?=html_escape($subject)?></button><?php } ?></div>
	</div>
	<?php if ($schedule_mode !== 'class') { ?><div class="ms-view" data-ms-panel="calendar"><div class="ms-layout"><div class="ms-panel"><div class="ms-calendar-head"><button type="button" class="ms-button" data-ms-month="-1">&lt;</button><h2 data-ms-month-title></h2><button type="button" class="ms-button" data-ms-month="1">&gt;</button><button type="button" class="ms-button" data-ms-today>Today</button></div><div class="ms-month-grid" data-ms-calendar></div></div><div class="ms-panel"><h3 data-ms-selected-title></h3><div class="ms-details" data-ms-details></div></div></div></div><?php } ?>
</div>
<div class="ms-modal" data-ms-modal><div class="ms-modal-box"><h3 data-ms-modal-title></h3><div data-ms-modal-body></div><p><button type="button" class="ms-button" data-ms-close>Close</button></p></div></div>
<script type="application/javascript">
(function($) {
	'use strict';
	var lessons = <?=json_encode($lessons, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)?>;
	var days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
	var monthDate = new Date();
	var selectedDate = new Date();
	var monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
	var dayLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
	function key(date) { return date.getFullYear() + '-' + ('0' + (date.getMonth() + 1)).slice(-2) + '-' + ('0' + date.getDate()).slice(-2); }
	function esc(value) { return $('<div>').text(value || '').html(); }
	function dayIndex(date) { return (date.getDay() + 6) % 7; }
	function lessonsFor(date) { return lessons.filter(function(lesson) { return lesson.dayIndex === dayIndex(date); }); }
	function renderDetails(date) {
		var entries = lessonsFor(date), html = '';
		$('[data-ms-selected-title]').text(date.toLocaleDateString(undefined, {weekday: 'long', day: 'numeric', month: 'long'}));
		entries.forEach(function(lesson) { html += '<div class="ms-detail"><b>' + esc(lesson.subject) + '</b><small>' + esc(lesson.start + ' - ' + lesson.end) + (lesson.room ? ' | ' + esc(lesson.room) : '') + '</small></div>'; });
		$('[data-ms-details]').html(html || '<p class="text-muted">No scheduled lessons for this day.</p>');
	}
	function renderCalendar() {
		var first = new Date(monthDate.getFullYear(), monthDate.getMonth(), 1), offset = first.getDay(), total = new Date(monthDate.getFullYear(), monthDate.getMonth() + 1, 0).getDate(), html = '';
		$('[data-ms-month-title]').text(monthNames[monthDate.getMonth()] + ' ' + monthDate.getFullYear());
		dayLabels.forEach(function(label) { html += '<div class="ms-month-day-name">' + label + '</div>'; });
		for (var blank = 0; blank < offset; blank++) { html += '<div></div>'; }
		for (var number = 1; number <= total; number++) { var date = new Date(monthDate.getFullYear(), monthDate.getMonth(), number), entries = lessonsFor(date), classes = key(date) === key(new Date()) ? ' today' : '', selected = key(date) === key(selectedDate) ? ' selected' : ''; html += '<div class="ms-day' + classes + selected + '" data-ms-date="' + key(date) + '"><span class="ms-day-number">' + number + '</span>'; entries.slice(0, 3).forEach(function(lesson) { html += '<span class="ms-dot">' + esc(lesson.subject) + '</span>'; }); html += '</div>'; }
		$('[data-ms-calendar]').html(html); renderDetails(selectedDate);
	}
	$(document).on('click', '[data-ms-view]', function() { var view = $(this).data('ms-view'); $('[data-ms-view]').removeClass('active'); $(this).addClass('active'); $('[data-ms-panel]').removeClass('active'); $('[data-ms-panel="' + view + '"]').addClass('active'); if (view === 'calendar') { renderCalendar(); } });
	$(document).on('click', '[data-ms-month]', function() { monthDate.setMonth(monthDate.getMonth() + parseInt($(this).data('ms-month'), 10)); renderCalendar(); });
	$(document).on('click', '[data-ms-today]', function() { monthDate = new Date(); selectedDate = new Date(); renderCalendar(); });
	$(document).on('click', '[data-ms-date]', function() { var parts = $(this).data('ms-date').split('-'); selectedDate = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10)); renderCalendar(); });
	$(document).on('click', '[data-ms-lesson]', function() { var lesson = $(this).data('ms-lesson'); $('[data-ms-modal-title]').text(lesson.subject); $('[data-ms-modal-body]').html('<p><b>Time:</b> ' + esc(lesson.start + ' - ' + lesson.end) + '</p><p><b>Class:</b> ' + esc(lesson.className) + '</p><p><b>Teacher:</b> ' + esc(lesson.teacher) + '</p><p><b>Room:</b> ' + esc(lesson.room) + '</p>'); $('[data-ms-modal]').addClass('open'); });
	$(document).on('click', '[data-ms-close], [data-ms-modal]', function(e) { if (e.target === this) { $('[data-ms-modal]').removeClass('open'); } });
	$(document).on('click', '[data-ms-subject]', function() { var subject = $(this).data('ms-subject'), active = $(this).hasClass('active'); $('[data-ms-subject]').removeClass('active'); $('.ms-card').each(function() { $(this).css('opacity', active || $(this).find('b').text() === subject ? '1' : '.2'); }); if (!active) { $(this).addClass('active'); } });
})(jQuery);
</script>
