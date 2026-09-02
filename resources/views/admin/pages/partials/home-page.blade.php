@php
    // Helper to find section by key
    $findSection = function($key) use ($page) {
        return $page->sections->where('section_key', $key)->first();
    };

    $expertiseSec = $findSection('expertise');
    $capabilitiesSec = $findSection('capabilities');
    $purposeSec = $findSection('purpose');
    $edgeSec = $findSection('edge');
    $industriesSec = $findSection('industries');
    $connectSec = $findSection('connect');
@endphp

<div class="card card-primary card-outline card-outline-tabs">
    <div class="card-header p-0 border-bottom-0">
        <ul class="nav nav-tabs" id="cmsTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="tab-expertise" data-toggle="tab" href="#panel-expertise" role="tab">Our Expertise</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-capabilities" data-toggle="tab" href="#panel-capabilities" role="tab">Our Capabilities</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-purpose" data-toggle="tab" href="#panel-purpose" role="tab">Our Purpose</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-edge" data-toggle="tab" href="#panel-edge" role="tab">Our Edge</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-industries" data-toggle="tab" href="#panel-industries" role="tab">Our Industries</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-connect" data-toggle="tab" href="#panel-connect" role="tab">Let's Connect</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-seo" data-toggle="tab" href="#panel-seo" role="tab">SEO Settings</a>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="cmsTabsContent">
            
            <!-- 1. Our Expertise Tab -->
            <div class="tab-pane fade show active" id="panel-expertise" role="tabpanel">
                @if($expertiseSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $expertiseSec->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Section Label</label>
                            <input type="text" name="section_label" class="form-control" value="{{ $expertiseSec->contents_map['section_label'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Heading</label>
                            <input type="text" name="heading" class="form-control" value="{{ $expertiseSec->contents_map['heading'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button Text</label>
                            <input type="text" name="button_text" class="form-control" value="{{ $expertiseSec->contents_map['button_text'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button URL</label>
                            <input type="text" name="button_url" class="form-control" value="{{ $expertiseSec->contents_map['button_url'] ?? '' }}">
                        </div>
                        <div class="col-12 form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control summernote" rows="4">{{ $expertiseSec->contents_map['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Our Expertise</button>
                </form>
                @endif
            </div>

            <!-- 2. Our Capabilities Tab -->
            <div class="tab-pane fade" id="panel-capabilities" role="tabpanel">
                @if($capabilitiesSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $capabilitiesSec->id]) }}" method="POST" class="mb-5 border-bottom pb-4">
                    @csrf
                    @method('PUT')
                    <h5 class="mb-3 font-weight-bold">Section Fields</h5>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Section Label</label>
                            <input type="text" name="section_label" class="form-control" value="{{ $capabilitiesSec->contents_map['section_label'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Heading</label>
                            <input type="text" name="heading" class="form-control" value="{{ $capabilitiesSec->contents_map['heading'] ?? '' }}">
                        </div>
                        <div class="col-12 form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control summernote" rows="3">{{ $capabilitiesSec->contents_map['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Section Fields</button>
                </form>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0 font-weight-bold">Manage Capabilities</h5>
                    <button type="button" class="btn btn-sm btn-success" onclick="openCapabilityModal()"><i class="fas fa-plus mr-1"></i> Add Capability Card</button>
                </div>
                <div class="alert alert-info py-2"><i class="fas fa-info-circle mr-1"></i> Drag and drop cards to reorder the capabilities.</div>
                <div class="row sortable-list" id="capabilitiesList" data-reorder-url="{{ route('admin.items.reorder') }}">
                    @forelse($capabilitiesSec->items as $item)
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
                                        <div class="mb-2 text-center">
                                            <img src="{{ Storage::url('pages/'.$item->image) }}" class="img-thumbnail" style="max-height: 80px; object-fit: cover;">
                                        </div>
                                    @endif
                                    @if($item->subtitle)
                                        <span class="badge badge-secondary mb-1">KPI: {{ $item->subtitle }}</span>
                                    @endif
                                    @if($item->icon)
                                        <span class="badge badge-info mb-1">Label: {{ $item->icon }}</span>
                                    @endif
                                    <p class="text-muted small mb-0">{{ Str::limit($item->description, 100) }}</p>
                                </div>
                                <div class="card-footer py-2 text-right">
                                    <button type="button" class="btn btn-xs btn-info" onclick="openCapabilityModal({{ $item }})"><i class="fas fa-edit"></i> Edit</button>
                                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteItem({{ $item->id }}, this)"><i class="fas fa-trash"></i> Delete</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted no-items-msg">No Capabilities created yet.</div>
                    @endforelse
                </div>
                @endif
            </div>

            <!-- 3. Our Purpose Tab -->
            <div class="tab-pane fade" id="panel-purpose" role="tabpanel">
                @if($purposeSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $purposeSec->id]) }}" method="POST" class="mb-5 border-bottom pb-4">
                    @csrf
                    @method('PUT')
                    <h5 class="mb-3 font-weight-bold">Section Fields</h5>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Section Label</label>
                            <input type="text" name="section_label" class="form-control" value="{{ $purposeSec->contents_map['section_label'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Heading</label>
                            <input type="text" name="heading" class="form-control" value="{{ $purposeSec->contents_map['heading'] ?? '' }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Section Fields</button>
                </form>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0 font-weight-bold">Manage Purpose Items</h5>
                    <button type="button" class="btn btn-sm btn-success" onclick="openPurposeItemModal()"><i class="fas fa-plus mr-1"></i> Add Purpose Item</button>
                </div>
                <div class="alert alert-info py-2"><i class="fas fa-info-circle mr-1"></i> Drag and drop cards to reorder.</div>
                <div class="row sortable-list" id="purposeList" data-reorder-url="{{ route('admin.items.reorder') }}">
                    @forelse($purposeSec->items as $item)
                        <div class="col-md-4 sortable-item" data-id="{{ $item->id }}">
                            <div class="card card-outline card-secondary h-100">
                                <div class="card-header py-2">
                                    <h3 class="card-title font-weight-bold text-sm">{{ $item->title }}</h3>
                                    <div class="card-tools">
                                        <span class="handle btn btn-xs btn-link text-muted"><i class="fas fa-arrows-alt"></i></span>
                                    </div>
                                </div>
                                <div class="card-body py-2">
                                    <p class="text-muted small mb-0">{{ Str::limit($item->description, 150) }}</p>
                                </div>
                                <div class="card-footer py-2 text-right">
                                    <button type="button" class="btn btn-xs btn-info" onclick="openPurposeItemModal({{ $item }})"><i class="fas fa-edit"></i> Edit</button>
                                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteItem({{ $item->id }}, this)"><i class="fas fa-trash"></i> Delete</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted no-items-msg">No Purpose Items created yet.</div>
                    @endforelse
                </div>
                @endif
            </div>

            <!-- 4. Our Edge Tab -->
            <div class="tab-pane fade" id="panel-edge" role="tabpanel">
                @if($edgeSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $edgeSec->id]) }}" method="POST" enctype="multipart/form-data" class="mb-5 border-bottom pb-4">
                    @csrf
                    @method('PUT')
                    <h5 class="mb-3 font-weight-bold">Section Fields</h5>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Section Label</label>
                            <input type="text" name="section_label" class="form-control" value="{{ $edgeSec->contents_map['section_label'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Heading</label>
                            <input type="text" name="heading" class="form-control" value="{{ $edgeSec->contents_map['heading'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button Text</label>
                            <input type="text" name="button_text" class="form-control" value="{{ $edgeSec->contents_map['button_text'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button URL</label>
                            <input type="text" name="button_url" class="form-control" value="{{ $edgeSec->contents_map['button_url'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Video URL (YouTube/Vimeo Embed)</label>
                            <input type="text" name="media_video_url" class="form-control" value="{{ $edgeSec->contents_map['media_video_url'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Video Thumbnail Image</label>
                            <input type="file" name="media_image" class="form-control-file" onchange="previewFile(this, 'edge_media_preview')">
                            <img id="edge_media_preview" src="{{ isset($edgeSec->contents_map['media_image']) && $edgeSec->contents_map['media_image'] ? Storage::url('pages/'.$edgeSec->contents_map['media_image']) : '' }}" class="img-thumbnail mt-2 d-block {{ isset($edgeSec->contents_map['media_image']) && $edgeSec->contents_map['media_image'] ? '' : 'd-none' }}" style="max-height: 150px;">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Section Fields</button>
                </form>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0 font-weight-bold">Manage Edge Items</h5>
                    <button type="button" class="btn btn-sm btn-success" onclick="openEdgeItemModal()"><i class="fas fa-plus mr-1"></i> Add Edge Item</button>
                </div>
                <div class="alert alert-info py-2"><i class="fas fa-info-circle mr-1"></i> Drag and drop cards to reorder.</div>
                <div class="row sortable-list" id="edgeList" data-reorder-url="{{ route('admin.items.reorder') }}">
                    @forelse($edgeSec->items as $item)
                        <div class="col-md-6 sortable-item" data-id="{{ $item->id }}">
                            <div class="card card-outline card-secondary h-100">
                                <div class="card-header py-2">
                                    <h3 class="card-title font-weight-bold text-sm">{{ $item->title }}</h3>
                                    <div class="card-tools">
                                        <span class="handle btn btn-xs btn-link text-muted"><i class="fas fa-arrows-alt"></i></span>
                                    </div>
                                </div>
                                <div class="card-body py-2">
                                    <p class="text-muted small mb-0">{{ Str::limit($item->description, 150) }}</p>
                                </div>
                                <div class="card-footer py-2 text-right">
                                    <button type="button" class="btn btn-xs btn-info" onclick="openEdgeItemModal({{ $item }})"><i class="fas fa-edit"></i> Edit</button>
                                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteItem({{ $item->id }}, this)"><i class="fas fa-trash"></i> Delete</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted no-items-msg">No Edge Items created yet.</div>
                    @endforelse
                </div>
                @endif
            </div>

            <!-- 5. Our Industries Tab -->
            <div class="tab-pane fade" id="panel-industries" role="tabpanel">
                @if($industriesSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $industriesSec->id]) }}" method="POST" class="mb-5 border-bottom pb-4">
                    @csrf
                    @method('PUT')
                    <h5 class="mb-3 font-weight-bold">Section Fields</h5>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Section Label</label>
                            <input type="text" name="section_label" class="form-control" value="{{ $industriesSec->contents_map['section_label'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Heading</label>
                            <input type="text" name="heading" class="form-control" value="{{ $industriesSec->contents_map['heading'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button Text</label>
                            <input type="text" name="button_text" class="form-control" value="{{ $industriesSec->contents_map['button_text'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button URL</label>
                            <input type="text" name="button_url" class="form-control" value="{{ $industriesSec->contents_map['button_url'] ?? '' }}">
                        </div>
                        <div class="col-12 form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control summernote" rows="3">{{ $industriesSec->contents_map['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Section Fields</button>
                </form>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0 font-weight-bold">Manage Industry Items</h5>
                    <button type="button" class="btn btn-sm btn-success" onclick="openIndustryItemModal()"><i class="fas fa-plus mr-1"></i> Add Industry Item</button>
                </div>
                <div class="alert alert-info py-2"><i class="fas fa-info-circle mr-1"></i> Drag and drop cards to reorder.</div>
                <div class="row sortable-list" id="industriesList" data-reorder-url="{{ route('admin.items.reorder') }}">
                    @forelse($industriesSec->items as $item)
                        <div class="col-md-3 sortable-item" data-id="{{ $item->id }}">
                            <div class="card card-outline card-secondary h-100">
                                <div class="card-header py-2">
                                    <h3 class="card-title font-weight-bold text-sm">{{ $item->title }}</h3>
                                    <div class="card-tools">
                                        <span class="handle btn btn-xs btn-link text-muted"><i class="fas fa-arrows-alt"></i></span>
                                    </div>
                                </div>
                                <div class="card-body py-2 text-center">
                                    @if($item->image)
                                        <img src="{{ Storage::url('pages/'.$item->image) }}" class="img-thumbnail" style="max-height: 80px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 80px; font-weight: bold; color: #ccc;">No Image</div>
                                    @endif
                                </div>
                                <div class="card-footer py-2 text-right">
                                    <button type="button" class="btn btn-xs btn-info" onclick="openIndustryItemModal({{ $item }})"><i class="fas fa-edit"></i> Edit</button>
                                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteItem({{ $item->id }}, this)"><i class="fas fa-trash"></i> Delete</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted no-items-msg">No Industry Items created yet.</div>
                    @endforelse
                </div>
                @endif
            </div>

            <!-- 6. Let's Connect Tab -->
            <div class="tab-pane fade" id="panel-connect" role="tabpanel">
                @if($connectSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $connectSec->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Section Label</label>
                            <input type="text" name="section_label" class="form-control" value="{{ $connectSec->contents_map['section_label'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Heading</label>
                            <input type="text" name="heading" class="form-control" value="{{ $connectSec->contents_map['heading'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button Text</label>
                            <input type="text" name="button_text" class="form-control" value="{{ $connectSec->contents_map['button_text'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button URL</label>
                            <input type="text" name="button_url" class="form-control" value="{{ $connectSec->contents_map['button_url'] ?? '' }}">
                        </div>
                        <div class="col-12 form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control summernote" rows="4">{{ $connectSec->contents_map['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Let's Connect</button>
                </form>
                @endif
            </div>

            <!-- 7. SEO Settings Tab -->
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
     MODALS FOR HOMEPAGE REPEATABLE ITEMS
     ============================================== -->

<!-- Capability Card Modal -->
<div class="modal fade" id="capabilityModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="capabilityForm" onsubmit="submitSectionItem(event, {{ $capabilitiesSec->id ?? 0 }}, 'capabilitiesList', 'capabilityModal', 'capabilityForm', true)">
            @csrf
            <input type="hidden" name="_method" value="POST" id="capabilityMethod">
            <input type="hidden" name="id" id="capabilityId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="capabilityModalTitle">Add Capability Card</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required id="capabilityTitle">
                    </div>
                    <div class="form-group">
                        <label>Subtitle (e.g. KPI Value like '15K')</label>
                        <input type="text" name="subtitle" class="form-control" id="capabilitySubtitle">
                    </div>
                    <div class="form-group">
                        <label>Icon Label/Text (e.g. 'Corporate Clients')</label>
                        <input type="text" name="icon" class="form-control" id="capabilityIcon">
                    </div>
                    <div class="form-group">
                        <label>Button Text (e.g. 'Learn More')</label>
                        <input type="text" name="button_text" class="form-control" id="capabilityButtonText">
                    </div>
                    <div class="form-group">
                        <label>Button URL</label>
                        <input type="text" name="button_url" class="form-control" id="capabilityButtonUrl">
                    </div>
                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control-file" onchange="previewFile(this, 'capability_preview')">
                        <img id="capability_preview" src="" class="img-thumbnail mt-2 d-none" style="max-height: 120px;">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required id="capabilityDescription"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Capability</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Purpose Item Modal -->
<div class="modal fade" id="purposeItemModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="purposeItemForm" onsubmit="submitSectionItem(event, {{ $purposeSec->id ?? 0 }}, 'purposeList', 'purposeItemModal', 'purposeItemForm')">
            @csrf
            <input type="hidden" name="_method" value="POST" id="purposeItemMethod">
            <input type="hidden" name="id" id="purposeItemId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="purposeItemModalTitle">Add Purpose Item</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required id="purposeItemTitle">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required id="purposeItemDescription"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Purpose Item</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edge Item Modal -->
<div class="modal fade" id="edgeItemModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="edgeItemForm" onsubmit="submitSectionItem(event, {{ $edgeSec->id ?? 0 }}, 'edgeList', 'edgeItemModal', 'edgeItemForm')">
            @csrf
            <input type="hidden" name="_method" value="POST" id="edgeItemMethod">
            <input type="hidden" name="id" id="edgeItemId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edgeItemModalTitle">Add Edge Item</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required id="edgeItemTitle">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required id="edgeItemDescription"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Edge Item</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Industry Item Modal -->
<div class="modal fade" id="industryItemModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="industryItemForm" onsubmit="submitSectionItem(event, {{ $industriesSec->id ?? 0 }}, 'industriesList', 'industryItemModal', 'industryItemForm', true)">
            @csrf
            <input type="hidden" name="_method" value="POST" id="industryItemMethod">
            <input type="hidden" name="id" id="industryItemId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="industryItemModalTitle">Add Industry Item</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required id="industryItemTitle">
                    </div>
                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control-file" onchange="previewFile(this, 'industry_item_preview')">
                        <img id="industry_item_preview" src="" class="img-thumbnail mt-2 d-none" style="max-height: 120px;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Industry Item</button>
                </div>
            </div>
        </form>
    </div>
</div>
