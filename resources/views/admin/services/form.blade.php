@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
  <div class="col-sm-6">
    <h1 class="m-0 text-dark fw-bold">{{ $service->exists ? 'Edit Service' : 'Add Service' }}</h1>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="{{ url('admin') }}">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
      <li class="breadcrumb-item active">{{ $service->exists ? 'Edit' : 'Create' }}</li>
    </ol>
  </div>
</div>
@stop

@section('content')
<div class="card card-outline card-primary shadow-sm">
  <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}"
        method="POST"
        enctype="multipart/form-data">
    @csrf
    @if($service->exists)
      @method('PUT')
    @endif

    <div class="card-body">
      <div class="row">
        <div class="col-md-4 form-group">
          <label for="service_category_id">Category <span class="text-danger">*</span></label>
          <select name="service_category_id" id="service_category_id" class="form-control" required>
            <option value="">Select Category</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" {{ (string) old('service_category_id', $service->service_category_id) === (string) $category->id ? 'selected' : '' }}>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4 form-group">
          <label for="title">Title <span class="text-danger">*</span></label>
          <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $service->title) }}" required placeholder="e.g. Content Strategy">
        </div>
        <div class="col-md-4 form-group">
          <label for="slug">Slug <small class="text-muted">(auto-generated if blank)</small></label>
          <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $service->slug) }}" placeholder="e.g. content-strategy">
        </div>

        <div class="col-md-6 form-group">
          <label for="icon">Icon Class / Name</label>
          <input type="text" name="icon" id="icon" class="form-control" value="{{ old('icon', $service->icon) }}">
        </div>
        <div class="col-md-3 form-group">
          <label for="sort_order">Sort Order</label>
          <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0">
        </div>
        <div class="col-md-3 form-group d-flex align-items-end">
          <div>
            <div class="custom-control custom-switch mb-2">
              <input type="hidden" name="is_featured" value="0">
              <input type="checkbox" name="is_featured" value="1" class="custom-control-input" id="is_featured" {{ old('is_featured', $service->is_featured) ? 'checked' : '' }}>
              <label class="custom-control-label" for="is_featured">Featured</label>
            </div>
            <div class="custom-control custom-switch">
              <input type="hidden" name="status" value="0">
              <input type="checkbox" name="status" value="1" class="custom-control-input" id="status" {{ old('status', $service->exists ? $service->status : true) ? 'checked' : '' }}>
              <label class="custom-control-label" for="status">Active</label>
            </div>
          </div>
        </div>

        <div class="col-12 form-group">
          <label for="short_description">Short Description</label>
          <input type="text" name="short_description" id="short_description" class="form-control" value="{{ old('short_description', $service->short_description) }}">
        </div>
        <div class="col-12 form-group">
          <label for="description">Description</label>
          <textarea name="description" id="description" rows="5" class="form-control">{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="col-md-6 form-group">
          <label for="features_json">Features <small class="text-muted">(JSON array, optional)</small></label>
          <textarea name="features_json" id="features_json" rows="4" class="form-control font-monospace" placeholder='[{"title":"Topic Research","description":"..."}]'>{{ old('features_json', $service->features ? json_encode($service->features, JSON_PRETTY_PRINT) : '') }}</textarea>
        </div>
        <div class="col-md-6 form-group">
          <label for="faqs_json">FAQs <small class="text-muted">(JSON array, optional)</small></label>
          <textarea name="faqs_json" id="faqs_json" rows="4" class="form-control font-monospace" placeholder='[{"question":"...","answer":"..."}]'>{{ old('faqs_json', $service->faqs ? json_encode($service->faqs, JSON_PRETTY_PRINT) : '') }}</textarea>
        </div>

        <div class="col-md-6 form-group">
          <label for="image">Service Image</label>
          <input type="file" name="image" id="image" class="form-control-file" accept=".jpg,.jpeg,.png,.webp,.svg">
          @if($service->image_url)
            <div class="mt-2">
              <img src="{{ $service->image_url }}" alt="{{ $service->title }}" style="max-height: 70px; border-radius: 6px;">
            </div>
          @endif
        </div>
        <div class="col-md-6 form-group">
          <label for="seo_title">SEO Title</label>
          <input type="text" name="seo_title" id="seo_title" class="form-control" value="{{ old('seo_title', $service->seo_title) }}">
        </div>
        <div class="col-12 form-group">
          <label for="seo_description">SEO Description</label>
          <textarea name="seo_description" id="seo_description" rows="2" class="form-control">{{ old('seo_description', $service->seo_description) }}</textarea>
        </div>
      </div>
    </div>

    <div class="card-footer d-flex justify-content-between">
      <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
      <button type="submit" class="btn btn-primary">{{ $service->exists ? 'Update Service' : 'Create Service' }}</button>
    </div>
  </form>
</div>
@stop
