@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">{{ isset($info) ? 'Edit Office Contact' : 'Add New Office Contact' }}</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.contact.details.index') }}">Contact Information</a></li>
            <li class="breadcrumb-item active">{{ isset($info) ? 'Edit' : 'Create' }}</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <form action="{{ isset($info) ? route('admin.contact.details.update', $info->id) : route('admin.contact.details.store') }}" 
              method="POST">
            @csrf
            @if(isset($info))
                @method('PUT')
            @endif

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ isset($info) ? 'Office Contact Details' : 'Create Office Contact' }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="office_name">Office Name <span class="text-danger">*</span></label>
                            <input type="text" name="office_name" id="office_name" class="form-control @error('office_name') is-invalid @enderror" 
                                   value="{{ old('office_name', $info->office_name ?? 'Head Office') }}" required placeholder="e.g. Dubai Head Office">
                            @error('office_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="phone_number">Phone Number</label>
                            <input type="text" name="phone_number" id="phone_number" class="form-control @error('phone_number') is-invalid @enderror" 
                                   value="{{ old('phone_number', $info->phone_number ?? '') }}" placeholder="e.g. +971 4 601 6999">
                            @error('phone_number')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="email_address">Email Address</label>
                            <input type="email" name="email_address" id="email_address" class="form-control @error('email_address') is-invalid @enderror" 
                                   value="{{ old('email_address', $info->email_address ?? '') }}" placeholder="e.g. info@crisecure.com">
                            @error('email_address')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="support_email">Support Email Address</label>
                            <input type="email" name="support_email" id="support_email" class="form-control @error('support_email') is-invalid @enderror" 
                                   value="{{ old('support_email', $info->support_email ?? '') }}" placeholder="e.g. support@crisecure.com">
                            @error('support_email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="whatsapp_number">WhatsApp Number</label>
                            <input type="text" name="whatsapp_number" id="whatsapp_number" class="form-control @error('whatsapp_number') is-invalid @enderror" 
                                   value="{{ old('whatsapp_number', $info->whatsapp_number ?? '') }}" placeholder="e.g. +971 50 123 4567">
                            @error('whatsapp_number')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="sort_order">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" 
                                   value="{{ old('sort_order', $info->sort_order ?? 0) }}">
                            @error('sort_order')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', isset($info) ? ($info->status ? '1' : '0') : '1') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', isset($info) ? ($info->status ? '1' : '0') : '1') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <small class="form-text text-muted">Note: Activating this office contact details record will automatically deactivate others, ensuring only one active contact info is returned in API.</small>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="office_address">Office Address</label>
                        <textarea name="office_address" id="office_address" class="form-control @error('office_address') is-invalid @enderror" rows="3" placeholder="Enter physical office address...">{{ old('office_address', $info->office_address ?? '') }}</textarea>
                        @error('office_address')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="map_url">Google Map Embed/Location URL</label>
                        <textarea name="map_url" id="map_url" class="form-control @error('map_url') is-invalid @enderror" rows="2" placeholder="e.g. https://maps.google.com/?q=... or full map embed URL">{{ old('map_url', $info->map_url ?? '') }}</textarea>
                        @error('map_url')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('admin.contact.details.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Save Office Info
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
