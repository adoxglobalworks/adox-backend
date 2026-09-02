@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">{{ isset($employeeRange) ? 'Edit Employee Range' : 'Add New Employee Range' }}</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.contact.employee-ranges.index') }}">Employee Ranges</a></li>
            <li class="breadcrumb-item active">{{ isset($employeeRange) ? 'Edit' : 'Create' }}</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <form action="{{ isset($employeeRange) ? route('admin.contact.employee-ranges.update', $employeeRange->id) : route('admin.contact.employee-ranges.store') }}" 
              method="POST">
            @csrf
            @if(isset($employeeRange))
                @method('PUT')
            @endif

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ isset($employeeRange) ? 'Employee Range Details' : 'Create Employee Range' }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="name">Range Text <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $employeeRange->name ?? '') }}" required placeholder="e.g. 10 - 50 employees">
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="sort_order">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" 
                                   value="{{ old('sort_order', $employeeRange->sort_order ?? 0) }}">
                            @error('sort_order')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', isset($employeeRange) ? ($employeeRange->status ? '1' : '0') : '1') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', isset($employeeRange) ? ($employeeRange->status ? '1' : '0') : '1') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('admin.contact.employee-ranges.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Save
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
