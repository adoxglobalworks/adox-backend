@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Submission Details</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.contact.submissions.index') }}">Contact Submissions</a></li>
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
                <h3 class="card-title m-0">Inquiry ID: #{{ $submission->id }}</h3>
                <span class="badge badge-secondary ml-auto">Submitted: {{ $submission->submitted_at ? $submission->submitted_at->format('F d, Y H:i') : $submission->created_at->format('F d, Y H:i') }}</span>
            </div>
            <div class="card-body">
                
                <h5 class="text-primary border-bottom pb-2 mb-3"><i class="fas fa-user-tie mr-1"></i> Contact Information</h5>
                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Full Name:</div>
                    <div class="col-sm-8 text-dark font-weight-bold">{{ $submission->first_name }} {{ $submission->last_name }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Job Title:</div>
                    <div class="col-sm-8 text-dark">{{ $submission->job_title }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Business Email:</div>
                    <div class="col-sm-8">
                        <a href="mailto:{{ $submission->business_email }}">{{ $submission->business_email }}</a>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Phone Number:</div>
                    <div class="col-sm-8">{{ $submission->country?->phone_code ? '(' . $submission->country->phone_code . ') ' : '' }}{{ $submission->phone_number }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Country:</div>
                    <div class="col-sm-8">{{ $submission->country?->name ?? 'N/A' }}</div>
                </div>

                <h5 class="text-primary border-bottom pb-2 mb-3 mt-4"><i class="fas fa-building mr-1"></i> Organization Details</h5>
                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Organization Name:</div>
                    <div class="col-sm-8 text-dark font-weight-bold">{{ $submission->organization_name ?? 'N/A' }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Industry:</div>
                    <div class="col-sm-8">{{ $submission->industry?->name ?? 'N/A' }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Annual Revenue:</div>
                    <div class="col-sm-8">{{ $submission->annualRevenue?->name ?? 'N/A' }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Number of Employees:</div>
                    <div class="col-sm-8">{{ $submission->employeeRange?->name ?? 'N/A' }}</div>
                </div>

                <h5 class="text-primary border-bottom pb-2 mb-3 mt-4"><i class="fas fa-envelope mr-1"></i> Inquiry Message</h5>
                <div class="row mb-3">
                    <div class="col-sm-4 font-weight-bold text-muted">Inquiry Type:</div>
                    <div class="col-sm-8 text-dark font-weight-bold">{{ $submission->inquiryType?->title ?? 'General Inquiry' }}</div>
                </div>
                <div class="mb-3">
                    <h6 class="font-weight-bold text-muted mb-2">Message Content:</h6>
                    <div class="p-3 bg-light rounded border text-dark" style="white-space: pre-wrap; min-height: 100px;">{{ $submission->message ?? 'No message provided.' }}</div>
                </div>

                <hr>
                
                <div class="row">
                    <div class="col-sm-4 font-weight-bold text-muted">IP Address:</div>
                    <div class="col-sm-8 text-xs text-muted">{{ $submission->ip_address ?? 'N/A' }}</div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.contact.submissions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Submissions
                </a>
            </div>
        </div>
    </div>

    <!-- Right Column: Status & Administration actions -->
    <div class="col-md-4">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Inquiry Status</h3>
            </div>
            <div class="card-body">
                <div class="mb-3 text-center">
                    @php
                        $badge = 'secondary';
                        switch($submission->status) {
                            case 'New': $badge = 'primary'; break;
                            case 'In Progress': $badge = 'warning'; break;
                            case 'Contacted': $badge = 'info'; break;
                            case 'Closed': $badge = 'success'; break;
                        }
                    @endphp
                    <span class="badge badge-{{ $badge }} px-3 py-2 text-md font-weight-bold" style="font-size: 1.1rem;">
                        {{ $submission->status }}
                    </span>
                </div>

                <hr>

                <form id="statusUpdateForm" action="{{ route('admin.contact.submissions.status.update', $submission->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label for="status">Change Status</label>
                        <select name="status" id="status" class="form-control" onchange="updateSubmissionStatus(this.value)">
                            <option value="New" {{ $submission->status == 'New' ? 'selected' : '' }}>New</option>
                            <option value="In Progress" {{ $submission->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Contacted" {{ $submission->status == 'Contacted' ? 'selected' : '' }}>Contacted</option>
                            <option value="Closed" {{ $submission->status == 'Closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                </form>

                <hr>

                <div class="alert alert-light border mb-0 text-xs text-muted">
                    <i class="fas fa-info-circle mr-1 text-info"></i>
                    Updating the status keeps our response team in sync. Active statuses are visible on the listing dashboard.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
    function updateSubmissionStatus(newStatus) {
        let form = $('#statusUpdateForm');
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert('Failed to update status.');
                }
            },
            error: function(xhr) {
                alert('An error occurred while updating status.');
            }
        });
    }
</script>
@endsection
