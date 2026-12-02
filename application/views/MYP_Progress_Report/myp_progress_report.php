<?php
$student = isset($stu) && is_array($stu) ? $stu : array();
$reportStudent = array(
    'name' => isset($student['fullname']) ? $student['fullname'] : '',
    'class' => isset($student['class_name']) ? $student['class_name'] : '',
    'section' => isset($student['section_name']) ? $student['section_name'] : '',
    'admission' => isset($student['register_no']) ? $student['register_no'] : '',
    'school' => isset($student['school_name']) ? $student['school_name'] : '',
    'class_id' => isset($student['class_id']) ? (int) $student['class_id'] : '',
    'section_id' => isset($student['section_id']) ? (int) $student['section_id'] : '',
    'student_id' => isset($student['student_id']) ? (int) $student['student_id'] : '',
);
$mypClasses = isset($myp_classes) && is_array($myp_classes) ? $myp_classes : array();
$mypEndpoints = isset($myp_endpoints) && is_array($myp_endpoints) ? $myp_endpoints : array();
?>
<style>
#myp-progress{--myp-bg:#f4f6fb;--myp-card:#fff;--myp-text:#1b2430;--myp-muted:#667085;--myp-border:#d9dfea;--myp-accent:#2f5bea;--myp-shadow:0 5px 18px rgba(27,36,48,.06);color:var(--myp-text)}
#myp-progress *{box-sizing:border-box}
#myp-progress .myp-heading{display:flex;align-items:center;gap:12px;margin-bottom:16px}
#myp-progress .myp-icon{display:grid;place-items:center;width:42px;height:42px;border-radius:11px;background:#e9efff;color:var(--myp-accent);font-size:19px}
#myp-progress .myp-heading h2{margin:0;font-size:20px;color:var(--myp-text)}
#myp-progress .myp-heading p{margin:3px 0 0;color:var(--myp-muted);font-size:12px}
#myp-progress .myp-heading .myp-actions{margin-left:auto;display:flex;gap:8px;flex-wrap:wrap}
#myp-progress .myp-card{background:var(--myp-card);border:1px solid var(--myp-border);border-radius:10px;padding:16px;margin-bottom:14px;box-shadow:var(--myp-shadow)}
#myp-progress .myp-card h3{margin:0 0 12px;padding-bottom:8px;border-bottom:1px solid var(--myp-border);font-size:15px;color:#23438e}
#myp-progress .myp-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px}
#myp-progress label.myp-field{display:flex;flex-direction:column;gap:5px;color:var(--myp-muted);font-size:12px;font-weight:600}
#myp-progress input,#myp-progress select,#myp-progress textarea{width:100%;min-height:36px;border:1px solid var(--myp-border);border-radius:7px;padding:7px 9px;background:#fff;color:var(--myp-text);font:inherit}
#myp-progress textarea{min-height:62px;resize:vertical}
#myp-progress input:focus,#myp-progress select:focus,#myp-progress textarea:focus{border-color:var(--myp-accent);outline:2px solid rgba(47,91,234,.13)}
#myp-progress input[readonly]{background:#f7f8fb;color:#566174}
#myp-progress .myp-radio-group{display:flex;gap:12px;flex-wrap:wrap;padding:8px 0}
#myp-progress .myp-radio{display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:400}
#myp-progress .myp-radio input{width:auto;min-height:0}
#myp-progress .myp-table-wrap{overflow:auto}
#myp-progress table{width:100%;min-width:560px;border-collapse:collapse}
#myp-progress th,#myp-progress td{border:1px solid var(--myp-border);padding:5px;text-align:left;vertical-align:top}
#myp-progress th{background:#f5f7fc;color:#596579;font-size:11px;font-weight:700}
#myp-progress td input,#myp-progress td select,#myp-progress td textarea{border-color:transparent;background:transparent}
#myp-progress .myp-row-actions{white-space:nowrap;width:40px}
#myp-progress .myp-subject-group{margin-bottom:16px;padding:14px;border:1px solid var(--myp-border);border-radius:8px;background:#fbfcff}
#myp-progress .myp-subject-group h4{margin:14px 0 8px;font-size:13px;color:#23438e}
#myp-progress .myp-subject-title{max-width:460px;margin-bottom:12px}
#myp-progress .myp-engagement-legend{display:flex;gap:14px;flex-wrap:wrap;margin:8px 0;color:var(--myp-muted);font-size:12px}
#myp-progress .myp-engagement-legend strong{color:var(--myp-text)}
#myp-progress .myp-performance-table{min-width:1050px}
#myp-progress .myp-service-matrix{min-width:1100px}
#myp-progress .myp-service-matrix textarea{min-width:130px;min-height:72px}
#myp-progress .myp-bar{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:12px}
#myp-progress .myp-btn{display:inline-flex;align-items:center;gap:6px;border:1px solid var(--myp-accent);border-radius:7px;padding:8px 12px;background:var(--myp-accent);color:#fff;font-size:13px;font-weight:600;cursor:pointer}
#myp-progress .myp-btn:hover{background:#2449c4;color:#fff}
#myp-progress .myp-btn.myp-ghost{background:#fff;color:var(--myp-accent)}
#myp-progress .myp-btn.myp-remove{border-color:var(--myp-border);background:#fff;color:#667085;padding:4px 8px}
#myp-progress .myp-notice{margin:0 0 14px;padding:10px 12px;border-radius:7px;background:#eff5ff;color:#39527e;font-size:12px}
#myp-progress .myp-notice.myp-error{background:#fff0f0;color:#a12626}
@media(max-width:700px){#myp-progress .myp-heading{align-items:flex-start;flex-wrap:wrap}#myp-progress .myp-heading .myp-actions{width:100%;margin-left:0}}
</style>

<div id="myp-progress">
    <div class="myp-heading">
        <div class="myp-icon"><i class="fas fa-chart-line"></i></div>
        <div>
            <h2>MYP Progress Report</h2>
            <p>Middle Years Programme · Student achievement report</p>
        </div>
        <div class="myp-actions">
            <button type="button" class="myp-btn myp-ghost" id="myp-generate"><i class="fas fa-file-alt"></i> Generate report</button>
        </div>
    </div>
    <div class="myp-notice">
        Select a class, section, and student. Student, attendance, and assigned teacher details are loaded from the current school session.
    </div>
    <div class="myp-notice myp-error" id="myp-data-error" style="display:none" role="alert"></div>
    <div id="myp-form"></div>
</div>

<script>
(function($) {
    'use strict';
    var student = <?=json_encode($reportStudent, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)?>;
    var classOptions = <?=json_encode($mypClasses, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)?>;
    var endpoints = <?=json_encode($mypEndpoints, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)?>;
    var generateReportUrl = <?=json_encode($myp_generate_report_url, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)?>;
    var loadedStudentID = '';
    var levels = ['L1', 'L2', 'L3', 'L4'];
    var boundaries = [
        {grade: 1, lower: 0, upper: 5}, {grade: 2, lower: 6, upper: 9},
        {grade: 3, lower: 10, upper: 14}, {grade: 4, lower: 15, upper: 18},
        {grade: 5, lower: 19, upper: 23}, {grade: 6, lower: 24, upper: 27},
        {grade: 7, lower: 28, upper: 32}
    ];
    var engagementAttributes = [
        {option:'A', attribute:'Always'}, {option:'O', attribute:'Often'},
        {option:'S', attribute:'Sometimes'}, {option:'R', attribute:'Rarely'},
        {option:'N', attribute:'Never'}
    ];
    var sections = [
        {id:'student', title:'Student Records', kind:'form', fields:[
            ['class','Class','database-select'], ['section','Section','database-select'],
            ['name','Name of student','database-select'],
            ['dob','Date of birth','date','readonly'], ['admission','Registration No','text','readonly'],
            ['roll','Roll No','text','readonly']
        ]},
        {id:'attend', title:'Attendance Records', kind:'form', fields:[
            ['days','Total working days','number','readonly'], ['present','Present','number','readonly'],
            ['absent','Absent','number','readonly'], ['late','Late','number','readonly'],
            ['half_day','Half day','number','readonly'], ['leave','Approved leave days','number','readonly'],
            ['trips','Field trips','number']
        ]},
        {id:'sign', title:'Signatories', kind:'form', fields:[
            ['teacher','Class Teacher','text','readonly'], ['coordinator','Co-ordinator','text'], ['head','Head of School','text']
        ]},
        {id:'promo', title:'Promotion', kind:'radio', field:['status','Status',['Promoted','Conditionally Promoted','Not Promoted']]},
        {id:'r1', title:'Summary Achievement of All Subjects — Report 01', columns:[
            ['subject','Subject name','text'],['teacher','Teacher name','text'],
            ['levelA','Assessment Level (A)','number'],['levelB','Assessment Level (B)','number'],
            ['levelC','Assessment Level (C)','number'],['levelD','Assessment Level (D)','number'],
            ['total','Total','number'],['grade','Final grade','select',[1,2,3,4,5,6,7]]
        ]},
        {id:'gb1', title:'Grades and Boundaries', fixed:boundaries, columns:[
            ['grade','Grade','readonly'],['lower','Lower boundary','number'],['upper','Upper boundary','number']
        ]},
        {id:'r2', title:'Summative Assessment — Report 02', columns:[
            ['subject','Subject name','text'],['teacher','Teacher name','text'],['maximum','Max marks','number'],
            ['obtained','Obtained marks','number'],['grade','Final grade','select',['A++','A+','B++','B+','B','C','D','E','U']]
        ]},
        {id:'scheme', title:'Grading Scheme', defaults:[
            {grade:'A++',lower:95,upper:100,description:'Exceptional'},
            {grade:'A',lower:90,upper:94,description:'Outstanding'},
            {grade:'B++',lower:85,upper:89,description:'Very Good'},
            {grade:'B',lower:75,upper:84,description:'Good'}
        ], columns:[['grade','Grade name','text'],['lower','Lower limit (%)','number'],['upper','Upper limit (%)','number'],['description','Description','text']]},
        {id:'atl', title:'Approaches to Learning (ATL) — Report 03', columns:[
            ['subject','Subject / ATLs','text'],['communication','Communication','select',levels],
            ['social','Social','select',levels],['selfManagement','Self-Management','select',levels],
            ['research','Research','select',levels],['thinking','Thinking','select',levels]
        ]},
        {id:'lp', title:'Learner Profile', fixed:[
            {attribute:'Inquirers'},{attribute:'Knowledgeable'},{attribute:'Thinkers'},{attribute:'Communicators'},
            {attribute:'Principled'},{attribute:'Open-minded'},{attribute:'Caring'},{attribute:'Risk-takers'},
            {attribute:'Balanced'},{attribute:'Reflective'}
        ], columns:[['attribute','Profile attributes','readonly'],['level','Level','select',
            ['Novice / Beginning (L1)','Learner / Developing (L2)','Practitioner / Using (L3)','Expert / Sharing (L4)']]]},
        {id:'r4', title:'Subject-wise Report 04', kind:'subject-reports', columns:[
            ['criteria','Assessment criteria','textarea'],
            ['unit1','Unit 1','text'],['unit2','Unit 2','text'],['unit3','Unit 3','text'],
            ['unit4','Unit 4','text'],['unit5','Unit 5','text'],
            ['level','Achievement level','text'],['maximum','Maximum points','number']
        ], engagementColumns:[
            ['option','Rating','readonly'],
            ['attribute','Attribute','readonly']
        ], performanceColumns:[
            ['attribute','Attributes','textarea'],
            ['attitude','Attitude and Behavioral Engagement (actions, efforts and positive attitude)','textarea'],
            ['cognitive','Cognitive learner Engagement (being interested in the course matter/subject)','textarea'],
            ['emotional','Emotional Engagement (curiosity, sense of belonging, positive value)','textarea'],
            ['social','Social Engagement (Interaction with facilitators, peers and personal relationships)','textarea'],
            ['academic','Academic Engagement (Complete assigned tasks, meet deadlines)','textarea']
        ]},
        {id:'gb2', title:'Grades and Boundaries — Report 04', fixed:boundaries, columns:[
            ['grade','Grade','readonly'],['lower','Lower boundary','number'],['upper','Upper boundary','number']
        ]},
        {id:'result', title:'Result — Report 05', kind:'service-action', levels:[
            {level:'Emerging'}, {level:'Evolving'}, {level:'Consolidating'}
        ], matrixColumns:[
            ['school','Local based Service/School based Activities'],
            ['local','The Local Community'],
            ['regional','The Regional Community'],
            ['national','The National / Global Community'],
            ['project','Service can be linked to the Personal Project/subject(s)']
        ]}
    ];

    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function(character) {
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[character];
        });
    }
    function fieldMarkup(column, value, name) {
        var key = column[0], label = column[1], type = column[2], options = column[3] || [];
        var safeValue = escapeHtml(value);
        if (type === 'database-select') {
            var optionsMarkup = key === 'class' ? classOptions.map(function(option) {
                return '<option value="' + escapeHtml(option.id) + '"' +
                    (String(option.id) === String(value || '') ? ' selected' : '') + '>' +
                    escapeHtml(option.name) + '</option>';
            }).join('') : '';
            return '<select data-key="' + key + '" id="myp-' + key + '" aria-label="' + escapeHtml(label) + '"' +
                (key !== 'class' ? ' disabled' : '') + '><option value="">Select ' + escapeHtml(label) + '</option>' +
                optionsMarkup + '</select>';
        }
        if (type === 'select') {
            return '<select data-key="' + key + '" aria-label="' + escapeHtml(label) + '"><option value=""></option>' +
                options.map(function(option) {
                    var optionValue = String(option);
                    return '<option value="' + escapeHtml(optionValue) + '"' +
                        (optionValue === String(value == null ? '' : value) ? ' selected' : '') + '>' +
                        escapeHtml(optionValue) + '</option>';
                }).join('') + '</select>';
        }
        if (type === 'textarea') {
            return '<textarea data-key="' + key + '" aria-label="' + escapeHtml(label) + '">' + safeValue + '</textarea>';
        }
        return '<input data-key="' + key + '" aria-label="' + escapeHtml(label) + '" type="' +
            (type === 'readonly' ? 'text' : type) + '" value="' + safeValue + '"' +
            (type === 'readonly' || (column[3] === 'readonly') ? ' readonly' : '') + '>';
    }
    function appendRow(section, row) {
        var html = section.columns.map(function(column) {
            return '<td>' + fieldMarkup(column, row[column[0]], section.id) + '</td>';
        }).join('');
        if (!section.fixed) {
            html += '<td class="myp-row-actions"><button type="button" class="myp-btn myp-remove" data-remove aria-label="Remove row">×</button></td>';
        } else if (!section.fixed.length) {
            html += '<td></td>';
        }
        var body = document.querySelector('#myp-section-' + section.id + ' tbody');
        body.insertAdjacentHTML('beforeend', '<tr>' + html + '</tr>');
    }
    function subjectTableRow(columns, row, tableName, removable) {
        var html = columns.map(function(column) {
            return '<td>' + fieldMarkup(column, row[column[0]], 'r4') + '</td>';
        }).join('');
        if (removable) {
            html += '<td class="myp-row-actions"><button type="button" class="myp-btn myp-remove" data-remove-subject-row aria-label="Remove row">×</button></td>';
        }
        return '<tr data-subject-row="' + tableName + '">' + html + '</tr>';
    }
    function subjectTableMarkup(columns, tableName, rows, removable, className) {
        var header = columns.map(function(column) {
            return '<th>' + escapeHtml(column[1]) + '</th>';
        }).join('');
        return '<div class="myp-table-wrap"><table' + (className ? ' class="' + className + '"' : '') +
            '><thead><tr>' + header + (removable ? '<th aria-label="Actions"></th>' : '') +
            '</tr></thead><tbody data-subject-table="' + tableName + '">' +
            rows.map(function(row) { return subjectTableRow(columns, row, tableName, removable); }).join('') +
            '</tbody></table></div>' +
            (removable ? '<div class="myp-bar"><button type="button" class="myp-btn myp-ghost" data-add-subject-row="' +
                tableName + '">+ Add row</button></div>' : '');
    }
    function appendSubjectGroup(section, subject) {
        var engagement = section.engagementColumns;
        var performance = section.performanceColumns;
        var html = '<div class="myp-subject-group">' +
            '<div class="myp-subject-title"><label class="myp-field">Subject name' +
            '<input data-subject-name type="text" aria-label="Subject name" value="' +
            escapeHtml(subject.subject || '') + '"></label></div>' +
            '<h4>Assessment Criteria</h4>' +
            subjectTableMarkup(section.columns, 'criteria', subject.criteria || [{}], true) +
            '<h4>Personal Engagement Attributes</h4>' +
            '<div class="myp-engagement-legend"><span><strong>A</strong> Always</span><span><strong>O</strong> Often</span>' +
            '<span><strong>S</strong> Sometimes</span><span><strong>R</strong> Rarely</span><span><strong>N</strong> Never</span></div>' +
            subjectTableMarkup(engagement, 'engagement', engagementAttributes.map(function(attribute, index) {
                return {option:attribute.option, attribute:attribute.attribute};
            }), false) +
            '<h4>Student Performance in Subject</h4>' +
            subjectTableMarkup(performance, 'performance', [subject.performance || {}], false, 'myp-performance-table') +
            '<div class="myp-bar"><button type="button" class="myp-btn myp-remove" data-remove-subject>Remove subject</button></div>' +
            '</div>';
        document.querySelector('#myp-section-' + section.id + ' [data-subject-groups]').insertAdjacentHTML('beforeend', html);
    }
    function buildSubjectReports(section) {
        var html = '<section class="myp-card" id="myp-section-' + section.id + '">' +
            '<h3>' + escapeHtml(section.title) + '</h3><div data-subject-groups></div>' +
            '<div class="myp-bar"><button type="button" class="myp-btn myp-ghost" data-add-subject>+ Add subject</button></div></section>';
        document.querySelector('#myp-form').insertAdjacentHTML('beforeend', html);
        appendSubjectGroup(section, {});
    }
    function buildServiceAction(section) {
        var html = '<section class="myp-card" id="myp-section-' + section.id + '">' +
            '<h3>' + escapeHtml(section.title) + '</h3><p class="myp-notice">' +
            'Enter service/action details in the matrix. The levels and column headings are fixed.</p>' +
            '<div class="myp-table-wrap"><table class="myp-service-matrix"><thead><tr><th>Level</th>' +
            section.matrixColumns.map(function(column) {
                return '<th>' + escapeHtml(column[1]) + '</th>';
            }).join('') + '</tr></thead><tbody>' +
            section.levels.map(function(level) {
                return '<tr><th>' + escapeHtml(level.level) + '</th>' +
                    section.matrixColumns.map(function(column) {
                        var savedRow = (section.values || []).filter(function(row) {
                            return row.level === level.level;
                        })[0] || {};
                        return '<td><textarea data-key="' + escapeHtml(column[0]) +
                            '" aria-label="' + escapeHtml(level.level + ' - ' + column[1]) + '">' +
                            escapeHtml(savedRow[column[0]] || '') + '</textarea></td>';
                    }).join('') + '</tr>';
            }).join('') + '</tbody></table></div></section>';
        document.querySelector('#myp-form').insertAdjacentHTML('beforeend', html);
    }
    function buildSection(section) {
        if (section.kind === 'subject-reports') {
            buildSubjectReports(section);
            return;
        }
        if (section.kind === 'service-action') {
            buildServiceAction(section);
            return;
        }
        var html = '<section class="myp-card" id="myp-section-' + section.id + '"><h3>' + escapeHtml(section.title) + '</h3>';
        if (section.kind === 'form') {
            html += '<div class="myp-grid">' + section.fields.map(function(field) {
                var value = student[field[0]] || '';
                if (field[0] === 'class') value = student.class_id || '';
                if (field[0] === 'section') value = student.section_id || '';
                if (field[0] === 'name') value = student.student_id || '';
                var type = field[2];
                var inputColumn = [field[0],field[1],type];
                if (field[3] === 'readonly') inputColumn[2] = 'readonly';
                if (type === 'select') {
                    inputColumn[2] = 'select';
                    inputColumn[3] = field[3];
                }
                return '<label class="myp-field">' + escapeHtml(field[1]) + fieldMarkup(inputColumn, value, section.id) + '</label>';
            }).join('') + '</div>';
        } else if (section.kind === 'radio') {
            html += '<div class="myp-radio-group">' + section.field[2].map(function(option) {
                return '<label class="myp-radio"><input type="radio" name="myp-' + section.id + '" data-key="' +
                    section.field[0] + '" value="' + escapeHtml(option) + '"> ' + escapeHtml(option) + '</label>';
            }).join('') + '</div>';
        } else {
            html += '<div class="myp-table-wrap"><table><thead><tr>' +
                section.columns.map(function(column) { return '<th>' + escapeHtml(column[1]) + '</th>'; }).join('') +
                (section.fixed ? '' : '<th aria-label="Actions"></th>') + '</tr></thead><tbody></tbody></table></div>';
            if (!section.fixed) {
                html += '<div class="myp-bar"><button type="button" class="myp-btn myp-ghost" data-add>+ Add row</button></div>';
            }
        }
        html += '</section>';
        document.querySelector('#myp-form').insertAdjacentHTML('beforeend', html);
        if (section.columns) {
            (section.fixed || section.defaults || [{}]).forEach(function(row) { appendRow(section, row); });
        }
    }
    function collectSection(section) {
        var root = document.querySelector('#myp-section-' + section.id);
        if (section.kind === 'subject-reports') {
            return Array.prototype.map.call(root.querySelectorAll('.myp-subject-group'), function(group) {
                var subject = {subject:group.querySelector('[data-subject-name]').value};
                ['criteria','engagement'].forEach(function(tableName) {
                    subject[tableName] = Array.prototype.map.call(
                        group.querySelectorAll('[data-subject-table="' + tableName + '"] tr'),
                        function(row) {
                            var values = {};
                            Array.prototype.forEach.call(row.querySelectorAll('[data-key]'), function(input) {
                                values[input.getAttribute('data-key')] = input.value;
                            });
                            return values;
                        }
                    );
                });
                subject.performance = {};
                Array.prototype.forEach.call(
                    group.querySelectorAll('[data-subject-table="performance"] [data-key]'),
                    function(input) {
                        subject.performance[input.getAttribute('data-key')] = input.value;
                    }
                );
                return subject;
            });
        }
        if (section.kind === 'service-action') {
            return section.levels.map(function(level) {
                var values = {level:level.level};
                var row = root.querySelectorAll('tbody tr')[section.levels.indexOf(level)];
                section.matrixColumns.forEach(function(column) {
                    values[column[0]] = row.querySelector('[data-key="' + column[0] + '"]').value;
                });
                return values;
            });
        }
        if (section.kind === 'form') {
            var values = {};
            section.fields.forEach(function(field) {
                var input = root.querySelector('[data-key="' + field[0] + '"]');
                values[field[0]] = input ? input.value : '';
            });
            return values;
        }
        if (section.kind === 'radio') {
            var selected = root.querySelector('input[type="radio"]:checked');
            var result = {};
            result[section.field[0]] = selected ? selected.value : '';
            return result;
        }
        return Array.prototype.map.call(root.querySelectorAll('tbody tr'), function(row) {
            var values = {};
            Array.prototype.forEach.call(row.querySelectorAll('[data-key]'), function(input) {
                values[input.getAttribute('data-key')] = input.value;
            });
            return values;
        });
    }
    function hasValue(value) {
        return String(value == null ? '' : value).trim() !== '';
    }
    function showDataError(message) {
        var box = document.querySelector('#myp-data-error');
        box.textContent = message || '';
        box.style.display = message ? 'block' : 'none';
    }
    function requestData(url, values) {
        return $.getJSON(url, values).fail(function() {
            showDataError('Could not load the selected records. Check your connection and try again.');
        });
    }
    function fillSelect(select, rows, placeholder, selectedValue) {
        select.innerHTML = '';
        select.add(new Option(placeholder, ''));
        rows.forEach(function(row) {
            var option = new Option(row.name || row.fullname, row.id);
            if (row.fullname) option.dataset.fullname = row.fullname;
            select.add(option);
        });
        select.disabled = rows.length === 0;
        if (selectedValue) select.value = String(selectedValue);
    }
    function resetStudentDetails() {
        loadedStudentID = '';
        ['dob','admission','roll'].forEach(function(key) {
            document.querySelector('#myp-section-student [data-key="' + key + '"]').value = '';
        });
        ['days','present','absent','late','half_day','leave'].forEach(function(key) {
            document.querySelector('#myp-section-attend [data-key="' + key + '"]').value = '';
        });
        document.querySelector('#myp-section-sign [data-key="teacher"]').value = '';
    }
    function loadStudentDetails(studentID, classID, sectionID) {
        showDataError('');
        return requestData(endpoints.student_details, {
            student_id:studentID, class_id:classID, section_id:sectionID
        }).done(function(details) {
            if (
                document.querySelector('#myp-class').value !== String(classID) ||
                document.querySelector('#myp-section').value !== String(sectionID) ||
                document.querySelector('#myp-name').value !== String(studentID)
            ) return;
            if (details.error) {
                showDataError(details.error);
                return;
            }
            document.querySelector('#myp-section-student [data-key="dob"]').value = details.birthday || '';
            document.querySelector('#myp-section-student [data-key="admission"]').value = details.register_no || '';
            document.querySelector('#myp-section-student [data-key="roll"]').value = details.roll || '';
            Object.keys(details.attendance || {}).forEach(function(key) {
                var field = document.querySelector('#myp-section-attend [data-key="' + key + '"]');
                if (field) field.value = details.attendance[key];
            });
            document.querySelector('#myp-section-sign [data-key="teacher"]').value = details.teacher_name || '';
            loadedStudentID = String(studentID);
        });
    }
    function loadSections(classID, selectedSectionID, selectedStudentID) {
        var sectionSelect = document.querySelector('#myp-section-student [data-key="section"]');
        var studentSelect = document.querySelector('#myp-section-student [data-key="name"]');
        fillSelect(sectionSelect, [], 'Select section');
        fillSelect(studentSelect, [], 'Select student');
        resetStudentDetails();
        if (!classID) return $.Deferred().resolve().promise();
        showDataError('');
        return requestData(endpoints.sections, {class_id:classID}).done(function(rows) {
            if (document.querySelector('#myp-class').value !== String(classID)) return;
            fillSelect(sectionSelect, rows, 'Select section', selectedSectionID);
            if (selectedSectionID) {
                loadStudents(classID, selectedSectionID, selectedStudentID);
            }
        });
    }
    function loadStudents(classID, sectionID, selectedStudentID) {
        var studentSelect = document.querySelector('#myp-section-student [data-key="name"]');
        fillSelect(studentSelect, [], 'Select student');
        resetStudentDetails();
        if (!classID || !sectionID) return;
        showDataError('');
        requestData(endpoints.students, {class_id:classID, section_id:sectionID}).done(function(rows) {
            if (
                document.querySelector('#myp-class').value !== String(classID) ||
                document.querySelector('#myp-section').value !== String(sectionID)
            ) return;
            rows.forEach(function(row) {
                row.name = row.fullname + (row.register_no ? ' (' + row.register_no + ')' : '');
            });
            fillSelect(studentSelect, rows, 'Select student', selectedStudentID);
            if (selectedStudentID) {
                loadStudentDetails(selectedStudentID, classID, sectionID);
            }
        });
    }
    function createReport() {
        var data = {};
        sections.forEach(function(section) { data[section.id] = collectSection(section); });
        var info = data.student;
        var classSelect = document.querySelector('#myp-section-student [data-key="class"]');
        var sectionSelect = document.querySelector('#myp-section-student [data-key="section"]');
        var nameSelect = document.querySelector('#myp-section-student [data-key="name"]');
        info.class = classSelect.selectedOptions.length ? classSelect.selectedOptions[0].text : '';
        info.section = sectionSelect.selectedOptions.length ? sectionSelect.selectedOptions[0].text : '';
        info.name = nameSelect.selectedOptions.length ? (nameSelect.selectedOptions[0].dataset.fullname || nameSelect.selectedOptions[0].text) : '';
        info.school = student.school || '';
        if (!hasValue(info.name) || loadedStudentID !== String(nameSelect.value)) {
            showDataError('Select a class, section, and student, then wait for the database details to finish loading.');
            return;
        }
        showDataError('');
        var issued = new Date().toLocaleDateString(undefined, {day:'2-digit',month:'short',year:'numeric'});
        try {
            window.sessionStorage.setItem('myp-generated-report', JSON.stringify({
                info:info,
                sections:data,
                issued:issued
            }));
        } catch (error) {
            showDataError('Could not save the generated report in this browser. Check browser storage settings and try again.');
            return;
        }
        window.location.assign(generateReportUrl);
    }
    document.querySelector('#myp-form').addEventListener('click', function(event) {
        var target = event.target;
        var sectionRoot = target.closest('.myp-card');
        if (!sectionRoot) return;
        var section = sections.filter(function(item) {
            return sectionRoot.id === 'myp-section-' + item.id;
        })[0];
        if (target.closest('[data-add-subject]')) {
            appendSubjectGroup(section, {});
        } else if (target.closest('[data-remove-subject]')) {
            target.closest('.myp-subject-group').remove();
        } else if (target.closest('[data-add-subject-row]')) {
            var group = target.closest('.myp-subject-group');
            var tableName = target.closest('[data-add-subject-row]').getAttribute('data-add-subject-row');
            var columns = tableName === 'criteria' ? section.columns : section.engagementColumns;
            group.querySelector('[data-subject-table="' + tableName + '"]').insertAdjacentHTML(
                'beforeend',
                subjectTableRow(columns, {}, tableName, true)
            );
        } else if (target.closest('[data-remove-subject-row]')) {
            target.closest('tr').remove();
        } else if (target.closest('[data-add]')) {
            appendRow(section, {});
        } else if (target.closest('[data-remove]')) {
            target.closest('tr').remove();
        }
    });
    document.querySelector('#myp-form').addEventListener('change', function(event) {
        var target = event.target;
        if (target.id === 'myp-class') {
            loadSections(target.value);
        } else if (target.id === 'myp-section') {
            var classID = document.querySelector('#myp-class').value;
            loadStudents(classID, target.value);
        } else if (target.id === 'myp-name') {
            if (target.value) {
                resetStudentDetails();
                loadStudentDetails(
                    target.value,
                    document.querySelector('#myp-class').value,
                    document.querySelector('#myp-section').value
                );
            } else {
                resetStudentDetails();
            }
        }
    });
    document.querySelector('#myp-generate').addEventListener('click', createReport);
    sections.forEach(buildSection);
    if (!classOptions.length) {
        showDataError('No classes are available for this role in the current session.');
    } else if (student.class_id) {
        loadSections(student.class_id, student.section_id, student.student_id);
    }
})(jQuery);
</script>
