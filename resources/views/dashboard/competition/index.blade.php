@extends('layouts.dashlayout')
@section('title', 'Competitions')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>All Competitions</h6>
                    <a href="{{ route('admin.competitions.create') }}" class="btn btn-sm btn-primary">
                        <i class="fa fa-plus me-1"></i> Add Competition
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success mx-4 mt-3">{{ session('success') }}</div>
                @endif

                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Title</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Type</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Entries</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Start</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">End</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($competitions as $comp)
                                <tr>
                                    <td class="ps-4">{{ $comp->id }}</td>
                                    <td><p class="text-xs font-weight-bold mb-0">{{ $comp->title }}</p></td>
                                    <td><p class="text-xs mb-0">{{ $comp->type }}</p></td>
                                    <td>
                                        @php
                                            $color = match($comp->status) {
                                                'Active'   => '#27ae60',
                                                'Upcoming' => '#f39c12',
                                                'Closed'   => '#e74c3c',
                                                default    => '#95a5a6'
                                            };
                                        @endphp
                                        <span style="background:{{ $color }}; color:#fff; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:600;">
                                            {{ $comp->status }}
                                        </span>
                                    </td>
                                    <td><p class="text-xs font-weight-bold mb-0">{{ $comp->entries_count }}</p></td>
                                    <td><p class="text-xs mb-0">{{ $comp->start_date->format('d M Y') }}</p></td>
                                    <td><p class="text-xs mb-0">{{ $comp->end_date->format('d M Y') }}</p></td>
                                    <td>
                                        <a href="{{ route('admin.competitions.show', $comp->id) }}" class="btn btn-sm btn-info">View</a>
                                        <a href="{{ route('admin.competitions.edit', $comp->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('admin.competitions.destroy', $comp->id) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this competition?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">No competitions found!</td>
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