@php
    // Helper to find section by key
    $findSection = function($key) use ($page) {
        return $page->sections->where('section_key', $key)->first();
    };

    $heroSec = $findSection('hero');
    $ctaSec = $findSection('cta');
    $moreCriSec = $findSection('more_about_cri');
@endphp

<div class="card card-primary card-outline card-outline-tabs">
    <div class="card-header p-0 border-bottom-0">
        <ul class="nav nav-tabs" id="cmsTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="tab-hero" data-toggle="tab" href="#panel-hero" role="tab">Hero Banner</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-cta" data-toggle="tab" href="#panel-cta" role="tab">Contact CTA</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-more-cri" data-toggle="tab" href="#panel-more-cri" role="tab">More About Adox</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-faqs" data-toggle="tab" href="#panel-faqs" role="tab">FAQs</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-seo" data-toggle="tab" href="#panel-seo" role="tab">SEO Settings</a>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="cmsTabsContent">
            
            <!-- 1. Hero Banner Tab -->
            <div class="tab-pane fade show active" id="panel-hero" role="tabpanel">
                @if($heroSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $heroSec->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Hero Title</label>
                            <input type="text" name="hero_title" class="form-control" value="{{ $heroSec->contents_map['hero_title'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Hero Background Image</label>
                            <input type="file" name="hero_background_image" class="form-control-file" onchange="previewFile(this, 'hero_bg_preview')">
                            @php
                                $heroBg = $heroSec->contents_map['hero_background_image'] ?? '';
                                $heroBgUrl = $heroBg ? (Str::contains($heroBg, '/') ? Storage::url($heroBg) : Storage::url('pages/' . $heroBg)) : '';
                            @endphp
                            <img id="hero_bg_preview" src="{{ $heroBgUrl }}" class="img-thumbnail mt-2 d-block {{ $heroBgUrl ? '' : 'd-none' }}" style="max-height: 150px;">
                        </div>
                        <div class="col-12 form-group">
                            <label>Hero Subtitle (Breadcrumb Label)</label>
                            <input type="text" name="hero_subtitle" class="form-control" value="{{ $heroSec->contents_map['hero_subtitle'] ?? '' }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Hero Banner</button>
                </form>
                @endif
            </div>

            <!-- 2. Contact CTA Tab -->
            <div class="tab-pane fade" id="panel-cta" role="tabpanel">
                @if($ctaSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $ctaSec->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Section Label</label>
                            <input type="text" name="section_label" class="form-control" value="{{ $ctaSec->contents_map['section_label'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Heading</label>
                            <input type="text" name="title" class="form-control" value="{{ $ctaSec->contents_map['title'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button Text</label>
                            <input type="text" name="button_text" class="form-control" value="{{ $ctaSec->contents_map['button_text'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button URL</label>
                            <input type="text" name="button_url" class="form-control" value="{{ $ctaSec->contents_map['button_url'] ?? '' }}">
                        </div>
                        <div class="col-12 form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control summernote" rows="3">{{ $ctaSec->contents_map['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Contact CTA</button>
                </form>
                @endif
            </div>

            <!-- 3. More About Adox Tab -->
            <div class="tab-pane fade" id="panel-more-cri" role="tabpanel">
                @if($moreCriSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $moreCriSec->id]) }}" method="POST" class="mb-5 border-bottom pb-4">
                    @csrf
                    @method('PUT')
                    <h5 class="mb-3 font-weight-bold">Section Link Fields</h5>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Header Link Text</label>
                            <input type="text" name="section_button_text" class="form-control" value="{{ $moreCriSec->contents_map['section_button_text'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Header Link URL</label>
                            <input type="text" name="section_button_url" class="form-control" value="{{ $moreCriSec->contents_map['section_button_url'] ?? '' }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Link Fields</button>
                </form>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0 font-weight-bold">Manage Cards</h5>
                    <button type="button" class="btn btn-sm btn-success" onclick="openMoreAboutCriModal()"><i class="fas fa-plus mr-1"></i> Add Card</button>
                </div>
                <div class="alert alert-info py-2"><i class="fas fa-info-circle mr-1"></i> Drag and drop cards to reorder.</div>
                <div class="row sortable-list" id="moreCriList" data-reorder-url="{{ route('admin.items.reorder') }}">
                    @forelse($moreCriSec->items as $item)
                        <div class="col-md-4 sortable-item" data-id="{{ $item->id }}">
                            <div class="card card-outline card-secondary h-100">
                                <div class="card-header py-2">
                                    <h3 class="card-title font-weight-bold text-sm">{{ $item->title }}</h3>
                                    <div class="card-tools">
                                        <span class="handle btn btn-xs btn-link text-muted"><i class="fas fa-arrows-alt"></i></span>
                                    </div>
                                </div>
                                <div class="card-body py-2">
                                    @if($item->image)
                                        @php
                                            $itemImgUrl = Str::contains($item->image, '/') ? Storage::url($item->image) : Storage::url('pages/' . $item->image);
                                        @endphp
                                        <div class="mb-2 text-center">
                                            <img src="{{ $itemImgUrl }}" class="img-thumbnail" style="max-height: 80px; object-fit: cover;">
                                        </div>
                                    @endif
                                    @if($item->subtitle)
                                        <span class="badge badge-secondary mb-1">Tag: {{ $item->subtitle }}</span>
                                    @endif
                                    <p class="text-muted small mb-0">{{ Str::limit($item->description, 100) }}</p>
                                    @if($item->button_text)
                                        <div class="mt-2 small text-muted"><strong>Btn:</strong> {{ $item->button_text }} ({{ $item->button_url }})</div>
                                    @endif
                                </div>
                                <div class="card-footer py-2 text-right">
                                    <button type="button" class="btn btn-xs btn-info" onclick="openMoreAboutCriModal({{ $item }})"><i class="fas fa-edit"></i> Edit</button>
                                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteItem({{ $item->id }}, this)"><i class="fas fa-trash"></i> Delete</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted no-items-msg">No cards created yet.</div>
                    @endforelse
                </div>
                @endif
            </div>

            <!-- 4. FAQs Tab -->
            <div class="tab-pane fade" id="panel-faqs" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0 font-weight-bold">Manage FAQs</h5>
                    <button type="button" class="btn btn-sm btn-success" onclick="openFaqModal()"><i class="fas fa-plus mr-1"></i> Add FAQ</button>
                </div>
                <div class="alert alert-info py-2"><i class="fas fa-info-circle mr-1"></i> Drag and drop cards to reorder FAQs.</div>
                <div class="sortable-list" id="faqsList" data-reorder-url="{{ route('admin.faqs.reorder') }}">
                    @forelse($page->faqs as $faq)
                        <div class="card card-outline card-secondary mb-2 sortable-item" data-id="{{ $faq->id }}">
                            <div class="card-header py-2 d-flex justify-content-between align-items-center">
                                <h3 class="card-title font-weight-bold text-sm">
                                    <span class="handle text-muted mr-2"><i class="fas fa-arrows-alt"></i></span>
                                    {{ $faq->question }}
                                </h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-xs btn-info" onclick="openFaqModal({{ $faq }})"><i class="fas fa-edit mr-1"></i> Edit</button>
                                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteFaq({{ $faq->id }}, this)"><i class="fas fa-trash mr-1"></i> Delete</button>
                                </div>
                            </div>
                            <div class="card-body py-2 text-muted text-xs">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted no-items-msg">No FAQs created yet.</div>
                    @endforelse
                </div>
            </div>

            <!-- 5. SEO Settings Tab -->
            <div class="tab-pane fade" id="panel-seo" role="tabpanel">
                <form action="{{ route('admin.pages.seo.update', $page->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" value="{{ $page->meta_title }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Canonical URL</label>
                            <input type="text" name="canonical_url" class="form-control" value="{{ $page->canonical_url }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control" value="{{ $page->meta_keywords }}" placeholder="keyword1, keyword2, keyword3">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Open Graph Image</label>
                            <input type="file" name="og_image" class="form-control-file" onchange="previewFile(this, 'og_preview')">
                            <img id="og_preview" src="{{ $page->og_image ? Storage::url($page->og_image) : '' }}" class="img-thumbnail mt-2 d-block {{ $page->og_image ? '' : 'd-none' }}" style="max-height: 120px;">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="4">{{ $page->meta_description }}</textarea>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Schema JSON</label>
                            <textarea name="schema_json" class="form-control text-monospace" rows="4" placeholder='{"&#64;context": "https://schema.org", "&#64;type": "WebPage"}'>{{ is_array($page->schema_json) ? json_encode($page->schema_json, JSON_PRETTY_PRINT) : $page->schema_json }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save SEO Settings</button>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- ==============================================
     MODALS FOR AJAX CRUD OPERATIONS
     ============================================== -->

<!-- More About Adox Modal -->
<div class="modal fade" id="moreAboutCriModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="moreAboutCriForm" onsubmit="submitSectionItem(event, {{ $moreCriSec->id ?? 0 }}, 'moreCriList', 'moreAboutCriModal', 'moreAboutCriForm', true)">
            @csrf
            <input type="hidden" name="_method" value="POST" id="moreAboutCriMethod">
            <input type="hidden" name="id" id="moreAboutCriId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="moreAboutCriModalTitle">Add Card</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required id="moreAboutCriTitle">
                    </div>
                    <div class="form-group">
                        <label>Tag Label (e.g. Explore)</label>
                        <input type="text" name="subtitle" class="form-control" required id="moreAboutCriSubtitle">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required id="moreAboutCriDescription"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Button Text</label>
                        <input type="text" name="button_text" class="form-control" required id="moreAboutCriButtonText">
                    </div>
                    <div class="form-group">
                        <label>Button URL</label>
                        <input type="text" name="button_url" class="form-control" required id="moreAboutCriButtonUrl">
                    </div>
                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control-file" onchange="previewFile(this, 'more_about_cri_preview')">
                        <img id="more_about_cri_preview" src="" class="img-thumbnail mt-2 d-none" style="max-height: 120px;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Card</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- FAQ Modal -->
<div class="modal fade" id="faqModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="faqForm" onsubmit="submitFaq(event)">
            @csrf
            <input type="hidden" name="_method" value="POST" id="faqMethod">
            <input type="hidden" name="id" id="faqId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="faqModalTitle">Add FAQ</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Question</label>
                        <input type="text" name="question" class="form-control" required id="faqQuestion">
                    </div>
                    <div class="form-group">
                        <label>Answer</label>
                        <textarea name="answer" class="form-control" rows="4" required id="faqAnswer"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save FAQ</button>
                </div>
            </div>
        </form>
    </div>
</div>
