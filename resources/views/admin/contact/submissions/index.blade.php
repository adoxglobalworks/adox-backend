@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Contact Submissions</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Contact Submissions</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between p-3">
                <h3 class="card-title m-0 mb-2 mb-sm-0">All Submissions</h3>
                <div class="d-flex align-items-center ml-auto">
                    <!-- Status Filter -->
                    <select id="statusFilter" class="form-control form-control-sm mr-2" style="width: 150px;">
                        <option value="">All Statuses</option>
                        <option value="New">New</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Contacted">Contacted</option>
                        <option value="Closed">Closed</option>
                    </select>
                    <!-- Export CSV Link -->
                    <a href="{{ route('admin.contact.submissions.export') }}" class="btn btn-sm btn-success">
                        <i class="fas fa-file-csv mr-1"></i> Export CSV
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="submissionsTable" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Organization</th>
                                <th>Inquiry Type</th>
                                <th>Status</th>
                                <th>Submitted At</th>
                                <th style="width: 180px;">Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
    $(document).ready(function() {
        let table = $('#submissionsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("admin.contact.submissions.index") }}',
                data: function(d) {
                    d.status = $('#statusFilter').val();
                    d.search_value = d.search.value;
                }
            },
            order: [[6, 'desc']], // Order by Submitted At descending
            columns: [
                {
                    data: null,
                    name: 'name',
                    className: 'align-middle font-weight-bold',
                    render: function(data, type, row) {
                        return row.first_name + ' ' + row.last_name;
                    }
                },
                { data: 'business_email', name: 'business_email', className: 'align-middle' },
                { data: 'phone_number', name: 'phone_number', className: 'align-middle' },
                { data: 'organization_name', name: 'organization_name', className: 'align-middle' },
                { 
                    data: 'inquiry_type', 
                    name: 'inquiry_type.title', 
                    className: 'align-middle',
                    render: function(data) {
                        return data ? data.title : 'General';
                    }
                },
                {
                    data: 'status',
                    name: 'status',
                    className: 'align-middle text-center',
                    render: function(data) {
                        let badgeClass = 'secondary';
                        if (data === 'New') badgeClass = 'primary';
                        else if (data === 'In Progress') badgeClass = 'warning';
                        else if (data === 'Contacted') badgeClass = 'info';
                        else if (data === 'Closed') badgeClass = 'success';
                        
                        return `<span class="badge badge-${badgeClass} px-2 py-1">${data}</span>`;
                    }
                },
                {
                    data: 'submitted_at',
                    name: 'submitted_at',
                    className: 'align-middle',
                    render: function(data) {
                        if (!data) return '';
                        let date = new Date(data);
                        return date.toLocaleString();
                    }
                },
                {
                    data: 'id',
                    className: 'align-middle text-center',
                    orderable: false,
                    render: function(data, type, row) {
                        let viewUrl = `{{ url('admin/contact/submissions') }}/${data}`;
                        let deleteUrl = `{{ url('admin/contact/submissions') }}/${data}`;
                        let csrf = '{{ csrf_token() }}';
                        
                        return `
                            <a href="${viewUrl}" class="btn btn-sm btn-primary mr-1">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <form action="${deleteUrl}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this submission?')">
                                <input type="hidden" name="_token" value="${csrf}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        `;
                    }
                }
            ]
        });

        // Trigger filter reload
        $('#statusFilter').change(function() {
            table.draw();
        });
    });
</script>
@endsection
