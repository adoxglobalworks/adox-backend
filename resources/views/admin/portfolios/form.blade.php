@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
  <div class="col-sm-6">
    <h1 class="m-0 text-dark fw-bold">{{ $portfolio->exists ? 'Edit Portfolio' : 'Add Portfolio' }}</h1>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="{{ url('admin') }}">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.portfolios.index') }}">Portfolios</a></li>
      <li class="breadcrumb-item active">{{ $portfolio->exists ? 'Edit' : 'Create' }}</li>
    </ol>
  </div>
</div>
@stop

@section('content')
<div class="card card-outline card-primary shadow-sm">
  <form action="{{ $portfolio->exists ? route('admin.portfolios.update', $portfolio) : route('admin.portfolios.store') }}"
        method="POST"
        enctype="multipart/form-data">
    @csrf
    @if($portfolio->exists)
      @method('PUT')
    @endif

    <div class="card-body">
      <div class="row">
        <div class="col-md-4 form-group">
          <label for="portfolio_category_id">Category <span class="text-danger">*</span></label>
          <select name="portfolio_category_id" id="portfolio_category_id" class="form-control" required>
            <option value="">Select Category</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" {{ (string) old('portfolio_category_id', $portfolio->portfolio_category_id) === (string) $category->id ? 'selected' : '' }}>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4 form-group">
          <label for="title">Title <span class="text-danger">*</span></label>
          <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $portfolio->title) }}" required placeholder="e.g. Fragrance Campaign Creative">
        </div>
        <div class="col-md-4 form-group">
          <label for="slug">Slug <small class="text-muted">(auto-generated if blank)</small></label>
          <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $portfolio->slug) }}" placeholder="e.g. fragrance-campaign-creative">
        </div>

        <div class="col-md-4 form-group">
          <label for="client_name">Client Name</label>
          <input type="text" name="client_name" id="client_name" class="form-control" value="{{ old('client_name', $portfolio->client_name) }}" placeholder="e.g. Scent Factory">
        </div>
        <div class="col-md-4 form-group">
          <label for="industry">Industry <small class="text-muted">(optional)</small></label>
          <select name="industry" id="industry" class="form-control">
            <option value="">— None —</option>
            @foreach(['ecommerce' => 'E-commerce', 'healthcare' => 'Healthcare', 'education' => 'Education', 'hospitality' => 'Hospitality', 'realestate' => 'Real Estate', 'finance' => 'Finance'] as $val => $label)
              <option value="{{ $val }}" {{ old('industry', $portfolio->industry) === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4 form-group">
          <label for="project_url">Project URL <small class="text-muted">(optional)</small></label>
          <input type="url" name="project_url" id="project_url" class="form-control" value="{{ old('project_url', $portfolio->project_url) }}" placeholder="https://...">
        </div>

        <div class="col-md-6 form-group">
          <label for="image">Portfolio Image @if(!$portfolio->exists)<span class="text-danger">*</span>@endif</label>
          <input type="file" name="image" id="image" class="form-control-file" accept=".jpg,.jpeg,.png,.webp,.svg" {{ $portfolio->exists ? '' : 'required' }}>
          <small class="form-text text-muted">JPG, PNG, WebP, or SVG (max 4MB).</small>
          @if($portfolio->image_url)
            <div class="mt-2">
              <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" style="max-height: 120px; border-radius: 6px;">
            </div>
          @endif
        </div>
        <div class="col-md-3 form-group">
          <label for="sort_order">Sort Order</label>
          <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $portfolio->sort_order ?? 0) }}" min="0">
        </div>
        <div class="col-md-3 form-group d-flex align-items-center">
          <div>
            <div class="custom-control custom-switch mb-2">
              <input type="hidden" name="is_featured" value="0">
              <input type="checkbox" name="is_featured" value="1" class="custom-control-input" id="is_featured" {{ old('is_featured', $portfolio->is_featured) ? 'checked' : '' }}>
              <label class="custom-control-label" for="is_featured">Featured</label>
            </div>
            <div class="custom-control custom-switch">
              <input type="hidden" name="status" value="0">
              <input type="checkbox" name="status" value="1" class="custom-control-input" id="status" {{ old('status', $portfolio->exists ? $portfolio->status : true) ? 'checked' : '' }}>
              <label class="custom-control-label" for="status">Active</label>
            </div>
          </div>
        </div>

        <div class="col-12 form-group">
          <label for="short_description">Short Description</label>
          <input type="text" name="short_description" id="short_description" class="form-control" value="{{ old('short_description', $portfolio->short_description) }}">
        </div>
        <div class="col-12 form-group">
          <label for="description">Description</label>
          <textarea name="description" id="description" rows="4" class="form-control">{{ old('description', $portfolio->description) }}</textarea>
        </div>
        <div class="col-md-6 form-group">
          <label for="results_json">Results / Metrics <small class="text-muted">(JSON array, optional)</small></label>
          <textarea name="results_json" id="results_json" rows="3" class="form-control font-monospace" placeholder='[{"label":"ROAS","value":"4.2x"}]'>{{ old('results_json', $portfolio->results ? json_encode($portfolio->results, JSON_PRETTY_PRINT) : '') }}</textarea>
        </div>
        <div class="col-md-6 form-group">
          <label for="seo_title">SEO Title</label>
          <input type="text" name="seo_title" id="seo_title" class="form-control mb-2" value="{{ old('seo_title', $portfolio->seo_title) }}">
          <label for="seo_description">SEO Description</label>
          <textarea name="seo_description" id="seo_description" rows="1" class="form-control">{{ old('seo_description', $portfolio->seo_description) }}</textarea>
        </div>
      </div>
    </div>

    <div class="card-footer d-flex justify-content-between">
      <a href="{{ route('admin.portfolios.index') }}" class="btn btn-secondary">Cancel</a>
      <button type="submit" class="btn btn-primary">{{ $portfolio->exists ? 'Update Portfolio' : 'Create Portfolio' }}</button>
    </div>
  </form>
</div>
@stop
