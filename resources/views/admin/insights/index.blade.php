@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Insights Articles</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Insights</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0">All Insights Articles</h3>
                <a href="{{ route('admin.insights.articles.create') }}" class="btn btn-sm btn-success ml-auto">
                    <i class="fas fa-plus mr-1"></i> Add New Insight
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="insightsTable" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Published Date</th>
                                <th>Featured</th>
                                <th>Status</th>
                                <th style="width: 250px;">Actions</th>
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
        $('#insightsTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: '{{ route("admin.insights.articles.index") }}',
            order: [[3, 'desc']], // Order by Published Date descending by default
            columns: [
                {
                    data: 'featured_image',
                    name: 'featured_image',
                    className: 'align-middle text-center',
                    orderable: false,
                    render: function(data) {
                        let imageUrl = data ? `{{ Storage::url('/insights/') }}${data}` : 'https://placehold.co/80x50?text=No+Img';
                        return `<img src="${imageUrl}" class="img-thumbnail" style="max-height: 40px; max-width: 60px;">`;
                    }
                },
                { data: 'title', name: 'title', className: 'align-middle font-weight-bold' },
                {
                    data: 'content_type',
                    name: 'content_type',
                    className: 'align-middle text-center',
                    render: function(data) {
                        if (!data) return '';
                        let badgeClass = 'secondary';
                        switch (data) {
                            case 'Article': badgeClass = 'primary'; break;
                            case 'Podcast': badgeClass = 'purple'; break;
                            case 'Video': badgeClass = 'danger'; break;
                            case 'News': badgeClass = 'info'; break;
                            case 'Whitepaper': badgeClass = 'warning'; break;
                            case 'Case Study': badgeClass = 'success'; break;
                            case 'Report': badgeClass = 'dark'; break;
                        }
                        // Custom style for purple if not natively defined in Bootstrap 5
                        let inlineStyle = badgeClass === 'purple' ? 'style="background-color: #6f42c1; color: white;"' : '';
                        return `<span class="badge badge-${badgeClass} px-2 py-1" ${inlineStyle}>${data}</span>`;
                    }
                },
                {
                    data: 'published_at',
                    name: 'published_at',
                    className: 'align-middle',
                    render: function(data) {
                        if (!data) return '<span class="text-muted">Not Set</span>';
                        let date = new Date(data);
                        return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                    }
                },
                {
                    data: 'is_featured',
                    name: 'is_featured',
                    className: 'align-middle text-center',
                    render: function(data) {
                        let badge = data ? 'success' : 'secondary';
                        let text = data ? 'YES' : 'NO';
                        return `<span class="badge badge-${badge} px-2 py-1">${text}</span>`;
                    }
                },
                {
                    data: 'status',
                    name: 'status',
                    className: 'align-middle text-center',
                    render: function(data) {
                        if (!data) return '';
                        let badge = data === 'published' ? 'success' : 'secondary';
                        return `<span class="badge badge-${badge} px-2 py-1">${data.toUpperCase()}</span>`;
                    }
                },
                {
                    data: 'id',
                    className: 'align-middle text-center',
                    orderable: false,
                    render: function(data, type, row) {
                        let editUrl = `{{ url('admin/insights/articles') }}/${data}/edit`;
                        let deleteUrl = `{{ url('admin/insights/articles') }}/${data}`;
                        let apiUrl = `{{ url('api/insights') }}/${row.slug}`;
                        let csrf = '{{ csrf_token() }}';
                        
                        return `
                            <a href="${editUrl}" class="btn btn-sm btn-info text-white mr-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="${deleteUrl}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this article?')">
                                <input type="hidden" name="_token" value="${csrf}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                            <a href="${apiUrl}" target="_blank" class="btn btn-sm btn-secondary ml-1">
                                <i class="fas fa-code"></i> API
                            </a>
                        `;
                    }
                }
            ]
        });
    });
</script>
@endsection
