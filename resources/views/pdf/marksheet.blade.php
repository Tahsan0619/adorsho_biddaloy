<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Marksheet - {{ $result->student->user->name ?? '' }}</title>
<style>
body{font-family:'Times New Roman',serif;margin:0;padding:30px;font-size:12px}
.header{text-align:center;margin-bottom:20px;border-bottom:2px solid #333;padding-bottom:10px}
.header h1{font-size:20px;margin:0}
.header p{margin:2px 0;color:#555}
.info{display:flex;justify-content:space-between;margin-bottom:15px}
.info div{font-size:12px}
table{width:100%;border-collapse:collapse;margin-bottom:15px}
th,td{border:1px solid #333;padding:6px 8px;text-align:center}
th{background:#f3f4f6}
.summary{display:flex;justify-content:space-between;margin-top:20px}
.summary div{text-align:center}
.signatures{display:flex;justify-content:space-between;margin-top:60px}
.signatures div{text-align:center;border-top:1px solid #333;padding-top:5px;width:150px}
.grade-box{border:2px solid #333;padding:10px;text-align:center;display:inline-block;margin-top:10px}
</style>
</head>
<body>
<div class="header">
    <h1>{{ $settings->school_name ?? 'School Name' }}</h1>
    <p>{{ $settings->address ?? '' }}</p>
    <p>EIIN: {{ $settings->eiin ?? '' }} | Phone: {{ $settings->phone ?? '' }}</p>
    <h2 style="margin-top:10px">Academic Transcript / Marksheet</h2>
</div>
<div class="info">
    <div><strong>Name:</strong> {{ $result->student->user->name ?? '' }}<br><strong>Bengali Name:</strong> {{ $result->student->name_bn ?? '' }}<br><strong>Father:</strong> {{ $result->student->father_name ?? '' }}<br><strong>Mother:</strong> {{ $result->student->mother_name ?? '' }}</div>
    <div><strong>Class:</strong> {{ $result->student->classRoom->name ?? '' }}<br><strong>Section:</strong> {{ $result->student->section->name ?? '' }}<br><strong>Roll:</strong> {{ $result->student->roll_number ?? '' }}<br><strong>Exam:</strong> {{ $result->exam->name ?? '' }}</div>
</div>
<table>
    <thead><tr><th>SL</th><th>Subject</th><th>Full Marks</th><th>Obtained Marks</th><th>Grade</th><th>Grade Point</th></tr></thead>
    <tbody>
        @foreach($marks as $i => $mark)
        <tr><td>{{ $i + 1 }}</td><td style="text-align:left">{{ $mark->subject->name ?? '' }}</td><td>{{ $mark->full_marks ?? 100 }}</td><td>{{ $mark->obtained_marks }}</td><td>{{ $mark->grade }}</td><td>{{ number_format($mark->grade_point, 2) }}</td></tr>
        @endforeach
    </tbody>
    <tfoot><tr><th colspan="2">Total</th><th>{{ $marks->sum('full_marks') }}</th><th>{{ $marks->sum('obtained_marks') }}</th><th colspan="2"></th></tr></tfoot>
</table>
<div class="summary">
    <div><strong>Total Marks:</strong> {{ $result->total_marks }} / {{ $marks->sum('full_marks') }}</div>
    <div class="grade-box"><strong>GPA:</strong> {{ number_format($result->gpa, 2) }}<br><strong>Grade:</strong> {{ $result->grade }}<br><strong>Status:</strong> {{ $result->grade === 'F' ? 'Failed' : 'Passed' }}</div>
    <div><strong>Position:</strong> {{ $result->position ?? 'N/A' }}</div>
</div>
<div class="signatures">
    <div>Class Teacher</div>
    <div>Head of Examination</div>
    <div>Principal</div>
</div>
<p style="text-align:center;margin-top:30px;font-size:10px;color:#888">Printed on: {{ now()->format('d/m/Y h:i A') }}</p>
</body>
</html>
