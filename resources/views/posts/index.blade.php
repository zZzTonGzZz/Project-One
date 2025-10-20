@extends('layouts.app')
@section('title','Posts List')
@section('content')
<form method="GET" action="/posts" class="form-inline mb-3">
    <label class="mr-2">Active</label>
    <select name="active" class="form-control mr-2">
        <option value="">All</option>
        <option value="1" {{ request('active')==='1'?'selected':'' }}>Active</option>
        <option value="0" {{ request('active')==='0'?'selected':'' }}>Inactive</option>
    </select>

    <label class="mr-2">Published</label>
    <select name="published" class="form-control mr-2">
        <option value="">All</option>
        <option value="1" {{ request('published')==='1'?'selected':'' }}>Published</option>
        <option value="0" {{ request('published')==='0'?'selected':'' }}>Unpublished</option>
    </select>

    <input type="text" name="search" class="form-control mr-2" placeholder="Search title or content"
           value="{{ request('search') }}">

    <button class="btn btn-secondary btn-sm">Filter</button>
    <a href="/posts" class="btn btn-light ml-2">Reset</a>
</form>
<div class="table-responsive">
    <div class="d-flex align-items-center justify-content-end my-2">
 <a href="/posts/create" class="btn btn-success btn-sm ml-2">Add New</a>
    </div>
<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>Title</th>
            <th>Slug</th>
            <th>Content</th>
            <th class="text-center w-auto">Status</th>
            <th class="text-center w-auto">Published</th>
            <th class="text-center w-auto">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($posts as $post)
        <tr data-id="{{ $post->id }}">
            <td><a href="/posts/{{ $post->id }}">{{ $post->title }}</a></td>
            <td style="word-wrap: break-word;white-space:wrap;" class="w-50">
                {{ $post->slug }}
            </td>
              <td style="word-wrap: break-word;white-space:wrap;" class="w-50">
                {{ $post->content }}
            </td>
            <td class="text-center w-auto">
                <button class="btn btn-sm toggle-active {{ $post->is_active ? 'btn-success' : 'btn-secondary' }}">
                    {{ $post->is_active ? 'Active' : 'Inactive' }}
                </button>
            </td>
            <td class="text-center w-auto">
                <button class="btn btn-sm toggle-publish {{ $post->is_published ? 'btn-info' : 'btn-secondary' }}">
                    {{ $post->is_published ? 'Published' : 'Unpublished' }}
                </button>
            </td>
            <td class="text-center w-auto">
                <a href="/posts/{{ $post->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="/posts/{{ $post->id }}/delete" class="d-inline" onsubmit="return confirm('Delete this post?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Pagination -->
<div class="mt-3">
    {{ $posts->links('pagination::bootstrap-4') }}
</div>
</div>
@endsection

@push('scripts')
    <script>
$(function(){
    // Toggle publish
    $('.toggle-publish').click(function(){
        let tr = $(this).closest('tr');
        let id = tr.data('id');
        let btn = $(this);
        $.post(`/posts/${id}/publish`, {_token:"{{ csrf_token() }}"}, function(){
            btn.toggleClass('btn-info btn-secondary');
            btn.text(btn.hasClass('btn-info') ? 'Published' : 'Unpublished');
        });
    });

    // Toggle active
    $('.toggle-active').click(function(){
        let tr = $(this).closest('tr');
        let id = tr.data('id');
        let btn = $(this);
        $.post(`/posts/${id}/active`, {_token:"{{ csrf_token() }}"}, function(){
            btn.toggleClass('btn-success btn-secondary');
            btn.text(btn.hasClass('btn-success') ? 'Active' : 'Inactive');
        });
    });
});
</script>
@endpush
