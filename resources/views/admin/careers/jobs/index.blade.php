@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Job Posts</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Job Posts</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0">All Job Openings</h3>
                <a href="{{ route('admin.careers.jobs.create') }}" class="btn btn-sm btn-success ml-auto">
                    <i class="fas fa-plus mr-1"></i> Add Job Post
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="jobsTable" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Location</th>
                                <th>Category</th>
                                <th>Working Style</th>
                                <th>Language</th>
                                <th>Status</th>
                                <th>Published Date</th>
                                <th style="width: 260px;">Actions</th>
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
        $('#jobsTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: '{{ route("admin.careers.jobs.index") }}',
            order: [[6, 'desc']], // Order by Published Date desc
            columns: [
                { data: 'title', name: 'title', className: 'align-middle font-weight-bold' },
                { data: 'location', name: 'location', className: 'align-middle' },
                { 
                    data: 'category', 
                    name: 'category.name', 
                    className: 'align-middle',
                    render: function(data) {
                        return data ? data.name : 'Uncategorized';
                    }
                },
                { data: 'working_style', name: 'working_style', className: 'align-middle' },
                { data: 'language', name: 'language', className: 'align-middle text-center' },
                {
                    data: 'status',
                    name: 'status',
                    className: 'align-middle text-center',
                    render: function(data) {
                        let badge = 'secondary';
                        if (data === 'Published') badge = 'success';
                        else if (data === 'Archived') badge = 'danger';
                        return `<span class="badge badge-${badge} px-2 py-1">${data}</span>`;
                    }
                },
                {
                    data: 'published_at',
                    name: 'published_at',
                    className: 'align-middle text-center',
                    render: function(data) {
                        if (!data) return '<span class="text-muted">Not Published</span>';
                        let date = new Date(data);
                        return date.toLocaleDateString();
                    }
                },
                {
                    data: 'id',
                    className: 'align-middle text-center',
                    orderable: false,
                    render: function(data, type, row) {
                        let editUrl = `{{ url('admin/careers/jobs') }}/${data}/edit`;
                        let deleteUrl = `{{ url('admin/careers/jobs') }}/${data}`;
                        let previewUrl = `{{ url('api/careers') }}?search=${encodeURIComponent(row.title)}`;
                        let csrf = '{{ csrf_token() }}';
                        
                        return `
                            <a href="${previewUrl}" target="_blank" class="btn btn-sm btn-secondary mr-1">
                                <i class="fas fa-eye"></i> Preview
                            </a>
                            <a href="${editUrl}" class="btn btn-sm btn-info text-white mr-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="${deleteUrl}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this job post?')">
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
