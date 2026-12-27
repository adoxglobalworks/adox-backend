@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
  <div class="col-sm-6">
    <h1 class="m-0 text-dark fw-bold">{{ $category->exists ? 'Edit Portfolio Category' : 'Add Portfolio Category' }}</h1>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="{{ url('admin') }}">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.portfolio-categories.index') }}">Portfolio Categories</a></li>
      <li class="breadcrumb-item active">{{ $category->exists ? 'Edit' : 'Create' }}</li>
    </ol>
  </div>
</div>
@stop

@section('content')
<div class="card card-outline card-primary shadow-sm">
  <form action="{{ $category->exists ? route('admin.portfolio-categories.update', $category) : route('admin.portfolio-categories.store') }}" method="POST">
    @csrf
    @if($category->exists)
      @method('PUT')
    @endif

    <div class="card-body">
      <div class="row">
        <div class="col-md-5 form-group">
          <label for="name">Name <span class="text-danger">*</span></label>
          <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $category->name) }}" required placeholder="e.g. Social Media">
        </div>
        <div class="col-md-5 form-group">
          <label for="slug">Slug <small class="text-muted">(auto-generated if blank)</small></label>
          <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $category->slug) }}" placeholder="e.g. social">
        </div>
        <div class="col-md-2 form-group">
          <label for="sort_order">Sort Order</label>
          <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0">
        </div>
        <div class="col-12 form-group">
          <label for="short_description">Short Description</label>
          <input type="text" name="short_description" id="short_description" class="form-control" value="{{ old('short_description', $category->short_description) }}">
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
      <a href="{{ route('admin.portfolio-categories.index') }}" class="btn btn-secondary">Cancel</a>
      <button type="submit" class="btn btn-primary">{{ $category->exists ? 'Update Category' : 'Create Category' }}</button>
    </div>
  </form>
</div>
@stop
