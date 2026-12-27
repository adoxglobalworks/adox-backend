@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
  <div class="col-sm-6">
    <h1 class="m-0 text-dark fw-bold">Portfolios</h1>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="{{ url('admin') }}">Dashboard</a></li>
      <li class="breadcrumb-item active">Portfolios</li>
    </ol>
  </div>
</div>
@stop

@section('content')
<div class="card card-outline card-primary shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
    <form method="GET" action="{{ route('admin.portfolios.index') }}" class="form-inline mr-2">
      <select name="category" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
        <option value="">All Categories</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>
            {{ $cat->name }}
          </option>
        @endforeach
      </select>
      <div class="input-group input-group-sm">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search portfolios...">
        <div class="input-group-append">
          <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
        </div>
      </div>
    </form>
    <div>
      <a href="{{ route('admin.portfolio-categories.index') }}" class="btn btn-outline-secondary btn-sm mr-1">
        <i class="fas fa-tags mr-1"></i> Categories
      </a>
      <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus mr-1"></i> Add Portfolio
      </a>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="bg-light">
          <tr>
            <th style="width:70px;">Order</th>
            <th style="width:90px;">Image</th>
            <th>Title</th>
            <th>Client</th>
            <th>Category</th>
            <th style="width:95px;">Featured</th>
            <th style="width:95px;">Status</th>
            <th style="width:130px;" class="text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($portfolios as $portfolio)
            <tr>
              <td>{{ $portfolio->sort_order }}</td>
              <td>
                @if($portfolio->image_url)
                  <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" style="width:60px;height:44px;object-fit:cover;border-radius:4px;">
                @else
                  <span class="text-muted small">—</span>
                @endif
              </td>
              <td class="font-weight-bold">{{ $portfolio->title }}</td>
              <td>{{ $portfolio->client_name ?: '—' }}</td>
              <td>
                <span class="badge badge-light border">
                  {{ $portfolio->portfolioCategory->name ?? $portfolio->category ?? 'Uncategorized' }}
                </span>
              </td>
              <td>
                @if($portfolio->is_featured)
                  <span class="badge badge-warning">Yes</span>
                @else
                  <span class="text-muted small">No</span>
                @endif
              </td>
              <td>
                @if($portfolio->status)
                  <span class="badge badge-success">Active</span>
                @else
                  <span class="badge badge-secondary">Inactive</span>
                @endif
              </td>
              <td class="text-right">
                <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn-xs btn-warning">
                  <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('admin.portfolios.destroy', $portfolio) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this portfolio item?');">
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
              <td colspan="8" class="text-center text-muted py-4">No portfolio items found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($portfolios->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
      <div class="text-muted small mb-2 mb-md-0">
        Showing {{ $portfolios->firstItem() }} to {{ $portfolios->lastItem() }} of {{ $portfolios->total() }} portfolios
      </div>
      <div class="mb-0">
        {{ $portfolios->links() }}
      </div>
    </div>
  @endif
</div>
@stop
