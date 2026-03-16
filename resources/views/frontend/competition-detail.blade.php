@extends('layouts.frontlayout')
@section('title', '{{ $competition->title }} - Bookle')
@section('frontcontent')

<!-- Breadcrumb -->
<div class="breadcrumb-wrapper">
    <div class="book1"><img src="{{ asset('frontasset/img/hero/book1.png') }}" alt="book"></div>
    <div class="book2"><img src="{{ asset('frontasset/img/hero/book2.png') }}" alt="book"></div>
    <div class="container">
        <div class="page-heading">
            <h1>{{ $competition->title }}</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li><a href="{{ route('competitions.index') }}">Competitions</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>{{ $competition->title }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<section class="shop-section section-padding fix">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
        @endif

        <div class="row g-5">

            {{-- Competition Details --}}
            <div class="col-lg-7">
                <div class="card" style="border-radius:12px; box-shadow:0 2px 15px rgba(0,0,0,0.08); border:none;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            @php
                                $color = match($competition->status) {
                                    'Active'   => '#27ae60',
                                    'Upcoming' => '#f39c12',
                                    'Closed'   => '#e74c3c',
                                    default    => '#95a5a6'
                                };
                            @endphp
                            <span style="background:{{ $color }}; color:#fff; padding:5px 15px; border-radius:20px; font-size:12px; font-weight:600;">
                                {{ $competition->status }}
                            </span>
                            <span style="background:#f0f4ff; color:#6366f1; padding:5px 12px; border-radius:20px; font-size:12px; font-weight:600;">
                                {{ $competition->type }}
                            </span>
                        </div>

                        <h4 style="font-weight:700; color:#1a1a2e; margin-bottom:20px;">{{ $competition->title }}</h4>

                        @if($competition->topic)
                        <div class="mb-3 p-3" style="background:#fff8e1; border-radius:8px; border-left:4px solid #f39c12;">
                            <p class="mb-0" style="font-size:14px;"><strong><i class="fa-solid fa-lightbulb me-2" style="color:#f39c12;"></i>Topic:</strong> {{ $competition->topic }}</p>
                        </div>
                        @endif

                        @if($competition->prize)
                        <div class="mb-3 p-3" style="background:#fffde7; border-radius:8px; border-left:4px solid #f1c40f;">
                            <p class="mb-0" style="font-size:14px;"><strong><i class="fa-solid fa-trophy me-2" style="color:#f1c40f;"></i>Prize:</strong> {{ $competition->prize }}</p>
                        </div>
                        @endif

                        <div class="mb-3">
                            <p style="font-size:14px; color:#666;"><i class="fa-solid fa-calendar me-2" style="color:#3498db;"></i><strong>Duration:</strong> {{ $competition->start_date->format('d M Y') }} — {{ $competition->end_date->format('d M Y') }}</p>
                        </div>

                        @if($competition->type === 'Essay Writing')
                        <div class="mb-3 p-3" style="background:#fef0f0; border-radius:8px; border-left:4px solid #e74c3c;">
                            <p class="mb-0" style="font-size:14px;"><strong><i class="fa-solid fa-clock me-2" style="color:#e74c3c;"></i>Time Limit:</strong> {{ $competition->time_limit_hours }} Hours from page access</p>
                        </div>
                        @endif

                        @if($competition->description)
                        <div class="mt-4">
                            <h6 style="font-weight:700;">About this Competition</h6>
                            <p style="font-size:14px; color:#666; line-height:1.8;">{{ $competition->description }}</p>
                        </div>
                        @endif

                        @if($competition->rules)
                        <div class="mt-4">
                            <h6 style="font-weight:700;">Rules & Guidelines</h6>
                            <p style="font-size:14px; color:#666; line-height:1.8; white-space:pre-line;">{{ $competition->rules }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Submit Entry --}}
            <div class="col-lg-5">

                {{-- Timer (only for Essay Writing) --}}
                @if($competition->type === 'Essay Writing' && $competition->status === 'Active' && !$alreadySubmitted)
                <div class="card mb-4" style="border-radius:12px; border:2px solid #e74c3c; box-shadow:0 2px 15px rgba(231,76,60,0.15);">
                    <div class="card-body p-4 text-center">
                        <h6 style="color:#e74c3c; font-weight:700; margin-bottom:10px;">
                            <i class="fa-solid fa-clock me-2"></i> Time Remaining
                        </h6>
                        <div id="timer" style="font-size:42px; font-weight:800; color:#e74c3c; letter-spacing:2px;">
                            {{ str_pad($competition->time_limit_hours, 2, '0', STR_PAD_LEFT) }}:00:00
                        </div>
                        <p style="font-size:12px; color:#999; margin-top:8px;">Submit before time runs out!</p>
                    </div>
                </div>
                @endif

                {{-- Submit Form --}}
                <div class="card" style="border-radius:12px; box-shadow:0 2px 15px rgba(0,0,0,0.08); border:none;">
                    <div class="card-body p-4">
                        @if($alreadySubmitted)
                            <div class="text-center py-4">
                                <i class="fa-solid fa-circle-check" style="font-size:50px; color:#27ae60;"></i>
                                <h5 class="mt-3" style="font-weight:700;">Already Submitted!</h5>
                                <p style="color:#666; font-size:14px;">You have already submitted your entry for this competition.</p>
                                <a href="{{ route('competitions.index') }}" class="theme-btn mt-2">Back to Competitions</a>
                            </div>
                        @elseif($competition->status === 'Active')
                            <h6 style="font-weight:700; margin-bottom:20px;">Submit Your Entry</h6>
                            <form action="{{ route('competitions.submit', $competition->id) }}" method="POST" enctype="multipart/form-data" id="submitForm">
                                @csrf
                                <div class="mb-3">
                                    <label style="font-size:14px; font-weight:600; color:#344767;">Upload File (PDF/DOC/DOCX)</label>
                                    <input type="file" name="entry_file" class="form-control mt-2" accept=".pdf,.doc,.docx" required id="entryFile">
                                    <small style="color:#999; font-size:12px;">Max size: 5MB</small>
                                </div>
                                <button type="submit" class="theme-btn w-100" id="submitBtn">
                                    Submit Entry <i class="fa-solid fa-paper-plane ms-1"></i>
                                </button>
                            </form>
                        @elseif($competition->status === 'Upcoming')
                            <div class="text-center py-4">
                                <i class="fa-solid fa-hourglass-start" style="font-size:50px; color:#f39c12;"></i>
                                <h5 class="mt-3" style="font-weight:700;">Coming Soon!</h5>
                                <p style="color:#666; font-size:14px;">This competition starts on {{ $competition->start_date->format('d M Y') }}</p>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fa-solid fa-lock" style="font-size:50px; color:#e74c3c;"></i>
                                <h5 class="mt-3" style="font-weight:700;">Competition Closed!</h5>
                                <p style="color:#666; font-size:14px;">This competition has ended.</p>
                                <a href="{{ route('competitions.index') }}" class="theme-btn mt-2">View Other Competitions</a>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- Timer Script --}}
@if($competition->type === 'Essay Writing' && $competition->status === 'Active' && !$alreadySubmitted)
<script>
    // Timer in seconds
    let totalSeconds = {{ $competition->time_limit_hours * 3600 }};

    // Check if timer was already started in this session
    const timerKey = 'competition_timer_{{ $competition->id }}';
    const storedEnd = localStorage.getItem(timerKey);

    let endTime;
    if (storedEnd) {
        endTime = parseInt(storedEnd);
    } else {
        endTime = Date.now() + (totalSeconds * 1000);
        localStorage.setItem(timerKey, endTime);
    }

    function updateTimer() {
        const remaining = Math.max(0, Math.floor((endTime - Date.now()) / 1000));

        const hours   = Math.floor(remaining / 3600);
        const minutes = Math.floor((remaining % 3600) / 60);
        const seconds = remaining % 60;

        document.getElementById('timer').textContent =
            String(hours).padStart(2, '0') + ':' +
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');

        if (remaining <= 0) {
            clearInterval(timerInterval);
            document.getElementById('timer').textContent = '00:00:00';
            document.getElementById('submitBtn').disabled = true;
            document.getElementById('submitBtn').textContent = 'Time Expired!';
            document.getElementById('entryFile').disabled = true;
            localStorage.removeItem(timerKey);
            alert('Time is up! You can no longer submit your entry.');
        }

        // Warning when 10 minutes left
        if (remaining === 600) {
            alert('Warning: Only 10 minutes remaining!');
        }
    }

    const timerInterval = setInterval(updateTimer, 1000);
    updateTimer();
</script>
@endif

@endsection