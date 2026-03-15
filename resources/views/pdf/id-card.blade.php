<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student ID Card</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; }
        .card-container { width: 340px; margin: 0 auto; }
        .card { width: 340px; border: 2px solid #1e3a5f; border-radius: 12px; overflow: hidden; margin-bottom: 20px; background: #fff; }
        /* Front */
        .card-front .header { background: linear-gradient(135deg, #1e3a5f, #2563eb); color: white; text-align: center; padding: 12px 15px 10px; }
        .card-front .header .school-name { font-size: 14px; font-weight: bold; }
        .card-front .header .subtitle { font-size: 9px; margin-top: 2px; opacity: 0.9; }
        .card-front .body { padding: 15px; display: flex; gap: 12px; }
        .card-front .photo { width: 80px; height: 100px; border: 2px solid #1e3a5f; border-radius: 6px; overflow: hidden; flex-shrink: 0; }
        .card-front .photo img { width: 100%; height: 100%; object-fit: cover; }
        .card-front .photo .placeholder { width: 100%; height: 100%; background: #e5e7eb; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 10px; }
        .card-front .info { flex: 1; }
        .card-front .info .name { font-size: 14px; font-weight: bold; color: #1e3a5f; margin-bottom: 6px; }
        .card-front .info table { width: 100%; font-size: 10px; }
        .card-front .info table td { padding: 2px 0; color: #374151; }
        .card-front .info table td:first-child { color: #6b7280; width: 60px; }
        .card-front .footer { background: #f3f4f6; padding: 8px 15px; border-top: 1px solid #e5e7eb; text-align: center; }
        .card-front .footer .id-number { font-size: 16px; font-weight: bold; color: #1e3a5f; font-family: monospace; letter-spacing: 2px; }
        .card-front .footer .validity { font-size: 8px; color: #6b7280; margin-top: 2px; }
        /* Back */
        .card-back .header { background: linear-gradient(135deg, #1e3a5f, #2563eb); color: white; text-align: center; padding: 10px 15px; font-size: 11px; font-weight: bold; }
        .card-back .body { padding: 15px; font-size: 9px; color: #374151; }
        .card-back .body p { margin-bottom: 5px; line-height: 1.4; }
        .card-back .body .rules-title { font-weight: bold; color: #1e3a5f; font-size: 10px; margin-bottom: 8px; }
        .card-back .body ul { padding-left: 15px; margin-bottom: 10px; }
        .card-back .body ul li { margin-bottom: 3px; }
        .card-back .footer { padding: 10px 15px; border-top: 1px solid #e5e7eb; }
        .card-back .footer .signatures { display: flex; justify-content: space-between; }
        .card-back .footer .sig { text-align: center; font-size: 9px; }
        .card-back .footer .sig .line { width: 80px; border-bottom: 1px solid #374151; margin: 0 auto 3px; height: 20px; }
        .card-back .contact { background: #f3f4f6; padding: 6px 15px; text-align: center; font-size: 8px; color: #6b7280; border-top: 1px solid #e5e7eb; }
        .print-break { page-break-after: always; }
    </style>
</head>
<body>
    @foreach($students as $student)
    <div class="card-container">
        {{-- Front --}}
        <div class="card card-front">
            <div class="header">
                <div class="school-name">{{ $settings->school_name ?? 'School Name' }}</div>
                <div class="subtitle">EIIN: {{ $settings->eiin_number ?? '' }} | {{ $settings->address ?? '' }}</div>
            </div>
            <div class="body">
                <div class="photo">
                    @if($student->user->avatar)
                    <img src="{{ public_path('storage/' . $student->user->avatar) }}" alt="">
                    @else
                    <div class="placeholder">PHOTO</div>
                    @endif
                </div>
                <div class="info">
                    <div class="name">{{ $student->user->name }}</div>
                    <table>
                        <tr><td>Class</td><td>: {{ $student->classRoom->name ?? '' }}</td></tr>
                        <tr><td>Section</td><td>: {{ $student->section->name ?? '' }}</td></tr>
                        <tr><td>Roll</td><td>: {{ $student->roll_number ?? '' }}</td></tr>
                        <tr><td>Blood</td><td>: {{ $student->user->blood_group ?? '' }}</td></tr>
                        <tr><td>Phone</td><td>: {{ $student->user->phone ?? '' }}</td></tr>
                    </table>
                </div>
            </div>
            <div class="footer">
                <div class="id-number">{{ $student->student_id ?? 'N/A' }}</div>
                <div class="validity">Valid: {{ $academicYear->name ?? now()->year }}</div>
            </div>
        </div>

        {{-- Back --}}
        <div class="card card-back">
            <div class="header">STUDENT IDENTITY CARD</div>
            <div class="body">
                <div class="rules-title">Important Instructions:</div>
                <ul>
                    <li>This card must be carried at all times within school premises.</li>
                    <li>This card is non-transferable.</li>
                    <li>If found, please return to the school office.</li>
                    <li>Loss of card must be reported immediately.</li>
                    <li>The card must be renewed every academic year.</li>
                </ul>
                <p><strong>Guardian:</strong> {{ $student->guardian->user->name ?? '' }} | {{ $student->guardian->user->phone ?? '' }}</p>
                <p><strong>Address:</strong> {{ $student->user->address ?? '' }}</p>
            </div>
            <div class="footer">
                <div class="signatures">
                    <div class="sig"><div class="line"></div>Class Teacher</div>
                    <div class="sig"><div class="line"></div>Head Teacher</div>
                </div>
            </div>
            <div class="contact">
                {{ $settings->phone ?? '' }} | {{ $settings->email ?? '' }} | {{ $settings->website ?? '' }}
            </div>
        </div>
    </div>
    @if(!$loop->last)<div class="print-break"></div>@endif
    @endforeach
</body>
</html>
