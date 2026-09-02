@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Application Details</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.careers.applications.index') }}">Job Applications</a></li>
            <li class="breadcrumb-item active">Details</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Left Column: Details -->
    <div class="col-md-8">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0">Candidate: {{ $application->full_name }}</h3>
                <span class="badge badge-secondary ml-auto">Applied Date: {{ $application->created_at->format('F d, Y H:i') }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Applied Position:</div>
                    <div class="col-sm-8 text-dark font-weight-bold">
                        @if($application->career)
                            {{ $application->career->title }}
                            <span class="text-muted text-sm font-weight-normal">({{ $application->career->location ?? 'N/A' }} / {{ $application->career->working_style ?? 'N/A' }})</span>
                        @else
                            <span class="text-muted">Unknown / Deleted Position</span>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Candidate Email:</div>
                    <div class="col-sm-8">
                        <a href="mailto:{{ $application->email }}">{{ $application->email }}</a>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Candidate Phone:</div>
                    <div class="col-sm-8">{{ $application->phone }}</div>
                </div>

                @if($application->linkedin_url)
                    <div class="row mb-3">
                        <div class="col-sm-4 font-weight-bold text-muted">LinkedIn Profile:</div>
                        <div class="col-sm-8">
                            <a href="{{ $application->linkedin_url }}" target="_blank">
                                <i class="fab fa-linkedin mr-1 text-primary"></i> {{ $application->linkedin_url }}
                            </a>
                        </div>
                    </div>
                @endif

                @if($application->portfolio_url)
                    <div class="row mb-3">
                        <div class="col-sm-4 font-weight-bold text-muted">Portfolio / Other Link:</div>
                        <div class="col-sm-8">
                            <a href="{{ $application->portfolio_url }}" target="_blank">
                                <i class="fas fa-globe mr-1 text-success"></i> {{ $application->portfolio_url }}
                            </a>
                        </div>
                    </div>
                @endif

                <hr>

                <div class="mb-3">
                    <h6 class="font-weight-bold text-muted mb-2">Resume / Curriculum Vitae (CV)</h6>
                    @if($application->resume)
                        <div class="p-3 bg-light rounded border d-flex align-items-center justify-content-between">
                            <div>
                                <i class="fas fa-file-pdf fa-2x text-danger mr-2 align-middle"></i>
                                <span class="align-middle font-weight-bold">{{ str_replace(' ', '_', $application->full_name) }}_Resume</span>
                            </div>
                            <a href="{{ route('admin.careers.applications.download', $application->id) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-download mr-1"></i> Download Resume
                            </a>
                        </div>
                    @else
                        <div class="text-danger"><i class="fas fa-exclamation-triangle mr-1"></i> No resume uploaded by candidate.</div>
                    @endif
                </div>

                <hr>

                <div class="mb-3">
                    <h6 class="font-weight-bold text-muted mb-2">Cover Letter / Message</h6>
                    @if($application->cover_letter)
                        <div class="p-3 bg-light rounded border text-muted" style="white-space: pre-wrap;">{{ $application->cover_letter }}</div>
                    @else
                        <div class="text-muted font-italic">No cover letter or messages provided.</div>
                    @endif
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.careers.applications.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Applications
                </a>
            </div>
        </div>
    </div>

    <!-- Right Column: Status & Administration actions -->
    <div class="col-md-4">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Application Status</h3>
            </div>
            <div class="card-body">
                <div class="mb-3 text-center">
                    @php
                        $badge = 'secondary';
                        switch($application->status) {
                            case 'New': $badge = 'primary'; break;
                            case 'Reviewed': $badge = 'info'; break;
                            case 'Shortlisted': $badge = 'warning'; break;
                            case 'Hired': $badge = 'success'; break;
                            case 'Rejected': $badge = 'danger'; break;
                        }
                    @endphp
                    <span class="badge badge-{{ $badge }} px-3 py-2 text-md font-weight-bold" style="font-size: 1.1rem;">
                        {{ $application->status }}
                    </span>
                </div>

                <hr>

                <form action="{{ route('admin.careers.applications.status.update', $application->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label for="status">Change Status</label>
                        <select name="status" id="status" class="form-control" onchange="this.form.submit()">
                            <option value="New" {{ $application->status == 'New' ? 'selected' : '' }}>New</option>
                            <option value="Reviewed" {{ $application->status == 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                            <option value="Shortlisted" {{ $application->status == 'Shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                            <option value="Rejected" {{ $application->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="Hired" {{ $application->status == 'Hired' ? 'selected' : '' }}>Hired</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-info btn-block d-none">Update Status</button>
                </form>

                <hr>

                <div class="alert alert-light border mb-0 text-xs text-muted">
                    <i class="fas fa-info-circle mr-1 text-info"></i>
                    Changing status updates the internal candidate record immediately. The status is reflected across listing pages.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
