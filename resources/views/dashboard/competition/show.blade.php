@extends('layouts.dashlayout')
@section('title', 'Competition Details')
@section('content')

<div class="container-fluid py-4">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Competition Info --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>{{ $competition->title }}</h6>
                    <a href="{{ route('admin.competitions.edit', $competition->id) }}" class="btn btn-sm btn-warning">Edit</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <p class="text-xs text-secondary mb-1">Type</p>
                            <p class="font-weight-bold text-sm">{{ $competition->type }}</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-xs text-secondary mb-1">Status</p>
                            @php
                                $color = match($competition->status) {
                                    'Active'   => '#27ae60',
                                    'Upcoming' => '#f39c12',
                                    'Closed'   => '#e74c3c',
                                    default    => '#95a5a6'
                                };
                            @endphp
                            <span style="background:{{ $color }}; color:#fff; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:600;">
                                {{ $competition->status }}
                            </span>
                        </div>
                        <div class="col-md-3">
                            <p class="text-xs text-secondary mb-1">Start Date</p>
                            <p class="font-weight-bold text-sm">{{ $competition->start_date->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-xs text-secondary mb-1">End Date</p>
                            <p class="font-weight-bold text-sm">{{ $competition->end_date->format('d M Y') }}</p>
                        </div>
                        @if($competition->topic)
                        <div class="col-md-6 mt-3">
                            <p class="text-xs text-secondary mb-1">Topic</p>
                            <p class="font-weight-bold text-sm">{{ $competition->topic }}</p>
                        </div>
                        @endif
                        @if($competition->prize)
                        <div class="col-md-6 mt-3">
                            <p class="text-xs text-secondary mb-1">Prize</p>
                            <p class="font-weight-bold text-sm">{{ $competition->prize }}</p>
                        </div>
                        @endif
                        @if($competition->rules)
                        <div class="col-12 mt-3">
                            <p class="text-xs text-secondary mb-1">Rules</p>
                            <p class="text-sm">{{ $competition->rules }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Entries --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h6>Submissions ({{ $competition->entries->count() }})</h6>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Submitted At</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">File</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($competition->entries as $entry)
                                <tr>
                                    <td class="ps-4">{{ $entry->id }}</td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $entry->user->name }}</p>
                                        <p class="text-xs text-secondary mb-0">{{ $entry->user->email }}</p>
                                    </td>
                                    <td><p class="text-xs mb-0">{{ $entry->submitted_at ? $entry->submitted_at->format('d M Y, h:i A') : 'N/A' }}</p></td>
                                    <td>
                                        @if($entry->file_path)
                                            <a href="{{ asset('storage/' . $entry->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fa fa-download me-1"></i> Download
                                            </a>
                                        @else
                                            <span class="text-xs text-secondary">No file</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $eColor = match($entry->status) {
                                                'Winner'   => '#27ae60',
                                                'Rejected' => '#e74c3c',
                                                default    => '#f39c12'
                                            };
                                        @endphp
                                        <span style="background:{{ $eColor }}; color:#fff; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600;">
                                            {{ $entry->status }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($entry->status == 'Pending')
                                        <form action="{{ route('admin.competition.winner', $entry->id) }}" method="POST" style="display:inline;">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success">🏆 Winner</button>
                                        </form>
                                        <form action="{{ route('admin.competition.reject', $entry->id) }}" method="POST" style="display:inline;">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                        </form>
                                        @else
                                            <span class="text-xs text-secondary">{{ $entry->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">No submissions yet!</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection