@extends('layouts.dashlayout')
@section('content')

<style>

.container{
    width:90%;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.08);
}

.table-wrapper{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:900px;
}

th{
    background:#f8f9fa;
    padding:12px;
    text-align:center;
    border-bottom:2px solid #ddd;
    font-size:14px;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
    text-align:center;
    vertical-align:middle;
}

tr:hover{
    background:#f7f7f7;
}

.description{
    max-width:180px;
    word-wrap:break-word;
}

.book-img{
    width:45px;
    height:60px;
    object-fit:cover;
    border-radius:6px;
}

.action-btns{
    display:flex;
    justify-content:center;
    gap:6px;
}

.action-btns .btn{
    padding:5px 10px;
    font-size:12px;
}

</style>

@if(session('success'))
<div class="p-3 mb-4 text-sm text-white bg-success rounded">
    {{ session('success') }}
</div>
@endif

<div class="container">

<div class="d-flex justify-content-between mb-4">

<h6 class="mb-0 font-bold">Books Records</h6>

<a href="{{ url('/dashboard/book/create') }}" 
class="btn btn-sm text-white"
style="background-image: linear-gradient(310deg, #7928ca 0%, #ff0080 100%); border: none;">
+ Add Books
</a>

</div>

<div class="table-wrapper">
<table>

<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Description</th>
<th>Price</th>
<th>Category</th>
<th>Cover</th>
<th>File</th>
<th>Created</th>
<th>Action</th>
</tr>

@foreach($books as $item)

<tr>

<td>{{$item->id}}</td>
<td>{{$item->title}}</td>
<td>{{$item->author}}</td>

<td class="description">
    {{ Str::limit($item->description, 50) }}
</td>

<td>
<span class="fw-bold text-dark">
${{$item->price}}
</span>
</td>

<td>
  {{ $item->category ? $item->category->name : 'N/A' }}
</td>

<td>

@if($item->cover_image)
<img src="{{ asset('storage/' . $item->cover_image) }}" class="book-img">
@else
<span class="text-muted small">No Image</span>
@endif

</td>

<td>

@if($item->file_path)
<a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" class="text-danger small fw-bold">
View PDF
</a>
@else
<span class="text-muted small">No File</span>
@endif

</td>

<td>
{{$item->created_at->format('d M, Y')}}
</td>

<td>
<div class="action-btns">

<a href="{{ route('book.edit',$item->id) }}" class="btn btn-primary btn-sm">
Edit
</a>

<form action="{{ route('book.destroy',$item->id) }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')

<button class="btn btn-danger  btn-sm"
onclick="return confirm('Are you sure you want to delete this book?')">
Delete
</button>

</form>

</div>

</div>

</td>

</tr>

@endforeach

</table>
</div>

</div>

@endsection