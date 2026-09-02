@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">{{ isset($contact) ? 'Edit Office Contact' : 'Add New Office Contact' }}</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.careers.contacts.index') }}">Office Contacts</a></li>
            <li class="breadcrumb-item active">{{ isset($contact) ? 'Edit' : 'Create' }}</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <form action="{{ isset($contact) ? route('admin.careers.contacts.update', $contact->id) : route('admin.careers.contacts.store') }}" 
              method="POST">
            @csrf
            @if(isset($contact))
                @method('PUT')
            @endif

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ isset($contact) ? 'Office Contact Details' : 'Create Office Contact' }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="office_name">Office Name <span class="text-danger">*</span></label>
                            <input type="text" name="office_name" id="office_name" class="form-control @error('office_name') is-invalid @enderror" 
                                   value="{{ old('office_name', $contact->office_name ?? '') }}" required placeholder="e.g. Dubai Head Office">
                            @error('office_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="email">Office Email</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $contact->email ?? '') }}" placeholder="e.g. dubai@cri-insurance.com">
                            @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', $contact->phone ?? '') }}" placeholder="e.g. +971 4 123 4567">
                            @error('phone')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="map_url">Google Map Embed/Location URL</label>
                            <input type="text" name="map_url" id="map_url" class="form-control @error('map_url') is-invalid @enderror" 
                                   value="{{ old('map_url', $contact->map_url ?? '') }}" placeholder="e.g. https://maps.google.com/...">
                            @error('map_url')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="sort_order">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" 
                                   value="{{ old('sort_order', $contact->sort_order ?? 0) }}">
                            @error('sort_order')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="status">Status (Active) <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', isset($contact) ? ($contact->status ? '1' : '0') : '0') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', isset($contact) ? ($contact->status ? '1' : '0') : '0') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="text-muted">Setting this to Active will automatically set all other offices to Inactive.</small>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <label for="address">Address</label>
                        <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="4" placeholder="Enter office address...">{{ old('address', $contact->address ?? '') }}</textarea>
                        @error('address')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('admin.careers.contacts.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Save Office Contact
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
