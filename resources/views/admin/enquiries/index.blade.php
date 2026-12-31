@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
  <div class="col-sm-6">
    <h1 class="m-0 text-dark fw-bold">Enquiries</h1>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="{{ url('admin') }}">Dashboard</a></li>
      <li class="breadcrumb-item active">Enquiries</li>
    </ol>
  </div>
</div>
@stop

@section('content')
<div class="card card-outline card-primary shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
    <form method="GET" action="{{ route('admin.enquiries.index') }}" class="form-inline mr-2">
      <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
        <option value="">All Statuses</option>
        @foreach($statuses as $status)
          <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
            {{ ucfirst(str_replace('_', ' ', $status)) }}
          </option>
        @endforeach
      </select>
      <div class="input-group input-group-sm">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, email, phone...">
        <div class="input-group-append">
          <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
        </div>
      </div>
    </form>
    <span class="text-muted small">Source: <code>POST /api/v1/enquiries</code></span>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="bg-light">
          <tr>
            <th style="width: 60px;">#</th>
            <th>Name</th>
            <th>Contact</th>
            <th>Service</th>
            <th>Page</th>
            <th style="width: 120px;">Status</th>
            <th style="width: 150px;">Submitted</th>
            <th style="width: 110px;" class="text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($enquiries as $enquiry)
            @php
              $badgeClass = match($enquiry->status) {
                'new'         => 'badge-primary',
                'in_progress' => 'badge-warning',
                'contacted'   => 'badge-info',
                'closed'      => 'badge-secondary',
                default       => 'badge-light',
              };
            @endphp
            <tr>
              <td>{{ $enquiry->id }}</td>
              <td class="font-weight-bold">
                <a href="{{ route('admin.enquiries.show', $enquiry) }}">{{ $enquiry->name }}</a>
              </td>
              <td>
                <div class="small">{{ $enquiry->email }}</div>
                <div class="small text-muted">{{ $enquiry->phone }}</div>
              </td>
              <td>{{ $enquiry->service ?: '—' }}</td>
              <td class="small text-muted">{{ $enquiry->source_page ?: '—' }}</td>
              <td>
                <span class="badge {{ $badgeClass }}">
                  {{ ucfirst(str_replace('_', ' ', $enquiry->status)) }}
                </span>
              </td>
              <td class="small text-muted">
                {{ ($enquiry->submitted_at ?? $enquiry->created_at)?->format('d M Y, h:i A') }}
              </td>
              <td class="text-right">
                <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="btn btn-xs btn-info" title="View">
                  <i class="fas fa-eye"></i>
                </a>
                <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this enquiry?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-xs btn-danger" title="Delete">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted py-4">No enquiries found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($enquiries->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
      <div class="text-muted small mb-2 mb-md-0">
        Showing {{ $enquiries->firstItem() }} to {{ $enquiries->lastItem() }} of {{ $enquiries->total() }} enquiries
      </div>
      <div class="mb-0">
        {{ $enquiries->links() }}
      </div>
    </div>
  @endif
</div>
@stop
