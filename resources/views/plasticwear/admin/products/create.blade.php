@extends('plasticwear.layout')

@section('title', 'Add Product')

@section('content')
<style>
    .form-container {
        max-width: 900px;
        margin: 0 auto;
    }
    
    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    
    .form-header h2 {
        color: #333;
        margin: 0;
    }
    
    .back-btn {
        background: #6c757d;
        color: white;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
    }
    
    .back-btn:hover {
        background: #5a6268;
        color: white;
    }
    
    .form-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 15px;
        transition: 0.3s;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #4d8dff;
        box-shadow: 0 0 0 3px rgba(77, 141, 255, 0.2);
    }
    
    .form-control.is-invalid {
        border-color: #ff6b6b;
    }
    
    .invalid-feedback {
        color: #ff6b6b;
        font-size: 14px;
        margin-top: 5px;
    }
    
    .preview-section {
        margin-top: 20px;
    }
    
    .preview-box {
        width: 200px;
        height: 200px;
        border: 2px dashed #ddd;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        overflow: hidden;
        background: #f8f9fa;
    }
    
    .preview-image {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    
    .preview-text {
        color: #6c757d;
        text-align: center;
    }
    
    .submit-btn {
        background: linear-gradient(135deg, #4CAF50, #2E7D32);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        font-size: 16px;
    }
    
    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
    }
    
    .price-input {
        position: relative;
    }
    
    .price-prefix {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #666;
    }
    
    .price-input input {
        padding-left: 40px;
    }
</style>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-plus-circle"></i> Add New Product</h2>
        <a href="{{ route('plasticwear.admin.products.index') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
    
    <div class="form-card">
        <form action="{{ route('plasticwear.admin.products.store') }}" 
              method="POST" 
              enctype="multipart/form-data"
              id="productForm">
            @csrf
            
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label class="form-label" for="name">Product Name *</label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               required
                               placeholder="Enter product name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="5"
                                  placeholder="Enter product description">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="price">Price (Rp) *</label>
                        <div class="price-input">
                            <span class="price-prefix">Rp</span>
                            <input type="number" 
                                   class="form-control @error('price') is-invalid @enderror" 
                                   id="price" 
                                   name="price" 
                                   value="{{ old('price') }}"
                                   min="0" 
                                   step="100"
                                   required
                                   placeholder="0">
                        </div>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label" for="image">Product Image *</label>
                        <input type="file" 
                               class="form-control @error('image') is-invalid @enderror" 
                               id="image" 
                               name="image" 
                               accept="image/*"
                               required
                               onchange="previewImage(event)">
                        <small class="text-muted">Max 2MB. JPG, PNG, WEBP formats</small>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="preview-section">
                        <div class="preview-box" id="imagePreview">
                            <div class="preview-text">
                                <i class="fas fa-image fa-3x mb-3"></i>
                                <p>Image Preview</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-group mt-4">
                <button type="submit" class="submit-btn">
                    <i class="fas fa-save"></i> Save Product
                </button>
                <a href="{{ route('plasticwear.admin.products.index') }}" 
                   class="btn btn-light ms-2">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const preview = document.getElementById('imagePreview');
        const file = event.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `
                    <img src="${e.target.result}" 
                         class="preview-image" 
                         alt="Preview">
                `;
            }
            reader.readAsDataURL(file);
        } else {
            preview.innerHTML = `
                <div class="preview-text">
                    <i class="fas fa-image fa-3x mb-3"></i>
                    <p>Image Preview</p>
                </div>
            `;
        }
    }
</script>
@endsection