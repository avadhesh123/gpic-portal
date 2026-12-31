<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Student ID Cards</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: Arial, sans-serif; padding: 20px; background: #f1f5f9; }
    .cards-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; max-width: 800px; margin: 0 auto; }
    .id-card { width: 350px; height: 220px; border: 2px solid #1a365d; border-radius: 10px; overflow: hidden; background: #fff; page-break-inside: avoid; }
    .id-header { background: linear-gradient(135deg, #1a365d, #2d4a7a); color: #fff; padding: 8px 12px; text-align: center; }
    .id-header h3 { font-size: 13px; margin-bottom: 2px; }
    .id-header p { font-size: 8px; opacity: .8; }
    .id-body { padding: 10px 12px; display: flex; gap: 10px; }
    .id-photo { width: 70px; height: 85px; border: 2px solid #1a365d; border-radius: 4px; display: flex; align-items: center; justify-content: center; background: #f8fafc; flex-shrink: 0; }
    .id-photo i { font-size: 30px; color: #cbd5e1; }
    .id-info { font-size: 10px; line-height: 1.6; }
    .id-info strong { color: #1a365d; }
    .id-footer { background: #dc2626; color: #fff; text-align: center; font-size: 8px; padding: 4px; }
    .no-print { text-align: center; margin-bottom: 20px; }
    @media print {
        body { padding: 0; background: #fff; }
        .no-print { display: none; }
        .cards-grid { gap: 15px; }
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="no-print">
    <button onclick="window.print()" style="padding:10px 25px;background:#1a365d;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:14px"><i class="fas fa-print"></i> Print ID Cards</button>
    <button onclick="window.close()" style="padding:10px 25px;background:#e2e8f0;color:#333;border:none;border-radius:6px;cursor:pointer;font-size:14px;margin-left:8px">Close</button>
</div>

<div class="cards-grid">
@foreach($students as $student)
<div class="id-card">
    <div class="id-header">
        <h3>{{ $school->name ?? 'School' }}</h3>
        <p>{{ $school->address ?? '' }} {{ $school->city ? '| ' . $school->city : '' }}</p>
    </div>
    <div class="id-body">
        <div class="id-photo">
            @if($student->photo)
            <img src="{{ asset('storage/' . $student->photo) }}" style="width:100%;height:100%;object-fit:cover;border-radius:2px">
            @else
            <i class="fas fa-user"></i>
            @endif
        </div>
        <div class="id-info">
            <div><strong>Name:</strong> {{ $student->name }}</div>
            <div><strong>Adm No:</strong> {{ $student->admission_no }}</div>
            <div><strong>Class:</strong> {{ $student->class->name ?? '-' }} - {{ $student->section->name ?? '' }}</div>
            <div><strong>DOB:</strong> {{ $student->dob ? $student->dob->format('d M Y') : '-' }}</div>
            <div><strong>Father:</strong> {{ $student->father_name }}</div>
            <div><strong>Ph:</strong> {{ $student->guardian_phone ?? $student->phone ?? '-' }}</div>
            <div><strong>Blood:</strong> {{ $student->blood_group ?? '-' }}</div>
        </div>
    </div>
    <div class="id-footer">
        Session: {{ session('academic_session', date('Y') . '-' . (date('y')+1)) }} | Valid till: 31 Mar {{ date('Y')+1 }}
    </div>
</div>
@endforeach
</div>
</body>
</html>
