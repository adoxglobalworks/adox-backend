@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
  <div class="col-sm-6">
    <h1 class="m-0 text-dark fw-bold">Portfolio Categories</h1>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="{{ url('admin') }}">Dashboard</a></li>
      <li class="breadcrumb-item active">Portfolio Categories</li>
    </ol>
  </div>
</div>
@stop

@section('content')
<div class="card card-outline card-primary shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
    <form method="GET" action="{{ route('admin.portfolio-categories.index') }}" class="form-inline mr-2">
      <div class="input-group input-group-sm">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search categories...">
        <div class="input-group-append">
          <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
        </div>
      </div>
    </form>
    <div>
      <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary btn-sm mr-1">
        <i class="fas fa-images mr-1"></i> Portfolios
      </a>
      <a href="{{ route('admin.portfolio-categories.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus mr-1"></i> Add Category
      </a>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="bg-light">
          <tr>
            <th style="width:70px;">Order</th>
            <th>Name</th>
            <th>Slug</th>
            <th style="width:120px;">Portfolios</th>
            <th style="width:100px;">Status</th>
            <th style="width:140px;" class="text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($categories as $category)
            <tr>
              <td>{{ $category->sort_order }}</td>
              <td class="font-weight-bold">{{ $category->name }}</td>
              <td><code>{{ $category->slug }}</code></td>
              <td><span class="badge badge-info">{{ $category->portfolios_count }}</span></td>
              <td>
                @if($category->status)
                  <span class="badge badge-success">Active</span>
                @else
                  <span class="badge badge-secondary">Inactive</span>
                @endif
              </td>
              <td class="text-right">
                <a href="{{ route('admin.portfolio-categories.edit', $category) }}" class="btn btn-xs btn-warning">
                  <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('admin.portfolio-categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this portfolio category?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-xs btn-danger">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No portfolio categories found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($categories->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
      <div class="text-muted small mb-2 mb-md-0">
        Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} categories
      </div>
      <div class="mb-0">
        {{ $categories->links() }}
      </div>
    </div>
  @endif
</div>
@stop
