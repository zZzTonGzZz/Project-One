@extends('layouts.app')
@section('title','New Create')
@push('styles')
    <style>
        .ck-editor__editable_inline{
            min-height: 200px;
        }
    </style>
@endpush
@section("content")
<div class="container-fluid mt-2">
    <div class="card bg-dark-subtle">
        <div class="card-harder">
            <h2>Create Post</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('posts.store') }}" method="POST" class="needs-validation" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required maxlength="200">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea name="content" id="content" class="form-control" required>{{ old('content') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 form-check">
                    <input type="check-box" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active') ? 'checked' : '' }}>
                    <label for="is_active" class="form-check-label">Active</label>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Create Post</button>
            </form>
        </div>
    </div>
</div>

@endsection
@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
        .create(document.querySelector('#content'))
        .catch(error => {
            console.error(error);
        });

        (function () {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
@endpush