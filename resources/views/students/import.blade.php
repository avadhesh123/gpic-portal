@extends('layouts.app')
@section('title', 'Import Students')
@section('page-title', 'CSV Import Students')

@section('content')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-file-upload"></i> Upload CSV</h3></div>
        <div class="card-body">
            @if(session('success'))
            <div style="background:#dcfce7;color:#166534;padding:.75rem;border-radius:.5rem;margin-bottom:1rem">{{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div style="background:#fef2f2;color:#991b1b;padding:.75rem;border-radius:.5rem;margin-bottom:1rem">{{ session('error') }}</div>
            @endif
            @if($errors->any())
            <div style="background:#fef2f2;color:#991b1b;padding:.75rem;border-radius:.5rem;margin-bottom:1rem">
                <strong>Import Errors:</strong>
                <ul style="margin:.5rem 0 0 1rem">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form method="POST" action="{{ route('students.import.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>CSV File *</label>
                    <input type="file" name="csv_file" class="form-control" accept=".csv,.txt" required>
                </div>
                <div class="form-group">
                    <label>Class *</label>
                    <select name="class_id" class="form-control" required>
                        <option value="">-- Select Class --</option>
                        @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-success"><i class="fas fa-upload"></i> Import</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3><i class="fas fa-info-circle"></i> CSV Format</h3></div>
        <div class="card-body">
            <p style="margin-bottom:.75rem;color:var(--text-light)">Your CSV must have these column headers (first row):</p>
            <table class="data-table" style="font-size:.75rem">
                <thead><tr><th>Column</th><th>Required</th><th>Example</th></tr></thead>
                <tbody>
                    <tr><td><code>name</code></td><td>Yes</td><td>Rahul Kumar</td></tr>
                    <tr><td><code>admission_no</code></td><td>Yes</td><td>GPIC2026001</td></tr>
                    <tr><td><code>father_name</code></td><td>Yes</td><td>Ramesh Kumar</td></tr>
                    <tr><td><code>mother_name</code></td><td>No</td><td>Sunita Devi</td></tr>
                    <tr><td><code>dob</code></td><td>No</td><td>2015-05-10</td></tr>
                    <tr><td><code>gender</code></td><td>No</td><td>male / female</td></tr>
                    <tr><td><code>guardian_phone</code></td><td>No</td><td>9876543210</td></tr>
                    <tr><td><code>address</code></td><td>No</td><td>Village Xyz</td></tr>
                </tbody>
            </table>
            <div style="margin-top:1rem">
                <a href="{{ route('students.export') }}" class="btn btn-outline btn-sm"><i class="fas fa-download"></i> Download Sample CSV</a>
            </div>
        </div>
    </div>
</div>
@endsection
