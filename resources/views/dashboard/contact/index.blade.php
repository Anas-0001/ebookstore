@extends('layouts.dashlayout')
@section('title', 'Contact Messages')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Contact Messages</h6>
                    <span class="badge" style="background:#3498db; color:#fff; padding:6px 14px; border-radius:20px; font-size:13px;">
                        Total: {{ $contacts->count() }}
                    </span>
                </div>
                <div class="card-body px-0 pt-0 pb-2">

                    @if(session('success'))
                        <div class="alert alert-success mx-4 mt-3">{{ session('success') }}</div>
                    @endif

                    @if($contacts->isEmpty())
                        <div class="text-center py-5">
                            <i class="fa-regular fa-envelope" style="font-size:48px; color:#ccc;"></i>
                            <p class="mt-3 text-muted">No messages yet!</p>
                        </div>
                    @else
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Phone</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Subject</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Message</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($contacts as $contact)
                                    <tr>
                                        <td class="ps-4">
                                            <p class="text-xs font-weight-bold mb-0">{{ $loop->iteration }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $contact->name }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs mb-0">{{ $contact->email }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs mb-0">{{ $contact->phone ?? '-' }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs mb-0">{{ $contact->subject }}</p>
                                        </td>
                                        <td style="max-width:200px;">
                                            <p class="text-xs mb-0" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                {{ $contact->message }}
                                            </p>
                                        </td>
                                        <td>
                                            <p class="text-xs mb-0">{{ $contact->created_at->format('d M Y') }}</p>
                                        </td>
                                        <td>
                                            <form action="{{ route('contact.destroy', $contact->id) }}" method="POST"
                                                onsubmit="return confirm('Delete this message?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    style="background:#e74c3c; color:#fff; border:none; padding:5px 12px; border-radius:6px; font-size:12px; cursor:pointer;">
                                                    <i class="fa-solid fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection