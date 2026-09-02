@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">{{ isset($heroSlide) ? 'Edit Hero Slide' : 'Add New Hero Slide' }}</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.hero-slides.index') }}">Hero Slides</a></li>
            <li class="breadcrumb-item active">{{ isset($heroSlide) ? 'Edit' : 'Create' }}</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <form action="{{ isset($heroSlide) ? route('admin.hero-slides.update', $heroSlide->id) : route('admin.hero-slides.store') }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf
            @if(isset($heroSlide))
                @method('PUT')
            @endif

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ isset($heroSlide) ? 'Slide Details' : 'Create Slide' }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="title">Hero Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title', $heroSlide->title ?? '') }}" required placeholder="e.g. Passion for Excellence">
                            @error('title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="thumbnail_title">Thumbnail Title</label>
                            <input type="text" name="thumbnail_title" id="thumbnail_title" class="form-control @error('thumbnail_title') is-invalid @enderror" 
                                   value="{{ old('thumbnail_title', $heroSlide->thumbnail_title ?? '') }}" placeholder="e.g. Capabilities">
                            @error('thumbnail_title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="cta_text">CTA Button Text</label>
                            <input type="text" name="cta_text" id="cta_text" class="form-control @error('cta_text') is-invalid @enderror" 
                                   value="{{ old('cta_text', $heroSlide->cta_text ?? '') }}" placeholder="e.g. Explore Our Story">
                            @error('cta_text')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="cta_url">CTA Button URL</label>
                            <input type="text" name="cta_url" id="cta_url" class="form-control @error('cta_url') is-invalid @enderror" 
                                   value="{{ old('cta_url', $heroSlide->cta_url ?? '') }}" placeholder="e.g. /capabilities">
                            @error('cta_url')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="sort_order">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" 
                                   value="{{ old('sort_order', $heroSlide->sort_order ?? 0) }}">
                            @error('sort_order')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="is_active">Status <span class="text-danger">*</span></label>
                            <select name="is_active" id="is_active" class="form-control @error('is_active') is-invalid @enderror" required>
                                <option value="1" {{ old('is_active', isset($heroSlide) ? ($heroSlide->is_active ? '1' : '0') : '1') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active', isset($heroSlide) ? ($heroSlide->is_active ? '1' : '0') : '1') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('is_active')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Hero Description</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Enter slide description...">{{ old('description', $heroSlide->description ?? '') }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="background_image">Background Image <span class="text-muted">(Required for transitions, max 5MB)</span></label>
                            <input type="file" name="background_image" id="background_image" class="form-control-file @error('background_image') is-invalid @enderror" onchange="previewFile(this, 'background_image_preview')">
                            @error('background_image')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <img id="background_image_preview" 
                                 src="{{ isset($heroSlide) && $heroSlide->background_image_url ? $heroSlide->background_image_url : '' }}" 
                                 class="img-thumbnail mt-2 {{ isset($heroSlide) && $heroSlide->background_image ? '' : 'd-none' }}" 
                                 style="max-height: 180px; display: block; object-fit: cover;">
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="thumbnail_image">Thumbnail Image <span class="text-muted">(Used for navigation cards, max 2MB)</span></label>
                            <input type="file" name="thumbnail_image" id="thumbnail_image" class="form-control-file @error('thumbnail_image') is-invalid @enderror" onchange="previewFile(this, 'thumbnail_image_preview')">
                            @error('thumbnail_image')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <div id="thumbnail_image_container" class="mt-2 {{ isset($heroSlide) && $heroSlide->thumbnail_image ? '' : 'd-none' }}">
                                <img id="thumbnail_image_preview" 
                                     src="{{ isset($heroSlide) && $heroSlide->thumbnail_image_url ? $heroSlide->thumbnail_image_url : '' }}" 
                                     class="img-thumbnail" 
                                     style="max-height: 120px; display: block; object-fit: cover; transition: all 0.2s ease-in-out;">
                                @if(isset($heroSlide) && $heroSlide->thumbnail_image)
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" name="remove_thumbnail_image" id="remove_thumbnail_image" value="1" class="custom-control-input" onchange="toggleRemoveThumbnail(this)">
                                        <label class="custom-control-label text-danger font-weight-normal" for="remove_thumbnail_image" style="cursor: pointer;">
                                            <i class="fas fa-trash-alt mr-1"></i> Remove current thumbnail image
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('admin.hero-slides.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Save Hero Slide
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
    // Preview files locally
    function previewFile(input, imgId) {
        let preview = document.getElementById(imgId);
        if (preview && input.files && input.files[0]) {
            let reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                preview.style.opacity = '1';
                preview.style.filter = 'none';

                if (imgId === 'thumbnail_image_preview') {
                    let container = document.getElementById('thumbnail_image_container');
                    if (container) container.classList.remove('d-none');
                    let removeCheckbox = document.getElementById('remove_thumbnail_image');
                    if (removeCheckbox) removeCheckbox.checked = false;
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Toggle thumbnail removal visual feedback
    function toggleRemoveThumbnail(checkbox) {
        let img = document.getElementById('thumbnail_image_preview');
        if (img) {
            if (checkbox.checked) {
                img.style.opacity = '0.35';
                img.style.filter = 'grayscale(100%)';
            } else {
                img.style.opacity = '1';
                img.style.filter = 'none';
            }
        }
    }
</script>
@endsection
