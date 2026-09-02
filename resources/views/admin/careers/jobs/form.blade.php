@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">{{ isset($job) ? 'Edit Job Post' : 'Add New Job Post' }}</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.careers.jobs.index') }}">Job Posts</a></li>
            <li class="breadcrumb-item active">{{ isset($job) ? 'Edit' : 'Create' }}</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <form action="{{ isset($job) ? route('admin.careers.jobs.update', $job->id) : route('admin.careers.jobs.store') }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf
            @if(isset($job))
                @method('PUT')
            @endif

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ isset($job) ? 'Job Details' : 'Create Job Opening' }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="title">Job Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title', $job->title ?? '') }}" required placeholder="e.g. Assistant Vice President">
                            @error('title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="slug">Slug <span class="text-danger">*</span></label>
                            <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" 
                                   value="{{ old('slug', $job->slug ?? '') }}" required placeholder="auto-generated-if-blank">
                            @error('slug')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="category_id">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-control select2 @error('category_id') is-invalid @enderror" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $job->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="location">Location</label>
                            <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" 
                                   value="{{ old('location', $job->location ?? '') }}" placeholder="e.g. Dubai, UAE">
                            @error('location')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="working_style">Working Style</label>
                            <input type="text" name="working_style" id="working_style" class="form-control @error('working_style') is-invalid @enderror" 
                                   value="{{ old('working_style', $job->working_style ?? '') }}" placeholder="e.g. Office Based, Remote, Hybrid">
                            @error('working_style')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="employment_type">Employment Type</label>
                            <input type="text" name="employment_type" id="employment_type" class="form-control @error('employment_type') is-invalid @enderror" 
                                   value="{{ old('employment_type', $job->employment_type ?? '') }}" placeholder="e.g. Full Time, Contract">
                            @error('employment_type')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="department">Department</label>
                            <input type="text" name="department" id="department" class="form-control @error('department') is-invalid @enderror" 
                                   value="{{ old('department', $job->department ?? '') }}" placeholder="e.g. PSG, PSG Professional, Technology">
                            @error('department')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="experience_required">Experience Required</label>
                            <input type="text" name="experience_required" id="experience_required" class="form-control @error('experience_required') is-invalid @enderror" 
                                   value="{{ old('experience_required', $job->experience_required ?? '') }}" placeholder="e.g. 8+ Years">
                            @error('experience_required')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="language">Language</label>
                            <input type="text" name="language" id="language" class="form-control @error('language') is-invalid @enderror" 
                                   value="{{ old('language', $job->language ?? 'English') }}">
                            @error('language')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="salary_range">Salary Range</label>
                            <input type="text" name="salary_range" id="salary_range" class="form-control @error('salary_range') is-invalid @enderror" 
                                   value="{{ old('salary_range', $job->salary_range ?? '') }}" placeholder="e.g. AED 15,000 - 20,000">
                            @error('salary_range')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="application_button_text">Button Text</label>
                            <input type="text" name="application_button_text" id="application_button_text" class="form-control @error('application_button_text') is-invalid @enderror" 
                                   value="{{ old('application_button_text', $job->application_button_text ?? 'Apply Now') }}">
                            @error('application_button_text')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="Draft" {{ old('status', $job->status ?? '') == 'Draft' ? 'selected' : '' }}>Draft</option>
                                <option value="Published" {{ old('status', $job->status ?? '') == 'Published' ? 'selected' : '' }}>Published</option>
                                <option value="Archived" {{ old('status', $job->status ?? '') == 'Archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="sort_order">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" 
                                   value="{{ old('sort_order', $job->sort_order ?? 0) }}">
                            @error('sort_order')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="published_at">Published Date</label>
                            <input type="datetime-local" name="published_at" id="published_at" class="form-control @error('published_at') is-invalid @enderror" 
                                   value="{{ old('published_at', isset($job) && $job->published_at ? $job->published_at->format('Y-m-d\TH:i') : '') }}">
                            @error('published_at')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6 form-group">
                            <label for="featured_image">Featured Image</label>
                            <input type="file" name="featured_image" id="featured_image" class="form-control-file @error('featured_image') is-invalid @enderror" onchange="previewFile(this, 'featured_image_preview')">
                            @error('featured_image')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <img id="featured_image_preview" 
                                 src="{{ isset($job) && $job->featured_image ? Storage::url('careers/'.$job->featured_image) : '' }}" 
                                 class="img-thumbnail mt-2 {{ isset($job) && $job->featured_image ? '' : 'd-none' }}" 
                                 style="max-height: 120px;">
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <label for="short_description">Short Description</label>
                        <textarea name="short_description" id="short_description" class="form-control @error('short_description') is-invalid @enderror" rows="3">{{ old('short_description', $job->short_description ?? '') }}</textarea>
                        @error('short_description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mt-3">
                        <label for="description">Job Description (Expanded Content) <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" class="form-control summernote @error('description') is-invalid @enderror" rows="10">{{ old('description', $job->description ?? '') }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('admin.careers.jobs.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Save Job Post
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
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Auto-generate slug from title
    $(document).ready(function() {
        $('#title').on('keyup', function() {
            let title = $(this).val();
            if ($('#slug').val() === '' || $('#slug').attr('data-autogenerate') !== 'false') {
                let slug = title.toLowerCase()
                    .replace(/[^a-z0-9 -]/g, '') // remove invalid chars
                    .replace(/\s+/g, '-') // collapse whitespace and replace by -
                    .replace(/-+/g, '-'); // collapse dashes
                $('#slug').val(slug);
            }
        });

        $('#slug').on('change', function() {
            if ($(this).val() !== '') {
                $(this).attr('data-autogenerate', 'false');
            } else {
                $(this).attr('data-autogenerate', 'true');
            }
        });
    });
</script>
@endsection
