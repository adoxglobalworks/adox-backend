@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Pages Management</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Pages</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Approved Web Pages</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="pagesTable" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th>Page Name</th>
                                <th>Slug</th>
                                <th>Status</th>
                                <th>Last Updated</th>
                                <th style="width: 280px;">Actions</th>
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
        $('#pagesTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: '{{ route("admin.pages.index") }}',
            columns: [
                { data: 'title', name: 'title', className: 'align-middle font-weight-bold' },
                { data: 'slug', name: 'slug', className: 'align-middle' },
                { 
                    data: 'status', 
                    name: 'status',
                    className: 'align-middle text-center',
                    render: function(data) {
                        let badge = data === 'active' ? 'success' : 'secondary';
                        return `<span class="badge badge-${badge} px-2 py-1">${data.toUpperCase()}</span>`;
                    }
                },
                { 
                    data: 'updated_at', 
                    name: 'updated_at',
                    className: 'align-middle',
                    render: function(data) {
                        if(!data) return '';
                        let date = new Date(data);
                        return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                    }
                },
                {
                    data: 'id',
                    className: 'align-middle text-center',
                    orderable: false,
                    render: function(data, type, row) {
                        let editUrl = `{{ url('admin/pages') }}/${data}/edit`;
                        let apiUrl = `{{ url('api/pages') }}/${row.slug}`;
                        return `
                            <a href="${editUrl}" class="btn btn-sm btn-info text-white mr-1">
                                <i class="fas fa-edit mr-1"></i> Manage Content
                            </a>
                            <a href="${editUrl}?tab=seo" class="btn btn-sm btn-warning text-white mr-1">
                                <i class="fas fa-search mr-1"></i> SEO
                            </a>
                            <a href="${apiUrl}" target="_blank" class="btn btn-sm btn-secondary">
                                <i class="fas fa-code mr-1"></i> API Response
                            </a>
                        `;
                    }
                }
            ]
        });
    });
</script>
@endsection
