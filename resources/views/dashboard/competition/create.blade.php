@extends('layouts.dashlayout')
@section('title', 'Create Competition')
@section('content')

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header pb-0">
                    <h6>Create New Competition</h6>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('admin.competitions.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-lg-12">
                                <label class="form-label">Title *</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">Type *</label>
                                <select name="type" class="form-control" required>
                                    <option value="">Select Type</option>
                                    <option value="Essay Writing" {{ old('type') == 'Essay Writing' ? 'selected' : '' }}>Essay Writing</option>
                                    <option value="Story Writing" {{ old('type') == 'Story Writing' ? 'selected' : '' }}>Story Writing</option>
                                </select>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">Status *</label>
                                <select name="status" class="form-control" required>
                                    <option value="Upcoming" {{ old('status') == 'Upcoming' ? 'selected' : '' }}>Upcoming</option>
                                    <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Closed" {{ old('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label">Topic (for Essay Writing)</label>
                                <input type="text" name="topic" class="form-control" value="{{ old('topic') }}" placeholder="e.g. The Future of Technology">
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label">Prize</label>
                                <input type="text" name="prize" class="form-control" value="{{ old('prize') }}" placeholder="e.g. GK Books + Certificate">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">Start Date *</label>
                                <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">End Date *</label>
                                <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">Time Limit (Hours) *</label>
                                <input type="number" name="time_limit_hours" class="form-control" value="{{ old('time_limit_hours', 3) }}" min="1" required>
                                <small class="text-muted">Time limit for essay writing from page access</small>
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Competition description...">{{ old('description') }}</textarea>
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label">Rules</label>
                                <textarea name="rules" class="form-control" rows="4" placeholder="Competition rules...">{{ old('rules') }}</textarea>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <button type="submit" class="btn btn-primary me-2">Create Competition</button>
                                <a href="{{ route('admin.competitions.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection