@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">{{ isset($capability) ? 'Edit Capability' : 'Add New Capability' }}</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.capabilities.index') }}">Capabilities</a></li>
            <li class="breadcrumb-item active">{{ isset($capability) ? 'Edit' : 'Create' }}</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <form action="{{ isset($capability) ? route('admin.capabilities.update', $capability->id) : route('admin.capabilities.store') }}" 
              method="POST" 
              enctype="multipart/form-data"
              id="capabilityForm">
            @csrf
            @if(isset($capability))
                @method('PUT')
            @endif

            <div class="card card-outline card-primary card-tabs">
                <div class="card-header p-0 pt-1 border-bottom-0">
                    <ul class="nav nav-tabs" id="capabilityFormTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="general-tab" data-toggle="pill" href="#tab-general" role="tab"><i class="fas fa-info-circle"></i> General</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="challenges-tab" data-toggle="pill" href="#tab-challenges" role="tab"><i class="fas fa-exclamation-triangle"></i> Challenges</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="features-tab" data-toggle="pill" href="#tab-features" role="tab"><i class="fas fa-star"></i> Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="usecases-tab" data-toggle="pill" href="#tab-usecases" role="tab"><i class="fas fa-users"></i> Use Cases</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="approach-tab" data-toggle="pill" href="#tab-approach" role="tab"><i class="fas fa-route"></i> Approach</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="benefits-tab" data-toggle="pill" href="#tab-benefits" role="tab"><i class="fas fa-thumbs-up"></i> Benefits</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contentblocks-tab" data-toggle="pill" href="#tab-contentblocks" role="tab"><i class="fas fa-cubes"></i> Content Blocks</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="partners-tab" data-toggle="pill" href="#tab-partners" role="tab"><i class="fas fa-handshake"></i> Partners</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="insights-tab" data-toggle="pill" href="#tab-insights" role="tab"><i class="fas fa-lightbulb"></i> Insights</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="faqs-tab" data-toggle="pill" href="#tab-faqs" role="tab"><i class="fas fa-question-circle"></i> FAQs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="quote-tab" data-toggle="pill" href="#tab-quote" role="tab"><i class="fas fa-quote-left"></i> Quote</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contactcta-tab" data-toggle="pill" href="#tab-contactcta" role="tab"><i class="fas fa-address-card"></i> Contact CTA</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="seo-tab" data-toggle="pill" href="#tab-seo" role="tab"><i class="fas fa-search"></i> SEO</a>
                        </li>
                    </ul>
                </div>
                
                <div class="card-body">
                    <div class="tab-content" id="capabilityFormTabsContent">
                        
                        <!-- 1. GENERAL TAB -->
                        <div class="tab-pane fade show active" id="tab-general" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="name">Capability Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $capability->name ?? '') }}" required placeholder="e.g. Group Medical Insurance">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="slug">Slug (URL) <span class="text-danger">*</span></label>
                                    <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $capability->slug ?? '') }}" required placeholder="auto-generated-if-blank">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 form-group">
                                    <label for="sort_order">Sort Order</label>
                                    <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $capability->sort_order ?? 0) }}">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="capability_type">Capability Type <span class="text-danger">*</span></label>
                                    <select name="capability_type" id="capability_type" class="form-control" required>
                                        <option value="" disabled {{ !isset($capability) || !$capability->capability_type ? 'selected' : '' }}>Select Type</option>
                                        <option value="Corporate" {{ old('capability_type', $capability->capability_type ?? '') === 'Corporate' ? 'selected' : '' }}>Corporate</option>
                                        <option value="Personal" {{ old('capability_type', $capability->capability_type ?? '') === 'Personal' ? 'selected' : '' }}>Personal</option>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Status</label>
                                    <div class="custom-control custom-switch mt-2">
                                        <input type="hidden" name="status" value="0">
                                        <input type="checkbox" name="status" value="1" class="custom-control-input" id="status" 
                                               {{ old('status', $capability->status ?? true) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="status">Active Status</label>
                                    </div>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Show in Frontend</label>
                                    <div class="custom-control custom-switch mt-2">
                                        <input type="hidden" name="show_in_frontend" value="0">
                                        <input type="checkbox" name="show_in_frontend" value="1" class="custom-control-input" id="show_in_frontend" 
                                               {{ old('show_in_frontend', $capability->show_in_frontend ?? true) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="show_in_frontend">Show in Frontend</label>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="hero_title">Hero Title</label>
                                    <input type="text" name="hero_title" id="hero_title" class="form-control" value="{{ old('hero_title', $capability->hero_title ?? '') }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="hero_subtitle">Hero Subtitle</label>
                                    <input type="text" name="hero_subtitle" id="hero_subtitle" class="form-control" value="{{ old('hero_subtitle', $capability->hero_subtitle ?? '') }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="hero_image">Hero Image (Banner)</label>
                                    <input type="file" name="hero_image" id="hero_image" class="form-control-file" onchange="previewFile(this, 'hero_image_preview')">
                                    <img id="hero_image_preview" 
                                         src="{{ isset($capability) && $capability->hero_image ? Storage::url('capabilities/'.$capability->hero_image) : '' }}" 
                                         class="img-thumbnail mt-2 {{ isset($capability) && $capability->hero_image ? '' : 'd-none' }}" 
                                         style="max-height: 120px;">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="featured_image">Featured Image (Listing card)</label>
                                    <input type="file" name="featured_image" id="featured_image" class="form-control-file" onchange="previewFile(this, 'featured_image_preview')">
                                    <img id="featured_image_preview" 
                                         src="{{ isset($capability) && $capability->featured_image ? Storage::url('capabilities/'.$capability->featured_image) : '' }}" 
                                         class="img-thumbnail mt-2 {{ isset($capability) && $capability->featured_image ? '' : 'd-none' }}" 
                                         style="max-height: 120px;">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="short_description">Short Description</label>
                                <textarea name="short_description" id="short_description" class="form-control" rows="3">{{ old('short_description', $capability->short_description ?? '') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="main_heading">Main Heading</label>
                                <input type="text" name="main_heading" id="main_heading" class="form-control" value="{{ old('main_heading', $capability->main_heading ?? '') }}" placeholder="e.g. Our Capabilities">
                            </div>
                            <div class="form-group">
                                <label for="overview">Overview (Intro text)</label>
                                <textarea name="overview" id="overview" class="form-control summernote" rows="6">{{ old('overview', $capability->overview ?? '') }}</textarea>
                            </div>
                        </div>

                        <!-- 2. CHALLENGES TAB -->
                        <div class="tab-pane fade" id="tab-challenges" role="tabpanel">
                            <div class="d-flex justify-content-between mb-3">
                                <h5>Challenges</h5>
                                <button type="button" class="btn btn-sm btn-primary" id="btn-add-challenge"><i class="fas fa-plus"></i> Add Challenge</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="challenges-table">
                                    <thead>
                                        <tr>
                                            <th>Title <span class="text-danger">*</span></th>
                                            <th>Description</th>
                                            <th>Impact</th>
                                            <th style="width: 100px;">Sort Order</th>
                                            <th style="width: 80px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="challenges-container">
                                        @if(isset($capability) && $capability->challenges->count() > 0)
                                            @foreach($capability->challenges as $index => $item)
                                                <tr data-index="{{ $index }}">
                                                    <td>
                                                        <input type="hidden" name="challenges[{{ $index }}][id]" value="{{ $item->id }}">
                                                        <input type="text" name="challenges[{{ $index }}][title]" class="form-control" value="{{ $item->title }}" required>
                                                    </td>
                                                    <td>
                                                        <textarea name="challenges[{{ $index }}][description]" class="form-control" rows="2">{{ $item->description }}</textarea>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="challenges[{{ $index }}][impact]" class="form-control" value="{{ $item->impact }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="challenges[{{ $index }}][sort_order]" class="form-control" value="{{ $item->sort_order }}">
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 3. FEATURES TAB -->
                        <div class="tab-pane fade" id="tab-features" role="tabpanel">
                            <div class="d-flex justify-content-between mb-3">
                                <h5>Features</h5>
                                <button type="button" class="btn btn-sm btn-primary" id="btn-add-feature"><i class="fas fa-plus"></i> Add Feature</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="features-table">
                                    <thead>
                                        <tr>
                                            <th>Title <span class="text-danger">*</span></th>
                                            <th>Description</th>
                                            <th style="width: 100px;">Sort Order</th>
                                            <th style="width: 80px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="features-container">
                                        @if(isset($capability) && $capability->features->count() > 0)
                                            @foreach($capability->features as $index => $item)
                                                <tr data-index="{{ $index }}">
                                                    <td>
                                                        <input type="hidden" name="features[{{ $index }}][id]" value="{{ $item->id }}">
                                                        <input type="text" name="features[{{ $index }}][title]" class="form-control" value="{{ $item->title }}" required>
                                                    </td>
                                                    <td>
                                                        <textarea name="features[{{ $index }}][description]" class="form-control" rows="2">{{ $item->description }}</textarea>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="features[{{ $index }}][sort_order]" class="form-control" value="{{ $item->sort_order }}">
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 4. USE CASES TAB (Nested CRUD) -->
                        <div class="tab-pane fade" id="tab-usecases" role="tabpanel">
                            <div class="d-flex justify-content-between mb-3">
                                <h5>Use Cases</h5>
                                <button type="button" class="btn btn-sm btn-success" id="btn-add-usecase"><i class="fas fa-plus"></i> Add Use Case</button>
                            </div>
                            <div id="usecases-container">
                                @if(isset($capability) && $capability->useCases->count() > 0)
                                    @foreach($capability->useCases as $ucIndex => $uc)
                                        <div class="card card-outline card-secondary usecase-card mb-4" data-index="{{ $ucIndex }}">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h3 class="card-title">Use Case #<span class="uc-number">{{ $ucIndex + 1 }}</span></h3>
                                                <div class="card-tools ml-auto">
                                                    <button type="button" class="btn btn-sm btn-danger btn-remove-usecase"><i class="fas fa-trash"></i> Remove Use Case</button>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <input type="hidden" name="use_cases[{{ $ucIndex }}][id]" value="{{ $uc->id }}">
                                                <div class="row">
                                                    <div class="col-md-8 form-group">
                                                        <label>Use Case Title <span class="text-danger">*</span></label>
                                                        <input type="text" name="use_cases[{{ $ucIndex }}][title]" class="form-control uc-title-input" value="{{ $uc->title }}" required>
                                                    </div>
                                                    <div class="col-md-4 form-group">
                                                        <label>Sort Order</label>
                                                        <input type="number" name="use_cases[{{ $ucIndex }}][sort_order]" class="form-control" value="{{ $uc->sort_order }}">
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <h6>Nested Items (SME descriptions, criteria, etc.)</h6>
                                                    <button type="button" class="btn btn-xs btn-primary btn-add-usecase-item"><i class="fas fa-plus"></i> Add Item</button>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>Item Title <span class="text-danger">*</span></th>
                                                                <th>Description</th>
                                                                <th style="width: 80px;">Sort Order</th>
                                                                <th style="width: 50px;"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="usecase-items-container">
                                                            @foreach($uc->items as $itemIndex => $item)
                                                                <tr data-item-index="{{ $itemIndex }}">
                                                                    <td>
                                                                        <input type="hidden" name="use_cases[{{ $ucIndex }}][items][{{ $itemIndex }}][id]" value="{{ $item->id }}">
                                                                        <input type="text" name="use_cases[{{ $ucIndex }}][items][{{ $itemIndex }}][title]" class="form-control form-control-sm" value="{{ $item->title }}" required>
                                                                    </td>
                                                                    <td>
                                                                        <textarea name="use_cases[{{ $ucIndex }}][items][{{ $itemIndex }}][description]" class="form-control form-control-sm" rows="1">{{ $item->description }}</textarea>
                                                                    </td>
                                                                    <td>
                                                                        <input type="number" name="use_cases[{{ $ucIndex }}][items][{{ $itemIndex }}][sort_order]" class="form-control form-control-sm" value="{{ $item->sort_order }}">
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <button type="button" class="btn btn-xs btn-danger btn-remove-item"><i class="fas fa-times"></i></button>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <!-- 5. APPROACH TAB -->
                        <div class="tab-pane fade" id="tab-approach" role="tabpanel">
                            <div class="d-flex justify-content-between mb-3">
                                <h5>Process Steps</h5>
                                <button type="button" class="btn btn-sm btn-primary" id="btn-add-step"><i class="fas fa-plus"></i> Add Step</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="approach-table">
                                    <thead>
                                        <tr>
                                            <th>Icon Name (Class)</th>
                                            <th>Title <span class="text-danger">*</span></th>
                                            <th>Description</th>
                                            <th style="width: 100px;">Sort Order</th>
                                            <th style="width: 80px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="approach-container">
                                        @if(isset($capability) && $capability->processSteps->count() > 0)
                                            @foreach($capability->processSteps as $index => $item)
                                                <tr data-index="{{ $index }}">
                                                    <td>
                                                        <input type="hidden" name="process_steps[{{ $index }}][id]" value="{{ $item->id }}">
                                                        <input type="text" name="process_steps[{{ $index }}][icon]" class="form-control" value="{{ $item->icon }}" placeholder="e.g. fas fa-user-check">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="process_steps[{{ $index }}][title]" class="form-control" value="{{ $item->title }}" required>
                                                    </td>
                                                    <td>
                                                        <textarea name="process_steps[{{ $index }}][description]" class="form-control" rows="2">{{ $item->description }}</textarea>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="process_steps[{{ $index }}][sort_order]" class="form-control" value="{{ $item->sort_order }}">
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 6. BENEFITS TAB -->
                        <div class="tab-pane fade" id="tab-benefits" role="tabpanel">
                            <div class="d-flex justify-content-between mb-3">
                                <h5>Why Choose Us & Business Impact</h5>
                                <button type="button" class="btn btn-sm btn-primary" id="btn-add-benefit"><i class="fas fa-plus"></i> Add Benefit</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="benefits-table">
                                    <thead>
                                        <tr>
                                            <th>Type <span class="text-danger">*</span></th>
                                            <th>Title <span class="text-danger">*</span></th>
                                            <th>Description</th>
                                            <th style="width: 100px;">Sort Order</th>
                                            <th style="width: 80px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="benefits-container">
                                        @if(isset($capability) && $capability->benefits->count() > 0)
                                            @foreach($capability->benefits as $index => $item)
                                                <tr data-index="{{ $index }}">
                                                    <td>
                                                        <input type="hidden" name="benefits[{{ $index }}][id]" value="{{ $item->id }}">
                                                        <select name="benefits[{{ $index }}][type]" class="form-control" required>
                                                            <option value="why_choose_us" {{ $item->type === 'why_choose_us' ? 'selected' : '' }}>Why Choose Us</option>
                                                            <option value="business_impact" {{ $item->type === 'business_impact' ? 'selected' : '' }}>Business Impact</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="benefits[{{ $index }}][title]" class="form-control" value="{{ $item->title }}" required>
                                                    </td>
                                                    <td>
                                                        <textarea name="benefits[{{ $index }}][description]" class="form-control" rows="2">{{ $item->description }}</textarea>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="benefits[{{ $index }}][sort_order]" class="form-control" value="{{ $item->sort_order }}">
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 7. CONTENT BLOCKS TAB -->
                        <div class="tab-pane fade" id="tab-contentblocks" role="tabpanel">
                            <div class="d-flex justify-content-between mb-3">
                                <h5>Content Blocks (Custom sections)</h5>
                                <button type="button" class="btn btn-sm btn-primary" id="btn-add-block"><i class="fas fa-plus"></i> Add Block</button>
                            </div>
                            <div id="blocks-container">
                                @if(isset($capability) && $capability->contentBlocks->count() > 0)
                                    @foreach($capability->contentBlocks as $index => $item)
                                        <div class="card card-outline card-secondary block-card mb-4" data-index="{{ $index }}">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h3 class="card-title">Block #{{ $index + 1 }}</h3>
                                                <button type="button" class="btn btn-sm btn-danger ml-auto btn-remove-block"><i class="fas fa-trash"></i> Remove</button>
                                            </div>
                                            <div class="card-body">
                                                <input type="hidden" name="content_blocks[{{ $index }}][id]" value="{{ $item->id }}">
                                                <div class="row">
                                                    <div class="col-md-4 form-group">
                                                        <label>Section Key <span class="text-danger">*</span></label>
                                                        <input type="text" name="content_blocks[{{ $index }}][section_key]" class="form-control" value="{{ $item->section_key }}" required placeholder="e.g. coverage_highlights">
                                                    </div>
                                                    <div class="col-md-4 form-group">
                                                        <label>Title <span class="text-danger">*</span></label>
                                                        <input type="text" name="content_blocks[{{ $index }}][title]" class="form-control" value="{{ $item->title }}" required>
                                                    </div>
                                                    <div class="col-md-4 form-group">
                                                        <label>Sort Order</label>
                                                        <input type="number" name="content_blocks[{{ $index }}][sort_order]" class="form-control" value="{{ $item->sort_order }}">
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-md-6 form-group">
                                                        <label>Image</label>
                                                        <input type="hidden" name="content_blocks[{{ $index }}][image_path_existing]" value="{{ $item->image }}">
                                                        <input type="file" name="content_blocks[{{ $index }}][image]" class="form-control-file" onchange="previewFile(this, 'block_img_preview_{{ $index }}')">
                                                        <img id="block_img_preview_{{ $index }}" 
                                                             src="{{ $item->image ? Storage::url('capabilities/'.$item->image) : '' }}" 
                                                             class="img-thumbnail mt-2 {{ $item->image ? '' : 'd-none' }}" 
                                                             style="max-height: 80px;">
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label>Content</label>
                                                        <textarea name="content_blocks[{{ $index }}][content]" class="form-control" rows="3">{{ $item->content }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <!-- 8. PARTNERS TAB -->
                        <div class="tab-pane fade" id="tab-partners" role="tabpanel">
                            <div class="form-group">
                                <label for="partners">Link Insurer/Provider Partners</label>
                                <select name="partners[]" id="partners" class="form-control select2 w-100" multiple data-placeholder="Choose partners to showcase in the logos section">
                                    @foreach($partners as $partner)
                                        <option value="{{ $partner->id }}" 
                                            {{ (is_array(old('partners')) && in_array($partner->id, old('partners'))) || (isset($capability) && $capability->partners->contains($partner->id)) ? 'selected' : '' }}>
                                            {{ $partner->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- 9. RELATED INSIGHTS TAB -->
                        <div class="tab-pane fade" id="tab-insights" role="tabpanel">
                            <div class="form-group">
                                <label for="insights">Link Related Insights / Blogs</label>
                                <select name="insights[]" id="insights" class="form-control select2 w-100" multiple data-placeholder="Choose published insights to link to this capability">
                                    @foreach($insights as $insight)
                                        <option value="{{ $insight->id }}" 
                                            {{ (is_array(old('insights')) && in_array($insight->id, old('insights'))) || (isset($capability) && $capability->insights->contains($insight->id)) ? 'selected' : '' }}>
                                            [{{ $insight->content_type }}] {{ $insight->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- 10. FAQS TAB -->
                        <div class="tab-pane fade" id="tab-faqs" role="tabpanel">
                            <div class="d-flex justify-content-between mb-3">
                                <h5>Frequently Asked Questions</h5>
                                <button type="button" class="btn btn-sm btn-primary" id="btn-add-faq"><i class="fas fa-plus"></i> Add FAQ</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="faqs-table">
                                    <thead>
                                        <tr>
                                            <th>Question <span class="text-danger">*</span></th>
                                            <th>Answer <span class="text-danger">*</span></th>
                                            <th style="width: 100px;">Sort Order</th>
                                            <th style="width: 80px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="faqs-container">
                                        @if(isset($capability) && $capability->faqs->count() > 0)
                                            @foreach($capability->faqs as $index => $item)
                                                <tr data-index="{{ $index }}">
                                                    <td>
                                                        <input type="hidden" name="faqs[{{ $index }}][id]" value="{{ $item->id }}">
                                                        <input type="text" name="faqs[{{ $index }}][question]" class="form-control" value="{{ $item->question }}" required>
                                                    </td>
                                                    <td>
                                                        <textarea name="faqs[{{ $index }}][answer]" class="form-control" rows="2" required>{{ $item->answer }}</textarea>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="faqs[{{ $index }}][sort_order]" class="form-control" value="{{ $item->sort_order }}">
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 11. QUOTE TAB -->
                        <div class="tab-pane fade" id="tab-quote" role="tabpanel">
                            <div class="form-group">
                                <label for="quote_text">Quote Text</label>
                                <textarea name="quote[quote]" id="quote_text" class="form-control" rows="4" placeholder="Enter high trust relationship quote...">{{ old('quote.quote', $capability->quote->quote ?? '') }}</textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="quote_author">Author Name</label>
                                    <input type="text" name="quote[author_name]" id="quote_author" class="form-control" value="{{ old('quote.author_name', $capability->quote->author_name ?? '') }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="quote_designation">Author Designation</label>
                                    <input type="text" name="quote[designation]" id="quote_designation" class="form-control" value="{{ old('quote.designation', $capability->quote->designation ?? '') }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="quote_bg">Background Image</label>
                                <input type="hidden" name="quote[background_image_existing]" value="{{ $capability->quote->background_image ?? '' }}">
                                <input type="file" name="quote[background_image]" id="quote_bg" class="form-control-file" onchange="previewFile(this, 'quote_bg_preview')">
                                <img id="quote_bg_preview" 
                                     src="{{ isset($capability->quote) && $capability->quote->background_image ? Storage::url('capabilities/'.$capability->quote->background_image) : '' }}" 
                                     class="img-thumbnail mt-2 {{ isset($capability->quote) && $capability->quote->background_image ? '' : 'd-none' }}" 
                                     style="max-height: 120px;">
                            </div>
                        </div>

                        <!-- Contact CTA TAB -->
                        <div class="tab-pane fade" id="tab-contactcta" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="contact_cta_sub_heading">Sub Heading (Subtitle)</label>
                                    <input type="text" name="contact_cta[sub_heading]" id="contact_cta_sub_heading" class="form-control" value="{{ old('contact_cta.sub_heading', $capability->contactCta->sub_heading ?? '') }}" placeholder="e.g. Let's Connect">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="contact_cta_heading">Heading (Title)</label>
                                    <input type="text" name="contact_cta[heading]" id="contact_cta_heading" class="form-control" value="{{ old('contact_cta.heading', $capability->contactCta->heading ?? '') }}" placeholder="e.g. Get in touch with our expert team">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="contact_cta_description">Description</label>
                                <textarea name="contact_cta[description]" id="contact_cta_description" class="form-control" rows="4" placeholder="Enter CTA description...">{{ old('contact_cta.description', $capability->contactCta->description ?? '') }}</textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="contact_cta_button_text">Button Text</label>
                                    <input type="text" name="contact_cta[button_text]" id="contact_cta_button_text" class="form-control" value="{{ old('contact_cta.button_text', $capability->contactCta->button_text ?? '') }}" placeholder="e.g. Contact Us">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="contact_cta_button_url">Button URL</label>
                                    <input type="text" name="contact_cta[button_url]" id="contact_cta_button_url" class="form-control" value="{{ old('contact_cta.button_url', $capability->contactCta->button_url ?? '') }}" placeholder="e.g. /contact-us">
                                </div>
                            </div>
                        </div>

                        <!-- 12. SEO TAB -->
                        <div class="tab-pane fade" id="tab-seo" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="seo_title">Meta Title</label>
                                    <input type="text" name="seo_title" id="seo_title" class="form-control" value="{{ old('seo_title', $capability->seo_title ?? '') }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="canonical_url">Canonical URL</label>
                                    <input type="url" name="canonical_url" id="canonical_url" class="form-control" value="{{ old('canonical_url', $capability->canonical_url ?? '') }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="seo_keywords">Meta Keywords</label>
                                    <input type="text" name="seo_keywords" id="seo_keywords" class="form-control" value="{{ old('seo_keywords', $capability->seo_keywords ?? '') }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="og_image">OG Image</label>
                                    <input type="file" name="og_image" id="og_image" class="form-control-file" onchange="previewFile(this, 'og_image_preview')">
                                    <img id="og_image_preview" 
                                         src="{{ isset($capability) && $capability->og_image ? Storage::url('capabilities/'.$capability->og_image) : '' }}" 
                                         class="img-thumbnail mt-2 {{ isset($capability) && $capability->og_image ? '' : 'd-none' }}" 
                                         style="max-height: 120px;">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="seo_description">Meta Description</label>
                                <textarea name="seo_description" id="seo_description" class="form-control" rows="3">{{ old('seo_description', $capability->seo_description ?? '') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="schema_json">Schema JSON Markup</label>
                                <textarea name="schema_json" id="schema_json" class="form-control" rows="5" placeholder='{"@@context": "https://schema.org", "@@type": "Service", "name": "..."}'>{{ old('schema_json', isset($capability) && $capability->schema_json ? json_encode($capability->schema_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
                            </div>
                        </div>

                    </div>
                </div>
                
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('admin.capabilities.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Save Capability
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
    // Preview files locally
    function previewFile(input, imgId) {
        let preview = document.getElementById(imgId);
        if (preview && input.files && input.files[0]) {
            let reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Auto-generate slug from name
    $(document).ready(function() {
        // Keep active tab state on reload
        let urlParams = new URLSearchParams(window.location.search);
        let tabParam = urlParams.get('tab');
        if(tabParam && $(`#tab-${tabParam}`).length) {
            $(`#capabilityFormTabs a[href="#tab-${tabParam}"]`).tab('show');
        } else {
            let activeTab = localStorage.getItem('activeCapabilityTab');
            if (activeTab && $(`#capabilityFormTabs a[href="${activeTab}"]`).length) {
                $(`#capabilityFormTabs a[href="${activeTab}"]`).tab('show');
            }
        }

        $('#capabilityFormTabs a').on('shown.bs.tab', function (e) {
            localStorage.setItem('activeCapabilityTab', $(this).attr('href'));
        });

        $('#name').on('keyup', function() {
            let name = $(this).val();
            if ($('#slug').val() === '' || $('#slug').attr('data-autogenerate') !== 'false') {
                let slug = name.toLowerCase()
                    .replace(/[^a-z0-9 -]/g, '') // remove invalid chars
                    .replace(/\s+/g, '-') // collapse whitespace and replace by -
                    .replace(/-+/g, '-'); // collapse dashes
                $('#slug').val(slug);
            }
        });

        $('#slug').on('change', function() {
            if ($(this).val() !== '') {
                $(this).attr('data-autogenerate', 'false');
            } else {
                $(this).attr('data-autogenerate', 'true');
            }
        });

        // 1. DYNAMIC ROWS FOR CHALLENGES
        $('#btn-add-challenge').click(function() {
            let index = $('#challenges-container tr').length;
            let row = `
                <tr data-index="${index}">
                    <td>
                        <input type="text" name="challenges[${index}][title]" class="form-control" required>
                    </td>
                    <td>
                        <textarea name="challenges[${index}][description]" class="form-control" rows="2"></textarea>
                    </td>
                    <td>
                        <input type="text" name="challenges[${index}][impact]" class="form-control">
                    </td>
                    <td>
                        <input type="number" name="challenges[${index}][sort_order]" class="form-control" value="${index}">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
            $('#challenges-container').append(row);
        });

        // 2. DYNAMIC ROWS FOR FEATURES
        $('#btn-add-feature').click(function() {
            let index = $('#features-container tr').length;
            let row = `
                <tr data-index="${index}">
                    <td>
                        <input type="text" name="features[${index}][title]" class="form-control" required>
                    </td>
                    <td>
                        <textarea name="features[${index}][description]" class="form-control" rows="2"></textarea>
                    </td>
                    <td>
                        <input type="number" name="features[${index}][sort_order]" class="form-control" value="${index}">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
            $('#features-container').append(row);
        });

        // 3. DYNAMIC NESTED CRUD FOR USE CASES
        $('#btn-add-usecase').click(function() {
            let ucIndex = $('.usecase-card').length;
            let card = `
                <div class="card card-outline card-secondary usecase-card mb-4" data-index="${ucIndex}">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Use Case #<span class="uc-number">${ucIndex + 1}</span></h3>
                        <div class="card-tools ml-auto">
                            <button type="button" class="btn btn-sm btn-danger btn-remove-usecase"><i class="fas fa-trash"></i> Remove Use Case</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8 form-group">
                                <label>Use Case Title <span class="text-danger">*</span></label>
                                <input type="text" name="use_cases[${ucIndex}][title]" class="form-control uc-title-input" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Sort Order</label>
                                <input type="number" name="use_cases[${ucIndex}][sort_order]" class="form-control" value="${ucIndex}">
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6>Nested Items (SME descriptions, criteria, etc.)</h6>
                            <button type="button" class="btn btn-xs btn-primary btn-add-usecase-item"><i class="fas fa-plus"></i> Add Item</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Item Title <span class="text-danger">*</span></th>
                                        <th>Description</th>
                                        <th style="width: 80px;">Sort Order</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody class="usecase-items-container">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
            $('#usecases-container').append(card);
        });

        // Use Case Remove
        $(document).on('click', '.btn-remove-usecase', function() {
            if (confirm('Are you sure you want to remove this use case?')) {
                $(this).closest('.usecase-card').remove();
                // Renumber use cases
                $('.usecase-card').each(function(index) {
                    $(this).find('.uc-number').text(index + 1);
                    // Update index in input names
                    $(this).attr('data-index', index);
                    // Rename parent attributes
                    $(this).find('input, select, textarea').each(function() {
                        let name = $(this).attr('name');
                        if (name) {
                            let newName = name.replace(/use_cases\[\d+\]/, `use_cases[${index}]`);
                            $(this).attr('name', newName);
                        }
                    });
                });
            }
        });

        // Use Case Add Item (nested)
        $(document).on('click', '.btn-add-usecase-item', function() {
            let card = $(this).closest('.usecase-card');
            let ucIndex = card.attr('data-index');
            let container = card.find('.usecase-items-container');
            let itemIndex = container.find('tr').length;
            
            let row = `
                <tr data-item-index="${itemIndex}">
                    <td>
                        <input type="text" name="use_cases[${ucIndex}][items][${itemIndex}][title]" class="form-control form-control-sm" required>
                    </td>
                    <td>
                        <textarea name="use_cases[${ucIndex}][items][${itemIndex}][description]" class="form-control form-control-sm" rows="1"></textarea>
                    </td>
                    <td>
                        <input type="number" name="use_cases[${ucIndex}][items][${itemIndex}][sort_order]" class="form-control form-control-sm" value="${itemIndex}">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-xs btn-danger btn-remove-item"><i class="fas fa-times"></i></button>
                    </td>
                </tr>
            `;
            container.append(row);
        });

        // Use Case Item Remove
        $(document).on('click', '.btn-remove-item', function() {
            let tr = $(this).closest('tr');
            let container = tr.closest('.usecase-items-container');
            let ucCard = tr.closest('.usecase-card');
            let ucIndex = ucCard.attr('data-index');
            
            tr.remove();
            
            // Renumber item index names
            container.find('tr').each(function(itemIndex) {
                $(this).attr('data-item-index', itemIndex);
                $(this).find('input, select, textarea').each(function() {
                    let name = $(this).attr('name');
                    if (name) {
                        let newName = name.replace(/items\[\d+\]/, `items[${itemIndex}]`);
                        $(this).attr('name', newName);
                    }
                });
            });
        });

        // 4. DYNAMIC ROWS FOR APPROACH
        $('#btn-add-step').click(function() {
            let index = $('#approach-container tr').length;
            let row = `
                <tr data-index="${index}">
                    <td>
                        <input type="text" name="process_steps[${index}][icon]" class="form-control" placeholder="e.g. fas fa-user-check">
                    </td>
                    <td>
                        <input type="text" name="process_steps[${index}][title]" class="form-control" required>
                    </td>
                    <td>
                        <textarea name="process_steps[${index}][description]" class="form-control" rows="2"></textarea>
                    </td>
                    <td>
                        <input type="number" name="process_steps[${index}][sort_order]" class="form-control" value="${index}">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
            $('#approach-container').append(row);
        });

        // 5. DYNAMIC ROWS FOR BENEFITS
        $('#btn-add-benefit').click(function() {
            let index = $('#benefits-container tr').length;
            let row = `
                <tr data-index="${index}">
                    <td>
                        <select name="benefits[${index}][type]" class="form-control" required>
                            <option value="why_choose_us">Why Choose Us</option>
                            <option value="business_impact">Business Impact</option>
                        </select>
                    </td>
                    <td>
                        <input type="text" name="benefits[${index}][title]" class="form-control" required>
                    </td>
                    <td>
                        <textarea name="benefits[${index}][description]" class="form-control" rows="2"></textarea>
                    </td>
                    <td>
                        <input type="number" name="benefits[${index}][sort_order]" class="form-control" value="${index}">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
            $('#benefits-container').append(row);
        });

        // 6. DYNAMIC CARDS FOR CONTENT BLOCKS
        $('#btn-add-block').click(function() {
            let index = $('.block-card').length;
            let card = `
                <div class="card card-outline card-secondary block-card mb-4" data-index="${index}">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Block #${index + 1}</h3>
                        <button type="button" class="btn btn-sm btn-danger ml-auto btn-remove-block"><i class="fas fa-trash"></i> Remove</button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Section Key <span class="text-danger">*</span></label>
                                <input type="text" name="content_blocks[${index}][section_key]" class="form-control" required placeholder="e.g. coverage_highlights">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Title <span class="text-danger">*</span></label>
                                <input type="text" name="content_blocks[${index}][title]" class="form-control" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Sort Order</label>
                                <input type="number" name="content_blocks[${index}][sort_order]" class="form-control" value="${index}">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6 form-group">
                                <label>Image</label>
                                <input type="file" name="content_blocks[${index}][image]" class="form-control-file" onchange="previewFile(this, 'block_img_preview_${index}')">
                                <img id="block_img_preview_${index}" src="" class="img-thumbnail mt-2 d-none" style="max-height: 80px;">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Content</label>
                                <textarea name="content_blocks[${index}][content]" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            $('#blocks-container').append(card);
        });

        // Block Remove
        $(document).on('click', '.btn-remove-block', function() {
            if (confirm('Are you sure you want to remove this content block?')) {
                $(this).closest('.block-card').remove();
                // Renumber blocks
                $('.block-card').each(function(index) {
                    $(this).find('.card-title').text(`Block #${index + 1}`);
                    $(this).attr('data-index', index);
                    // Update index in input names
                    $(this).find('input, select, textarea, img').each(function() {
                        let name = $(this).attr('name');
                        if (name) {
                            let newName = name.replace(/content_blocks\[\d+\]/, `content_blocks[${index}]`);
                            $(this).attr('name', newName);
                        }
                        let id = $(this).attr('id');
                        if (id && id.includes('block_img_preview_')) {
                            $(this).attr('id', `block_img_preview_${index}`);
                        }
                        let onchange = $(this).attr('onchange');
                        if (onchange && onchange.includes('block_img_preview_')) {
                            $(this).attr('onchange', `previewFile(this, 'block_img_preview_${index}')`);
                        }
                    });
                });
            }
        });

        // 7. DYNAMIC ROWS FOR FAQS
        $('#btn-add-faq').click(function() {
            let index = $('#faqs-container tr').length;
            let row = `
                <tr data-index="${index}">
                    <td>
                        <input type="text" name="faqs[${index}][question]" class="form-control" required>
                    </td>
                    <td>
                        <textarea name="faqs[${index}][answer]" class="form-control" rows="2" required></textarea>
                    </td>
                    <td>
                        <input type="number" name="faqs[${index}][sort_order]" class="form-control" value="${index}">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
            $('#faqs-container').append(row);
        });

        // General Remove Row Helper for standard tables
        $(document).on('click', '.btn-remove-row', function() {
            let tr = $(this).closest('tr');
            let tbody = tr.closest('tbody');
            let prefix = tbody.attr('id').replace('-container', '');
            
            tr.remove();
            
            // Renumber indices
            tbody.find('tr').each(function(index) {
                $(this).attr('data-index', index);
                $(this).find('input, select, textarea').each(function() {
                    let name = $(this).attr('name');
                    if (name) {
                        let regex = new RegExp(`${prefix}\\[\\d+\\]`);
                        let newName = name.replace(regex, `${prefix}[${index}]`);
                        $(this).attr('name', newName);
                    }
                });
            });
        });
    });
</script>
@endsection
