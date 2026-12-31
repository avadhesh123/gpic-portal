@extends('layouts.app')
@section('title', 'Landing Page Settings')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1"><i class="bi bi-globe"></i> Landing Page Settings</h4>
            <p class="text-muted mb-0">Customize your school's public webpage</p>
        </div>
        <a href="{{ route('school.landing', $school->code) }}" target="_blank" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-eye"></i> View Live Page
        </a>
    </div>

    @if(session('success'))<div class="alert alert-success py-2">{{ session('success') }}</div>@endif

    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="text-muted small">Your school page URL:</span>
                <code class="bg-light px-2 py-1 rounded" id="pageUrl">{{ route('school.landing', $school->code) }}</code>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText(document.getElementById('pageUrl').textContent);this.textContent='Copied!';setTimeout(()=>this.textContent='Copy',1500)">Copy</button>
            </div>
            <div class="small text-muted">Share this link with parents, put it on your letterhead, or use it as your school website.</div>
        </div>
    </div>

    <form method="POST" action="{{ route('school.landing.save') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">
                {{-- About --}}
                <div class="card mb-3">
                    <div class="card-header bg-white fw-semibold">About School</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">About Text</label>
                            <textarea name="about" class="form-control" rows="4" placeholder="Write about your school's history, mission, values...">{{ old('about', $school->about) }}</textarea>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Established Year</label>
                                <input type="text" name="established_year" value="{{ old('established_year', $school->established_year) }}" class="form-control" placeholder="e.g. 1995" maxlength="4">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Website</label>
                                <input type="url" name="website" value="{{ old('website', $school->website) }}" class="form-control" placeholder="https://...">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Principal --}}
                <div class="card mb-3">
                    <div class="card-header bg-white fw-semibold">Principal's Message</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Principal Name</label>
                                <input type="text" name="principal_name" value="{{ old('principal_name', $school->principal_name) }}" class="form-control" placeholder="e.g. Dr. Ram Kumar">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Principal Photo</label>
                                <input type="file" name="principal_photo" class="form-control" accept="image/*">
                                @if($school->principal_photo)<div class="small text-muted mt-1">Current: {{ basename($school->principal_photo) }}</div>@endif
                            </div>
                        </div>
                        <div class="mt-2">
                            <label class="form-label small fw-semibold">Principal's Message</label>
                            <textarea name="principal_message" class="form-control" rows="3" placeholder="A welcome message from the principal...">{{ old('principal_message', $school->principal_message) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Facilities --}}
                <div class="card mb-3">
                    <div class="card-header bg-white fw-semibold">Facilities</div>
                    <div class="card-body">
                        <label class="form-label small fw-semibold">List of Facilities (comma separated)</label>
                        <input type="text" name="facilities" value="{{ old('facilities', $school->facilities ? implode(', ', json_decode($school->facilities, true)) : '') }}" class="form-control" placeholder="Library, Computer Lab, Sports Ground, Smart Classes, Transport, Playground">
                        <div class="form-text">e.g. Library, Computer Lab, Sports Ground, Smart Classes, Transport, CCTV, Playground</div>
                    </div>
                </div>

                {{-- Social Media --}}
                <div class="card mb-3">
                    <div class="card-header bg-white fw-semibold">Social Media Links</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold"><i class="bi bi-facebook text-primary"></i> Facebook</label>
                                <input type="url" name="facebook" value="{{ old('facebook', $school->facebook) }}" class="form-control" placeholder="https://facebook.com/...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold"><i class="bi bi-youtube text-danger"></i> YouTube</label>
                                <input type="url" name="youtube" value="{{ old('youtube', $school->youtube) }}" class="form-control" placeholder="https://youtube.com/...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold"><i class="bi bi-instagram" style="color:#e1306c"></i> Instagram</label>
                                <input type="url" name="instagram" value="{{ old('instagram', $school->instagram) }}" class="form-control" placeholder="https://instagram.com/...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                {{-- Theme & Visibility --}}
                <div class="card mb-3">
                    <div class="card-header bg-white fw-semibold">Page Settings</div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="landing_active" id="landingActive" value="1" {{ old('landing_active', $school->landing_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="landingActive">Page is Live</label>
                        </div>

                        <label class="form-label small fw-semibold">Color Theme</label>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach(['default' => ['Navy Blue', '#1a365d'], 'blue' => ['Royal Blue', '#1e40af'], 'green' => ['Green', '#166534'], 'red' => ['Red', '#991b1b']] as $key => [$name, $color])
                            <label class="d-flex align-items-center gap-1 px-2 py-1 rounded border {{ ($school->landing_theme ?? 'default') === $key ? 'border-primary border-2' : '' }}" style="cursor:pointer">
                                <input type="radio" name="landing_theme" value="{{ $key }}" {{ ($school->landing_theme ?? 'default') === $key ? 'checked' : '' }} class="d-none" onchange="this.closest('form').querySelectorAll('.border-primary.border-2').forEach(e=>e.classList.remove('border-primary','border-2'));this.closest('label').classList.add('border-primary','border-2')">
                                <span style="width:16px;height:16px;border-radius:50%;background:{{ $color }};display:inline-block"></span>
                                <span class="small">{{ $name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3"><i class="bi bi-check2"></i> Save Settings</button>

                {{-- Enquiries --}}
                <div class="card">
                    <div class="card-header bg-white fw-semibold d-flex justify-content-between">
                        <span>Recent Enquiries</span>
                        <span class="badge bg-primary">{{ \DB::table('admission_enquiries')->where('school_id', $school->id)->where('status', 'new')->count() }} new</span>
                    </div>
                    @php $enquiries = \DB::table('admission_enquiries')->where('school_id', $school->id)->orderBy('created_at', 'desc')->limit(10)->get(); @endphp
                    @if($enquiries->isEmpty())
                        <div class="card-body text-center text-muted py-3 small">No enquiries yet</div>
                    @else
                    <div class="list-group list-group-flush" style="max-height:350px;overflow-y:auto">
                        @foreach($enquiries as $eq)
                        <div class="list-group-item py-2">
                            <div class="d-flex justify-content-between">
                                <strong class="small">{{ $eq->student_name }}</strong>
                                <span class="badge bg-{{ $eq->status === 'new' ? 'warning text-dark' : 'light text-muted border' }} small">{{ $eq->status }}</span>
                            </div>
                            <div class="small text-muted">{{ $eq->guardian_name }} · {{ $eq->phone }} · Class {{ $eq->class_seeking }}</div>
                            <div class="small text-muted">{{ \Carbon\Carbon::parse($eq->created_at)->diffForHumans() }}</div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
