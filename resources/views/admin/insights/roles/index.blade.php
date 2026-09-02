@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Target Roles</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Roles</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0">All Roles</h3>
                <button class="btn btn-sm btn-success ml-auto" onclick="openRoleModal()"><i class="fas fa-plus mr-1"></i> Add Role</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped datatable w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Role Name</th>
                                <th>Status</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $role)
                                <tr>
                                    <td class="align-middle">{{ $role->id }}</td>
                                    <td class="align-middle font-weight-bold">{{ $role->name }}</td>
                                    <td class="align-middle text-center">
                                        <span class="badge badge-{{ $role->status ? 'success' : 'secondary' }}">
                                            {{ $role->status ? 'ACTIVE' : 'INACTIVE' }}
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <button class="btn btn-xs btn-info" onclick="openRoleModal({{ $role }})"><i class="fas fa-edit"></i> Edit</button>
                                        <form action="{{ route('admin.insights.roles.destroy', $role->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this role?')">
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

<!-- Role Form Modal -->
<div class="modal fade" id="roleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="roleForm" action="{{ route('admin.insights.roles.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" value="POST" id="formMethod">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Role Name</label>
                        <input type="text" name="name" id="roleName" class="form-control" required placeholder="e.g. CEO, Investor">
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" name="status" value="1" class="custom-control-input" id="roleStatus" checked>
                            <label class="custom-control-label" for="roleStatus">Active Status</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Role</button>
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

    function openRoleModal(role = null) {
        let form = $('#roleForm');
        form[0].reset();
        $('#formMethod').val('POST');
        form.attr('action', '{{ route("admin.insights.roles.store") }}');
        $('#modalTitle').text('Add Role');

        if(role) {
            $('#formMethod').val('PUT');
            form.attr('action', `{{ url('admin/insights/roles') }}/${role.id}`);
            $('#modalTitle').text('Edit Role');
            $('#roleName').val(role.name);
            $('#roleStatus').prop('checked', !!role.status);
        }
        $('#roleModal').modal('show');
    }
</script>
@endsection
