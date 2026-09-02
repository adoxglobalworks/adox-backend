@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Insight Categories</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Categories</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0">All Categories</h3>
                <button class="btn btn-sm btn-success ml-auto" onclick="openCategoryModal()"><i class="fas fa-plus mr-1"></i> Add Category</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped datatable w-100">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Sort Order</th>
                                <th>Featured</th>
                                <th>Status</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td class="align-middle text-center">
                                        <img src="{{ $category->image ? Storage::url('insights/categories/'.$category->image) : 'https://placehold.co/80x50?text=No+Img' }}" class="img-thumbnail" style="max-height: 40px;">
                                    </td>
                                    <td class="align-middle font-weight-bold">{{ $category->name }} </td>
                                    <td class="align-middle text-muted">{{ $category->slug }}</td>
                                    <td class="align-middle text-center">{{ $category->sort_order }}</td>
                                    <td class="align-middle text-center">
                                        <span class="badge badge-{{ $category->is_featured ? 'success' : 'secondary' }}">
                                            {{ $category->is_featured ? 'YES' : 'NO' }}
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="badge badge-{{ $category->status ? 'success' : 'secondary' }}">
                                            {{ $category->status ? 'ACTIVE' : 'INACTIVE' }}
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <button class="btn btn-xs btn-info" onclick="openCategoryModal({{ $category }})"><i class="fas fa-edit"></i> Edit</button>
                                        <form action="{{ route('admin.insights.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?')">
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

<!-- Category Form Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="categoryForm" action="{{ route('admin.insights.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" value="POST" id="formMethod">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" name="name" id="catName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Slug (Optional)</label>
                        <input type="text" name="slug" id="catSlug" class="form-control" placeholder="auto-generated-if-blank">
                    </div>
                    <div class="form-group">
                        <label>Sort Order</label>
                        <input type="number" name="sort_order" id="catSortOrder" class="form-control" value="0">
                    </div>
                    <div class="form-group">
                        <label>Image File</label>
                        <input type="file" name="image" class="form-control-file" onchange="previewFile(this, 'cat_preview')">
                        <img id="cat_preview" src="" class="img-thumbnail mt-2 d-none" style="max-height: 100px;">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" id="catDescription" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-6 form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" name="is_featured" value="1" class="custom-control-input" id="catFeatured">
                                <label class="custom-control-label" for="catFeatured">Featured Topic</label>
                            </div>
                        </div>
                        <div class="col-6 form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" name="status" value="1" class="custom-control-input" id="catStatus" checked>
                                <label class="custom-control-label" for="catStatus">Active Status</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Category</button>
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

    function previewFile(input, imgId) {
        let preview = document.getElementById(imgId);
        if (input.files && input.files[0]) {
            let reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function openCategoryModal(category = null) {
        let form = $('#categoryForm');
        form[0].reset();
        $('#formMethod').val('POST');
        form.attr('action', '{{ route("admin.insights.categories.store") }}');
        $('#modalTitle').text('Add Category');
        $('#cat_preview').addClass('d-none').attr('src', '');

        if(category) {
            $('#formMethod').val('PUT');
            form.attr('action', `{{ url('admin/insights/categories') }}/${category.id}`);
            $('#modalTitle').text('Edit Category');
            $('#catName').val(category.name);
            $('#catSlug').val(category.slug);
            $('#catSortOrder').val(category.sort_order);
            $('#catDescription').val(category.description);
            $('#catFeatured').prop('checked', !!category.is_featured);
            $('#catStatus').prop('checked', !!category.status);
            if(category.image) {
                $('#cat_preview').removeClass('d-none').attr('src', `{{ Storage::url('') }}${category.image}`);
            }
        }
        $('#categoryModal').modal('show');
    }
</script>
@endsection
