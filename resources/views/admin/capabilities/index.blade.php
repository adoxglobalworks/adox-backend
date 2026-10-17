@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Capabilities Management</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Capabilities</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0">All Capabilities</h3>
                <a href="{{ route('admin.capabilities.create') }}" class="btn btn-sm btn-success ml-auto">
                    <i class="fas fa-plus mr-1"></i> Add Capability
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="capabilitiesTable" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Capability Name</th>
                                <th>Slug</th>
                                <th>Status</th>
                                <th>Frontend</th>
                                <th>Type</th>
                                <th>Sort Order</th>
                                <th>Updated At</th>
                                <th style="width: 320px;">Actions</th>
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
        $('#capabilitiesTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: '{{ route("admin.capabilities.index") }}',
            order: [[6, 'asc']], // Order by Sort Order ascending
            columns: [
                {
                    data: 'featured_image',
                    name: 'featured_image',
                    className: 'align-middle text-center',
                    orderable: false,
                    render: function(data) {
                        let imageUrl = data ? `{{ Storage::url('capabilities/') }}${data}` : 'https://placehold.co/80x50?text=No+Img';
                        return `<img src="${imageUrl}" class="img-thumbnail" style="max-height: 40px; max-width: 60px;">`;
                    }
                },
                { data: 'name', name: 'name', className: 'align-middle font-weight-bold' },
                { data: 'slug', name: 'slug', className: 'align-middle text-muted' },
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
                    data: 'show_in_frontend',
                    name: 'show_in_frontend',
                    className: 'align-middle text-center',
                    render: function(data) {
                        let badge = data ? 'info' : 'secondary';
                        let text = data ? 'YES' : 'NO';
                        return `<span class="badge badge-${badge} px-2 py-1">${text}</span>`;
                    }
                },
                {
                    data: 'capability_type',
                    name: 'capability_type',
                    className: 'align-middle text-center',
                    render: function(data) {
                        if (!data) return '';
                        let badge = data === 'Corporate' ? 'primary' : 'info';
                        return `<span class="badge badge-${badge} px-2 py-1">${data}</span>`;
                    }
                },
                { data: 'sort_order', name: 'sort_order', className: 'align-middle text-center' },
                {
                    data: 'updated_at',
                    name: 'updated_at',
                    className: 'align-middle',
                    render: function(data) {
                        if (!data) return '';
                        let date = new Date(data);
                        return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                    }
                },
                {
                    data: 'id',
                    className: 'align-middle text-center',
                    orderable: false,
                    render: function(data, type, row) {
                        let editUrl = `{{ url('admin/capabilities') }}/${data}/edit`;
                        let deleteUrl = `{{ url('admin/capabilities') }}/${data}`;
                        let cloneUrl = `{{ url('admin/capabilities') }}/${data}/clone`;
                        let previewUrl = `{{ url('api/capabilities') }}/${row.slug}`;
                        let csrf = '{{ csrf_token() }}';
                        
                        return `
                            <a href="${previewUrl}" target="_blank" class="btn btn-sm btn-secondary mr-1">
                                <i class="fas fa-eye"></i> Preview
                            </a>
                            <a href="${editUrl}" class="btn btn-sm btn-info text-white mr-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="${cloneUrl}" method="POST" class="d-inline mr-1" onsubmit="return confirm('Are you sure you want to clone this capability?')">
                                <input type="hidden" name="_token" value="${csrf}">
                                <button type="submit" class="btn btn-sm btn-warning text-white"><i class="fas fa-clone"></i> Clone</button>
                            </form>
                            <form action="${deleteUrl}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this capability?')">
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
