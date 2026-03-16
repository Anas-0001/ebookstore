@extends('layouts.dashlayout')
@section(section: 'content')

<div class="w-full px-6 py-6 mx-auto">

  @if(session('success'))
    <div class="px-4 py-3 mb-4 text-white bg-gradient-to-tl from-purple-700 to-pink-500 rounded-lg">
      {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
  @endif

  <div class="flex flex-wrap -mx-3">
    <div class="flex-none w-full max-w-full px-3">
      <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border overflow-hidden">

        <div class="p-6 pb-0 mb-0 bg-white border-b-0 rounded-t-2xl flex justify-between items-center">
          <h6 class="font-bold">All Users</h6>
        </div>

        <div class="flex-auto p-6">
          <table class="w-full text-sm text-left">
            <thead>
              <tr class="border-b">
                <th class="py-2 px-3 text-xs text-slate-500">#</th>
                <th class="py-2 px-3 text-xs text-slate-500">Name</th>
                <th class="py-2 px-3 text-xs text-slate-500">Email</th>
                <th class="py-2 px-3 text-xs text-slate-500">Role</th>
                <th class="py-2 px-3 text-xs text-slate-500">Status</th>
                <th class="py-2 px-3 text-xs text-slate-500">Joined</th>
                <th class="py-2 px-3 text-xs text-slate-500" style="min-width:200px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($users as $user)
              <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-3 text-xs">{{ $loop->iteration }}</td>
                <td class="py-3 px-3 text-xs font-bold text-slate-700">{{ $user->name }}</td>
                <td class="py-3 px-3 text-xs text-slate-500">{{ $user->email }}</td>
                <td class="py-3 px-3">
                  <span class="px-2 py-1 text-xs rounded-lg bg-blue-100 text-blue-700">
                    {{ $user->role }}
                  </span>
                </td>
                <td class="py-3 px-3">
                  <span class="px-2 py-1 text-xs rounded-lg {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $user->is_active ? 'Active' : 'Blocked' }}
                  </span>
                </td>
                <td class="py-3 px-3 text-xs text-slate-500">{{ $user->created_at->format('d M, Y') }}</td>
                <td class="py-3 px-3">
                  <div style="display:flex; gap:6px; align-items:center;">

                    @if($user->email === env('ADMIN_EMAIL'))
                      {{-- Yeh main admin hai --}}
                      <span class="badge bg-secondary">Main Admin</span>

                    @elseif($user->role === 'admin' && auth()->user()->email !== env('ADMIN_EMAIL'))
                      {{-- Admin hai aur logged in user main admin nahi --}}
                      <button class="btn btn-warning btn-sm" disabled style="cursor:not-allowed; opacity:0.5;">Block</button>
                      <button class="btn btn-secondary btn-sm" disabled style="cursor:not-allowed; opacity:0.5;">Make User</button>
                      <button class="btn btn-danger btn-sm" disabled style="cursor:not-allowed; opacity:0.5;">Delete</button>

                    @else
                      {{-- Normal user ya main admin logged in hai --}}
                      @if($user->is_active)
                          <a href="{{ route('user.block', $user->id) }}" class="btn btn-warning btn-sm">Block</a>
                      @else
                          <a href="{{ route('user.block', $user->id) }}" class="btn btn-success btn-sm">Unblock</a>
                      @endif

                      @if($user->role === 'user')
                          <a href="{{ route('user.role', $user->id) }}" class="btn btn-primary btn-sm">Make Admin</a>
                      @else
                          <a href="{{ route('user.role', $user->id) }}" class="btn btn-secondary btn-sm">Make User</a>
                      @endif

                      <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline;">
                          @csrf
                          @method('DELETE')
                          <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</button>
                      </form>
                    @endif

                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

@endsection