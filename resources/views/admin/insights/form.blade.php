@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">{{ isset($insight) ? 'Edit Insight' : 'Add New Insight' }}</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.insights.articles.index') }}">Insights</a></li>
            <li class="breadcrumb-item active">{{ isset($insight) ? 'Edit' : 'Create' }}</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <form action="{{ isset($insight) ? route('admin.insights.articles.update', $insight->id) : route('admin.insights.articles.store') }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf
            @if(isset($insight))
                @method('PUT')
            @endif

            <div class="card card-outline card-primary card-tabs">
                <div class="card-header p-0 pt-1 border-bottom-0">
                    <ul class="nav nav-tabs" id="insightFormTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="content-tab" data-toggle="pill" href="#tab-content" role="tab" aria-controls="tab-content" aria-selected="true">
                                <i class="fas fa-file-alt mr-1"></i> Content & General
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="relations-tab" data-toggle="pill" href="#tab-relations" role="tab" aria-controls="tab-relations" aria-selected="false">
                                <i class="fas fa-tags mr-1"></i> Categorization & Filters
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="seo-tab" data-toggle="pill" href="#tab-seo" role="tab" aria-controls="tab-seo" aria-selected="false">
                                <i class="fas fa-search mr-1"></i> SEO & Meta Data
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="insightFormTabsContent">
                        
                        <!-- TAB 1: CONTENT -->
                        <div class="tab-pane fade show active" id="tab-content" role="tabpanel" aria-labelledby="content-tab">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="title">Title <span class="text-danger">*</span></label>
                                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                               value="{{ old('title', $insight->title ?? '') }}" required placeholder="Enter article title">
                                        @error('title')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="slug">Slug (URL)</label>
                                        <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" 
                                               value="{{ old('slug', $insight->slug ?? '') }}" placeholder="auto-generated-if-blank">
                                        @error('slug')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="content_type">Content Type <span class="text-danger">*</span></label>
                                        <select name="content_type" id="content_type" class="form-control @error('content_type') is-invalid @enderror" required>
                                            <option value="">-- Select Type --</option>
                                            @foreach(['Article', 'Podcast', 'Video', 'News', 'Whitepaper', 'Case Study', 'Report'] as $type)
                                                <option value="{{ $type }}" {{ old('content_type', $insight->content_type ?? '') == $type ? 'selected' : '' }}>
                                                    {{ $type }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('content_type')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reading_time">Reading / Play Time</label>
                                        <input type="text" name="reading_time" id="reading_time" class="form-control @error('reading_time') is-invalid @enderror" 
                                               value="{{ old('reading_time', $insight->reading_time ?? '') }}" placeholder="e.g. 5 min read, 12 min watch (auto-computed if blank)">
                                        @error('reading_time')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="published_at">Publish Date & Time</label>
                                        <input type="datetime-local" name="published_at" id="published_at" class="form-control @error('published_at') is-invalid @enderror" 
                                               value="{{ old('published_at', isset($insight) && $insight->published_at ? $insight->published_at->format('Y-m-d\TH:i') : '') }}">
                                        @error('published_at')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="featured_image">Featured Image</label>
                                    <input type="file" name="featured_image" id="featured_image" class="form-control-file" onchange="previewFile(this, 'featured_image_preview')">
                                    <img id="featured_image_preview" 
                                         src="{{ isset($insight) && $insight->featured_image ? Storage::url('/insights/'.$insight->featured_image) : '' }}" 
                                         class="img-thumbnail mt-2 {{ isset($insight) && $insight->featured_image ? '' : 'd-none' }}" 
                                         style="max-height: 150px;">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Featured Article?</label>
                                    <div class="custom-control custom-switch mt-2">
                                        <input type="checkbox" name="is_featured" value="1" class="custom-control-input" id="is_featured" 
                                               {{ old('is_featured', $insight->is_featured ?? false) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_featured">Featured Insight</label>
                                    </div>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control" required>
                                        <option value="draft" {{ old('status', $insight->status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="published" {{ old('status', $insight->status ?? '') == 'published' ? 'selected' : '' }}>Published</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="excerpt">Excerpt / Brief Summary</label>
                                <textarea name="excerpt" id="excerpt" class="form-control @error('excerpt') is-invalid @enderror" rows="3" 
                                          placeholder="Enter short summary for search listing">{{ old('excerpt', $insight->excerpt ?? '') }}</textarea>
                                @error('excerpt')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="content">Article Content <span class="text-danger">*</span></label>
                                <textarea name="content" id="content" class="form-control summernote @error('content') is-invalid @enderror" rows="10">{{ old('content', $insight->content ?? '') }}</textarea>
                                @error('content')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- TAB 2: RELATIONS -->
                        <div class="tab-pane fade" id="tab-relations" role="tabpanel" aria-labelledby="relations-tab">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="categories">Categories (Multiple)</label>
                                        <select name="categories[]" id="categories" class="form-control select2 w-100" multiple data-placeholder="Select categories">
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" 
                                                    {{ (is_array(old('categories')) && in_array($category->id, old('categories'))) || (isset($insight) && $insight->categories->contains($category->id)) ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="industries">Target Industries (Multiple)</label>
                                        <select name="industries[]" id="industries" class="form-control select2 w-100" multiple data-placeholder="Select industries">
                                            @foreach($industries as $industry)
                                                <option value="{{ $industry->id }}" 
                                                    {{ (is_array(old('industries')) && in_array($industry->id, old('industries'))) || (isset($insight) && $insight->industries->contains($industry->id)) ? 'selected' : '' }}>
                                                    {{ $industry->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="roles">Target Roles (Multiple)</label>
                                        <select name="roles[]" id="roles" class="form-control select2 w-100" multiple data-placeholder="Select target roles">
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}" 
                                                    {{ (is_array(old('roles')) && in_array($role->id, old('roles'))) || (isset($insight) && $insight->roles->contains($role->id)) ? 'selected' : '' }}>
                                                    {{ $role->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tags">Tags (Multiple)</label>
                                        <select name="tags[]" id="tags" class="form-control select2 w-100" multiple data-placeholder="Select tags">
                                            @foreach($tags as $tag)
                                                <option value="{{ $tag->id }}" 
                                                    {{ (is_array(old('tags')) && in_array($tag->id, old('tags'))) || (isset($insight) && $insight->tags->contains($tag->id)) ? 'selected' : '' }}>
                                                    {{ $tag->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 3: SEO -->
                        <div class="tab-pane fade" id="tab-seo" role="tabpanel" aria-labelledby="seo-tab">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="meta_title">Meta Title</label>
                                        <input type="text" name="meta_title" id="meta_title" class="form-control" 
                                               value="{{ old('meta_title', $insight->meta_title ?? '') }}" placeholder="Enter custom SEO title">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="canonical_url">Canonical URL</label>
                                        <input type="url" name="canonical_url" id="canonical_url" class="form-control" 
                                               value="{{ old('canonical_url', $insight->canonical_url ?? '') }}" placeholder="https://example.com/canonical-url">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="meta_keywords">Meta Keywords</label>
                                        <input type="text" name="meta_keywords" id="meta_keywords" class="form-control" 
                                               value="{{ old('meta_keywords', $insight->meta_keywords ?? '') }}" placeholder="e.g. key1, key2, key3">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="og_image">Open Graph Image (OG Image)</label>
                                        <input type="file" name="og_image" id="og_image" class="form-control-file" onchange="previewFile(this, 'og_image_preview')">
                                        <img id="og_image_preview" 
                                             src="{{ isset($insight) && $insight->og_image ? Storage::url($insight->og_image) : '' }}" 
                                             class="img-thumbnail mt-2 {{ isset($insight) && $insight->og_image ? '' : 'd-none' }}" 
                                             style="max-height: 120px;">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="meta_description">Meta Description</label>
                                <textarea name="meta_description" id="meta_description" class="form-control" rows="3" 
                                          placeholder="Enter short description for search engine snippet">{{ old('meta_description', $insight->meta_description ?? '') }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="schema_json">Schema JSON-LD Markup</label>
                                <textarea name="schema_json" id="schema_json" class="form-control" rows="5" 
                                          placeholder="Enter structured JSON-LD data. E.g. {&#64;context: https://schema.org, &#64;type: NewsArticle}">{{ old('schema_json', isset($insight) && $insight->schema_json ? json_encode($insight->schema_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('admin.insights.articles.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> {{ isset($insight) ? 'Update Insight' : 'Save Insight' }}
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

    // Auto-generate slug from title
    $(document).ready(function() {
        $('#title').on('keyup', function() {
            let title = $(this).val();
            // Only update if the slug field was not modified manually or is empty
            if ($('#slug').val() === '' || $('#slug').attr('data-autogenerate') !== 'false') {
                let slug = title.toLowerCase()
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
    });
</script>
@endsection
