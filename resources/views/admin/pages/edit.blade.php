@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Manage Content: {{ $page->title }}</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.admin.dahboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.pages.index') }}">Pages</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
@if($page->page_key === 'home-page')
    @include('admin.pages.partials.home-page')
@elseif($page->page_key === 'contact-us')
    @include('admin.pages.partials.contact-us')
@elseif($page->page_key === 'capabilities')
    @include('admin.pages.partials.capabilities')
@elseif($page->page_key === 'industries')
    @include('admin.pages.partials.industries')
@elseif($page->page_key === 'insights')
    @include('admin.pages.partials.insights')
@elseif($page->page_key === 'news')
    @include('admin.pages.partials.news')
@else
    @include('admin.pages.partials.about-us')
@endif
@endsection

@section('custom-scripts')
<!-- jQuery UI for Drag and Drop Reordering -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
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

    // Keep active tab state on reload
    $(document).ready(function() {
        // Query param trigger
        let urlParams = new URLSearchParams(window.location.search);
        let tabParam = urlParams.get('tab');
        if(tabParam && $(`#tab-${tabParam}`).length) {
            $(`#tab-${tabParam}`).tab('show');
        } else {
            let activeTab = localStorage.getItem('activeCmsTab');
            if (activeTab && $(`#cmsTabs a[href="${activeTab}"]`).length) {
                $(`#cmsTabs a[href="${activeTab}"]`).tab('show');
            } else {
                $('#cmsTabs li:first-child a').tab('show');
            }
        }

        $('#cmsTabs a').on('click', function (e) {
            localStorage.setItem('activeCmsTab', $(this).attr('href'));
        });

        // Initialize drag-and-drop sortable lists
        $(".sortable-list").sortable({
            handle: ".handle",
            update: function(event, ui) {
                let list = $(this);
                let reorderUrl = list.data('reorder-url');
                let ids = list.children('.sortable-item').map(function() {
                    return $(this).data('id');
                }).get();

                $.ajax({
                    url: reorderUrl,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: ids
                    },
                    success: function(response) {
                        toastr.success(response.message || 'Sort order updated successfully.');
                    },
                    error: function(xhr) {
                        toastr.error('Failed to update sort order.');
                    }
                });
            }
        });
    });

    // ==============================================
    // AJAX ACTIONS FOR REPEATABLE SECTION ITEMS
    // ==============================================

    // Open modals for create or edit
    @if($page->page_key === 'home-page')
        function openCapabilityModal(item = null) {
            let form = $('#capabilityForm');
            form[0].reset();
            $('#capabilityId').val('');
            $('#capabilityMethod').val('POST');
            $('#capability_preview').addClass('d-none').attr('src', '');
            $('#capabilityModalTitle').text('Add Capability Card');

            if(item) {
                $('#capabilityId').val(item.id);
                $('#capabilityMethod').val('PUT');
                $('#capabilityTitle').val(item.title);
                $('#capabilitySubtitle').val(item.subtitle);
                $('#capabilityIcon').val(item.icon);
                $('#capabilityButtonText').val(item.button_text);
                $('#capabilityButtonUrl').val(item.button_url);
                $('#capabilityDescription').val(item.description);
                if(item.image) {
                    $('#capability_preview').removeClass('d-none').attr('src', `{{ Storage::url('') }}${item.image}`);
                }
                $('#capabilityModalTitle').text('Edit Capability Card');
            }
            $('#capabilityModal').modal('show');
        }

        function openPurposeItemModal(item = null) {
            let form = $('#purposeItemForm');
            form[0].reset();
            $('#purposeItemId').val('');
            $('#purposeItemMethod').val('POST');
            $('#purposeItemModalTitle').text('Add Purpose Item');

            if(item) {
                $('#purposeItemId').val(item.id);
                $('#purposeItemMethod').val('PUT');
                $('#purposeItemTitle').val(item.title);
                $('#purposeItemDescription').val(item.description);
                $('#purposeItemModalTitle').text('Edit Purpose Item');
            }
            $('#purposeItemModal').modal('show');
        }

        function openEdgeItemModal(item = null) {
            let form = $('#edgeItemForm');
            form[0].reset();
            $('#edgeItemId').val('');
            $('#edgeItemMethod').val('POST');
            $('#edgeItemModalTitle').text('Add Edge Item');

            if(item) {
                $('#edgeItemId').val(item.id);
                $('#edgeItemMethod').val('PUT');
                $('#edgeItemTitle').val(item.title);
                $('#edgeItemDescription').val(item.description);
                $('#edgeItemModalTitle').text('Edit Edge Item');
            }
            $('#edgeItemModal').modal('show');
        }

        function openIndustryItemModal(item = null) {
            let form = $('#industryItemForm');
            form[0].reset();
            $('#industryItemId').val('');
            $('#industryItemMethod').val('POST');
            $('#industry_item_preview').addClass('d-none').attr('src', '');
            $('#industryItemModalTitle').text('Add Industry Item');

            if(item) {
                $('#industryItemId').val(item.id);
                $('#industryItemMethod').val('PUT');
                $('#industryItemTitle').val(item.title);
                if(item.image) {
                    $('#industry_item_preview').removeClass('d-none').attr('src', `{{ Storage::url('') }}${item.image}`);
                }
                $('#industryItemModalTitle').text('Edit Industry Item');
            }
            $('#industryItemModal').modal('show');
        }
    @elseif($page->page_key === 'contact-us' || $page->page_key === 'capabilities' || $page->page_key === 'industries' || $page->page_key === 'insights' || $page->page_key === 'news')
        function openMoreAboutCriModal(item = null) {
            let form = $('#moreAboutCriForm');
            form[0].reset();
            $('#moreAboutCriId').val('');
            $('#moreAboutCriMethod').val('POST');
            $('#more_about_cri_preview').addClass('d-none').attr('src', '');
            $('#moreAboutCriModalTitle').text('Add Card');

            if(item) {
                $('#moreAboutCriId').val(item.id);
                $('#moreAboutCriMethod').val('PUT');
                $('#moreAboutCriTitle').val(item.title);
                $('#moreAboutCriSubtitle').val(item.subtitle);
                $('#moreAboutCriDescription').val(item.description);
                $('#moreAboutCriButtonText').val(item.button_text);
                $('#moreAboutCriButtonUrl').val(item.button_url);
                if(item.image) {
                    let imageUrl = item.image.includes('/') ? `{{ Storage::url('') }}${item.image}` : `{{ Storage::url('pages/') }}${item.image}`;
                    $('#more_about_cri_preview').removeClass('d-none').attr('src', imageUrl);
                }
                $('#moreAboutCriModalTitle').text('Edit Card');
            }
            $('#moreAboutCriModal').modal('show');
        }
    @else
        function openKpiModal(item = null) {
            let form = $('#kpiForm');
            form[0].reset();
            $('#kpiId').val('');
            $('#kpiMethod').val('POST');
            $('#kpiModalTitle').text('Add KPI Card');

            if(item) {
                $('#kpiId').val(item.id);
                $('#kpiMethod').val('PUT');
                $('#kpiTitle').val(item.title);
                $('#kpiSubtitle').val(item.subtitle);
                $('#kpiDescription').val(item.description);
                $('#kpiModalTitle').text('Edit KPI Card');
            }
            $('#kpiModal').modal('show');
        }

        function openServiceModal(item = null) {
            let form = $('#serviceForm');
            form[0].reset();
            $('#serviceId').val('');
            $('#serviceMethod').val('POST');
            $('#service_preview').addClass('d-none').attr('src', '');
            $('#serviceModalTitle').text('Add Service Card');

            if(item) {
                $('#serviceId').val(item.id);
                $('#serviceMethod').val('PUT');
                $('#serviceTitle').val(item.title);
                $('#serviceButtonUrl').val(item.button_url);
                $('#serviceDescription').val(item.description);
                if(item.image) {
                    $('#service_preview').removeClass('d-none').attr('src', `{{ Storage::url('') }}${item.image}`);
                }
                $('#serviceModalTitle').text('Edit Service Card');
            }
            $('#serviceModal').modal('show');
        }

        function openValueModal(item = null) {
            let form = $('#valueForm');
            form[0].reset();
            $('#valueId').val('');
            $('#valueMethod').val('POST');
            $('#valueModalTitle').text('Add Value Item');

            if(item) {
                $('#valueId').val(item.id);
                $('#valueMethod').val('PUT');
                $('#valueTitle').val(item.title);
                $('#valueSubtitle').val(item.subtitle);
                $('#valueModalTitle').text('Edit Value Item');
            }
            $('#valueModal').modal('show');
        }

        function openMemberModal(item = null) {
            let form = $('#memberForm');
            form[0].reset();
            $('#memberId').val('');
            $('#memberMethod').val('POST');
            $('#member_preview').addClass('d-none').attr('src', '');
            $('#memberModalTitle').text('Add Team Member');

            if(item) {
                $('#memberId').val(item.id);
                $('#memberMethod').val('PUT');
                $('#memberTitle').val(item.title);
                $('#memberSubtitle').val(item.subtitle);
                $('#memberButtonUrl').val(item.button_url);
                if(item.image) {
                    $('#member_preview').removeClass('d-none').attr('src', `{{ Storage::url('') }}${item.image}`);
                }
                $('#memberModalTitle').text('Edit Team Member');
            }
            $('#memberModal').modal('show');
        }

        function openResourceModal(item = null) {
            let form = $('#resourceForm');
            form[0].reset();
            $('#resourceId').val('');
            $('#resourceMethod').val('POST');
            $('#resource_preview').addClass('d-none').attr('src', '');
            $('#resourceModalTitle').text('Add Resource Card');

            if(item) {
                $('#resourceId').val(item.id);
                $('#resourceMethod').val('PUT');
                $('#resourceTitle').val(item.title);
                $('#resourceSubtitle').val(item.subtitle);
                $('#resourceButtonUrl').val(item.button_url);
                $('#resourceDescription').val(item.description);
                if(item.image) {
                    $('#resource_preview').removeClass('d-none').attr('src', `{{ Storage::url('') }}${item.image}`);
                }
                $('#resourceModalTitle').text('Edit Resource Card');
            }
            $('#resourceModal').modal('show');
        }
    @endif

    // Submit repeatable items via AJAX
    function submitSectionItem(e, sectionId, listId, modalId, formId, hasFile = false) {
        e.preventDefault();
        let form = document.getElementById(formId);
        let formData = new FormData(form);

        let itemId = formData.get('id');
        let method = formData.get('_method');
        let url = method === 'PUT' ? `{{ url('admin/items') }}/${itemId}` : `{{ url('admin/sections') }}/${sectionId}/items`;

        if (!hasFile) {
            // normal request conversion if needed, but FormData works fine
        }

        $.ajax({
            url: url,
            type: 'POST', // POST with _method=PUT overrides for file uploads support
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                toastr.success(response.message);
                $(`#${modalId}`).modal('hide');
                // Reload the page cleanly to reflect structural updates
                window.location.reload();
            },
            error: function(xhr) {
                let errors = xhr.responseJSON ? xhr.responseJSON.errors : null;
                if(errors) {
                    Object.values(errors).forEach(err => toastr.error(err[0]));
                } else {
                    toastr.error('Something went wrong. Please check your inputs.');
                }
            }
        });
    }

    // Delete section repeatable item
    function deleteItem(itemId, btn) {
        if(confirm('Are you sure you want to delete this item?')) {
            $.ajax({
                url: `{{ url('admin/items') }}/${itemId}`,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    toastr.success(response.message);
                    $(btn).closest('.sortable-item').fadeOut(400, function() {
                        $(this).remove();
                        if($('.sortable-item').length === 0) {
                            window.location.reload();
                        }
                    });
                },
                error: function(xhr) {
                    toastr.error('Failed to delete item.');
                }
            });
        }
    }

    // ==============================================
    // AJAX ACTIONS FOR FAQS
    // ==============================================

    function openFaqModal(faq = null) {
        let form = $('#faqForm');
        form[0].reset();
        $('#faqId').val('');
        $('#faqMethod').val('POST');
        $('#faqModalTitle').text('Add FAQ');

        if(faq) {
            $('#faqId').val(faq.id);
            $('#faqMethod').val('PUT');
            $('#faqQuestion').val(faq.question);
            $('#faqAnswer').val(faq.answer);
            $('#faqModalTitle').text('Edit FAQ');
        }
        $('#faqModal').modal('show');
    }

    function submitFaq(e) {
        e.preventDefault();
        let form = document.getElementById('faqForm');
        let formData = new FormData(form);
        let faqId = formData.get('id');
        let method = formData.get('_method');
        let url = method === 'PUT' ? `{{ url('admin/faqs') }}/${faqId}` : `{{ url('admin/pages/' . $page->id . '/faqs') }}`;

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                toastr.success(response.message);
                $('#faqModal').modal('hide');
                window.location.reload();
            },
            error: function(xhr) {
                let errors = xhr.responseJSON ? xhr.responseJSON.errors : null;
                if(errors) {
                    Object.values(errors).forEach(err => toastr.error(err[0]));
                } else {
                    toastr.error('Something went wrong.');
                }
            }
        });
    }

    function deleteFaq(faqId, btn) {
        if(confirm('Are you sure you want to delete this FAQ?')) {
            $.ajax({
                url: `{{ url('admin/faqs') }}/${faqId}`,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    toastr.success(response.message);
                    $(btn).closest('.sortable-item').fadeOut(400, function() {
                        $(this).remove();
                    });
                },
                error: function(xhr) {
                    toastr.error('Failed to delete FAQ.');
                }
            });
        }
    }
</script>
@endsection
