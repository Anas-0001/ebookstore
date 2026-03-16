@extends('layouts.dashlayout')
@section(section: 'content')

@if($errors->any())
  <div class="px-4 py-3 mb-4 text-white bg-gradient-to-tl from-red-700 to-red-500 rounded-lg">
    <ul>
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
<div class="w-full px-6 py-6 mx-auto">
  <div class="flex flex-wrap -mx-3">
    <div class="flex-none w-full max-w-full px-3">
      <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border overflow-hidden">
        <div class="p-6 pb-0 mb-0 bg-white border-b-0 rounded-t-2xl">
          <h6 class="font-bold">Add New Category</h6>
        </div>
        <div class="flex-auto p-6">
          <form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="flex flex-wrap -mx-3">

              <div class="w-full px-3 mb-4">
                <label class="mb-2 ml-1 font-bold text-xs text-slate-700">Category Name</label>
                <input type="text" name="name" class="text-sm block w-full rounded-lg border border-gray-300 p-2 focus:border-fuchsia-300 focus:outline-none" placeholder="Enter category name" required />
              </div>

              <div class="w-full px-3 mb-4">
                <label class="mb-2 ml-1 font-bold text-xs text-slate-700">Description</label>
                <textarea name="description" rows="3" class="text-sm block w-full rounded-lg border border-gray-300 p-2 focus:border-fuchsia-300 focus:outline-none" placeholder="Brief category description..."></textarea>
              </div>

              <div class="w-full px-3 mb-4">
                <label class="mb-2 ml-1 font-bold text-xs text-slate-700">Category Image</label>
                <input type="file" name="image" class="text-sm block w-full rounded-lg border border-gray-300 p-2 focus:border-fuchsia-300 focus:outline-none" />
              </div>

              <div class="w-full px-3 mb-4">
                <label class="mb-2 ml-1 font-bold text-xs text-slate-700">Status</label>
                <select name="is_active" class="text-sm block w-full rounded-lg border border-gray-300 p-2 focus:border-fuchsia-300 focus:outline-none">
                  <option value="1">Active</option>
                  <option value="0">Inactive</option>
                </select>
              </div>

              <div class="w-full px-3 text-center">
                <button type="submit" class="inline-block w-full px-6 py-3 font-bold text-center text-white uppercase align-middle transition-all bg-transparent border-0 rounded-lg cursor-pointer shadow-soft-md bg-gradient-to-tl from-purple-700 to-pink-500 hover:scale-102 active:opacity-85 text-xs tracking-tight-soft">
                  Save Category
                </button>
              </div>

            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection