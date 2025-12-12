@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Product: {{ $product->name }}</h2>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Products
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <!-- Basic Information -->
                        <div class="mb-4">
                            <h5 class="card-title">Basic Information</h5>
                            <div class="mb-3">
                                <label for="name" class="form-label">Product Name *</label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $product->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea name="description" id="description" rows="4" 
                                          class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Price *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="price" id="price" step="0.01" min="0" 
                                               class="form-control @error('price') is-invalid @enderror" 
                                               value="{{ old('price', $product->price) }}" required>
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="stock" class="form-label">Stock Quantity *</label>
                                    <input type="number" name="stock" id="stock" min="0" 
                                           class="form-control @error('stock') is-invalid @enderror" 
                                           value="{{ old('stock', $product->stock) }}" required>
                                        @error('stock')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="category" class="form-label">Category *</label>
                                <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->name }}" {{ old('category', $product->category) == $category->name ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Features -->
                        <div class="mb-4">
                            <h5 class="card-title">Features</h5>
                            <div id="features-container">
                                @php
                                    $features = old('features', $product->features ?? []);
                                @endphp
                                
                                @if(is_array($features) && count($features) > 0)
                                    @foreach($features as $index => $feature)
                                    <div class="input-group mb-2 feature-input">
                                        <input type="text" name="features[]" class="form-control" 
                                               value="{{ $feature }}" placeholder="Enter a feature">
                                        <button type="button" class="btn btn-outline-danger remove-feature">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    @endforeach
                                @else
                                <div class="input-group mb-2 feature-input">
                                    <input type="text" name="features[]" class="form-control" 
                                           placeholder="Enter a feature">
                                    <button type="button" class="btn btn-outline-danger remove-feature">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                @endif
                            </div>
                            <button type="button" id="add-feature" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>Add Feature
                            </button>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Image Upload -->
                        <div class="mb-4">
                            <h5 class="card-title">Product Image</h5>
                            
                            <!-- Current Image -->
                            @if($product->image)
                            <div class="mb-3">
                                <label class="form-label">Current Image</label>
                                <div class="border rounded p-3 text-center">
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                                         class="img-fluid" style="max-height: 180px;">
                                    <p class="mt-2 mb-0">
                                        <small class="text-muted">{{ basename($product->image) }}</small>
                                    </p>
                                </div>
                            </div>
                            @endif
                            
                            <!-- Image Upload Option -->
                            <div class="mb-3">
                                <label for="image_upload" class="form-label">Upload New Image</label>
                                <input type="file" name="image_upload" id="image_upload" 
                                       class="form-control @error('image_upload') is-invalid @enderror" 
                                       accept="image/*">
                                @error('image_upload')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Max 5MB, jpeg, png, jpg, gif, webp</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="image" class="form-label">Or Use Image URL</label>
                                <input type="url" name="image" id="image" 
                                       class="form-control @error('image') is-invalid @enderror" 
                                       value="{{ old('image', $product->image) }}" 
                                       placeholder="https://example.com/image.jpg">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Enter the full URL of the product image</small>
                            </div>
                            
                            <!-- Image Preview for new uploads -->
                            <div class="mt-3">
                                <label class="form-label">New Image Preview</label>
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
                                <input type="checkbox" name="is_featured" id="is_featured" 
                                       class="form-check-input" value="1" 
                                       {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                                <label for="is_featured" class="form-check-label">Featured Product</label>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Update Product
                            </button>
                            
                            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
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

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview for both URL and file upload
    const imageInput = document.getElementById('image');
    const imageUploadInput = document.getElementById('image_upload');
    const imagePreview = document.getElementById('image-preview');
    const noPreview = document.getElementById('no-preview');
    const previewImg = document.getElementById('preview-img');
    
    // Function to show image preview
    function showImagePreview(src) {
        if (src) {
            previewImg.src = src;
            imagePreview.style.display = 'block';
            noPreview.style.display = 'none';
        } else {
            imagePreview.style.display = 'none';
            noPreview.style.display = 'block';
        }
    }
    
    // URL input change
    if (imageInput) {
        imageInput.addEventListener('input', function() {
            showImagePreview(this.value);
        });
        
        // Show preview for existing URL if it exists
        if (imageInput.value) {
            showImagePreview(imageInput.value);
        }
    }
    
    // File upload change
    if (imageUploadInput) {
        imageUploadInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    showImagePreview(e.target.result);
                }
                reader.readAsDataURL(this.files[0]);
            } else {
                showImagePreview('');
            }
        });
    }
    
    // Features management
    const featuresContainer = document.getElementById('features-container');
    const addFeatureBtn = document.getElementById('add-feature');
    
    if (addFeatureBtn) {
        addFeatureBtn.addEventListener('click', function() {
            const newInput = document.createElement('div');
            newInput.className = 'input-group mb-2 feature-input';
            newInput.innerHTML = `
                <input type="text" name="features[]" class="form-control" placeholder="Enter a feature">
                <button type="button" class="btn btn-outline-danger remove-feature">
                    <i class="fas fa-times"></i>
                </button>
            `;
            featuresContainer.appendChild(newInput);
        });
        
        featuresContainer.addEventListener('click', function(e) {
            if (e.target.closest('.remove-feature')) {
                const featureInput = e.target.closest('.feature-input');
                if (document.querySelectorAll('.feature-input').length > 1) {
                    featureInput.remove();
                }
            }
        });
    }
});
</script>
@endsection