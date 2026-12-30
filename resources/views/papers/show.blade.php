@extends('layouts.app')
@section('title', $paper->title)
@section('page-title', 'Question Paper')

@section('content')
<div style="text-align:right;margin-bottom:1rem">
    <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="fas fa-print"></i> Print Paper</button>
    <button onclick="document.getElementById('answerKey').style.display='block'; window.print();" class="btn btn-outline btn-sm"><i class="fas fa-key"></i> Print with Answer Key</button>
    <a href="{{ route('papers.download', $paper) }}" class="btn btn-sm" style="background:#2563eb;color:#fff"><i class="fas fa-file-word"></i> Download Word</a>
    <a href="{{ route('papers.download', [$paper, 'answer_key' => 1]) }}" class="btn btn-outline btn-sm"><i class="fas fa-file-word"></i> Word + Answer Key</a>
    <a href="{{ route('papers.index') }}" class="btn btn-outline btn-sm">← Back</a>
</div>

<div class="card" id="paperView" style="max-width:800px;margin:0 auto">
    {{-- Header --}}
    <div style="text-align:center;padding:1.5rem 1rem;border-bottom:3px double #1a365d">
        @if($school->logo)
        <img src="{{ asset('storage/' . $school->logo) }}" style="height:50px;margin-bottom:.5rem" alt="Logo">
        @endif
        <h2 style="margin:0;color:#1a365d;font-size:1.2rem">{{ $school->name ?? 'School' }}</h2>
        <p style="margin:0;color:#64748b;font-size:.8rem">{{ $school->city ?? '' }}</p>
        <h3 style="margin:.75rem 0 .25rem;font-size:1.1rem;color:#dc2626">{{ $paper->title }}</h3>
        <div style="display:flex;justify-content:space-between;font-size:.8rem;color:#475569;max-width:500px;margin:.5rem auto 0">
            <span><strong>Subject:</strong> {{ $paper->subject }}</span>
            <span><strong>Total Marks:</strong> {{ $paper->total_marks }}</span>
            <span><strong>Time:</strong> {{ $paper->duration_minutes }} min</span>
        </div>
    </div>

    {{-- Instructions --}}
    @if($paper->instructions)
    <div style="padding:.75rem 1rem;border-bottom:1px solid #e2e8f0;font-size:.8rem;color:#475569">
        <strong>Instructions:</strong> {{ $paper->instructions }}
    </div>
    @endif

    {{-- Student Info (blank for printing) --}}
    <div style="padding:.5rem 1rem;border-bottom:1px solid #e2e8f0;font-size:.85rem;display:grid;grid-template-columns:1fr 1fr;gap:.5rem">
        <span>Name: ___________________________</span>
        <span>Roll No: _____________ Class: _______</span>
    </div>

    {{-- Questions --}}
    <div style="padding:1rem">
        @php $currentType = ''; @endphp
        @foreach($paper->questions as $q)
            @if($q->question_type != $currentType)
                @php $currentType = $q->question_type; @endphp
                <h4 style="font-size:.9rem;color:#1a365d;margin:1rem 0 .5rem;text-transform:uppercase;border-bottom:1px solid #e2e8f0;padding-bottom:.25rem">
                    {{ str_replace('_', ' ', ucwords($currentType, '_')) }}
                </h4>
            @endif

            <div style="margin-bottom:.75rem;font-size:.85rem">
                <div>
                    <strong>Q{{ $q->pivot->question_no }}.</strong> {{ $q->question_text }}
                    <span style="float:right;color:#94a3b8;font-size:.75rem">[{{ $q->pivot->marks }} marks]</span>
                </div>

                @if($q->question_type == 'mcq')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.15rem .75rem;margin:.25rem 0 0 1.5rem;font-size:.8rem">
                    <span>(a) {{ $q->option_a }}</span>
                    <span>(b) {{ $q->option_b }}</span>
                    <span>(c) {{ $q->option_c }}</span>
                    <span>(d) {{ $q->option_d }}</span>
                </div>
                @endif

                @if($q->question_type == 'true_false')
                <div style="margin:.25rem 0 0 1.5rem;font-size:.8rem">( True / False )</div>
                @endif

                @if($q->question_type == 'fill_blank')
                <div style="margin:.25rem 0 0 1.5rem;font-size:.8rem">Answer: ___________________</div>
                @endif

                @if(in_array($q->question_type, ['short','long']))
                @for($i = 0; $i < ($q->question_type == 'long' ? 6 : 3); $i++)
                <div style="border-bottom:1px dotted #cbd5e1;margin:.5rem 0 0 1.5rem;height:1.2rem"></div>
                @endfor
                @endif
            </div>
        @endforeach
    </div>

    {{-- Answer Key (hidden by default) --}}
    <div id="answerKey" style="display:none;padding:1rem;border-top:3px double #1a365d;page-break-before:always">
        <h3 style="text-align:center;color:#1a365d;margin-bottom:.75rem">ANSWER KEY</h3>
        <table style="width:100%;border-collapse:collapse;font-size:.85rem">
            <thead><tr style="background:#f1f5f9"><th style="padding:.4rem;border:1px solid #e2e8f0">Q No</th><th style="padding:.4rem;border:1px solid #e2e8f0">Type</th><th style="padding:.4rem;border:1px solid #e2e8f0">Answer</th><th style="padding:.4rem;border:1px solid #e2e8f0">Marks</th></tr></thead>
            <tbody>
                @foreach($paper->questions as $q)
                <tr>
                    <td style="padding:.4rem;border:1px solid #e2e8f0;text-align:center">{{ $q->pivot->question_no }}</td>
                    <td style="padding:.4rem;border:1px solid #e2e8f0">{{ strtoupper(str_replace('_',' ',$q->question_type)) }}</td>
                    <td style="padding:.4rem;border:1px solid #e2e8f0"><strong>{{ $q->correct_answer ?? '-' }}</strong></td>
                    <td style="padding:.4rem;border:1px solid #e2e8f0;text-align:center">{{ $q->pivot->marks }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
@media print {
    .sidebar, .topbar, .btn, nav { display: none !important; }
    .main-content { margin: 0 !important; padding: 0 !important; }
    #paperView { box-shadow: none !important; border: 1px solid #000 !important; }
}
</style>
@endsection
