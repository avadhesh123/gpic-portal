@extends('layouts.app')
@section('title', 'WhatsApp Settings')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="#25D366" viewBox="0 0 16 16" style="vertical-align:-4px">
                <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.116.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.197-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.068-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.325-.336-.445-.342-.116-.007-.248-.007-.38-.007a.73.73 0 0 0-.529.248c-.182.198-.691.677-.691 1.654s.71 1.916.808 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.13 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/>
            </svg> WhatsApp Settings</h4>
            <p class="text-muted mb-0">Configure WhatsApp messaging for your school</p>
        </div>
    </div>

    @if(session('success'))<div class="alert alert-success py-2">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger py-2">{{ session('error') }}</div>@endif

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card text-center py-3">
                <div class="fs-4 fw-bold text-success">{{ $stats['total'] }}</div>
                <div class="small text-muted">Total Messages</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center py-3">
                <div class="fs-4 fw-bold text-primary">{{ $stats['this_month'] }}</div>
                <div class="small text-muted">This Month</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center py-3">
                <div class="fs-4 fw-bold" style="color:#25D366">{{ $stats['api'] }}</div>
                <div class="small text-muted">Via API (Auto)</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center py-3">
                <div class="fs-4 fw-bold text-secondary">{{ $stats['wame'] }}</div>
                <div class="small text-muted">Via wa.me Links</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Settings Form --}}
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-white fw-semibold">API Configuration (Optional)</div>
                <div class="card-body">
                    <div class="alert alert-info py-2 small mb-3">
                        <strong>Without API:</strong> WhatsApp buttons will open wa.me links (manual send).<br>
                        <strong>With API:</strong> Messages are sent automatically in background.
                    </div>

                    <form method="POST" action="{{ route('whatsapp.save-settings') }}">
                        @csrf
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="enabled" id="waEnabled" value="1" {{ $settings->enabled ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="waEnabled">Enable Meta WhatsApp API</label>
                        </div>

                        <div id="apiFields" style="{{ $settings->enabled ? '' : 'opacity:0.5;pointer-events:none' }}">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Phone Number ID <span class="text-muted fw-normal">(from Meta Developer Console)</span></label>
                                <input type="text" name="phone_number_id" value="{{ $settings->phone_number_id }}" class="form-control" placeholder="e.g. 123456789012345">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Access Token</label>
                                <input type="password" name="access_token" value="{{ $settings->access_token }}" class="form-control" placeholder="Paste your permanent access token">
                            </div>
                        </div>

                        <hr>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">School WhatsApp Number <span class="text-muted fw-normal">(shown on wa.me buttons)</span></label>
                            <input type="text" name="business_phone" value="{{ $settings->business_phone }}" class="form-control" placeholder="e.g. 9876543210">
                            <div class="form-text">This number is used for wa.me links when parents click "Contact School"</div>
                        </div>

                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </form>
                </div>
            </div>

            {{-- Test API --}}
            @if($settings->hasApi())
            <div class="card mt-3">
                <div class="card-header bg-white fw-semibold">Test API</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('whatsapp.test-api') }}" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="phone" class="form-control" placeholder="Enter phone number" required>
                        <button type="submit" class="btn btn-outline-success text-nowrap">Send Test</button>
                    </form>
                </div>
            </div>
            @endif

            {{-- Setup Guide --}}
            <div class="card mt-3">
                <div class="card-header bg-white fw-semibold">How to Get Meta WhatsApp API (Free)</div>
                <div class="card-body small">
                    <ol class="mb-0">
                        <li class="mb-2">Go to <a href="https://business.facebook.com" target="_blank">business.facebook.com</a> and create a free Meta Business Account</li>
                        <li class="mb-2">Go to <a href="https://developers.facebook.com" target="_blank">developers.facebook.com</a> → Create App → Select <strong>Business</strong> type</li>
                        <li class="mb-2">Add <strong>WhatsApp</strong> product to your app</li>
                        <li class="mb-2">In WhatsApp → API Setup, you'll see your <strong>Phone Number ID</strong> and <strong>Temporary Access Token</strong></li>
                        <li class="mb-2">Copy both values and paste them above</li>
                        <li class="mb-2">For permanent token: Go to Business Settings → System Users → Generate Token with <code>whatsapp_business_messaging</code> permission</li>
                        <li>You get <strong>1,000 free conversations per month</strong></li>
                    </ol>
                </div>
            </div>
        </div>

        {{-- Recent Logs --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header bg-white fw-semibold">Recent Messages</div>
                @if($logs->isEmpty())
                    <div class="card-body text-center text-muted py-4">No messages sent yet</div>
                @else
                <div class="list-group list-group-flush" style="max-height:500px;overflow-y:auto">
                    @foreach($logs as $log)
                    <div class="list-group-item py-2">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge bg-{{ match($log->type) { 'fee_reminder' => 'warning text-dark', 'attendance' => 'danger', 'notice' => 'primary', 'result' => 'success', default => 'secondary' } }} me-1">{{ str_replace('_', ' ', $log->type) }}</span>
                                <span class="badge bg-{{ $log->method === 'api' ? 'success' : 'light text-dark border' }}">{{ $log->method === 'api' ? 'API' : 'wa.me' }}</span>
                            </div>
                            <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="small mt-1">
                            <strong>{{ $log->recipient_name ?: 'Unknown' }}</strong>
                            <span class="text-muted">· {{ $log->recipient_phone }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('waEnabled').addEventListener('change', function() {
    document.getElementById('apiFields').style.opacity = this.checked ? '1' : '0.5';
    document.getElementById('apiFields').style.pointerEvents = this.checked ? 'auto' : 'none';
});
</script>
@endsection
