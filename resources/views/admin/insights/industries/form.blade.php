@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">{{ isset($industry) ? 'Edit Industry' : 'Add New Industry' }}</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.insights.industries.index') }}">Industries</a></li>
            <li class="breadcrumb-item active">{{ isset($industry) ? 'Edit' : 'Create' }}</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <form action="{{ isset($industry) ? route('admin.insights.industries.update', $industry->id) : route('admin.insights.industries.store') }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf
            @if(isset($industry))
                @method('PUT')
            @endif

            <div class="card card-outline card-primary card-tabs">
                <div class="card-header p-0 pt-1 border-bottom-0">
                    <ul class="nav nav-tabs" id="industryFormTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="general-tab" data-toggle="pill" href="#tab-general" role="tab" aria-controls="tab-general" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> General Information
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="insights-tab" data-toggle="pill" href="#tab-insights" role="tab" aria-controls="tab-insights" aria-selected="false">
                                <i class="fas fa-file-alt mr-1"></i> Related Insights
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="seo-tab" data-toggle="pill" href="#tab-seo" role="tab" aria-controls="tab-seo" aria-selected="false">
                                <i class="fas fa-search mr-1"></i> SEO
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="sections-tab" data-toggle="pill" href="#tab-sections" role="tab" aria-controls="tab-sections" aria-selected="false">
                                <i class="fas fa-cubes mr-1"></i> Page Sections (JSON)
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="industryFormTabsContent">
                        
                        <!-- TAB 1: GENERAL INFORMATION -->
                        <div class="tab-pane fade show active" id="tab-general" role="tabpanel" aria-labelledby="general-tab">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="name">Industry Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                               value="{{ old('name', $industry->name ?? '') }}" required placeholder="Enter industry name">
                                        @error('name')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="slug">Slug (URL)</label>
                                        <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" 
                                               value="{{ old('slug', $industry->slug ?? '') }}" placeholder="auto-generated-if-blank">
                                        @error('slug')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="main_heading">Main Heading (Detail Page Title)</label>
                                        <input type="text" name="main_heading" id="main_heading" class="form-control @error('main_heading') is-invalid @enderror" 
                                               value="{{ old('main_heading', $industry->main_heading ?? '') }}" placeholder="e.g. Healthcare Risk & Insurance Solutions (defaults to Industry Name if blank)">
                                        @error('main_heading')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="sort_order">Sort Order</label>
                                        <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" 
                                               value="{{ old('sort_order', $industry->sort_order ?? 0) }}">
                                        @error('sort_order')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label>Status</label>
                                    <div class="custom-control custom-switch mt-2">
                                        <input type="checkbox" name="status" value="1" class="custom-control-input" id="status" 
                                               {{ old('status', $industry->status ?? true) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="status">Active Status</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-8 form-group">
                                    <label for="featured_image">Featured Image</label>
                                    <input type="file" name="featured_image" id="featured_image" class="form-control-file" onchange="previewFile(this, 'featured_image_preview')">
                                    <img id="featured_image_preview" 
                                         src="{{ isset($industry) && $industry->featured_image ? Storage::url('industries/'.$industry->featured_image) : '' }}" 
                                         class="img-thumbnail mt-2 {{ isset($industry) && $industry->featured_image ? '' : 'd-none' }}" 
                                         style="max-height: 150px;">
                                </div>
                            </div>

                            <div class="form-group mt-3">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" class="form-control summernote @error('description') is-invalid @enderror" rows="10">{{ old('description', $industry->description ?? '') }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group mt-3">
                                <label for="short_description">Short Description</label>
                                <textarea name="short_description" id="short_description" class="form-control @error('short_description') is-invalid @enderror" rows="3" placeholder="Enter a brief short description for card listings">{{ old('short_description', $industry->short_description ?? '') }}</textarea>
                                @error('short_description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- TAB 2: RELATED INSIGHTS -->
                        <div class="tab-pane fade" id="tab-insights" role="tabpanel" aria-labelledby="insights-tab">
                            <div class="form-group">
                                <label for="insights">Attach Related Insights (Multiple)</label>
                                <select name="insights[]" id="insights" class="form-control select2 w-100" multiple data-placeholder="Select published insights to link to this industry">
                                    @foreach($insights as $insight)
                                        <option value="{{ $insight->id }}" 
                                            {{ (is_array(old('insights')) && in_array($insight->id, old('insights'))) || (isset($industry) && $industry->insights->contains($insight->id)) ? 'selected' : '' }}>
                                            [{{ $insight->content_type }}] {{ $insight->title }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted mt-2">
                                    These insights will be listed as related resources for this industry on the frontend.
                                </small>
                            </div>
                        </div>

                        <!-- TAB 3: SEO -->
                        <div class="tab-pane fade" id="tab-seo" role="tabpanel" aria-labelledby="seo-tab">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="meta_title">Meta Title</label>
                                        <input type="text" name="meta_title" id="meta_title" class="form-control" 
                                               value="{{ old('meta_title', $industry->meta_title ?? '') }}" placeholder="Enter custom SEO title">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="canonical_url">Canonical URL</label>
                                        <input type="url" name="canonical_url" id="canonical_url" class="form-control" 
                                               value="{{ old('canonical_url', $industry->canonical_url ?? '') }}" placeholder="https://example.com/canonical-url">
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="meta_keywords">Meta Keywords</label>
                                        <input type="text" name="meta_keywords" id="meta_keywords" class="form-control" 
                                               value="{{ old('meta_keywords', $industry->meta_keywords ?? '') }}" placeholder="e.g. finance, banking, insurance">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="og_image">Open Graph Image (OG Image)</label>
                                        <input type="file" name="og_image" id="og_image" class="form-control-file" onchange="previewFile(this, 'og_image_preview')">
                                        <img id="og_image_preview" 
                                             src="{{ isset($industry) && $industry->og_image ? Storage::url('industries/'.$industry->og_image) : '' }}" 
                                             class="img-thumbnail mt-2 {{ isset($industry) && $industry->og_image ? '' : 'd-none' }}" 
                                             style="max-height: 120px;">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-3">
                                <label for="meta_description">Meta Description</label>
                                <textarea name="meta_description" id="meta_description" class="form-control" rows="3" 
                                          placeholder="Enter short description for search engine snippet">{{ old('meta_description', $industry->meta_description ?? '') }}</textarea>
                            </div>

                            <div class="form-group mt-3">
                                <label for="schema_json">Schema JSON-LD Markup</label>
                                <textarea name="schema_json" id="schema_json" class="form-control @error('schema_json') is-invalid @enderror" rows="5" 
                                          placeholder="Enter structured JSON-LD data. E.g. {&#64;context: https://schema.org, &#64;type: Service}">{{ old('schema_json', isset($industry) && $industry->schema_json ? json_encode($industry->schema_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
                                @error('schema_json')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- TAB 4: PAGE SECTIONS (JSON) -->
                        <div class="tab-pane fade" id="tab-sections" role="tabpanel" aria-labelledby="sections-tab">
                            <div class="alert alert-info">
                                <h5><i class="icon fas fa-info-circle"></i> Page Content Editor</h5>
                                Manage the rich layout sections of the industry detail page. Changes here are automatically formatted as JSON payloads for database storage.
                            </div>

                            <!-- Hidden Textareas to hold serialized JSON values -->
                            <textarea name="challenges" id="challenges-serialized" class="d-none"></textarea>
                            <textarea name="insights_banner" id="insights-banner-serialized" class="d-none"></textarea>
                            <textarea name="solutions" id="solutions-serialized" class="d-none"></textarea>
                            <textarea name="leadership_message" id="leadership-message-serialized" class="d-none"></textarea>

                            <!-- SECTION 1: CHALLENGES BUILDER -->
                            <div class="card card-secondary card-outline mb-4">
                                <div class="card-header d-flex align-items-center justify-content-between">
                                    <h3 class="card-title m-0"><i class="fas fa-exclamation-triangle mr-1"></i> Key Challenges</h3>
                                    <button type="button" class="btn btn-sm btn-primary ml-auto" id="btn-add-challenge">
                                        <i class="fas fa-plus mr-1"></i> Add Challenge
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div id="challenges-builder-container">
                                        <!-- Dynamic challenges elements will be injected here -->
                                    </div>
                                    <div id="challenges-empty-state" class="text-center py-4 text-muted d-none">
                                        <i class="fas fa-list-ol fa-2x mb-2"></i>
                                        <p class="mb-0">No challenges added yet. Click "Add Challenge" to define one.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 2: INSIGHTS BANNER BUILDER -->
                            <div class="card card-secondary card-outline mb-4">
                                <div class="card-header">
                                    <h3 class="card-title m-0"><i class="fas fa-image mr-1"></i> Insights Banner</h3>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="banner-category">Category Badge</label>
                                                <input type="text" id="banner-category" class="form-control" placeholder="e.g. 2026 Client Trends">
                                            </div>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <label for="banner-title">Banner Title</label>
                                                <input type="text" id="banner-title" class="form-control" placeholder="Enter banner headline">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="banner-description">Description Text</label>
                                                <textarea id="banner-description" class="form-control" rows="3" placeholder="Enter short paragraph description"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="insights_banner_image">Featured Image Upload</label>
                                                <input type="file" name="insights_banner_image" id="insights_banner_image" class="form-control-file" onchange="previewFile(this, 'banner_image_preview')">
                                                <img id="banner_image_preview" 
                                                     src="{{ (isset($industry) && isset($industry->insights_banner['featured_image']) && $industry->insights_banner['featured_image']) ? (filter_var($industry->insights_banner['featured_image'], FILTER_VALIDATE_URL) || str_starts_with($industry->insights_banner['featured_image'], '/') ? $industry->insights_banner['featured_image'] : Storage::url('industries/'.$industry->insights_banner['featured_image'])) : '' }}" 
                                                     class="img-thumbnail mt-2 {{ (isset($industry) && isset($industry->insights_banner['featured_image']) && $industry->insights_banner['featured_image']) ? '' : 'd-none' }}" 
                                                     style="max-height: 120px;">
                                                <input type="hidden" id="banner-featured-image" value="">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <h5 class="m-0"><i class="fas fa-chart-bar mr-1"></i> Banner Highlights (Statistics)</h5>
                                        <button type="button" class="btn btn-sm btn-secondary" id="btn-add-stat">
                                            <i class="fas fa-plus mr-1"></i> Add Statistic
                                        </button>
                                    </div>
                                    <div id="stats-builder-container">
                                        <!-- Dynamic stats elements will be injected here -->
                                    </div>
                                    <div id="stats-empty-state" class="text-center py-3 text-muted d-none">
                                        <p class="mb-0">No statistics added yet. Click "Add Statistic" to define highlight metrics.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 3: SOLUTIONS BUILDER -->
                            <div class="card card-secondary card-outline mb-4">
                                <div class="card-header d-flex align-items-center justify-content-between">
                                    <h3 class="card-title m-0"><i class="fas fa-lightbulb mr-1"></i> Solutions & Capabilities</h3>
                                    <button type="button" class="btn btn-sm btn-primary ml-auto" id="btn-add-solution-tab">
                                        <i class="fas fa-plus mr-1"></i> Add Solution Tab
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="solutions-title">Section Title</label>
                                                <input type="text" id="solutions-title" class="form-control" placeholder="e.g. How Adox Can Help?">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="solutions-subtitle">Section Subtitle</label>
                                                <input type="text" id="solutions-subtitle" class="form-control" placeholder="e.g. End-to-end risk and insurance solutions...">
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <h5>Solution Detail Tabs</h5>
                                    <div id="solutions-tabs-builder-container">
                                        <!-- Dynamic solution tabs will be injected here -->
                                    </div>
                                    <div id="solutions-tabs-empty-state" class="text-center py-4 text-muted d-none">
                                        <i class="fas fa-folder-open fa-2x mb-2"></i>
                                        <p class="mb-0">No solution tabs added yet. Click "Add Solution Tab" to create tab details.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 4: LEADERSHIP MESSAGE BUILDER -->
                            <div class="card card-secondary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title m-0"><i class="fas fa-quote-left mr-1"></i> Leadership Message</h3>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="leadership-quote">Executive Quote</label>
                                        <textarea id="leadership-quote" class="form-control" rows="3" placeholder="Enter quote message..."></textarea>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="leadership-author-name">Author Name</label>
                                                <input type="text" id="leadership-author-name" class="form-control" placeholder="Author Full Name">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="leadership-author-designation">Author Designation / Title</label>
                                                <input type="text" id="leadership-author-designation" class="form-control" placeholder="e.g. Managing Director">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="leadership_message_image">Background Image Upload</label>
                                                <input type="file" name="leadership_message_image" id="leadership_message_image" class="form-control-file" onchange="previewFile(this, 'leadership_image_preview')">
                                                <img id="leadership_image_preview" 
                                                     src="{{ (isset($industry) && isset($industry->leadership_message['background_image']) && $industry->leadership_message['background_image']) ? (filter_var($industry->leadership_message['background_image'], FILTER_VALIDATE_URL) || str_starts_with($industry->leadership_message['background_image'], '/') ? $industry->leadership_message['background_image'] : Storage::url('industries/'.$industry->leadership_message['background_image'])) : '' }}" 
                                                     class="img-thumbnail mt-2 {{ (isset($industry) && isset($industry->leadership_message['background_image']) && $industry->leadership_message['background_image']) ? '' : 'd-none' }}" 
                                                     style="max-height: 120px;">
                                                <input type="hidden" id="leadership-background-image" value="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('admin.insights.industries.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> {{ isset($industry) ? 'Update Industry' : 'Save Industry' }}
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
        if (input.files && input.files[0]) {
            let reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Escape HTML to prevent injection issues in dynamically created DOM
    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Dynamic builders empty states
    function updateChallengesEmptyState() {
        if ($('.challenge-item').length === 0) {
            $('#challenges-empty-state').removeClass('d-none');
        } else {
            $('#challenges-empty-state').addClass('d-none');
        }
    }

    function updateStatsEmptyState() {
        if ($('.stat-item').length === 0) {
            $('#stats-empty-state').removeClass('d-none');
        } else {
            $('#stats-empty-state').addClass('d-none');
        }
    }

    function updateSolutionsTabsEmptyState() {
        if ($('.solution-tab-item').length === 0) {
            $('#solutions-tabs-empty-state').removeClass('d-none');
        } else {
            $('#solutions-tabs-empty-state').addClass('d-none');
        }
    }

    // Builder Renderers
    function addChallengeItem(number = '', title = '', description = '', impact = '') {
        const container = $('#challenges-builder-container');
        const html = `
            <div class="challenge-item card p-3 mb-3 bg-light position-relative border shadow-sm">
                <button type="button" class="btn btn-sm btn-danger remove-challenge-btn position-absolute" style="right: 10px; top: 10px; z-index: 10;" title="Remove Challenge">
                    <i class="fas fa-times"></i>
                </button>
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>No.</label>
                            <input type="text" class="form-control challenge-number" value="${escapeHtml(number)}" placeholder="01">
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>Challenge Title</label>
                            <input type="text" class="form-control challenge-title" value="${escapeHtml(title)}" placeholder="Enter title">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label>Description</label>
                            <textarea class="form-control challenge-description" rows="2" placeholder="Description of the challenge...">${escapeHtml(description)}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label>Impact</label>
                            <textarea class="form-control challenge-impact" rows="2" placeholder="Business or operational impact...">${escapeHtml(impact)}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.append(html);
        updateChallengesEmptyState();
    }

    function addStatItem(value = '', label = '') {
        const container = $('#stats-builder-container');
        const html = `
            <div class="stat-item row mb-2 align-items-center">
                <div class="col-md-3">
                    <input type="text" class="form-control stat-value" value="${escapeHtml(value)}" placeholder="Value (e.g. 43% or 01)">
                </div>
                <div class="col-md-8">
                    <input type="text" class="form-control stat-label" value="${escapeHtml(label)}" placeholder="Label (e.g. Growth or Policies)">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger remove-stat-btn w-100" title="Remove Stat">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.append(html);
        updateStatsEmptyState();
    }

    function addSolutionTabItem(title = '', heading = '', description_left = '', description_right = '') {
        const container = $('#solutions-tabs-builder-container');
        const html = `
            <div class="solution-tab-item card p-3 mb-3 bg-light position-relative border shadow-sm">
                <button type="button" class="btn btn-sm btn-danger remove-solution-tab-btn position-absolute" style="right: 10px; top: 10px; z-index: 10;" title="Remove Tab">
                    <i class="fas fa-times"></i>
                </button>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Tab Title</label>
                            <input type="text" class="form-control solution-tab-title" value="${escapeHtml(title)}" placeholder="e.g. Risk Analytics">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Heading</label>
                            <input type="text" class="form-control solution-tab-heading" value="${escapeHtml(heading)}" placeholder="e.g. Onsite Risk Engineering">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label>Left Column Description</label>
                            <textarea class="form-control solution-tab-desc-left" rows="3" placeholder="Left column text...">${escapeHtml(description_left)}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label>Right Column Description</label>
                            <textarea class="form-control solution-tab-desc-right" rows="3" placeholder="Right column text...">${escapeHtml(description_right)}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.append(html);
        updateSolutionsTabsEmptyState();
    }

    $(document).ready(function() {
        // Auto-generate slug from name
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

        // Initialize Dynamic Forms with PHP data
        const initialChallenges = @json(isset($industry) ? $industry->challenges : []);
        const initialInsightsBanner = @json(isset($industry) ? $industry->insights_banner : null);
        const initialSolutions = @json(isset($industry) ? $industry->solutions : null);
        const initialLeadershipMessage = @json(isset($industry) ? $industry->leadership_message : null);

        // Populate Challenges
        if (Array.isArray(initialChallenges) && initialChallenges.length > 0) {
            initialChallenges.forEach(item => {
                addChallengeItem(item.number, item.title, item.description, item.impact);
            });
        } else {
            updateChallengesEmptyState();
        }

        // Populate Insights Banner
        if (initialInsightsBanner) {
            $('#banner-category').val(initialInsightsBanner.category || '');
            $('#banner-title').val(initialInsightsBanner.title || '');
            $('#banner-description').val(initialInsightsBanner.description || '');
            $('#banner-featured-image').val(initialInsightsBanner.featured_image || '');
            
            if (Array.isArray(initialInsightsBanner.stats) && initialInsightsBanner.stats.length > 0) {
                initialInsightsBanner.stats.forEach(stat => {
                    addStatItem(stat.value, stat.label);
                });
            }
        }
        updateStatsEmptyState();

        // Populate Solutions
        if (initialSolutions) {
            $('#solutions-title').val(initialSolutions.title || '');
            $('#solutions-subtitle').val(initialSolutions.subtitle || '');
            
            if (Array.isArray(initialSolutions.tabs) && initialSolutions.tabs.length > 0) {
                initialSolutions.tabs.forEach(tab => {
                    addSolutionTabItem(tab.title, tab.heading, tab.description_left, tab.description_right);
                });
            }
        }
        updateSolutionsTabsEmptyState();

        // Populate Leadership Message
        if (initialLeadershipMessage) {
            $('#leadership-quote').val(initialLeadershipMessage.quote || '');
            $('#leadership-author-name').val(initialLeadershipMessage.author_name || '');
            $('#leadership-author-designation').val(initialLeadershipMessage.author_designation || '');
            $('#leadership-background-image').val(initialLeadershipMessage.background_image || '');
        }

        // Add Button Handlers
        $('#btn-add-challenge').on('click', function() {
            addChallengeItem();
        });

        $('#btn-add-stat').on('click', function() {
            addStatItem();
        });

        $('#btn-add-solution-tab').on('click', function() {
            addSolutionTabItem();
        });

        // Remove Button Handlers (delegated)
        $(document).on('click', '.remove-challenge-btn', function() {
            $(this).closest('.challenge-item').remove();
            updateChallengesEmptyState();
        });

        $(document).on('click', '.remove-stat-btn', function() {
            $(this).closest('.stat-item').remove();
            updateStatsEmptyState();
        });

        $(document).on('click', '.remove-solution-tab-btn', function() {
            $(this).closest('.solution-tab-item').remove();
            updateSolutionsTabsEmptyState();
        });

        // Form Submit handler to compile builder inputs into hidden serialized JSON fields
        $('form').on('submit', function() {
            // 1. Serialize Challenges
            const challenges = [];
            $('.challenge-item').each(function() {
                const number = $(this).find('.challenge-number').val().trim();
                const title = $(this).find('.challenge-title').val().trim();
                const description = $(this).find('.challenge-description').val().trim();
                const impact = $(this).find('.challenge-impact').val().trim();
                
                if (number || title || description || impact) {
                    challenges.push({ number, title, description, impact });
                }
            });
            $('#challenges-serialized').val(challenges.length > 0 ? JSON.stringify(challenges) : '');

            // 2. Serialize Insights Banner
            const bannerCategory = $('#banner-category').val().trim();
            const bannerTitle = $('#banner-title').val().trim();
            const bannerDesc = $('#banner-description').val().trim();
            const bannerImg = $('#banner-featured-image').val().trim();
            
            const bannerStats = [];
            $('.stat-item').each(function() {
                const value = $(this).find('.stat-value').val().trim();
                const label = $(this).find('.stat-label').val().trim();
                if (value || label) {
                    bannerStats.push({ value, label });
                }
            });

            if (bannerCategory || bannerTitle || bannerDesc || bannerImg || bannerStats.length > 0) {
                const insightsBanner = {
                    category: bannerCategory,
                    title: bannerTitle,
                    description: bannerDesc,
                    featured_image: bannerImg,
                    stats: bannerStats
                };
                $('#insights-banner-serialized').val(JSON.stringify(insightsBanner));
            } else {
                $('#insights-banner-serialized').val('');
            }

            // 3. Serialize Solutions
            const solutionsTitle = $('#solutions-title').val().trim();
            const solutionsSubtitle = $('#solutions-subtitle').val().trim();
            
            const solutionTabs = [];
            $('.solution-tab-item').each(function() {
                const title = $(this).find('.solution-tab-title').val().trim();
                const heading = $(this).find('.solution-tab-heading').val().trim();
                const description_left = $(this).find('.solution-tab-desc-left').val().trim();
                const description_right = $(this).find('.solution-tab-desc-right').val().trim();
                
                if (title || heading || description_left || description_right) {
                    solutionTabs.push({ title, heading, description_left, description_right });
                }
            });

            if (solutionsTitle || solutionsSubtitle || solutionTabs.length > 0) {
                const solutions = {
                    title: solutionsTitle,
                    subtitle: solutionsSubtitle,
                    tabs: solutionTabs
                };
                $('#solutions-serialized').val(JSON.stringify(solutions));
            } else {
                $('#solutions-serialized').val('');
            }

            // 4. Serialize Leadership Message
            const quote = $('#leadership-quote').val().trim();
            const author_name = $('#leadership-author-name').val().trim();
            const author_designation = $('#leadership-author-designation').val().trim();
            const background_image = $('#leadership-background-image').val().trim();

            if (quote || author_name || author_designation || background_image) {
                const leadershipMessage = {
                    quote,
                    author_name,
                    author_designation,
                    background_image
                };
                $('#leadership-message-serialized').val(JSON.stringify(leadershipMessage));
            } else {
                $('#leadership-message-serialized').val('');
            }
            
            return true;
        });
    });
</script>
@endsection
