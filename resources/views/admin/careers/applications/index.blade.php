@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Job Applications</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Job Applications</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">All Candidate Applications</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="applicationsTable" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th>Candidate Name</th>
                                <th>Applied Position</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Applied Date</th>
                                <th style="width: 200px;">Actions</th>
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
        $('#applicationsTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: '{{ route("admin.careers.applications.index") }}',
            order: [[5, 'desc']], // Order by Applied Date desc
            columns: [
                { data: 'candidate', name: 'candidate', className: 'align-middle font-weight-bold' },
                { data: 'position', name: 'position', className: 'align-middle' },
                { data: 'email', name: 'email', className: 'align-middle' },
                { data: 'phone', name: 'phone', className: 'align-middle' },
                {
                    data: 'status',
                    name: 'status',
                    className: 'align-middle text-center',
                    render: function(data) {
                        let badge = 'secondary';
                        switch(data) {
                            case 'New': badge = 'primary'; break;
                            case 'Reviewed': badge = 'info'; break;
                            case 'Shortlisted': badge = 'warning'; break;
                            case 'Hired': badge = 'success'; break;
                            case 'Rejected': badge = 'danger'; break;
                        }
                        return `<span class="badge badge-${badge} px-2 py-1">${data}</span>`;
                    }
                },
                {
                    data: 'applied_date',
                    name: 'applied_date',
                    className: 'align-middle text-center',
                    render: function(data) {
                        if (!data) return '';
                        let date = new Date(data);
                        return date.toLocaleDateString();
                    }
                },
                {
                    data: 'id',
                    className: 'align-middle text-center',
                    orderable: false,
                    render: function(data, type, row) {
                        let showUrl = `{{ url('admin/careers/applications') }}/${data}`;
                        let deleteUrl = `{{ url('admin/careers/applications') }}/${data}`;
                        let csrf = '{{ csrf_token() }}';
                        
                        return `
                            <a href="${showUrl}" class="btn btn-sm btn-info text-white mr-1">
                                <i class="fas fa-eye"></i> View Detail
                            </a>
                            <form action="${deleteUrl}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this application?')">
                                <input type="hidden" name="_token" value="${csrf}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        `;
                    }
                }
            ]
        });
    });
</script>
@endsection
