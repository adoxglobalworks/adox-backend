@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
  <div class="col-sm-6">
    <h1 class="m-0 text-dark fw-bold">Enquiry #{{ $enquiry->id }}</h1>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="{{ url('admin') }}">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.enquiries.index') }}">Enquiries</a></li>
      <li class="breadcrumb-item active">#{{ $enquiry->id }}</li>
    </ol>
  </div>
</div>
@stop

@section('content')
<div class="row">
  <div class="col-lg-8">
    <div class="card card-outline card-primary shadow-sm">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold mb-0">{{ $enquiry->name }}</h3>
        <span class="small text-muted">
          {{ ($enquiry->submitted_at ?? $enquiry->created_at)?->format('d M Y, h:i A') }}
        </span>
      </div>
      <div class="card-body">
        <dl class="row mb-0">
          <dt class="col-sm-3 text-muted">Email</dt>
          <dd class="col-sm-9"><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></dd>

          <dt class="col-sm-3 text-muted">Phone</dt>
          <dd class="col-sm-9"><a href="tel:{{ $enquiry->phone }}">{{ $enquiry->phone }}</a></dd>

          <dt class="col-sm-3 text-muted">Service</dt>
          <dd class="col-sm-9">{{ $enquiry->service ?: 'Not specified' }}</dd>

          <dt class="col-sm-3 text-muted">Source Page</dt>
          <dd class="col-sm-9">{{ $enquiry->source_page ?: '—' }}</dd>

          <dt class="col-sm-3 text-muted">IP Address</dt>
          <dd class="col-sm-9"><code>{{ $enquiry->ip_address ?: '—' }}</code></dd>

          <dt class="col-sm-3 text-muted">Message</dt>
          <dd class="col-sm-9">
            <div class="p-3 bg-light border rounded" style="white-space: pre-line;">{{ $enquiry->message ?: 'No message provided.' }}</div>
          </dd>
        </dl>
      </div>
      <div class="card-footer bg-white d-flex justify-content-between">
        <a href="{{ route('admin.enquiries.index') }}" class="btn btn-secondary btn-sm">
          <i class="fas fa-arrow-left mr-1"></i> Back to Enquiries
        </a>
        <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" onsubmit="return confirm('Delete this enquiry?');">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm">
            <i class="fas fa-trash mr-1"></i> Delete
          </button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card card-outline card-primary shadow-sm">
      <div class="card-header bg-white">
        <h3 class="card-title font-weight-bold mb-0">Update Status</h3>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.enquiries.status.update', $enquiry) }}" method="POST">
          @csrf
          @method('PATCH')
          <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control">
              @foreach($statuses as $status)
                <option value="{{ $status }}" {{ $enquiry->status === $status ? 'selected' : '' }}>
                  {{ ucfirst(str_replace('_', ' ', $status)) }}
                </option>
              @endforeach
            </select>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Save Status</button>
        </form>
      </div>
    </div>
  </div>
</div>
@stop
