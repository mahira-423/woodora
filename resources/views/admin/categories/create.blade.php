@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Create New Category</h2>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Categories
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-8">
                        <!-- Basic Information -->
                        <div class="mb-4">
                            <h5 class="card-title">Basic Information</h5>
                            <div class="mb-3">
                                <label for="name" class="form-label">Category Name *</label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Slug will be generated automatically: <span id="slug-preview"></span></small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" rows="4" 
                                          class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="parent_id" class="form-label">Parent Category</label>
                                <select name="parent_id" id="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                                    <option value="">No Parent (Main Category)</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('parent_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('parent_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Image Upload -->
                        <div class="mb-4">
                            <h5 class="card-title">Category Image</h5>
                            <div class="mb-3">
                                <label for="image" class="form-label">Image URL</label>
                                <input type="url" name="image" id="image" 
                                       class="form-control @error('image') is-invalid @enderror" 
                                       value="{{ old('image') }}" 
                                       placeholder="https://example.com/image.jpg">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Optional. Enter the full URL of the category image.</small>
                            </div>
                            
                            <!-- Image Preview -->
                            <div class="mt-3">
                                <label class="form-label">Image Preview</label>
                                <div id="image-preview" class="border rounded p-3 text-center" 
                                     style="min-height: 200px; display: none;">
                                    <img id="preview-img" class="img-fluid" style="max-height: 180px;">
                                </div>
                                <div id="no-preview" class="border rounded p-5 text-center text-muted">
                                    <i class="fas fa-image fa-3x mb-3"></i>
                                    <p>Image preview will appear here</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Settings -->
                        <div class="mb-4">
                            <h5 class="card-title">Settings</h5>
                            <div class="form-check form-switch mb-3">
                                <input type="checkbox" name="is_active" id="is_active" 
                                       class="form-check-input" value="1" 
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label for="is_active" class="form-check-label">Active Category</label>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Create Category
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Slug generation
    const nameInput = document.getElementById('name');
    const slugPreview = document.getElementById('slug-preview');
    
    function generateSlug(text) {
        return text.toLowerCase()
            .replace(/[^\w ]+/g, '')
            .replace(/ +/g, '-');
    }
    
    nameInput.addEventListener('input', function() {
        if (this.value) {
            slugPreview.textContent = generateSlug(this.value);
        } else {
            slugPreview.textContent = '';
        }
    });
    
    // Image preview for URL
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    const noPreview = document.getElementById('no-preview');
    const previewImg = document.getElementById('preview-img');
    
    imageInput.addEventListener('input', function() {
        if (this.value) {
            previewImg.src = this.value;
            imagePreview.style.display = 'block';
            noPreview.style.display = 'none';
        } else {
            imagePreview.style.display = 'none';
            noPreview.style.display = 'block';
        }
    });
});
</script>
@endsection