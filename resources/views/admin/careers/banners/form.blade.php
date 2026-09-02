@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">{{ isset($banner) ? 'Edit Career Banner' : 'Add New Career Banner' }}</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.careers.banners.index') }}">Banners</a></li>
            <li class="breadcrumb-item active">{{ isset($banner) ? 'Edit' : 'Create' }}</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <form action="{{ isset($banner) ? route('admin.careers.banners.update', $banner->id) : route('admin.careers.banners.store') }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf
            @if(isset($banner))
                @method('PUT')
            @endif

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ isset($banner) ? 'Banner Details' : 'Create Banner' }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="title">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title', $banner->title ?? '') }}" required placeholder="e.g. Join Our Team">
                            @error('title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="subtitle">Subtitle</label>
                            <input type="text" name="subtitle" id="subtitle" class="form-control @error('subtitle') is-invalid @enderror" 
                                   value="{{ old('subtitle', $banner->subtitle ?? '') }}" placeholder="e.g. Shape the future of insurance">
                            @error('subtitle')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="sort_order">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" 
                                   value="{{ old('sort_order', $banner->sort_order ?? 0) }}">
                            @error('sort_order')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', isset($banner) ? ($banner->status ? '1' : '0') : '1') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', isset($banner) ? ($banner->status ? '1' : '0') : '1') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Enter banner description...">{{ old('description', $banner->description ?? '') }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6 form-group">
                            <label for="featured_image">Featured Image</label>
                            <input type="file" name="featured_image" id="featured_image" class="form-control-file @error('featured_image') is-invalid @enderror" onchange="previewFile(this, 'featured_image_preview')">
                            @error('featured_image')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <img id="featured_image_preview" 
                                 src="{{ isset($banner) && $banner->featured_image ? Storage::url('careers/'.$banner->featured_image) : '' }}" 
                                 class="img-thumbnail mt-2 {{ isset($banner) && $banner->featured_image ? '' : 'd-none' }}" 
                                 style="max-height: 150px;">
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="font-weight-bold text-secondary mb-3"><i class="fas fa-chart-bar mr-2"></i> Statistics</h5>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="card card-body bg-light border-0">
                                <h6>Statistic 1</h6>
                                <div class="form-group">
                                    <label for="stat_1_value">Value</label>
                                    <input type="text" name="stat_1_value" id="stat_1_value" class="form-control @error('stat_1_value') is-invalid @enderror" 
                                           value="{{ old('stat_1_value', $banner->stat_1_value ?? '') }}" placeholder="e.g. 150+">
                                    @error('stat_1_value')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group mb-0">
                                    <label for="stat_1_title">Title</label>
                                    <input type="text" name="stat_1_title" id="stat_1_title" class="form-control @error('stat_1_title') is-invalid @enderror" 
                                           value="{{ old('stat_1_title', $banner->stat_1_title ?? '') }}" placeholder="e.g. Employees">
                                    @error('stat_1_title')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card card-body bg-light border-0">
                                <h6>Statistic 2</h6>
                                <div class="form-group">
                                    <label for="stat_2_value">Value</label>
                                    <input type="text" name="stat_2_value" id="stat_2_value" class="form-control @error('stat_2_value') is-invalid @enderror" 
                                           value="{{ old('stat_2_value', $banner->stat_2_value ?? '') }}" placeholder="e.g. 10+">
                                    @error('stat_2_value')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group mb-0">
                                    <label for="stat_2_title">Title</label>
                                    <input type="text" name="stat_2_title" id="stat_2_title" class="form-control @error('stat_2_title') is-invalid @enderror" 
                                           value="{{ old('stat_2_title', $banner->stat_2_title ?? '') }}" placeholder="e.g. Nationalities">
                                    @error('stat_2_title')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card card-body bg-light border-0">
                                <h6>Statistic 3</h6>
                                <div class="form-group">
                                    <label for="stat_3_value">Value</label>
                                    <input type="text" name="stat_3_value" id="stat_3_value" class="form-control @error('stat_3_value') is-invalid @enderror" 
                                           value="{{ old('stat_3_value', $banner->stat_3_value ?? '') }}" placeholder="e.g. 40%">
                                    @error('stat_3_value')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group mb-0">
                                    <label for="stat_3_title">Title</label>
                                    <input type="text" name="stat_3_title" id="stat_3_title" class="form-control @error('stat_3_title') is-invalid @enderror" 
                                           value="{{ old('stat_3_title', $banner->stat_3_title ?? '') }}" placeholder="e.g. Female Representation">
                                    @error('stat_3_title')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="font-weight-bold text-secondary mb-3"><i class="fas fa-images mr-2"></i> Gallery / Slider Images</h5>

                    @if(isset($banner) && $banner->gallery->count() > 0)
                        <div class="row mb-3">
                            @foreach($banner->gallery as $slide)
                                <div class="col-md-2 col-sm-4 mb-3">
                                    <div class="position-relative border rounded p-1 text-center bg-light">
                                        <img src="{{ Storage::url('careers/'.$slide->image) }}" class="img-fluid rounded" style="height: 100px; object-fit: cover; width: 100%;">
                                        <span class="badge badge-secondary position-absolute" style="top: 8px; left: 8px;">Order: {{ $slide->sort_order }}</span>
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-xs btn-danger btn-block" onclick="deleteSlide({{ $slide->id }})">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="gallery_images">Upload New Slider Images</label>
                        <input type="file" name="gallery_images[]" id="gallery_images" class="form-control-file @error('gallery_images') is-invalid @enderror" multiple accept="image/*">
                        <small class="text-muted">You can upload multiple files (jpg, jpeg, png, webp, max 2MB each).</small>
                        @error('gallery_images')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('admin.careers.banners.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Save Career Banner
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(isset($banner))
    <form id="delete-slide-form" action="" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endif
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
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    @if(isset($banner))
    function deleteSlide(slideId) {
        if (confirm('Are you sure you want to delete this gallery image?')) {
            let form = document.getElementById('delete-slide-form');
            form.action = `{{ url('admin/careers/gallery') }}/${slideId}`;
            form.submit();
        }
    }
    @endif
</script>
@endsection
