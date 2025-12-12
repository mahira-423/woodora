@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Category: {{ $category->name }}</h2>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Categories
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <!-- Basic Information -->
                        <div class="mb-4">
                            <h5 class="card-title">Basic Information</h5>
                            <div class="mb-3">
                                <label for="name" class="form-label">Category Name *</label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $category->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Slug: <code>{{ $category->slug }}</code></small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" rows="4" 
                                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="parent_id" class="form-label">Parent Category</label>
                                <select name="parent_id" id="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                                    <option value="">No Parent (Main Category)</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" 
                                            {{ old('parent_id', $category->parent_id) == $cat->id ? 'selected' : '' }}
                                            {{ $cat->id == $category->id ? 'disabled' : '' }}>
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
                                       value="{{ old('image', $category->image) }}" 
                                       placeholder="https://example.com/image.jpg">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Optional. Enter the full URL of the category image.</small>
                            </div>
                            
                            <!-- Current Image -->
                            @if($category->image)
                            <div class="mt-3">
                                <label class="form-label">Current Image</label>
                                <div class="border rounded p-3 text-center">
                                    <img src="{{ $category->image }}" alt="{{ $category->name }}" 
                                         class="img-fluid" style="max-height: 180px;">
                                    <p class="mt-2 mb-0">
                                        <small class="text-muted">{{ basename($category->image) }}</small>
                                    </p>
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        <!-- Settings -->
                        <div class="mb-4">
                            <h5 class="card-title">Settings</h5>
                            <div class="form-check form-switch mb-3">
                                <input type="checkbox" name="is_active" id="is_active" 
                                       class="form-check-input" value="1" 
                                       {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                                <label for="is_active" class="form-check-label">Active Category</label>
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                This category has <strong>{{ $category->products()->count() }}</strong> products.
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Update Category
                            </button>
                            
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection