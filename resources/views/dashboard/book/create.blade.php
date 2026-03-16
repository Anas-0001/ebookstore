@extends('layouts.dashlayout')
@section(section: 'content')

<div class="flex flex-wrap -mx-3 overflow-hidden">
  </div>
<div class="w-full px-6 py-6 mx-auto">
  <div class="flex flex-wrap -mx-3">
    <div class="flex-none w-full max-w-full px-3">
      <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border overflow-hidden">
        <div class="p-6 pb-0 mb-0 bg-white border-b-0 rounded-t-2xl">
          <h6 class="font-bold">Add New Book Details</h6>
        </div>
        <div class="flex-auto p-6">
          <form action="{{ url('/dashboard/book') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="flex flex-wrap -mx-3">
              <div class="w-full px-3 mb-4 md:w-1/2">
                <label class="mb-2 ml-1 font-bold text-xs text-slate-700">Book Title</label>
                <input type="text" name="title" class="text-sm block w-full rounded-lg border border-gray-300 p-2 focus:border-fuchsia-300 focus:outline-none" placeholder="Enter book title" required />
              </div>
              <div class="w-full px-3 mb-4 md:w-1/2">
                <label class="mb-2 ml-1 font-bold text-xs text-slate-700">Author Name</label>
                <input type="text" name="author" class="text-sm block w-full rounded-lg border border-gray-300 p-2 focus:border-fuchsia-300 focus:outline-none" placeholder="Enter author name" required />
              </div>

              <div class="w-full px-3 mb-4 md:w-1/3">
                <label class="mb-2 ml-1 font-bold text-xs text-slate-700">Category</label>
                <select name="category_id" class="text-sm block w-full rounded-lg border border-gray-300 p-2 focus:border-fuchsia-300 focus:outline-none" required>
                  <option value="">-- Select Category --</option>
                  @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="w-full px-3 mb-4 md:w-1/3">
                <label class="mb-2 ml-1 font-bold text-xs text-slate-700">Price ($)</label>
                <input type="number" step="0.01" name="price" class="text-sm block w-full rounded-lg border border-gray-300 p-2 focus:border-fuchsia-300 focus:outline-none" placeholder="0.00" />
              </div>

              <div class="w-full px-3 mb-4 md:w-1/3">
                <label class="mb-2 ml-1 font-bold text-xs text-slate-700">Format</label>
                <select id="formatSelect" name="format" class="text-sm block w-full rounded-lg border border-gray-300 p-2 focus:border-fuchsia-300 focus:outline-none">
                  <option value="PDF">PDF</option>
                  <option value="Hard Copy">Hard Copy</option>
                  <option value="CD">CD</option>
                </select>
              </div>

              <div class="w-full px-3 mb-4">
                <label class="mb-2 ml-1 font-bold text-xs text-slate-700">Description</label>
                <textarea name="description" rows="3" class="text-sm block w-full rounded-lg border border-gray-300 p-2 focus:border-fuchsia-300 focus:outline-none" placeholder="Brief book description..."></textarea>
              </div>

              <div class="w-full px-3 mb-6">
                <label class="mb-2 ml-1 font-bold text-xs text-slate-700">Cover Image</label>
                <input type="file" name="cover_image" class="text-sm block w-full rounded-lg border border-gray-300 p-2 focus:border-fuchsia-300 focus:outline-none" />
              </div>

              {{-- PDF Upload -- sirf PDF format pe show hoga --}}
              <div id="pdfUploadField" class="w-full px-3 mb-6">
                <label class="mb-2 ml-1 font-bold text-xs text-slate-700">Upload PDF Book</label>
                <input type="file" id="pdfInput" name="book_file" accept=".pdf" class="text-sm block w-full rounded-lg border border-gray-300 p-2 focus:border-fuchsia-300 focus:outline-none" />
              </div>

              <div class="w-full px-3 text-center">
                <button type="submit" class="inline-block w-full px-6 py-3 font-bold text-center text-white uppercase align-middle transition-all bg-transparent border-0 rounded-lg cursor-pointer shadow-soft-md bg-gradient-to-tl from-purple-700 to-pink-500 hover:scale-102 active:opacity-85 text-xs tracking-tight-soft">
                  Save Book to Store
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
    const formatSelect = document.getElementById('formatSelect');
    const pdfUploadField = document.getElementById('pdfUploadField');
    const pdfInput = document.getElementById('pdfInput');

    function togglePdfField() {
        if (formatSelect.value === 'PDF') {
            pdfUploadField.style.display = 'block';
            pdfInput.required = true;
        } else {
            pdfUploadField.style.display = 'none';
            pdfInput.required = false;
            pdfInput.value = '';
        }
    }

    formatSelect.addEventListener('change', togglePdfField);
    togglePdfField(); // page load pe bhi check karo
</script>

@endsection