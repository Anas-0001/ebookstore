@extends('layouts.dashlayout')
@section(section: 'content')

<div class="w-full px-6 py-6 mx-auto">
@if(session('success'))
  <div class="px-4 py-3 mb-4 text-white bg-gradient-to-tl from-purple-700 to-pink-500 rounded-lg">
    {{ session('success') }}
  </div>
@endif

@if(session('error'))
  <div class="px-4 py-3 mb-4 text-white bg-gradient-to-tl from-red-700 to-red-500 rounded-lg">
    {{ session('error') }}
  </div>
@endif

  <div class="flex flex-wrap -mx-3">
    <div class="flex-none w-full max-w-full px-3">
      <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border overflow-hidden">

        {{-- Header --}}
        <div class="p-6 pb-0 mb-0 bg-white border-b-0 rounded-t-2xl flex justify-between items-center">
          <h6 class="font-bold">All Categories</h6>
          <a href="{{ route('category.create') }}" class="inline-block px-4 py-2 font-bold text-center text-white uppercase text-xs rounded-lg bg-gradient-to-tl from-purple-700 to-pink-500">
            + Add New
          </a>
        </div>

        {{-- Table --}}
        <div class="flex-auto p-6">
          <table class="w-full text-sm text-left">
            <thead>
              <tr class="border-b">
                <th class="py-2 px-3 text-xs text-slate-500">#</th>
                <th class="py-2 px-3 text-xs text-slate-500">Image</th>
                <th class="py-2 px-3 text-xs text-slate-500">Name</th>
                <th class="py-2 px-3 text-xs text-slate-500">Description</th>
                <th class="py-2 px-3 text-xs text-slate-500">Status</th>
                <th class="py-2 px-3 text-xs text-slate-500" style="min-width: 140px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($categories as $category)
              <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-3 text-xs">{{ $loop->iteration }}</td>
                <td class="py-3 px-3">
                  @if($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}" class="w-12 h-12 object-cover rounded-lg" />
                  @else
                    <div class="w-12 h-12 rounded-lg bg-gradient-to-tl from-purple-700 to-pink-500 flex items-center justify-center">
                      <span class="text-white font-bold text-sm">{{ strtoupper(substr($category->name, 0, 1)) }}</span>
                    </div>
                  @endif
                </td>
                <td class="py-3 px-3 text-xs font-bold text-slate-700">{{ $category->name }}</td>
                <td class="py-3 px-3 text-xs text-slate-500">{{ Str::limit($category->description, 40) ?? 'No description' }}</td>
                <td class="py-3 px-3">
                  <span class="px-2 py-1 text-xs rounded-lg {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="py-3 px-3">
                  <div style="display: flex; gap: 8px; align-items: center;">
                    <a href="{{ route('category.edit', $category->id) }}" class="px-3 py-1 text-xs font-bold text-white rounded-lg bg-gradient-to-tl from-purple-700 to-pink-500">
                      Edit
                    </a>
                    <form action="{{ route('category.destroy', $category->id) }}" method="POST" style="margin: 0;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" onclick="return confirm('Are you sure?')"  class="px-3 py-1 text-xs font-bold text-white rounded-lg bg-gradient-to-tl from-purple-700 to-pink-500">
                        Delete
                      </button>
                    </form>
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