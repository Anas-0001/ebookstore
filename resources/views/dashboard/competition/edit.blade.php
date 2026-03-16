@extends('layouts.dashlayout')
@section('title', 'Edit Competition')
@section('content')

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header pb-0">
                    <h6>Edit Competition</h6>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('admin.competitions.update', $competition->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-3">
                            <div class="col-lg-12">
                                <label class="form-label">Title *</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $competition->title) }}" required>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">Type *</label>
                                <select name="type" class="form-control" required>
                                    <option value="Essay Writing" {{ $competition->type == 'Essay Writing' ? 'selected' : '' }}>Essay Writing</option>
                                    <option value="Story Writing" {{ $competition->type == 'Story Writing' ? 'selected' : '' }}>Story Writing</option>
                                </select>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">Status *</label>
                                <select name="status" class="form-control" required>
                                    <option value="Upcoming" {{ $competition->status == 'Upcoming' ? 'selected' : '' }}>Upcoming</option>
                                    <option value="Active" {{ $competition->status == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Closed" {{ $competition->status == 'Closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label">Topic</label>
                                <input type="text" name="topic" class="form-control" value="{{ old('topic', $competition->topic) }}">
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label">Prize</label>
                                <input type="text" name="prize" class="form-control" value="{{ old('prize', $competition->prize) }}">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">Start Date *</label>
                                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $competition->start_date->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">End Date *</label>
                                <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $competition->end_date->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">Time Limit (Hours) *</label>
                                <input type="number" name="time_limit_hours" class="form-control" value="{{ old('time_limit_hours', $competition->time_limit_hours) }}" min="1" required>
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description', $competition->description) }}</textarea>
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label">Rules</label>
                                <textarea name="rules" class="form-control" rows="4">{{ old('rules', $competition->rules) }}</textarea>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <button type="submit" class="btn btn-primary me-2">Update Competition</button>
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