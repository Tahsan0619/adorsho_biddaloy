<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>{{ ucfirst(str_replace('_', ' ', $certificate->type)) }} Certificate</title>
<style>
body{font-family:'Times New Roman',serif;margin:0;padding:0}
.certificate{border:15px solid #1e3a5f;padding:40px;margin:30px;min-height:600px;position:relative;background:linear-gradient(135deg,#fefefe,#f8f9fa)}
.certificate::before{content:'';position:absolute;top:10px;left:10px;right:10px;bottom:10px;border:2px solid #cc9c2d}
.inner{position:relative;z-index:1;text-align:center}
.school-name{font-size:28px;color:#1e3a5f;font-weight:bold;margin-bottom:5px}
.address{font-size:12px;color:#555;margin-bottom:20px}
.title{font-size:22px;color:#cc9c2d;text-transform:uppercase;letter-spacing:3px;border-bottom:2px solid #cc9c2d;display:inline-block;padding-bottom:5px;margin-bottom:25px}
.body-text{font-size:14px;line-height:2;text-align:justify;margin:20px 40px}
.body-text .name{font-size:16px;font-weight:bold;text-decoration:underline}
.date{font-size:12px;margin-top:20px}
.signatures{display:flex;justify-content:space-between;margin-top:60px;padding:0 30px}
.signatures div{text-align:center;width:150px}
.signatures div span{display:block;border-top:1px solid #333;padding-top:5px;font-size:12px}
.serial{position:absolute;bottom:15px;left:15px;font-size:10px;color:#888}
</style>
</head>
<body>
<div class="certificate">
    <div class="inner">
        <div class="school-name">{{ $settings->school_name ?? 'School Name' }}</div>
        <div class="address">{{ $settings->address ?? '' }}<br>EIIN: {{ $settings->eiin ?? '' }} | Phone: {{ $settings->phone ?? '' }}</div>
        <div class="title">{{ ucfirst(str_replace('_', ' ', $certificate->type)) }} Certificate</div>
        <div class="body-text">
            This is to certify that <span class="name">{{ $certificate->student->user->name ?? '' }}</span>,
            {{ $certificate->student->name_bn ? '('.$certificate->student->name_bn.')' : '' }}
            Son/Daughter of <strong>{{ $certificate->student->father_name ?? '' }}</strong> and
            <strong>{{ $certificate->student->mother_name ?? '' }}</strong>,
            bearing Roll No. <strong>{{ $certificate->student->roll_number ?? '' }}</strong>,
            was a student of Class <strong>{{ $certificate->student->classRoom->name ?? '' }}</strong>,
            Section <strong>{{ $certificate->student->section->name ?? '' }}</strong>
            of this institution during the academic year <strong>{{ $certificate->student->academicYear->title ?? '' }}</strong>.
            <br><br>
            @if($certificate->type === 'character')
            To the best of our knowledge, the student bears a good moral character and has not been involved in any activity detrimental to the institution.
            @elseif($certificate->type === 'transfer')
            The student is hereby granted a Transfer Certificate as requested. There are no dues outstanding against the student.
            @elseif($certificate->type === 'bonafide')
            The student is a bonafide student of this institution.
            @else
            We wish the student all the best in future endeavors.
            @endif
            @if($certificate->notes)<br><br>{{ $certificate->notes }}@endif
        </div>
        <div class="date">Date of Issue: {{ $certificate->created_at->format('d/m/Y') }}</div>
        <div class="signatures">
            <div><span>Class Teacher</span></div>
            <div><span>Head of Institution</span></div>
            <div><span>Principal</span></div>
        </div>
    </div>
    <div class="serial">Ref: CERT-{{ str_pad($certificate->id, 6, '0', STR_PAD_LEFT) }}</div>
</div>
</body>
</html>
