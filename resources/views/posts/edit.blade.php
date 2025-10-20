@extends('layouts.app')
@push('style')
<style>
    .ck-editor__editable_inline {
        min-height: 200px;
    }
</style>
@endpush
@section('content')

<div class="container mt-5">
    <h2>Edit Posts</h2>
    <form action="{{ route('posts.update', $post->id) }}" method="POST" class="needs-validation" novalidate>
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $post->title) }}" required maxlength="200">
            @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <textarea name="content" id="content" class="form-control" required>{{ old('content', $post->content) }}</textarea>
            @error('content')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $post->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label">Active</label>
        </div>
        <button type="submit" class="btn btn-primary">Update Post</button>
    </form>
</div>

@endsection

@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
        .create(document.querySelector('#content'))
        .create(error => {
            console.error(error);
        });

        (function () {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Arrat.form(forms).forEach(form => {
                form.addEventListener ('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
@endpush