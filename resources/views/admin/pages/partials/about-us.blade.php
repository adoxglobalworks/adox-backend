@php
    // Helper to find section by key
    $findSection = function($key) use ($page) {
        return $page->sections->where('section_key', $key)->first();
    };

    $heroSec = $findSection('hero');
    $overviewSec = $findSection('overview');
    $statsSec = $findSection('statistics');
    $servicesSec = $findSection('services');
    $impactSec = $findSection('impact_values');
    $leaderSec = $findSection('leadership');
    $quoteSec = $findSection('leadership_message');
    $resourcesSec = $findSection('resources');
    $ctaSec = $findSection('cta');
    $faqSec = $findSection('faq');
@endphp

<div class="card card-primary card-outline card-outline-tabs">
    <div class="card-header p-0 border-bottom-0">
        <ul class="nav nav-tabs" id="cmsTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="tab-hero" data-toggle="tab" href="#panel-hero" role="tab">Hero Banner</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-overview" data-toggle="tab" href="#panel-overview" role="tab">Company Overview</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-statistics" data-toggle="tab" href="#panel-statistics" role="tab">Statistics</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-services" data-toggle="tab" href="#panel-services" role="tab">What We Do</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-impact" data-toggle="tab" href="#panel-impact" role="tab">Impact & Values</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-leadership" data-toggle="tab" href="#panel-leadership" role="tab">Leadership Team</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-quote" data-toggle="tab" href="#panel-quote" role="tab">Leadership Message</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-resources" data-toggle="tab" href="#panel-resources" role="tab">More About Us</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-cta" data-toggle="tab" href="#panel-cta" role="tab">Contact CTA</a>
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
                            <label>Small Heading</label>
                            <input type="text" name="small_heading" class="form-control" value="{{ $heroSec->contents_map['small_heading'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button Text</label>
                            <input type="text" name="button_text" class="form-control" value="{{ $heroSec->contents_map['button_text'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button URL</label>
                            <input type="text" name="button_url" class="form-control" value="{{ $heroSec->contents_map['button_url'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Background Image</label>
                            <input type="file" name="background_image" class="form-control-file" onchange="previewFile(this, 'hero_bg_preview')">
                            <img id="hero_bg_preview" src="{{ isset($heroSec->contents_map['background_image']) && $heroSec->contents_map['background_image'] ? Storage::url('pages/'.$heroSec->contents_map['background_image']) : '' }}" class="img-thumbnail mt-2 d-block {{ isset($heroSec->contents_map['background_image']) && $heroSec->contents_map['background_image'] ? '' : 'd-none' }}" style="max-height: 150px;">
                        </div>
                        <div class="col-12 form-group">
                            <label>Main Heading</label>
                            <textarea name="main_heading" class="form-control" rows="3">{{ $heroSec->contents_map['main_heading'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Hero Banner</button>
                </form>
                @endif
            </div>

            <!-- 2. Company Overview Tab -->
            <div class="tab-pane fade" id="panel-overview" role="tabpanel">
                @if($overviewSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $overviewSec->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Section Label</label>
                            <input type="text" name="section_label" class="form-control" value="{{ $overviewSec->contents_map['section_label'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Heading</label>
                            <input type="text" name="heading" class="form-control" value="{{ $overviewSec->contents_map['heading'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Description (Left Paragraph)</label>
                            <textarea name="description_left" class="form-control summernote" rows="5">{{ $overviewSec->contents_map['description_left'] ?? '' }}</textarea>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Description (Right Paragraph)</label>
                            <textarea name="description_right" class="form-control summernote" rows="5">{{ $overviewSec->contents_map['description_right'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Company Overview</button>
                </form>
                @endif
            </div>

            <!-- 3. Statistics Tab (Repeatable KPIs) -->
            <div class="tab-pane fade" id="panel-statistics" role="tabpanel">
                @if($statsSec)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0">Manage KPI Cards</h5>
                    <button type="button" class="btn btn-sm btn-success" onclick="openKpiModal()"><i class="fas fa-plus mr-1"></i> Add KPI Card</button>
                </div>
                <div class="alert alert-info py-2"><i class="fas fa-info-circle mr-1"></i> Drag and drop cards to reorder the statistics.</div>
                <div class="row sortable-list" id="statsList" data-reorder-url="{{ route('admin.items.reorder') }}">
                    @forelse($statsSec->items as $item)
                        <div class="col-md-3 sortable-item" data-id="{{ $item->id }}">
                            <div class="card card-outline card-secondary">
                                <div class="card-header py-2">
                                    <h3 class="card-title font-weight-bold">{{ $item->title }}</h3>
                                    <div class="card-tools">
                                        <span class="handle btn btn-xs btn-link text-muted"><i class="fas fa-arrows-alt"></i></span>
                                    </div>
                                </div>
                                <div class="card-body py-2">
                                    <h6 class="font-weight-bold mb-1">{{ $item->subtitle }}</h6>
                                    <p class="text-muted text-xs mb-0">{{ $item->description }}</p>
                                </div>
                                <div class="card-footer py-2 text-right">
                                    <button type="button" class="btn btn-xs btn-info" onclick="openKpiModal({{ $item }})"><i class="fas fa-edit"></i></button>
                                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteItem({{ $item->id }}, this)"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted no-items-msg">No KPI Cards created yet.</div>
                    @endforelse
                </div>
                @endif
            </div>

            <!-- 4. What We Do Tab (Section + Services) -->
            <div class="tab-pane fade" id="panel-services" role="tabpanel">
                @if($servicesSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $servicesSec->id]) }}" method="POST" class="mb-5 border-bottom pb-4">
                    @csrf
                    @method('PUT')
                    <h5 class="mb-3 font-weight-bold">Section Fields</h5>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Section Label</label>
                            <input type="text" name="section_label" class="form-control" value="{{ $servicesSec->contents_map['section_label'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Heading</label>
                            <input type="text" name="heading" class="form-control" value="{{ $servicesSec->contents_map['heading'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button Text</label>
                            <input type="text" name="button_text" class="form-control" value="{{ $servicesSec->contents_map['button_text'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button URL</label>
                            <input type="text" name="button_url" class="form-control" value="{{ $servicesSec->contents_map['button_url'] ?? '' }}">
                        </div>
                        <div class="col-12 form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ $servicesSec->contents_map['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Section Fields</button>
                </form>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0 font-weight-bold">Manage Services</h5>
                    <button type="button" class="btn btn-sm btn-success" onclick="openServiceModal()"><i class="fas fa-plus mr-1"></i> Add Service</button>
                </div>
                <div class="row sortable-list" id="servicesList" data-reorder-url="{{ route('admin.items.reorder') }}">
                    @forelse($servicesSec->items as $item)
                        <div class="col-md-4 sortable-item" data-id="{{ $item->id }}">
                            <div class="card card-outline card-secondary h-100">
                                <img src="{{ $item->image ? Storage::url('pages/'.$item->image) : 'https://placehold.co/400x200?text=Service' }}" class="card-img-top" style="height: 120px; object-fit: cover;">
                                <div class="card-header py-2">
                                    <h3 class="card-title font-weight-bold">{{ $item->title }}</h3>
                                    <div class="card-tools">
                                        <span class="handle btn btn-xs btn-link text-muted"><i class="fas fa-arrows-alt"></i></span>
                                    </div>
                                </div>
                                <div class="card-body py-2">
                                    <p class="text-muted small mb-0">{{ Str::limit($item->description, 100) }}</p>
                                </div>
                                <div class="card-footer py-2 text-right">
                                    <button type="button" class="btn btn-xs btn-info" onclick="openServiceModal({{ $item }})"><i class="fas fa-edit"></i> Edit</button>
                                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteItem({{ $item->id }}, this)"><i class="fas fa-trash"></i> Delete</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted no-items-msg">No Services created yet.</div>
                    @endforelse
                </div>
                @endif
            </div>

            <!-- 5. Impact & Values Tab (Impact Form + Values Form + Values List) -->
            <div class="tab-pane fade" id="panel-impact" role="tabpanel">
                @if($impactSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $impactSec->id]) }}" method="POST" enctype="multipart/form-data" class="mb-5 border-bottom pb-4">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <!-- Impact Column -->
                        <div class="col-md-6 border-right">
                            <h5 class="mb-3 font-weight-bold text-navy">Impact Section</h5>
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="impact_title" class="form-control" value="{{ $impactSec->contents_map['impact_title'] ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="impact_description" class="form-control summernote" rows="4">{{ $impactSec->contents_map['impact_description'] ?? '' }}</textarea>
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="impact_image" class="form-control-file" onchange="previewFile(this, 'impact_preview')">
                                <img id="impact_preview" src="{{ isset($impactSec->contents_map['impact_image']) && $impactSec->contents_map['impact_image'] ? Storage::url('pages/'.'pages/'.$impactSec->contents_map['impact_image']) : '' }}" class="img-thumbnail mt-2 d-block {{ isset($impactSec->contents_map['impact_image']) && $impactSec->contents_map['impact_image'] ? '' : 'd-none' }}" style="max-height: 120px;">
                            </div>
                        </div>
                        <!-- Values Column -->
                        <div class="col-md-6">
                            <h5 class="mb-3 font-weight-bold text-navy">Values Section</h5>
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="values_title" class="form-control" value="{{ $impactSec->contents_map['values_title'] ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="values_description" class="form-control summernote" rows="4">{{ $impactSec->contents_map['values_description'] ?? '' }}</textarea>
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="values_image" class="form-control-file" onchange="previewFile(this, 'values_preview')">
                                <img id="values_preview" src="{{ isset($impactSec->contents_map['values_image']) && $impactSec->contents_map['values_image'] ? Storage::url('pages/'.'pages/'.$impactSec->contents_map['values_image']) : '' }}" class="img-thumbnail mt-2 d-block {{ isset($impactSec->contents_map['values_image']) && $impactSec->contents_map['values_image'] ? '' : 'd-none' }}" style="max-height: 120px;">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Impact & Values Content</button>
                </form>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0 font-weight-bold">Value Items</h5>
                    <button type="button" class="btn btn-sm btn-success" onclick="openValueModal()"><i class="fas fa-plus mr-1"></i> Add Value Item</button>
                </div>
                <div class="row sortable-list" id="valuesList" data-reorder-url="{{ route('admin.items.reorder') }}">
                    @forelse($impactSec->items as $item)
                        <div class="col-md-4 sortable-item" data-id="{{ $item->id }}">
                            <div class="card card-outline card-secondary">
                                <div class="card-header py-2">
                                    <h3 class="card-title font-weight-bold text-primary">{{ $item->subtitle }}</h3>
                                    <div class="card-tools">
                                        <span class="handle btn btn-xs btn-link text-muted"><i class="fas fa-arrows-alt"></i></span>
                                    </div>
                                </div>
                                <div class="card-body py-2">
                                    <h6 class="font-weight-bold mb-0 text-navy">{{ $item->title }}</h6>
                                </div>
                                <div class="card-footer py-2 text-right">
                                    <button type="button" class="btn btn-xs btn-info" onclick="openValueModal({{ $item }})"><i class="fas fa-edit"></i></button>
                                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteItem({{ $item->id }}, this)"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted no-items-msg">No Value Items created yet.</div>
                    @endforelse
                </div>
                @endif
            </div>

            <!-- 6. Leadership Team Tab (Repeatable Members) -->
            <div class="tab-pane fade" id="panel-leadership" role="tabpanel">
                @if($leaderSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $leaderSec->id]) }}" method="POST" class="mb-5 border-bottom pb-4">
                    @csrf
                    @method('PUT')
                    <h5 class="mb-3 font-weight-bold">Section Fields</h5>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Section Label</label>
                            <input type="text" name="section_label" class="form-control" value="{{ $leaderSec->contents_map['section_label'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Heading</label>
                            <input type="text" name="heading" class="form-control" value="{{ $leaderSec->contents_map['heading'] ?? '' }}">
                        </div>
                        <div class="col-12 form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ $leaderSec->contents_map['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Section Fields</button>
                </form>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0 font-weight-bold">Manage Team Members</h5>
                    <button type="button" class="btn btn-sm btn-success" onclick="openMemberModal()"><i class="fas fa-plus mr-1"></i> Add Member</button>
                </div>
                <div class="row sortable-list" id="membersList" data-reorder-url="{{ route('admin.items.reorder') }}">
                    @forelse($leaderSec->items as $item)
                        <div class="col-md-3 sortable-item" data-id="{{ $item->id }}">
                            <div class="card card-outline card-secondary text-center p-3">
                                <div class="card-tools text-right" style="position: absolute; right: 10px; top: 10px;">
                                    <span class="handle btn btn-xs btn-link text-muted"><i class="fas fa-arrows-alt"></i></span>
                                </div>
                                <div class="mx-auto rounded-circle overflow-hidden mb-2" style="width: 100px; height: 100px;">
                                    <img src="{{ $item->image ? Storage::url('pages/'.$item->image) : 'https://placehold.co/150x150?text=Member' }}" class="w-100 h-100" style="object-fit: cover;">
                                </div>
                                <h6 class="font-weight-bold mb-1">{{ $item->title }}</h6>
                                <p class="text-muted text-xs mb-2">{{ $item->subtitle }}</p>
                                <div>
                                    <button type="button" class="btn btn-xs btn-info" onclick="openMemberModal({{ $item }})"><i class="fas fa-edit"></i> Edit</button>
                                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteItem({{ $item->id }}, this)"><i class="fas fa-trash"></i> Delete</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted no-items-msg">No Members created yet.</div>
                    @endforelse
                </div>
                @endif
            </div>

            <!-- 7. Leadership Message Tab -->
            <div class="tab-pane fade" id="panel-quote" role="tabpanel">
                @if($quoteSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $quoteSec->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Author Name</label>
                            <input type="text" name="author_name" class="form-control" value="{{ $quoteSec->contents_map['author_name'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Author Designation</label>
                            <input type="text" name="author_designation" class="form-control" value="{{ $quoteSec->contents_map['author_designation'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Background Image</label>
                            <input type="file" name="background_image" class="form-control-file" onchange="previewFile(this, 'quote_bg_preview')">
                            <img id="quote_bg_preview" src="{{ isset($quoteSec->contents_map['background_image']) && $quoteSec->contents_map['background_image'] ? Storage::url('pages/'.$quoteSec->contents_map['background_image']) : '' }}" class="img-thumbnail mt-2 d-block {{ isset($quoteSec->contents_map['background_image']) && $quoteSec->contents_map['background_image'] ? '' : 'd-none' }}" style="max-height: 150px;">
                        </div>
                        <div class="col-12 form-group">
                            <label>Quote Message</label>
                            <textarea name="quote" class="form-control" rows="4">{{ $quoteSec->contents_map['quote'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Message</button>
                </form>
                @endif
            </div>

            <!-- 8. More About Us Tab (Repeatable Resources) -->
            <div class="tab-pane fade" id="panel-resources" role="tabpanel">
                @if($resourcesSec)
                <form action="{{ route('admin.pages.sections.update', [$page->id, $resourcesSec->id]) }}" method="POST" class="mb-5 border-bottom pb-4">
                    @csrf
                    @method('PUT')
                    <h5 class="mb-3 font-weight-bold">Section Fields</h5>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Section Label</label>
                            <input type="text" name="section_label" class="form-control" value="{{ $resourcesSec->contents_map['section_label'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Heading</label>
                            <input type="text" name="heading" class="form-control" value="{{ $resourcesSec->contents_map['heading'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button Text</label>
                            <input type="text" name="button_text" class="form-control" value="{{ $resourcesSec->contents_map['button_text'] ?? '' }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Button URL</label>
                            <input type="text" name="button_url" class="form-control" value="{{ $resourcesSec->contents_map['button_url'] ?? '' }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Section Fields</button>
                </form>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0 font-weight-bold">Manage Resource Cards</h5>
                    <button type="button" class="btn btn-sm btn-success" onclick="openResourceModal()"><i class="fas fa-plus mr-1"></i> Add Resource</button>
                </div>
                <div class="row sortable-list" id="resourcesList" data-reorder-url="{{ route('admin.items.reorder') }}">
                    @forelse($resourcesSec->items as $item)
                        <div class="col-md-4 sortable-item" data-id="{{ $item->id }}">
                            <div class="card card-outline card-secondary h-100">
                                <img src="{{ $item->image ? Storage::url('pages/'.$item->image) : 'https://placehold.co/400x200?text=Resource' }}" class="card-img-top" style="height: 120px; object-fit: cover;">
                                <div class="card-header py-2">
                                    <h3 class="card-title font-weight-bold">{{ $item->title }}</h3>
                                    <div class="card-tools">
                                        <span class="handle btn btn-xs btn-link text-muted"><i class="fas fa-arrows-alt"></i></span>
                                    </div>
                                </div>
                                <div class="card-body py-2">
                                    <span class="badge badge-primary text-xxs mb-1">{{ $item->subtitle }}</span>
                                    <p class="text-muted text-xs mb-0">{{ Str::limit($item->description, 100) }}</p>
                                </div>
                                <div class="card-footer py-2 text-right">
                                    <button type="button" class="btn btn-xs btn-info" onclick="openResourceModal({{ $item }})"><i class="fas fa-edit"></i> Edit</button>
                                    <button type="button" class="btn btn-xs btn-danger" onclick="deleteItem({{ $item->id }}, this)"><i class="fas fa-trash"></i> Delete</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted no-items-msg">No Resource Cards created yet.</div>
                    @endforelse
                </div>
                @endif
            </div>

            <!-- 9. Contact CTA Tab -->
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
                            <input type="text" name="heading" class="form-control" value="{{ $ctaSec->contents_map['heading'] ?? '' }}">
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
                            <textarea name="description" class="form-control" rows="3">{{ $ctaSec->contents_map['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Contact CTA</button>
                </form>
                @endif
            </div>

            <!-- 10. FAQs Tab -->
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

            <!-- 11. SEO Settings Tab -->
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
                            <img id="og_preview" src="{{ $page->og_image ? Storage::url('pages/'.$page->og_image) : '' }}" class="img-thumbnail mt-2 d-block {{ $page->og_image ? '' : 'd-none' }}" style="max-height: 120px;">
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

<!-- KPI Card Modal -->
<div class="modal fade" id="kpiModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="kpiForm" onsubmit="submitSectionItem(event, {{ $statsSec->id ?? 0 }}, 'statsList', 'kpiModal', 'kpiForm')">
            @csrf
            <input type="hidden" name="_method" value="POST" id="kpiMethod">
            <input type="hidden" name="id" id="kpiId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="kpiModalTitle">Add KPI Card</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Value (e.g. 500+)</label>
                        <input type="text" name="title" class="form-control" required id="kpiTitle">
                    </div>
                    <div class="form-group">
                        <label>Title (e.g. Professionals)</label>
                        <input type="text" name="subtitle" class="form-control" required id="kpiSubtitle">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required id="kpiDescription"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save KPI Card</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Service Modal -->
<div class="modal fade" id="serviceModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="serviceForm" onsubmit="submitSectionItem(event, {{ $servicesSec->id ?? 0 }}, 'servicesList', 'serviceModal', 'serviceForm', true)">
            @csrf
            <input type="hidden" name="_method" value="POST" id="serviceMethod">
            <input type="hidden" name="id" id="serviceId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="serviceModalTitle">Add Service Card</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required id="serviceTitle">
                    </div>
                    <div class="form-group">
                        <label>Button URL</label>
                        <input type="text" name="button_url" class="form-control" id="serviceButtonUrl" placeholder="/services/specialty">
                    </div>
                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control-file" onchange="previewFile(this, 'service_preview')">
                        <img id="service_preview" src="" class="img-thumbnail mt-2 d-none" style="max-height: 120px;">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required id="serviceDescription"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Service</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Value Item Modal -->
<div class="modal fade" id="valueModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="valueForm" onsubmit="submitSectionItem(event, {{ $impactSec->id ?? 0 }}, 'valuesList', 'valueModal', 'valueForm')">
            @csrf
            <input type="hidden" name="_method" value="POST" id="valueMethod">
            <input type="hidden" name="id" id="valueId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="valueModalTitle">Add Value Item</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Number (e.g. 01)</label>
                        <input type="text" name="subtitle" class="form-control" required id="valueSubtitle" placeholder="01">
                    </div>
                    <div class="form-group">
                        <label>Title (e.g. Policy Journey)</label>
                        <input type="text" name="title" class="form-control" required id="valueTitle">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Value</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Team Member Modal -->
<div class="modal fade" id="memberModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="memberForm" onsubmit="submitSectionItem(event, {{ $leaderSec->id ?? 0 }}, 'membersList', 'memberModal', 'memberForm', true)">
            @csrf
            <input type="hidden" name="_method" value="POST" id="memberMethod">
            <input type="hidden" name="id" id="memberId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="memberModalTitle">Add Member</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="title" class="form-control" required id="memberTitle">
                    </div>
                    <div class="form-group">
                        <label>Designation</label>
                        <input type="text" name="subtitle" class="form-control" required id="memberSubtitle">
                    </div>
                    <div class="form-group">
                        <label>LinkedIn URL</label>
                        <input type="text" name="button_url" class="form-control" id="memberButtonUrl" placeholder="https://linkedin.com/in/username">
                    </div>
                    <div class="form-group">
                        <label>Photo</label>
                        <input type="file" name="image" class="form-control-file" onchange="previewFile(this, 'member_preview')">
                        <img id="member_preview" src="" class="img-thumbnail mt-2 d-none" style="max-height: 120px;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Member</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Resource Card Modal -->
<div class="modal fade" id="resourceModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="resourceForm" onsubmit="submitSectionItem(event, {{ $resourcesSec->id ?? 0 }}, 'resourcesList', 'resourceModal', 'resourceForm', true)">
            @csrf
            <input type="hidden" name="_method" value="POST" id="resourceMethod">
            <input type="hidden" name="id" id="resourceId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resourceModalTitle">Add Resource</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required id="resourceTitle">
                    </div>
                    <div class="form-group">
                        <label>Category Label (e.g. CAPABILITIES)</label>
                        <input type="text" name="subtitle" class="form-control" required id="resourceSubtitle">
                    </div>
                    <div class="form-group">
                        <label>URL</label>
                        <input type="text" name="button_url" class="form-control" required id="resourceButtonUrl">
                    </div>
                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control-file" onchange="previewFile(this, 'resource_preview')">
                        <img id="resource_preview" src="" class="img-thumbnail mt-2 d-none" style="max-height: 120px;">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required id="resourceDescription"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Resource</button>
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
