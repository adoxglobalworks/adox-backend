@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Office Contacts</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Office Contacts</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="alert alert-info alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-info"></i> Note</h5>
            Only <strong>one</strong> office contact can be active at a time. Activating a new office will automatically deactivate the currently active office.
        </div>

        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0">All Offices</h3>
                <a href="{{ route('admin.careers.contacts.create') }}" class="btn btn-sm btn-success ml-auto">
                    <i class="fas fa-plus mr-1"></i> Add Office Contact
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="contactsTable" class="table table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th>Office Name</th>
                                <th>Address</th>
                                <th>Phone</th>
                                <th>Email</th>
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
        $('#contactsTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: '{{ route("admin.careers.contacts.index") }}',
            order: [[4, 'asc']], // Order by Sort Order ascending
            columns: [
                { data: 'office_name', name: 'office_name', className: 'align-middle font-weight-bold' },
                { data: 'address', name: 'address', className: 'align-middle' },
                { data: 'phone', name: 'phone', className: 'align-middle' },
                { data: 'email', name: 'email', className: 'align-middle' },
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
                        let editUrl = `{{ url('admin/careers/contacts') }}/${data}/edit`;
                        let deleteUrl = `{{ url('admin/careers/contacts') }}/${data}`;
                        let csrf = '{{ csrf_token() }}';
                        
                        return `
                            <a href="${editUrl}" class="btn btn-sm btn-info text-white mr-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="${deleteUrl}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this office contact?')">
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
