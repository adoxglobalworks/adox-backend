@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
  <div class="col-sm-6">
    <h1 class="m-0 text-dark fw-bold">{{ $category->exists ? 'Edit Service Category' : 'Add Service Category' }}</h1>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="{{ url('admin') }}">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.service-categories.index') }}">Service Categories</a></li>
      <li class="breadcrumb-item active">{{ $category->exists ? 'Edit' : 'Create' }}</li>
    </ol>
  </div>
</div>
@stop

@section('content')
<div class="card card-outline card-primary shadow-sm">
  <form action="{{ $category->exists ? route('admin.service-categories.update', $category) : route('admin.service-categories.store') }}"
        method="POST"
        enctype="multipart/form-data">
    @csrf
    @if($category->exists)
      @method('PUT')
    @endif

    <div class="card-body">
      <div class="row">
        <div class="col-md-6 form-group">
          <label for="name">Name <span class="text-danger">*</span></label>
          <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $category->name) }}" required>
        </div>
        <div class="col-md-6 form-group">
          <label for="slug">Slug <small class="text-muted">(auto-generated if blank)</small></label>
          <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $category->slug) }}" placeholder="e.g. content-marketing">
        </div>
        <div class="col-md-6 form-group">
          <label for="enquiry_label">Enquiry Label</label>
          <input type="text" name="enquiry_label" id="enquiry_label" class="form-control" value="{{ old('enquiry_label', $category->enquiry_label) }}" placeholder="e.g. Content">
        </div>
        <div class="col-md-3 form-group">
          <label for="icon">Icon Class / Name</label>
          <input type="text" name="icon" id="icon" class="form-control" value="{{ old('icon', $category->icon) }}" placeholder="e.g. fas fa-pen">
        </div>
        <div class="col-md-3 form-group">
          <label for="sort_order">Sort Order</label>
          <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0">
        </div>
        <div class="col-12 form-group">
          <label for="short_description">Short Description</label>
          <input type="text" name="short_description" id="short_description" class="form-control" value="{{ old('short_description', $category->short_description) }}">
        </div>
        <div class="col-12 form-group">
          <label for="description">Description</label>
          <textarea name="description" id="description" rows="4" class="form-control">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="col-md-6 form-group">
          <label for="image">Category Image</label>
          <input type="file" name="image" id="image" class="form-control-file" accept=".jpg,.jpeg,.png,.webp,.svg">
          @if($category->image_url)
            <div class="mt-2">
              <img src="{{ $category->image_url }}" alt="{{ $category->name }}" style="max-height: 70px; border-radius: 6px;">
            </div>
          @endif
        </div>
        <div class="col-md-6 form-group">
          <label for="seo_title">SEO Title</label>
          <input type="text" name="seo_title" id="seo_title" class="form-control" value="{{ old('seo_title', $category->seo_title) }}">
        </div>
        <div class="col-12 form-group">
          <label for="seo_description">SEO Description</label>
          <textarea name="seo_description" id="seo_description" rows="2" class="form-control">{{ old('seo_description', $category->seo_description) }}</textarea>
        </div>
        <div class="col-12 form-group">
          <div class="custom-control custom-switch">
            <input type="hidden" name="status" value="0">
            <input type="checkbox" name="status" value="1" class="custom-control-input" id="status" {{ old('status', $category->exists ? $category->status : true) ? 'checked' : '' }}>
            <label class="custom-control-label" for="status">Active</label>
          </div>
        </div>
      </div>
    </div>

    <div class="card-footer d-flex justify-content-between">
      <a href="{{ route('admin.service-categories.index') }}" class="btn btn-secondary">Cancel</a>
      <button type="submit" class="btn btn-primary">{{ $category->exists ? 'Update Category' : 'Create Category' }}</button>
    </div>
  </form>
</div>
@stop
