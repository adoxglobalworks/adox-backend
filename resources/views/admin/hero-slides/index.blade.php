@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Hero Slides Management</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Hero Slides</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0">All Homepage Hero Slides</h3>
                <a href="{{ route('admin.hero-slides.create') }}" class="btn btn-sm btn-success ml-auto">
                    <i class="fas fa-plus mr-1"></i> Add Hero Slide
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="heroSlidesTable" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th style="width: 100px;">Background</th>
                                <th style="width: 100px;">Thumbnail</th>
                                <th>Slide Title</th>
                                <th>Thumbnail Title</th>
                                <th>Status</th>
                                <th style="width: 80px;">Sort Order</th>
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
        let table = $('#heroSlidesTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: '{{ route("admin.hero-slides.index") }}',
            order: [[5, 'asc']], // Order by Sort Order ascending
            columns: [
                {
                    data: 'background_image',
                    name: 'background_image',
                    className: 'align-middle text-center',
                    orderable: false,
                    render: function(data, type, row) {
                        let imageUrl = row.background_image_url ? row.background_image_url : 'https://placehold.co/100x60?text=No+Img';
                        return `<img src="${imageUrl}" class="img-thumbnail" style="max-height: 50px; max-width: 80px; object-fit: cover;">`;
                    }
                },
                {
                    data: 'thumbnail_image',
                    name: 'thumbnail_image',
                    className: 'align-middle text-center',
                    orderable: false,
                    render: function(data, type, row) {
                        let imageUrl = row.thumbnail_image_url ? row.thumbnail_image_url : 'https://placehold.co/80x50?text=No+Img';
                        return `<img src="${imageUrl}" class="img-thumbnail" style="max-height: 40px; max-width: 60px; object-fit: cover;">`;
                    }
                },
                { data: 'title', name: 'title', className: 'align-middle font-weight-bold' },
                { data: 'thumbnail_title', name: 'thumbnail_title', className: 'align-middle text-muted' },
                {
                    data: 'is_active',
                    name: 'is_active',
                    className: 'align-middle text-center',
                    render: function(data, type, row) {
                        let checked = data ? 'checked' : '';
                        let toggleUrl = `{{ url('admin/hero-slides') }}/${row.id}/toggle-status`;
                        return `
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input status-toggle" id="statusSwitch-${row.id}" data-url="${toggleUrl}" ${checked}>
                                <label class="custom-control-label" for="statusSwitch-${row.id}"></label>
                            </div>
                        `;
                    }
                },
                { data: 'sort_order', name: 'sort_order', className: 'align-middle text-center' },
                {
                    data: 'id',
                    className: 'align-middle text-center',
                    orderable: false,
                    render: function(data, type, row) {
                        let editUrl = `{{ url('admin/hero-slides') }}/${data}/edit`;
                        let deleteUrl = `{{ url('admin/hero-slides') }}/${data}`;
                        let csrf = '{{ csrf_token() }}';
                        
                        return `
                            <a href="${editUrl}" class="btn btn-sm btn-info text-white mr-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="${deleteUrl}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this hero slide?')">
                                <input type="hidden" name="_token" value="${csrf}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        `;
                    }
                }
            ]
        });

        // Handle Status Toggle dynamically via AJAX
        $(document).on('change', '.status-toggle', function() {
            let checkbox = $(this);
            let toggleUrl = checkbox.data('url');
            
            $.ajax({
                url: toggleUrl,
                type: 'PATCH',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        // Optionally show alert/toast
                    }
                },
                error: function(xhr) {
                    // Revert checkbox state on error
                    checkbox.prop('checked', !checkbox.prop('checked'));
                    alert('Error updating status.');
                }
            });
        });
    });
</script>
@endsection
