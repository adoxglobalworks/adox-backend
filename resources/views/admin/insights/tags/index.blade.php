@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Insight Tags</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Tags</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0">All Tags</h3>
                <button class="btn btn-sm btn-success ml-auto" onclick="openTagModal()"><i class="fas fa-plus mr-1"></i> Add Tag</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped datatable w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tag Name</th>
                                <th>Slug</th>
                                <th>Status</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tags as $tag)
                                <tr>
                                    <td class="align-middle">{{ $tag->id }}</td>
                                    <td class="align-middle font-weight-bold">{{ $tag->name }}</td>
                                    <td class="align-middle text-muted">{{ $tag->slug }}</td>
                                    <td class="align-middle text-center">
                                        <span class="badge badge-{{ $tag->status ? 'success' : 'secondary' }}">
                                            {{ $tag->status ? 'ACTIVE' : 'INACTIVE' }}
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <button class="btn btn-xs btn-info" onclick="openTagModal({{ $tag }})"><i class="fas fa-edit"></i> Edit</button>
                                        <form action="{{ route('admin.insights.tags.destroy', $tag->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this tag?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger"><i class="fas fa-trash"></i> Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tag Form Modal -->
<div class="modal fade" id="tagModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="tagForm" action="{{ route('admin.insights.tags.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" value="POST" id="formMethod">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Tag</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Tag Name</label>
                        <input type="text" name="name" id="tagName" class="form-control" required placeholder="e.g. Risk Management, Security">
                    </div>
                    <div class="form-group">
                        <label>Slug (Optional)</label>
                        <input type="text" name="slug" id="tagSlug" class="form-control" placeholder="auto-generated-if-blank">
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" name="status" value="1" class="custom-control-input" id="tagStatus" checked>
                            <label class="custom-control-label" for="tagStatus">Active Status</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Tag</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
    $(document).ready(function() {
        $('.datatable').DataTable();
    });

    function openTagModal(tag = null) {
        let form = $('#tagForm');
        form[0].reset();
        $('#formMethod').val('POST');
        form.attr('action', '{{ route("admin.insights.tags.store") }}');
        $('#modalTitle').text('Add Tag');

        if(tag) {
            $('#formMethod').val('PUT');
            form.attr('action', `{{ url('admin/insights/tags') }}/${tag.id}`);
            $('#modalTitle').text('Edit Tag');
            $('#tagName').val(tag.name);
            $('#tagSlug').val(tag.slug);
            $('#tagStatus').prop('checked', !!tag.status);
        }
        $('#tagModal').modal('show');
    }
</script>
@endsection
