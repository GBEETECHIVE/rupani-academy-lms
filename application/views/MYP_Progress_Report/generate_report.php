<style>
#myp-generated-report{--accent:#1f3864;--accent-soft:#e9eef7;--accent-line:#c7d2e4;--ink:#111;--muted:#555;color:var(--ink);font:10.5pt/1.35 Calibri,"Segoe UI",Arial,sans-serif}
#myp-generated-report *{box-sizing:border-box}
#myp-generated-report .report-actions{display:flex;gap:8px;flex-wrap:wrap;margin:0 auto 14px;max-width:210mm}
#myp-generated-report .report-button{display:inline-flex;align-items:center;gap:6px;border:1px solid #2f5bea;border-radius:7px;padding:8px 12px;background:#2f5bea;color:#fff;font:600 13px Arial,sans-serif;text-decoration:none;cursor:pointer}
#myp-generated-report .report-button:hover{background:#2449c4;color:#fff}
#myp-generated-report .report-button.ghost{background:#fff;color:#2f5bea}
#myp-generated-report .report-message{max-width:210mm;margin:0 auto 14px;padding:10px 12px;border-radius:7px;background:#eff5ff;color:#39527e;font:12px Arial,sans-serif}
#myp-generated-report .report-pages{color:var(--ink)}
#myp-generated-report .page{position:relative;width:210mm;min-height:297mm;padding:16mm 16mm 22mm;margin:8mm auto;background:#fff;box-shadow:0 2px 10px rgba(0,0,0,.2);page-break-after:always;break-after:page}
#myp-generated-report .page:last-child{page-break-after:auto;break-after:auto}
#myp-generated-report .page:before{position:absolute;top:0;left:0;right:0;height:5mm;background:var(--accent);content:""}
#myp-generated-report .footer{position:absolute;left:16mm;right:16mm;bottom:9mm;display:flex;justify-content:space-between;align-items:center;border-top:.6pt solid var(--accent-line);padding-top:2mm;color:var(--muted);font-size:8pt}
#myp-generated-report .footer .pno{color:var(--accent);font-weight:700}
#myp-generated-report h1{margin:4mm 0 1.5mm;color:var(--accent);font:700 24pt Georgia,"Times New Roman",serif;letter-spacing:.5pt;text-align:center}
#myp-generated-report h2{margin:6mm 0 2.5mm;padding-bottom:1.2mm;border-bottom:1.4pt solid var(--accent);color:var(--accent);font:700 13.5pt Georgia,"Times New Roman",serif;letter-spacing:.2pt}
#myp-generated-report h3{margin:4.5mm 0 1.5mm;color:var(--accent);font-size:11pt;letter-spacing:.3pt}
#myp-generated-report p{margin:0 0 2.6mm;text-align:justify}
#myp-generated-report .center{text-align:center}
#myp-generated-report .muted{color:var(--muted)}
#myp-generated-report .subtitle{text-align:center;font-size:11pt;font-weight:700;margin:0 0 1mm}
#myp-generated-report .subtitle.small{font-size:10.5pt;font-weight:600}
#myp-generated-report .session{text-align:center;margin:2mm 0 0;color:var(--muted);font-size:11.5pt;letter-spacing:1.5pt;text-transform:uppercase}
#myp-generated-report .crest{display:flex;align-items:center;justify-content:center;width:22mm;height:22mm;margin:6mm auto 3mm;border:1.6pt solid var(--accent);border-radius:50%;color:var(--accent);font:700 16pt Georgia,serif}
#myp-generated-report .hero-rule{width:40mm;height:1pt;margin:4mm auto 6mm;background:var(--accent)}
#myp-generated-report .field-row{display:flex;flex-wrap:wrap;justify-content:center;gap:3mm 8mm;margin:4mm 0 6mm}
#myp-generated-report .field{display:flex;align-items:baseline;gap:2mm;font-size:10.5pt}
#myp-generated-report .field .blank{display:inline-block;min-width:60mm;min-height:4mm;border-bottom:.8pt solid #333}
#myp-generated-report .mission{max-width:140mm;margin:22mm auto 0;padding:5mm 6mm;border-top:1pt solid var(--accent-line);border-bottom:1pt solid var(--accent-line);background:#fbfcfe;text-align:center}
#myp-generated-report .mission h2{margin:0 0 3mm;border:0;text-align:center;font-size:12.5pt;letter-spacing:1pt}
#myp-generated-report .mission p{margin:0;text-align:center;font-size:11pt;font-style:italic}
#myp-generated-report table{width:100%;margin:2mm 0 4mm;border-collapse:collapse;font-size:9.6pt}
#myp-generated-report th,#myp-generated-report td{border:.7pt solid #4a4a4a;padding:1.6mm 2.2mm;vertical-align:middle}
#myp-generated-report thead th{background:var(--accent-soft);color:var(--accent);font-weight:700;text-align:left;border-color:var(--accent)}
#myp-generated-report tbody th{background:#f3f5fa;font-weight:700;text-align:left}
#myp-generated-report td.c,#myp-generated-report th.c{text-align:center}
#myp-generated-report td.r,#myp-generated-report th.r{text-align:right}
#myp-generated-report .compact th,#myp-generated-report .compact td{padding:1.1mm 1.5mm;font-size:9pt}
#myp-generated-report .boundaries{width:auto;margin:3mm auto 4mm}
#myp-generated-report .boundaries th,#myp-generated-report .boundaries td{padding:1.3mm 4mm;font-size:9.4pt;text-align:center}
#myp-generated-report .promo{display:flex;flex-wrap:wrap;gap:8mm;margin:2mm 0 5mm}
#myp-generated-report .checkbox{display:inline-flex;align-items:center;justify-content:center;width:4.2mm;height:4.2mm;margin-left:2mm;border:1pt solid #000;vertical-align:middle;font-size:9pt}
#myp-generated-report .signatures{display:flex;justify-content:space-between;gap:8mm;margin-top:16mm;break-inside:avoid}
#myp-generated-report .signatures>div{flex:1;padding-top:2mm;border-top:.9pt solid #000;text-align:center;font-size:9.8pt}
#myp-generated-report .signatures strong{display:block;font-size:10.2pt}
#myp-generated-report .subject-head{display:flex;justify-content:space-between;align-items:flex-end;margin:2mm 0 4mm;padding-bottom:1.5mm;border-bottom:1.4pt solid var(--accent)}
#myp-generated-report .subject-head h2{margin:0;padding:0;border:0}
#myp-generated-report .subject-head .teacher{text-align:right;color:var(--muted);font-size:9.6pt}
#myp-generated-report .subject-head .teacher strong{color:var(--accent)}
#myp-generated-report .legend{display:flex;gap:6mm;margin:1mm 0 2.5mm;font-size:9.4pt}
#myp-generated-report .legend b{color:var(--accent)}
#myp-generated-report .performance-table{table-layout:fixed;font-size:7.2pt}
#myp-generated-report .performance-table th,#myp-generated-report .performance-table td{padding:1.2mm;text-align:center;overflow-wrap:anywhere}
#myp-generated-report .performance-table td{height:18mm;vertical-align:top}
#myp-generated-report .service-action-table{table-layout:fixed;font-size:7.2pt}
#myp-generated-report .service-action-table th,#myp-generated-report .service-action-table td{padding:1.2mm;text-align:center;overflow-wrap:anywhere}
#myp-generated-report .service-action-table td{height:12mm;vertical-align:top}
#myp-generated-report .service-guide{table-layout:fixed;font-size:7.5pt}
#myp-generated-report .service-guide th,#myp-generated-report .service-guide td{padding:1mm;text-align:center}
#myp-generated-report .service-outcomes{margin:2mm 0 3mm;padding:0;list-style:none}
#myp-generated-report .service-outcomes li{margin:.7mm 0}
#myp-generated-report .service-outcomes .checkbox{margin:0 2mm 0 0}
#myp-generated-report .global-contexts{margin:1mm 0;padding-left:6mm}
#myp-generated-report .global-contexts li{margin:.5mm 0}
#myp-generated-report .lp-table{margin-top:4mm;font:10pt Arial,sans-serif}
#myp-generated-report .lp-table th,#myp-generated-report .lp-table td{padding:2mm;border:1px solid #000;text-align:center}
#myp-generated-report .lp-table thead th{padding:5mm 2mm;background:#6b1d24;color:#fff}
#myp-generated-report .lp-table tbody th{width:22%;background:#161b33;color:#fff}
#myp-generated-report .lp-table tbody td{height:13mm}
#myp-generated-report tr.total th,#myp-generated-report tr.total td{background:var(--accent-soft);font-weight:700}
#myp-generated-report .grade-descriptors td:first-child,#myp-generated-report .grade-descriptors td:nth-child(2){text-align:center}
#myp-generated-report .service-levels{margin-top:1mm}
@media(max-width:760px){#myp-generated-report .page{width:100%;min-height:0;margin:8px 0;padding:30px 18px 70px;overflow-x:auto}#myp-generated-report .footer{left:18px;right:18px}#myp-generated-report table{min-width:650px}#myp-generated-report .report-actions,#myp-generated-report .report-message{margin-left:12px;margin-right:12px}}
@media print{
    @page{size:A4;margin:0}
    html,body,.body,.inner-wrapper,.content-body{width:auto!important;height:auto!important;min-height:0!important;margin:0!important;overflow:visible!important}
    body *{visibility:hidden!important}
    #myp-generated-report,#myp-generated-report *{visibility:visible!important}
    #myp-generated-report{position:static!important;display:block!important;width:210mm!important;margin:0!important;overflow:visible!important;background:#fff;-webkit-print-color-adjust:exact;print-color-adjust:exact}
    #myp-generated-report .report-pages{position:static!important;display:block!important;width:210mm!important;margin:0!important;overflow:visible!important}
    #myp-generated-report .report-actions,#myp-generated-report .report-message{display:none!important}
    #myp-generated-report .page{position:relative!important;display:block!important;float:none!important;width:210mm!important;height:297mm!important;min-height:297mm!important;margin:0!important;padding:16mm 16mm 22mm!important;overflow:visible!important;box-shadow:none!important;break-inside:avoid!important;break-after:page!important;page-break-inside:avoid!important;page-break-after:always!important}
    #myp-generated-report .page:last-child{break-after:auto!important;page-break-after:auto!important}
    #myp-generated-report .page{color:#17243a!important;background:#fff!important;color-adjust:exact;-webkit-print-color-adjust:exact;print-color-adjust:exact}
    #myp-generated-report .page:before{height:5mm!important;background:#1f3864!important}
    #myp-generated-report h1,#myp-generated-report h2,#myp-generated-report h3{color:#1f3864!important}
    #myp-generated-report h2{border-bottom:1.4pt solid #1f3864!important}
    #myp-generated-report table{border-collapse:collapse!important;break-inside:auto;page-break-inside:auto}
    #myp-generated-report thead{display:table-header-group}
    #myp-generated-report tr{break-inside:avoid;page-break-inside:avoid}
    #myp-generated-report thead th{border:1pt solid #1f3864!important;background:#e9eef7!important;color:#1f3864!important;font-weight:700!important}
    #myp-generated-report tbody th{background:#f3f5fa!important;color:#17243a!important}
    #myp-generated-report tbody tr:nth-child(even) td{background:#f8faff!important}
    #myp-generated-report .lp-table thead th{background:#6b1d24!important;color:#fff!important}
    #myp-generated-report .lp-table tbody th{background:#161b33!important;color:#fff!important}
    #myp-generated-report .footer{border-top:1pt solid #c7d2e4!important;color:#555!important}
    #myp-generated-report .footer .pno{color:#1f3864!important}
}
</style>

<div id="myp-generated-report">
    <div class="report-actions">
        <a class="report-button ghost" href="<?=html_escape($myp_create_report_url)?>"><i class="fas fa-arrow-left"></i> Back to report form</a>
        <button type="button" class="report-button" id="myp-print-report"><i class="fas fa-print"></i> Print report</button>
    </div>
    <div class="report-message" id="myp-report-message" role="status"></div>
    <main class="report-pages" id="myp-report-pages"></main>
</div>

<script>
(function() {
    'use strict';

    var message = document.getElementById('myp-report-message');
    var report;
    try {
        var stored = window.sessionStorage.getItem('myp-generated-report');
        if (!stored) throw new Error('No generated report was found.');
        report = JSON.parse(stored);
        if (!report || !report.info || !report.sections) throw new Error('The saved report data is invalid.');
    } catch (error) {
        message.textContent = error.message === 'No generated report was found.'
            ? 'No generated report was found. Return to the report form and generate a report first.'
            : 'Could not load the generated report. Return to the report form and generate it again.';
        document.getElementById('myp-print-report').disabled = true;
        return;
    }

    var info = report.info;
    var sections = report.sections;
    var issued = report.issued || '';
    var school = info.school || 'Rupani Academy';
    var year = String(new Date().getFullYear());
    var output = document.getElementById('myp-report-pages');

    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function(character) {
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[character];
        });
    }
    function hasValue(value) {
        return String(value == null ? '' : value).trim() !== '';
    }
    function cell(value) {
        return hasValue(value) ? escapeHtml(value).replace(/\n/g, '<br>') : '&nbsp;';
    }
    function rows(id) {
        return Array.isArray(sections[id]) ? sections[id] : [];
    }
    function page(content, number) {
        return '<section class="page">' + content + footer(number) + '</section>';
    }
    function footer(number) {
        return '<div class="footer"><span>' + escapeHtml(school) +
            ' · IB MYP Learner\'s Progress Report · ' + year +
            '</span><span class="pno">Page ' + number + '</span></div>';
    }
    function table(headers, dataRows, className) {
        var header = headers.map(function(item) {
            return '<th' + (item.className ? ' class="' + item.className + '"' : '') +
                (item.style ? ' style="' + item.style + '"' : '') + '>' + escapeHtml(item.label) + '</th>';
        }).join('');
        var body = dataRows.length ? dataRows.join('') :
            '<tr><td class="center" colspan="' + headers.length + '">&nbsp;</td></tr>';
        return '<table' + (className ? ' class="' + className + '"' : '') +
            '><thead><tr>' + header + '</tr></thead><tbody>' + body + '</tbody></table>';
    }
    function dataTable(id, columns, className, includeEmpty) {
        var visible = rows(id).filter(function(row) {
            return columns.some(function(column) { return hasValue(row[column[0]]); });
        });
        if (!visible.length && !includeEmpty) return '';
        var rendered = visible.map(function(row) {
            return '<tr>' + columns.map(function(column) {
                return '<td' + (column[2] ? ' ' + column[2] : '') + '>' +
                    cell(row[column[0]]) + '</td>';
            }).join('') + '</tr>';
        });
        return table(columns.map(function(column) {
            return {label:column[1],className:column[2] && column[2].indexOf('class=') >= 0 ? 'c' : ''};
        }), rendered, className);
    }
    function boundsTable(id) {
        var bounds = rows(id);
        var headings = bounds.map(function(row, index) {
            return '<th>' + cell(hasValue(row.grade) ? row.grade : index + 1) + '</th>';
        }).join('');
        var values = bounds.map(function(row) {
            return '<td>' + (hasValue(row.lower) || hasValue(row.upper)
                ? cell(row.lower) + '–' + cell(row.upper) : '&nbsp;') + '</td>';
        }).join('');
        return '<table class="boundaries"><thead><tr><th>Grade</th>' + headings +
            '</tr></thead><tbody><tr><th>Boundaries</th>' + values + '</tr></tbody></table>';
    }
    function entryRows(id, keys) {
        return rows(id).filter(function(row) {
            return keys.some(function(key) { return hasValue(row[key]); });
        });
    }

    var student = sections.student || {};
    var attendance = sections.attend || {};
    var signatures = sections.sign || {};
    var classSection = [info.class, info.section].filter(hasValue).join(' / ');
    var status = (sections.promo || {}).status || '';
    var promotion = ['Promoted','Conditionally Promoted','Not Promoted'].map(function(option) {
        return '<span><strong>' + option + '</strong><span class="checkbox">' +
            (status === option ? '&#10003;' : '') + '</span></span>';
    }).join('');
    var introduction = '<p>Dear Parents,</p>' +
        '<p>We are pleased to share with you the final progress report card of your child, highlighting the achievements and growth in the International Baccalaureate Middle Years Programme (IB MYP). This report reflects your child\'s progress towards meeting the IB MYP learning objectives and developing the skills and attributes of the IB Learner Profile.</p>' +
        '<p>The report card includes grades and narrative comments from teachers on your child\'s strengths, areas of improvement and suggestions for supporting their growth and development. We encourage you to review the report with your child, celebrate their successes and set goals for future improvement.</p>' +
        '<p>If you have any queries or concerns, please do not hesitate to reach out to your teachers or Coordinator. We are committed to working together to support your child\'s academic and personal success.</p>' +
        '<p>Thank you for your continuous support.</p>';

    var cover = '<div class="crest">' + escapeHtml(school.split(/\s+/).map(function(word) { return word.charAt(0); }).join('').slice(0,2)) + '</div>' +
        '<h1>' + escapeHtml(school) + '</h1>' +
        '<p class="subtitle">International Baccalaureate (IB)</p><p class="subtitle">Middle Years Programme (MYP)</p>' +
        '<p class="subtitle small">Learner\'s Progress Report</p><p class="session">Academic Session ' + year + '</p>' +
        '<div class="hero-rule"></div><div class="field-row"><div class="field"><strong>Learner\'s Name:</strong>' +
        '<span>' + cell(info.name) + '</span></div></div><div class="field-row" style="margin-top:0"><div class="field">' +
        '<strong>MYP Year / Section:</strong><span>' + cell(classSection) + '</span></div></div>' +
        '<div class="mission"><h2>MISSION STATEMENT</h2><p>To provide quality education focusing on life skills and personality development for the upbringing of a generation of productive and contributing global citizens.</p></div>';

    var studentSummary = table([
        {label:'Learner\'s Name'}, {label:'DOB'}, {label:'Adm No'},
        {label:'Attendance',className:'c'}, {label:'Total Working Days',className:'c'},
        {label:'Absent',className:'c'}, {label:'Present',className:'c'},
        {label:'Leave',className:'c'}, {label:'Field Trips',className:'c'}
    ], ['<tr><td>' + cell(info.name) + '</td><td>' + cell(student.dob) + '</td><td>' +
        cell(student.admission) + '</td><td class="c">' + (hasValue(attendance.present) || hasValue(attendance.days)
            ? cell(attendance.present) + ' / ' + cell(attendance.days) : '&nbsp;') +
        '</td><td class="c">' + cell(attendance.days) + '</td><td class="c">' + cell(attendance.absent) +
        '</td><td class="c">' + cell(attendance.present) + '</td><td class="c">' + cell(attendance.leave) +
        '</td><td class="c">' + cell(attendance.trips) + '</td></tr>'], 'compact');
    var signatureHtml = '<div class="signatures">' +
        [['head','Head of School'],['coordinator','MYP Coordinator'],['teacher','Class Teacher']].map(function(item) {
            return '<div><strong>' + cell(signatures[item[0]]) + '</strong>' + item[1] + '</div>';
        }).join('') + '</div>';

    var r2Rows = entryRows('r2', ['subject','teacher','maximum','obtained','grade']).map(function(row) {
        return '<tr><td>' + cell(row.subject) + '</td><td>' + cell(row.teacher) + '</td><td class="r">' +
            cell(row.maximum) + '</td><td class="r">' + cell(row.obtained) + '</td><td class="c">' +
            cell(row.grade) + '</td></tr>';
    });
    var schemeRows = entryRows('scheme', ['grade','lower','upper','description']).map(function(row) {
        return '<tr><td class="c">' + cell(row.grade) + '</td><td class="c">' +
            (hasValue(row.lower) || hasValue(row.upper) ? cell(row.lower) + '–' + cell(row.upper) : '&nbsp;') +
            '</td><td>' + cell(row.description) + '</td></tr>';
    });
    var schemeTable = table([{label:'Letter Grade',className:'c'},{label:'In Percentages',className:'c'},{label:'Description'}],
        schemeRows, 'compact');
    var r1Rows = entryRows('r1', ['subject','levelA','levelB','levelC','levelD','total','grade','teacher']).map(function(row) {
        return '<tr><td>' + cell(row.subject) + '</td>' +
            ['levelA','levelB','levelC','levelD','total','grade'].map(function(key) {
                return '<td class="c">' + cell(row[key]) + '</td>';
            }).join('') + '<td>' + cell(row.teacher) + '</td></tr>';
    });
    var lpRows = rows('lp').map(function(row) {
        var level = String(row.level || '');
        return '<tr><th>' + cell(row.attribute) + '</th>' + [1,2,3,4].map(function(number) {
            var selected = level.indexOf('(L' + number + ')') >= 0 || level === 'L' + number;
            return '<td>' + (selected ? '&#10003;' : '') + '</td>';
        }).join('') + '</tr>';
    });
    var lpTable = '<table class="lp-table"><thead><tr><th>Learner<br>Profile Attributes</th>' +
        '<th>Novice/<br>Beginning (L1)</th><th>Learner/<br>Developing (L2)</th>' +
        '<th>Practitioner/<br>Using (L3)</th><th>Expert/<br>Sharing (L4)</th></tr></thead><tbody>' +
        (lpRows.length ? lpRows.join('') : '<tr><th>&nbsp;</th><td></td><td></td><td></td><td></td></tr>') +
        '</tbody></table>';

    var gradeDescriptors = '<h2 style="margin-top:0">Grade Descriptors</h2>' +
        '<table class="grades grade-descriptors"><thead><tr><th class="c">Grade</th><th class="c">Final Grade / Local Grade</th><th>Descriptors</th></tr></thead><tbody>' +
        '<tr><td>7</td><td>A+</td><td>Consistent and thorough understanding of the required knowledge and skills, and the ability to apply them almost faultlessly in a wide variety of situations. The learner consistently demonstrates originality, insight, and analytical thinking. The learner produces work of high quality.</td></tr>' +
        '<tr><td>6</td><td>A</td><td>Consistent and thorough understanding of the required knowledge and skills, and the ability to apply them in a wide variety of situations. The learner consistently demonstrates originality, insight, and analytical thinking.</td></tr>' +
        '<tr><td>5</td><td>B+</td><td>Thorough understanding of the required knowledge and skills, and the ability to apply them in a variety of situations. The learner occasionally demonstrates originality, insight, and analytical thinking.</td></tr>' +
        '<tr><td>4</td><td>B</td><td>General understanding of the required knowledge and skills, and the ability to apply them effectively in normal situations. There is occasional evidence of analytical thinking.</td></tr>' +
        '<tr><td>3</td><td>C+</td><td>Limited achievement against most of the objectives, or clear difficulties in some areas. The learner demonstrates limited understanding of the required knowledge and skills and is only able to apply them fully to normal situations with support.</td></tr>' +
        '<tr><td>2</td><td>C</td><td>Very limited achievements in terms of the objectives. The learner has difficulty in understanding the required knowledge and skills and is unable to apply them fully to normal situations, even with support.</td></tr>' +
        '<tr><td>1</td><td>D</td><td>Minimal achievement in terms of the objectives.</td></tr><tr><td>N/A</td><td>N</td><td>Not Yet Assessed</td></tr></tbody></table>' +
        '<h2>Assessment Explanation</h2><h3>How is the final grade achieved in the IB grading system?</h3>' +
        '<ul><li>Grading is based on the level of achievement for each criterion.</li>' +
        '<li>The final achievement level for all the different criteria is based on ongoing assessed formative and summative work and the teacher\'s professional judgment. The best-fit approach allows the teacher to select the achievement level that best describes the learner\'s progress.</li>' +
        '<li>After having worked out achievement levels for the different criteria for each subject, the levels are added up. The teacher then applies grade boundaries to determine the final grade for each subject.</li>' +
        '<li>Learners have to appear in an annual summative assessment comprised of 75 or 50 marks. Obtaining a minimum of <strong>55%</strong> in each subject is mandatory for promotion to the next grade.</li></ul>';

    var engagementAttributes = [
        {option:'A', attribute:'Always'}, {option:'O', attribute:'Often'},
        {option:'S', attribute:'Sometimes'}, {option:'R', attribute:'Rarely'},
        {option:'N', attribute:'Never'}
    ];
    var subjectGroups = rows('r4').map(function(group) {
        if (Array.isArray(group.criteria)) return group;
        return {
            subject:group.subject || '',
            criteria:[group],
            engagement:sections.pea || [],
            performance:(sections.perf || [])[0] || {}
        };
    });
    if (!subjectGroups.length) {
        subjectGroups.push({subject:'', criteria:[], engagement:[], performance:{}});
    }
    var subjectPages = subjectGroups.map(function(group, index) {
        var subjectRows = (group.criteria || []).filter(function(row) {
            return ['criteria','unit1','unit2','unit3','unit4','unit5','level','maximum'].some(function(key) {
                return hasValue(row[key]);
            });
        }).map(function(row) {
            return '<tr><td>' + cell(row.criteria) + '</td>' +
                ['unit1','unit2','unit3','unit4','unit5','level','maximum'].map(function(key) {
                    return '<td class="c">' + cell(row[key]) + '</td>';
                }).join('') + '</tr>';
        });
        var engagementRows = engagementAttributes.map(function(attribute, attributeIndex) {
            return '<tr><td class="c">' + cell(attribute.option) + '</td><td>' +
                cell(attribute.attribute) + '</td></tr>';
        });
        var performance = group.performance || {};
        var performanceKeys = ['attribute','attitude','cognitive','emotional','social','academic'];
        var performanceRows = performanceKeys.some(function(key) {
            return hasValue(performance[key]);
        }) ? ['<tr>' + performanceKeys.map(function(key) {
            return '<td>' + cell(performance[key]) + '</td>';
        }).join('') + '</tr>'] : [];
        var pageContent = '<div class="subject-head"><h2>Subject Report — ' +
            cell(String(group.subject || '').trim() || 'Subject Report') +
            '</h2><div class="teacher">Teacher:<br><strong>' + cell(signatures.teacher) +
            '</strong></div></div>' +
            table([{label:'MYP Assessment Criteria',style:'width:30%'},{label:'Unit 1',className:'c'},
                {label:'Unit 2',className:'c'},{label:'Unit 3',className:'c'},{label:'Unit 4',className:'c'},
                {label:'Unit 5',className:'c'},{label:'Achievement Level',className:'c'},{label:'Maximum',className:'c'}],
                subjectRows, 'compact') + boundsTable('gb2') +
            '<h3>Personal Engagement Attributes</h3>' +
                table([{label:'Rating',className:'c'},{label:'Attribute'}], engagementRows, 'compact') +
            '<h3>Student Performance in Subject</h3>' +
            table([{label:'Attributes'},{label:'Attitude and Behavioral Engagement (actions, efforts and positive attitude)'},
                {label:'Cognitive learner Engagement (being interested in the course matter/subject)'},
                {label:'Emotional Engagement (curiosity, sense of belonging, positive value)'},
                {label:'Social Engagement (Interaction with facilitators, peers and personal relationships)'},
                {label:'Academic Engagement (Complete assigned tasks, meet deadlines)'}],
                performanceRows, 'compact performance-table');
        return page(pageContent, 8 + index);
    }).join('');
    var serviceLevels = [
        {year:'MYP 1', level:'Emerging', area:'Local based service-school based activities',
            prompt:'What can be done within school to make it better?'},
        {year:'MYP 2', level:'Evolving', area:'The Local Community',
            prompt:'What can be done within school to help the wider community?'},
        {year:'MYP 3', level:'Evolving', area:'The Regional Community',
            prompt:'What problem(s) are in my community and how can I provide a solution?'},
        {year:'MYP 4', level:'Consolidating', area:'The National / Global Community',
            prompt:'What problem(s) are within the regional community, and can I find a solution?'},
        {year:'MYP 5', level:'Consolidating', area:'Service can be linked to the Personal Project',
            prompt:'What am I passionate about and how can I use it to identify a local, regional or global problem to support my PP?'}
    ];
    var serviceOutcomes = [
        'Become more aware of your strengths and areas for growth',
        'Undertake challenges that develop new skills',
        'Discuss, evaluate and plan student-initiated activities',
        'Persevere in action',
        'Work collaboratively with others',
        'Develop international-mindedness through global engagement, multilingualism and intercultural understanding',
        'Consider the ethical implications of their actions'
    ];
    var serviceMatrixColumns = [
        ['school','Local based Service/School based Activities'],
        ['local','The Local Community'],
        ['regional','The Regional Community'],
        ['national','The National / Global Community'],
        ['project','Service can be linked to the Personal Project/subject(s)']
    ];
    var serviceMatrixRows = ['Emerging','Evolving','Consolidating'].map(function(level) {
        var row = rows('result').filter(function(item) { return item.level === level; })[0] || {};
        return '<tr><th>' + cell(level) + '</th>' + serviceMatrixColumns.map(function(column) {
            return '<td>' + cell(row[column[0]]) + '</td>';
        }).join('') + '</tr>';
    });
    var serviceGuideRows = [
        '<tr>' + serviceLevels.map(function(item) { return '<th>' + cell(item.year) + '</th>'; }).join('') + '</tr>',
        '<tr>' + serviceLevels.map(function(item) { return '<td><strong>' + cell(item.level) + '</strong></td>'; }).join('') + '</tr>',
        '<tr>' + serviceLevels.map(function(item) { return '<td>' + cell(item.area) + '</td>'; }).join('') + '</tr>',
        '<tr>' + serviceLevels.map(function(item) { return '<td>' + cell(item.prompt) + '</td>'; }).join('') + '</tr>'
    ];
    var serviceActionContent = '<h2 style="margin-top:0">Service As Action Report</h2>' +
        '<table class="compact service-guide"><tbody>' + serviceGuideRows.join('') + '</tbody></table>' +
        '<h3>Learning outcomes</h3><ul class="service-outcomes">' +
        serviceOutcomes.map(function(outcome) {
            return '<li><span class="checkbox"></span>' + cell(outcome) + '</li>';
        }).join('') + '</ul>' +
        table([{label:'Level',style:'width:14%'},{label:serviceMatrixColumns[0][1]},
            {label:serviceMatrixColumns[1][1]},{label:serviceMatrixColumns[2][1]},
            {label:serviceMatrixColumns[3][1]},{label:serviceMatrixColumns[4][1]}],
            serviceMatrixRows, 'compact service-action-table') +
        '<h2 class="center">MYP Global Context</h2><ol class="global-contexts">' +
        ['Identities and relationships','Personal and cultural expression',
            'Scientific and technical innovation','Globalization and sustainability',
            'Fairness and development','Orientation in space and time'].map(function(context) {
                return '<li>' + cell(context) + '</li>';
            }).join('') + '</ol>';
    var additionalReportPage = page(serviceActionContent, 8 + subjectGroups.length);
    output.innerHTML =
        page(cover, 1) +
        page('<h2 style="margin-top:0">' + escapeHtml(school) + ' — MYP Progress Report</h2>' +
            studentSummary + '<h3>Promotion of the learner to the next grade:</h3><div class="promo">' + promotion +
            '</div>' + introduction + signatureHtml, 2) +
        page('<h2 style="margin-top:0">Summative Assessment</h2>' +
            table([{label:'Subject',style:'width:40%'},{label:'Teacher',style:'width:25%'},{label:'Max Marks',className:'r'},{label:'Obtained Marks',className:'r'},{label:'Grade',className:'c'}], r2Rows) +
            '<h2 style="font-size:12.5pt">Grading Scheme</h2>' + schemeTable, 3) +
        page('<h2 style="margin-top:0">Approaches to Learning (ATL) Skills</h2>' +
            '<p><strong>Novice / Beginning (L1)</strong> — Students are introduced to the skill and can watch others performing it (observation).</p>' +
            '<p><strong>Learner / Developing (L2)</strong> — Students copy others who use the skill and use the skill with scaffolding and guidance (emulation).</p>' +
            '<p><strong>Practitioner / Using (L3)</strong> — Students employ the skill confidently and effectively (demonstration).</p>' +
            '<p><strong>Expert / Sharing (L4)</strong> — Students can show others how to use the skill and assess how effectively the skill is used (self-regulation).</p>' +
            dataTable('atl', [['subject','Subject / ATLs'],['communication','Communication','class="c"'],['social','Social','class="c"'],
                ['selfManagement','Self-Management','class="c"'],['research','Research','class="c"'],['thinking','Thinking','class="c"']], '', true), 4) +
        page('<h2 style="margin-top:0">Summary of Achievement</h2>' +
            table([{label:'Subject'},{label:'A',className:'c'},{label:'B',className:'c'},{label:'C',className:'c'},
                {label:'D',className:'c'},{label:'Total',className:'c'},{label:'Final Grade',className:'c'},{label:'Teacher'}], r1Rows, 'compact') +
            '<h3 class="center">Grade Boundaries</h3>' + boundsTable('gb1'), 5) +
        page('<h2 style="margin-top:0">Learner Profile</h2>' + lpTable, 6) +
        page(gradeDescriptors, 7) +
        subjectPages +
        additionalReportPage;

    message.style.display = 'none';
    document.getElementById('myp-print-report').addEventListener('click', function() {
        window.print();
    });
})();
</script>
