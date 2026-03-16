@extends('layouts.dashlayout')
@section('content')

<div class="container mt-4">

<h4 class="mb-4">Edit Book</h4>

<form action="{{ route('book.update',$book->id) }}" method="POST" enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Title</label>
<input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Author</label>
<input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
</div>

<div class="col-md-12 mb-3">
<label class="form-label">Description</label>
<textarea name="description" class="form-control" rows="3">{{ $book->description }}</textarea>
</div>

<div class="col-md-4 mb-3">
<label class="form-label">Price</label>
<input type="number" name="price" class="form-control" value="{{ $book->price }}">
</div>

<div class="col-md-4 mb-3">
<label class="form-label">Cover Image</label>
<input type="file" name="cover_image" class="form-control">

@if($book->cover_image)
<div class="mt-2">
<img src="{{ asset('storage/'.$book->cover_image) }}" width="80">
</div>
@endif

</div>

<div class="col-md-4 mb-3">
<label class="form-label">Book PDF</label>
<input type="file" name="book_file" class="form-control">

@if($book->file_path)
<div class="mt-2">
<a href="{{ asset('storage/'.$book->file_path) }}" target="_blank">View Current PDF</a>
</div>
@endif

</div>

</div>

<div class="mt-3">

<button type="submit" class="btn btn-success">
Update Book
</button>

<a href="{{ route('book.index') }}" class="btn btn-secondary">
Cancel
</a>

</div>

</form>

</div>

@endsection
<script>
    const formatSelect = document.getElementById('format');
    const pdfField = document.getElementById('pdf-upload-field');

    function togglePdfField() {
        if (formatSelect.value === 'PDF') {
            pdfField.style.display = 'block';
            pdfField.querySelector('input').required = true;
        } else {
            pdfField.style.display = 'none';
            pdfField.querySelector('input').required = false;
        }
    }

    formatSelect.addEventListener('change', togglePdfField);
    togglePdfField(); // page load pe bhi check karo
</script>