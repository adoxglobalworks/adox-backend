@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
  <div class="col-sm-6">
    <h1 class="m-0 text-dark fw-bold">API Dashboard</h1>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="{{ url('admin') }}">Home</a></li>
      <li class="breadcrumb-item active">API Dashboard</li>
    </ol>
  </div>
</div>
@stop

@section('content')

<!-- Welcome & API Status Banner -->
<div class="row">
  <div class="col-12">
    <div class="card shadow-sm border-0 mb-4" style="background: linear-gradient(135deg, #0b1f3a 0%, #122747 50%, #1a3560 100%); color: #fff; border-radius: 12px;">
      <div class="card-body py-4 px-4">
        <div class="row align-items-center">
          <div class="col-md-8 d-flex align-items-center">
            <div class="mr-4 me-4 d-none d-sm-block">
              <div style="width:64px;height:64px;background:rgba(201,168,76,0.15);border: 1px solid rgba(201,168,76,0.3);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-project-diagram fa-2x" style="color:#e2c47a;"></i>
              </div>
            </div>
            <div>
              <h3 class="mb-1 font-weight-bold" style="font-size:1.6rem; font-family:'Source Sans Pro', sans-serif;">CRI API Gateway &amp; Services</h3>
              <p class="mb-0" style="opacity:0.8; font-size:0.95rem;">
                Providing robust, secure RESTful JSON API endpoints powering the Crossroads Insurance Brokers Next.js frontend.
              </p>
            </div>
          </div>
          <div class="col-md-4 text-md-right mt-3 mt-md-0">
            <span class="badge badge-success px-3 py-2" style="font-size: 0.9rem; border-radius: 20px; background-color: #28a745; box-shadow: 0 4px 10px rgba(40,167,69,0.3); border: none;">
              <i class="fas fa-circle-notch fa-spin mr-1 me-1"></i> API Service Active
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- API Metrics Cards -->
<div class="row">
  <!-- Endpoints count -->
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box shadow-sm" style="border-radius: 8px;">
      <span class="info-box-icon elevation-1" style="background: #c9a84c; color: #fff; border-radius: 6px;">
        <i class="fas fa-link"></i>
      </span>
      <div class="info-box-content">
        <span class="info-box-text text-muted font-weight-bold">Total Endpoints</span>
        <span class="info-box-number" style="font-size: 1.4rem;">28 Active</span>
      </div>
    </div>
  </div>

  <!-- Base URL -->
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box shadow-sm" style="border-radius: 8px;">
      <span class="info-box-icon bg-info elevation-1" style="border-radius: 6px;">
        <i class="fas fa-network-wired"></i>
      </span>
      <div class="info-box-content" style="position: relative;">
        <span class="info-box-text text-muted font-weight-bold">Base API Path</span>
        <span class="info-box-number" style="font-size: 1rem; display: flex; align-items: center; justify-content: space-between;">
          <code>/api</code>
          <button class="btn btn-xs btn-outline-secondary py-0 px-1 border-0" onclick="copyText('{{ config('app.url') }}/api', this)" title="Copy absolute base URL">
            <i class="far fa-copy"></i>
          </button>
        </span>
      </div>
    </div>
  </div>

  <!-- Framework info -->
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box shadow-sm" style="border-radius: 8px;">
      <span class="info-box-icon bg-success elevation-1" style="border-radius: 6px;">
        <i class="fab fa-laravel"></i>
      </span>
      <div class="info-box-content">
        <span class="info-box-text text-muted font-weight-bold">Framework Engine</span>
        <span class="info-box-number" style="font-size: 1.1rem;">Laravel v{{ app()->version() }}</span>
      </div>
    </div>
  </div>

  <!-- Environment -->
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box shadow-sm" style="border-radius: 8px;">
      <span class="info-box-icon bg-secondary elevation-1" style="border-radius: 6px;">
        <i class="fas fa-server"></i>
      </span>
      <div class="info-box-content">
        <span class="info-box-text text-muted font-weight-bold">Environment</span>
        <span class="info-box-number" style="font-size: 1.1rem; text-transform: capitalize;">
          {{ app()->environment() }}
          @if(config('app.debug'))
            <span class="badge badge-warning text-dark ml-1 ms-1" style="font-size:0.65rem; vertical-align: middle;">DEBUG ON</span>
          @endif
        </span>
      </div>
    </div>
  </div>
</div>

<!-- Main Section: API Documentation & Explorer -->
<div class="row">
  <div class="col-12">
    <div class="card card-outline shadow-sm" style="border-radius: 8px; border-top: 3px solid #c9a84c;">
      <div class="card-header bg-white d-md-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center mb-3 mb-md-0">
          <i class="fas fa-folder-open mr-2 me-2 text-warning" style="font-size: 1.3rem;"></i>
          <h4 class="card-title mb-0 font-weight-bold text-dark" style="font-size: 1.2rem;">API Endpoint Directory</h4>
        </div>
        <!-- Live Search Input -->
        <div class="card-tools" style="width: 300px; max-width: 100%;">
          <div class="input-group input-group-sm">
            <div class="input-group-prepend">
              <span class="input-group-text bg-light border-right-0"><i class="fas fa-search text-muted"></i></span>
            </div>
            <input type="text" id="apiSearch" class="form-control border-left-0" placeholder="Filter endpoints (e.g. insights, GET)..." style="height: 31px;">
          </div>
        </div>
      </div>

      <!-- Quick Filter Buttons -->
      <div class="card-body bg-light border-bottom py-2">
        <div class="d-flex flex-wrap align-items-center" style="gap: 0.4rem;">
          <span class="text-xs text-muted font-weight-bold mr-2 me-2">QUICK FILTERS:</span>
          <button class="btn btn-xs btn-primary filter-tag active" data-filter="all">All</button>
          <button class="btn btn-xs btn-outline-secondary filter-tag" data-filter="GET">GET</button>
          <button class="btn btn-xs btn-outline-secondary filter-tag" data-filter="POST">POST</button>
          <button class="btn btn-xs btn-outline-secondary filter-tag" data-filter="pages">Pages / CMS</button>
          <button class="btn btn-xs btn-outline-secondary filter-tag" data-filter="insights">Insights</button>
          <button class="btn btn-xs btn-outline-secondary filter-tag" data-filter="news">News</button>
          <button class="btn btn-xs btn-outline-secondary filter-tag" data-filter="contact">Contact</button>
          <button class="btn btn-xs btn-outline-secondary filter-tag" data-filter="careers">Careers</button>
        </div>
      </div>

      <!-- Endpoints Table -->
      <div class="card-body p-0 table-responsive" style="max-height: 600px; overflow-y: auto;">
        <table class="table table-hover table-striped align-middle mb-0" id="apiTable">
          <thead class="thead-dark text-nowrap" style="position: sticky; top: 0; z-index: 10;">
            <tr>
              <th style="width: 80px;" class="text-center">Method</th>
              <th>Endpoint URL</th>
              <th>Description</th>
              <th>Controller Action</th>
              <th style="width: 140px;" class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody>
            <!-- 1. Health -->
            <tr data-method="GET" data-category="general">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">API System status and health check greeting.</span></td>
              <td><span class="text-xs text-monospace text-muted">WebController@index</span></td>
              <td class="text-center">
                <a href="{{ url('api') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 2. pages/{slug} -->
            <tr data-method="GET" data-category="pages">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/pages/{slug}</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/pages/{slug}', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Fetch dynamic page configurations, SEO details, and block content by page slug.</span></td>
              <td><span class="text-xs text-monospace text-muted">PageController@apiShow</span></td>
              <td class="text-center">
                <a href="{{ url('api/pages/home') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 3. cms/home-page -->
            <tr data-method="GET" data-category="pages">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/cms/home-page</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/cms/home-page', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Dedicated quick endpoint to retrieve Homepage structure settings.</span></td>
              <td><span class="text-xs text-monospace text-muted">PageController@homepageCms</span></td>
              <td class="text-center">
                <a href="{{ url('api/cms/home-page') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 4. insights -->
            <tr data-method="GET" data-category="insights">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/insights</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/insights', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Retrieve articles and resources list with support for search, sorting, and tag/category filtering.</span></td>
              <td><span class="text-xs text-monospace text-muted">InsightApiController@index</span></td>
              <td class="text-center">
                <a href="{{ url('api/insights') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 5. insights/featured-topics -->
            <tr data-method="GET" data-category="insights">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/insights/featured-topics</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/insights/featured-topics', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Fetch the list of highly recommended and spotlighted articles.</span></td>
              <td><span class="text-xs text-monospace text-muted">InsightApiController@featuredTopics</span></td>
              <td class="text-center">
                <a href="{{ url('api/insights/featured-topics') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 6. insights/categories -->
            <tr data-method="GET" data-category="insights">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/insights/categories</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/insights/categories', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Get active category options used for filtering insights posts.</span></td>
              <td><span class="text-xs text-monospace text-muted">CategoryApiController@index</span></td>
              <td class="text-center">
                <a href="{{ url('api/insights/categories') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 7. insights/industries -->
            <tr data-method="GET" data-category="insights">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/insights/industries</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/insights/industries', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Get industry taxonomy tags specifically mapped to insight articles.</span></td>
              <td><span class="text-xs text-monospace text-muted">IndustryApiController@filtersIndex</span></td>
              <td class="text-center">
                <a href="{{ url('api/insights/industries') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 8. insights/roles -->
            <tr data-method="GET" data-category="insights">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/insights/roles</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/insights/roles', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Retrieve insight tags mapped by user personas and roles (e.g. HR manager, Executive).</span></td>
              <td><span class="text-xs text-monospace text-muted">RoleApiController@index</span></td>
              <td class="text-center">
                <a href="{{ url('api/insights/roles') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 9. insights/tags -->
            <tr data-method="GET" data-category="insights">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/insights/tags</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/insights/tags', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Get active tags list for insight article taxonomy.</span></td>
              <td><span class="text-xs text-monospace text-muted">TagApiController@index</span></td>
              <td class="text-center">
                <a href="{{ url('api/insights/tags') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 10. insights/{slug} -->
            <tr data-method="GET" data-category="insights">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/insights/{slug}</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/insights/{slug}', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Fetch full article details and text body of a single blog post by unique slug.</span></td>
              <td><span class="text-xs text-monospace text-muted">InsightApiController@show</span></td>
              <td class="text-center">
                <a href="{{ url('api/insights/sample-article') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 11. news -->
            <tr data-method="GET" data-category="news">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/news</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/news', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Get list of news articles and coverage postings.</span></td>
              <td><span class="text-xs text-monospace text-muted">NewsApiController@index</span></td>
              <td class="text-center">
                <a href="{{ url('api/news') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 12. news/categories -->
            <tr data-method="GET" data-category="news">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/news/categories</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/news/categories', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Retrieve category classification tags for news filters.</span></td>
              <td><span class="text-xs text-monospace text-muted">NewsApiController@categories</span></td>
              <td class="text-center">
                <a href="{{ url('api/news/categories') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 13. news/{slug} -->
            <tr data-method="GET" data-category="news">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/news/{slug}</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/news/{slug}', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Retrieve full details of a specific news item matching a slug.</span></td>
              <td><span class="text-xs text-monospace text-muted">NewsApiController@show</span></td>
              <td class="text-center">
                <a href="{{ url('api/news/sample-news') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 14. industries -->
            <tr data-method="GET" data-category="insights">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/industries</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/industries', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Get active list of industries serviced by CRI.</span></td>
              <td><span class="text-xs text-monospace text-muted">IndustryApiController@index</span></td>
              <td class="text-center">
                <a href="{{ url('api/industries') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 15. industries/{slug} -->
            <tr data-method="GET" data-category="insights">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/industries/{slug}</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/industries/{slug}', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Fetch details and information for a targeted industry category.</span></td>
              <td><span class="text-xs text-monospace text-muted">IndustryApiController@show</span></td>
              <td class="text-center">
                <a href="{{ url('api/industries/aviation') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 16. capabilities -->
            <tr data-method="GET" data-category="pages">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/capabilities</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/capabilities', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">List the core capabilities, corporate offerings, and specialties.</span></td>
              <td><span class="text-xs text-monospace text-muted">CapabilityApiController@index</span></td>
              <td class="text-center">
                <a href="{{ url('api/capabilities') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 17. capabilities/{slug} -->
            <tr data-method="GET" data-category="pages">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/capabilities/{slug}</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/capabilities/{slug}', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Retrieve specific detailed description blocks of a capability by slug.</span></td>
              <td><span class="text-xs text-monospace text-muted">CapabilityApiController@show</span></td>
              <td class="text-center">
                <a href="{{ url('api/capabilities/employee-benefits') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 18. careers -->
            <tr data-method="GET" data-category="careers">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/careers</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/careers', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">List all open job openings and categories for recruiting.</span></td>
              <td><span class="text-xs text-monospace text-muted">CareerApiController@index</span></td>
              <td class="text-center">
                <a href="{{ url('api/careers') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 19. career-applications -->
            <tr data-method="POST" data-category="careers">
              <td class="text-center">
                <span class="badge badge-primary px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #007bff;">POST</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/career-applications</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/career-applications', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Submit job application with applicant metadata details and CV resume upload.</span></td>
              <td><span class="text-xs text-monospace text-muted">CareerApiController@apply</span></td>
              <td class="text-center">
                <button class="btn btn-xs btn-outline-secondary px-2" disabled><i class="fas fa-ban mr-1 me-1"></i> POST Only</button>
              </td>
            </tr>

            <!-- 20. contact-page -->
            <tr data-method="GET" data-category="contact">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/contact-page</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/contact-page', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Fetch Contact Page CMS assets, offices coordinates, and resource links.</span></td>
              <td><span class="text-xs text-monospace text-muted">ContactPageApiController@index</span></td>
              <td class="text-center">
                <a href="{{ url('api/contact-page') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 21. contact/job-titles -->
            <tr data-method="GET" data-category="contact">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/contact/job-titles</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/contact/job-titles', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Fetch job title options for contact submissions.</span></td>
              <td><span class="text-xs text-monospace text-muted">ContactPageApiController@jobTitles</span></td>
              <td class="text-center">
                <a href="{{ url('api/contact/job-titles') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 22. contact/industries -->
            <tr data-method="GET" data-category="contact">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/contact/industries</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/contact/industries', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Fetch industry selection inputs for contact forms.</span></td>
              <td><span class="text-xs text-monospace text-muted">ContactPageApiController@industries</span></td>
              <td class="text-center">
                <a href="{{ url('api/contact/industries') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 23. contact/revenue-ranges -->
            <tr data-method="GET" data-category="contact">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/contact/revenue-ranges</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/contact/revenue-ranges', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Get standard corporate revenue ranges.</span></td>
              <td><span class="text-xs text-monospace text-muted">ContactPageApiController@revenueRanges</span></td>
              <td class="text-center">
                <a href="{{ url('api/contact/revenue-ranges') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 24. contact/employee-ranges -->
            <tr data-method="GET" data-category="contact">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/contact/employee-ranges</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/contact/employee-ranges', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Get standard corporate employee sizes.</span></td>
              <td><span class="text-xs text-monospace text-muted">ContactPageApiController@employeeRanges</span></td>
              <td class="text-center">
                <a href="{{ url('api/contact/employee-ranges') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 25. contact/countries -->
            <tr data-method="GET" data-category="contact">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/contact/countries</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/contact/countries', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">List all countries with code attributes.</span></td>
              <td><span class="text-xs text-monospace text-muted">ContactPageApiController@countries</span></td>
              <td class="text-center">
                <a href="{{ url('api/contact/countries') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 26. contact/inquiry-types -->
            <tr data-method="GET" data-category="contact">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/contact/inquiry-types</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/contact/inquiry-types', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">List different subject/inquiry categories.</span></td>
              <td><span class="text-xs text-monospace text-muted">ContactPageApiController@inquiryTypes</span></td>
              <td class="text-center">
                <a href="{{ url('api/contact/inquiry-types') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

            <!-- 27. contact/submit -->
            <tr data-method="POST" data-category="contact">
              <td class="text-center">
                <span class="badge badge-primary px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #007bff;">POST</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/contact/submit</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/contact/submit', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Submit a contact form inquiry payload into the backend system database.</span></td>
              <td><span class="text-xs text-monospace text-muted">ContactPageApiController@submit</span></td>
              <td class="text-center">
                <button class="btn btn-xs btn-outline-secondary px-2" disabled><i class="fas fa-ban mr-1 me-1"></i> POST Only</button>
              </td>
            </tr>

            <!-- 28. homepage/hero-slides -->
            <tr data-method="GET" data-category="pages">
              <td class="text-center">
                <span class="badge badge-success px-2 py-1" style="font-size:0.75rem; min-width: 55px; background-color: #28a745;">GET</span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <code class="text-primary font-weight-bold">/api/homepage/hero-slides</code>
                  <button class="btn btn-xs text-muted border-0 ml-1 ms-1 p-0" onclick="copyText('{{ config('app.url') }}/api/homepage/hero-slides', this)" title="Copy API path">
                    <i class="far fa-copy"></i>
                  </button>
                </div>
              </td>
              <td><span class="text-sm text-dark">Retrieve active landing page hero carousel items.</span></td>
              <td><span class="text-xs text-monospace text-muted">HeroSlideApiController@index</span></td>
              <td class="text-center">
                <a href="{{ url('api/homepage/hero-slides') }}" target="_blank" class="btn btn-xs btn-outline-primary px-2"><i class="fas fa-external-link-alt mr-1 me-1"></i> Try URL</a>
              </td>
            </tr>

          </tbody>
        </table>
      </div>
      <div class="card-footer bg-white text-right py-2">
        <span class="text-xs text-muted font-weight-light">Endpoints configured matching <code style="font-size:0.75rem;">routes/api.php</code>.</span>
      </div>
    </div>
  </div>
</div>

<!-- API Reference and Developer Guides -->
<div class="row mt-2">
  <div class="col-md-6">
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
      <div class="card-header bg-white py-3">
        <h5 class="card-title mb-0 font-weight-bold text-dark"><i class="fas fa-server text-info mr-2 me-2"></i>Header Specifications</h5>
      </div>
      <div class="card-body">
        <p class="text-sm text-muted">
          All client requests to the CRI API must include standard request headers. Unrecognized content structures may result in formatting errors.
        </p>
        <table class="table table-sm table-borderless mb-0">
          <tbody>
            <tr style="border-bottom: 1px solid #f4f6f9;">
              <td class="font-weight-bold text-sm" style="width: 120px;">Accept</td>
              <td><code class="text-danger">application/json</code></td>
            </tr>
            <tr style="border-bottom: 1px solid #f4f6f9;">
              <td class="font-weight-bold text-sm">Content-Type</td>
              <td><code class="text-danger">application/json</code></td>
            </tr>
            <tr>
              <td class="font-weight-bold text-sm">Authorization</td>
              <td><code class="text-muted">Bearer {access_token}</code> (if authentication is expanded)</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
      <div class="card-header bg-white py-3">
        <h5 class="card-title mb-0 font-weight-bold text-dark"><i class="fas fa-exclamation-triangle text-warning mr-2 me-2"></i>Response Structures</h5>
      </div>
      <div class="card-body">
        <p class="text-sm text-muted">
          The API returns HTTP response codes with clear semantic envelopes:
        </p>
        <div class="row text-center text-xs">
          <div class="col-4">
            <div class="py-2 px-1 bg-light border" style="border-radius: 6px;">
              <span class="badge badge-success mb-1" style="background-color:#28a745;">200 OK</span>
              <div class="text-muted text-truncate">Success payload</div>
            </div>
          </div>
          <div class="col-4">
            <div class="py-2 px-1 bg-light border" style="border-radius: 6px;">
              <span class="badge badge-warning mb-1" style="background-color:#ffc107; color:#212529;">422 Unprocessable</span>
              <div class="text-muted text-truncate">Validation error</div>
            </div>
          </div>
          <div class="col-4">
            <div class="py-2 px-1 bg-light border" style="border-radius: 6px;">
              <span class="badge badge-danger mb-1" style="background-color:#dc3545;">500 Error</span>
              <div class="text-muted text-truncate">Internal failures</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Inline CSS Toast for Clipboard Notification -->
<div id="toastMessage" style="
  position: fixed;
  bottom: 20px;
  right: 20px;
  background: rgba(11,31,58,0.95);
  color: #fff;
  padding: 8px 16px;
  border-radius: 6px;
  border: 1px solid rgba(201,168,76,0.5);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  z-index: 1050;
  display: none;
  font-size: 0.85rem;
  align-items: center;
  gap: 0.5rem;
">
  <i class="fas fa-check-circle text-success"></i> <span id="toastText">Copied to clipboard!</span>
</div>

@stop

@section('custom-scripts')
<script>
  // Live Search Functionality
  document.getElementById('apiSearch').addEventListener('input', function(e) {
    const query = e.target.value.toLowerCase().trim();
    const rows = document.querySelectorAll('#apiTable tbody tr');
    
    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      if (text.includes(query)) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  });

  // Category Tag Filters
  const tagButtons = document.querySelectorAll('.filter-tag');
  tagButtons.forEach(btn => {
    btn.addEventListener('click', function() {
      // Toggle active states
      tagButtons.forEach(b => {
        b.classList.remove('btn-primary', 'active');
        b.classList.add('btn-outline-secondary');
      });
      this.classList.remove('btn-outline-secondary');
      this.classList.add('btn-primary', 'active');

      const category = this.getAttribute('data-filter');
      const rows = document.querySelectorAll('#apiTable tbody tr');

      rows.forEach(row => {
        const method = row.getAttribute('data-method');
        const rowCategory = row.getAttribute('data-category');
        
        if (category === 'all') {
          row.style.display = '';
        } else if (category === 'GET' || category === 'POST') {
          row.style.display = (method === category) ? '' : 'none';
        } else {
          row.style.display = (rowCategory === category) ? '' : 'none';
        }
      });
    });
  });

  // Clipboard Copier Utility
  function copyText(val, element) {
    // Fallback selection copy
    const el = document.createElement('textarea');
    el.value = val;
    el.setAttribute('readonly', '');
    el.style.position = 'absolute';
    el.style.left = '-9999px';
    document.body.appendChild(el);
    el.select();
    document.execCommand('copy');
    document.body.removeChild(el);

    // Dynamic icon swapping feedback
    const icon = element.querySelector('i');
    if (icon) {
      icon.className = 'fas fa-check text-success';
      setTimeout(() => {
        icon.className = 'far fa-copy';
      }, 1500);
    }

    // Trigger toast notification
    const toast = document.getElementById('toastMessage');
    const toastText = document.getElementById('toastText');
    toastText.textContent = 'Copied path: ' + val;
    toast.style.display = 'inline-flex';
    setTimeout(() => {
      toast.style.display = 'none';
    }, 2000);
  }
</script>
@stop
