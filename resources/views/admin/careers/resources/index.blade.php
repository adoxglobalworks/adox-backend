@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Sidebar Resources</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Sidebar Resources</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0">All Sidebar Resources</h3>
                <a href="{{ route('admin.careers.resources.create') }}" class="btn btn-sm btn-success ml-auto">
                    <i class="fas fa-plus mr-1"></i> Add Resource
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="resourcesTable" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Button Text</th>
                                <th>Button URL</th>
                                <th>Sort Order</th>
                                <th>Status</th>
                                <th>Updated At</th>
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
        $('#resourcesTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: '{{ route("admin.careers.resources.index") }}',
            order: [[4, 'asc']], // Order by Sort Order ascending
            columns: [
                { data: 'title', name: 'title', className: 'align-middle font-weight-bold' },
                { 
                    data: 'description', 
                    name: 'description', 
                    className: 'align-middle',
                    render: function(data) {
                        if (!data) return '';
                        return data.length > 50 ? data.substr(0, 50) + '...' : data;
                    }
                },
                { data: 'button_text', name: 'button_text', className: 'align-middle' },
                { 
                    data: 'button_url', 
                    name: 'button_url', 
                    className: 'align-middle text-muted',
                    render: function(data) {
                        if (!data) return '';
                        return `<a href="${data}" target="_blank">${data.length > 30 ? data.substr(0, 30) + '...' : data}</a>`;
                    }
                },
                { data: 'sort_order', name: 'sort_order', className: 'align-middle text-center' },
                {
                    data: 'status',
                    name: 'status',
                    className: 'align-middle text-center',
                    render: function(data) {
                        let badge = data ? 'success' : 'secondary';
                        let text = data ? 'ACTIVE' : 'INACTIVE';
                        return `<span class="badge badge-${badge} px-2 py-1">${text}</span>`;
                    }
                },
                {
                    data: 'updated_at',
                    name: 'updated_at',
                    className: 'align-middle',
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
                        let editUrl = `{{ url('admin/careers/resources') }}/${data}/edit`;
                        let deleteUrl = `{{ url('admin/careers/resources') }}/${data}`;
                        let csrf = '{{ csrf_token() }}';
                        
                        return `
                            <a href="${editUrl}" class="btn btn-sm btn-info text-white mr-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="${deleteUrl}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this resource?')">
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
