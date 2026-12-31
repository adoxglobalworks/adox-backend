@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
  <div class="col-sm-6">
    <h1 class="m-0 text-dark fw-bold">Adox Dashboard</h1>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="{{ url('admin') }}">Home</a></li>
      <li class="breadcrumb-item active">Dashboard</li>
    </ol>
  </div>
</div>
@stop

@section('content')

<!-- Welcome & API Status Banner -->
<div class="row">
  <div class="col-12">
    <div class="card shadow-sm border-0 mb-4 ax-admin-banner">
      <div class="card-body py-4 px-4">
        <div class="row align-items-center">
          <div class="col-md-8 d-flex align-items-center">
            <div class="mr-4 me-4 d-none d-sm-block">
              <div class="ax-admin-banner-icon">
                <i class="fas fa-layer-group fa-2x text-white"></i>
              </div>
            </div>
            <div>
              <h3 class="mb-1 font-weight-bold" style="font-size:1.6rem; font-family:'Source Sans Pro', sans-serif;">{{ config('app.name', 'Adox Global') }} Backend API</h3>
              <p class="mb-0" style="opacity:0.85; font-size:0.95rem;">
                API-driven backend for <strong>Services</strong>, <strong>Blogs</strong>, <strong>Portfolios</strong>, and <strong>Careers</strong>. All other pages are managed in Next.js.
              </p>
            </div>
          </div>
          <div class="col-md-4 text-md-right mt-3 mt-md-0">
            <span class="badge badge-success px-3 py-2" style="font-size: 0.9rem; border-radius: 20px;">
              <i class="fas fa-check-circle mr-1"></i> API Active (v1)
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Core API Modules -->
<div class="row">
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box shadow-sm" style="border-radius: 8px;">
      <span class="info-box-icon bg-primary elevation-1" style="border-radius: 6px;">
        <i class="fas fa-concierge-bell"></i>
      </span>
      <div class="info-box-content">
        <span class="info-box-text text-muted font-weight-bold">Services</span>
        <span class="info-box-number" style="font-size: 1.4rem;">{{ number_format($stats['services'] ?? 0) }}</span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box shadow-sm" style="border-radius: 8px;">
      <span class="info-box-icon bg-info elevation-1" style="border-radius: 6px;">
        <i class="fas fa-newspaper"></i>
      </span>
      <div class="info-box-content">
        <span class="info-box-text text-muted font-weight-bold">Blogs</span>
        <span class="info-box-number" style="font-size: 1.4rem;">{{ number_format($stats['blogs'] ?? 0) }}</span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box shadow-sm" style="border-radius: 8px;">
      <span class="info-box-icon bg-purple elevation-1" style="border-radius: 6px;">
        <i class="fas fa-images"></i>
      </span>
      <div class="info-box-content">
        <span class="info-box-text text-muted font-weight-bold">Portfolios</span>
        <span class="info-box-number" style="font-size: 1.4rem;">{{ number_format($stats['portfolios'] ?? 0) }}</span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box shadow-sm" style="border-radius: 8px;">
      <span class="info-box-icon bg-teal elevation-1" style="border-radius: 6px;">
        <i class="fas fa-briefcase"></i>
      </span>
      <div class="info-box-content">
        <span class="info-box-text text-muted font-weight-bold">Open Jobs</span>
        <span class="info-box-number" style="font-size: 1.4rem;">{{ number_format($stats['open_jobs'] ?? 0) }}</span>
      </div>
    </div>
  </div>
</div>

<!-- Submissions & Engagement Metrics -->
<div class="row">
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('admin.enquiries.index') }}" class="text-reset text-decoration-none">
      <div class="info-box shadow-sm" style="border-radius: 8px;">
        <span class="info-box-icon bg-secondary elevation-1" style="border-radius: 6px;">
          <i class="fas fa-envelope-open-text"></i>
        </span>
        <div class="info-box-content">
          <span class="info-box-text text-muted font-weight-bold">Enquiries</span>
          <span class="info-box-number" style="font-size: 1.2rem;">{{ number_format($stats['enquiries'] ?? 0) }}</span>
        </div>
      </div>
    </a>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box shadow-sm" style="border-radius: 8px;">
      <span class="info-box-icon bg-warning elevation-1" style="border-radius: 6px;">
        <i class="fas fa-user-tie text-white"></i>
      </span>
      <div class="info-box-content">
        <span class="info-box-text text-muted font-weight-bold">Job Applications</span>
        <span class="info-box-number" style="font-size: 1.2rem;">{{ number_format($stats['applications'] ?? 0) }}</span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box shadow-sm" style="border-radius: 8px;">
      <span class="info-box-icon bg-success elevation-1" style="border-radius: 6px;">
        <i class="fas fa-paper-plane"></i>
      </span>
      <div class="info-box-content">
        <span class="info-box-text text-muted font-weight-bold">Subscribers</span>
        <span class="info-box-number" style="font-size: 1.2rem;">{{ number_format($stats['subscribers'] ?? 0) }}</span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box shadow-sm" style="border-radius: 8px;">
      <span class="info-box-icon bg-danger elevation-1" style="border-radius: 6px;">
        <i class="fas fa-comments"></i>
      </span>
      <div class="info-box-content">
        <span class="info-box-text text-muted font-weight-bold">Pending Comments</span>
        <span class="info-box-number" style="font-size: 1.2rem;">{{ number_format($stats['pending_comments'] ?? 0) }}</span>
      </div>
    </div>
  </div>
</div>

<!-- Recent Enquiries -->
<div class="row">
  <div class="col-12">
    <div class="card card-outline card-primary shadow-sm mb-4" style="border-radius: 8px;">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold mb-0">
          <i class="fas fa-envelope-open-text mr-2 text-primary"></i> Recent Enquiries
        </h3>
        <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-outline-primary">
          View All Enquiries
        </a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="bg-light">
              <tr>
                <th>Name</th>
                <th>Email / Phone</th>
                <th>Service</th>
                <th style="width: 120px;">Status</th>
                <th style="width: 160px;">Submitted</th>
                <th style="width: 80px;" class="text-right">View</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recentEnquiries ?? [] as $enquiry)
                @php
                  $badgeClass = match($enquiry->status) {
                    'new'         => 'badge-primary',
                    'in_progress' => 'badge-warning',
                    'contacted'   => 'badge-info',
                    'closed'      => 'badge-secondary',
                    default       => 'badge-light',
                  };
                @endphp
                <tr>
                  <td class="font-weight-bold">{{ $enquiry->name }}</td>
                  <td>
                    <div class="small">{{ $enquiry->email }}</div>
                    <div class="small text-muted">{{ $enquiry->phone }}</div>
                  </td>
                  <td>{{ $enquiry->service ?: '—' }}</td>
                  <td>
                    <span class="badge {{ $badgeClass }}">
                      {{ ucfirst(str_replace('_', ' ', $enquiry->status)) }}
                    </span>
                  </td>
                  <td class="small text-muted">
                    {{ ($enquiry->submitted_at ?? $enquiry->created_at)?->format('d M Y, h:i A') }}
                  </td>
                  <td class="text-right">
                    <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="btn btn-xs btn-info">
                      <i class="fas fa-eye"></i>
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center text-muted py-4">No enquiries received yet.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Adox API v1 Endpoint Reference -->
<div class="row">
  <div class="col-12">
    <div class="card card-outline card-primary shadow-sm" style="border-radius: 8px;">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold mb-0">
          <i class="fas fa-plug mr-2 text-primary"></i> Adox API v1 Endpoints
        </h3>
        <div>
          <span class="badge badge-light border mr-2">Base: <code>/api/v1</code></span>
          <a href="{{ url('/api/v1/health') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-external-link-alt mr-1"></i> Open API Health
          </a>
        </div>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="bg-light">
              <tr>
                <th style="width: 100px;">Method</th>
                <th style="width: 300px;">Endpoint</th>
                <th>Purpose</th>
                <th style="width: 110px;">Rate Limit</th>
                <th style="width: 150px;" class="text-right">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><span class="badge badge-success">GET</span></td>
                <td><code>/api/v1/health</code></td>
                <td>API health check</td>
                <td>Default</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-primary" onclick="exploreApi('GET', '/api/v1/health')">
                    <i class="fas fa-play mr-1"></i> Explore
                  </button>
                  <a href="{{ url('/api/v1/health') }}" target="_blank" rel="noopener" class="btn btn-xs btn-outline-secondary" title="Open in new tab">
                    <i class="fas fa-external-link-alt"></i>
                  </a>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-success">GET</span></td>
                <td><code>/api/v1/service-categories</code></td>
                <td>Active service categories with nested services</td>
                <td>Default</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-primary" onclick="exploreApi('GET', '/api/v1/service-categories')">
                    <i class="fas fa-play mr-1"></i> Explore
                  </button>
                  <a href="{{ url('/api/v1/service-categories') }}" target="_blank" rel="noopener" class="btn btn-xs btn-outline-secondary" title="Open in new tab">
                    <i class="fas fa-external-link-alt"></i>
                  </a>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-success">GET</span></td>
                <td><code>/api/v1/services</code></td>
                <td>List active services (filter by <code>category</code>, <code>featured</code>, <code>search</code>)</td>
                <td>Default</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-primary" onclick="exploreApi('GET', '/api/v1/services')">
                    <i class="fas fa-play mr-1"></i> Explore
                  </button>
                  <a href="{{ url('/api/v1/services') }}" target="_blank" rel="noopener" class="btn btn-xs btn-outline-secondary" title="Open in new tab">
                    <i class="fas fa-external-link-alt"></i>
                  </a>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-success">GET</span></td>
                <td><code>/api/v1/services/{slug}</code></td>
                <td>Single service detail with related services</td>
                <td>Default</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-primary" onclick="exploreApi('GET', '/api/v1/services/content-strategy')">
                    <i class="fas fa-play mr-1"></i> Explore
                  </button>
                  <a href="{{ url('/api/v1/services/content-strategy') }}" target="_blank" rel="noopener" class="btn btn-xs btn-outline-secondary" title="Open in new tab">
                    <i class="fas fa-external-link-alt"></i>
                  </a>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-success">GET</span></td>
                <td><code>/api/v1/portfolio-categories</code></td>
                <td>Active portfolio categories with nested items</td>
                <td>Default</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-primary" onclick="exploreApi('GET', '/api/v1/portfolio-categories')">
                    <i class="fas fa-play mr-1"></i> Explore
                  </button>
                  <a href="{{ url('/api/v1/portfolio-categories') }}" target="_blank" rel="noopener" class="btn btn-xs btn-outline-secondary" title="Open in new tab">
                    <i class="fas fa-external-link-alt"></i>
                  </a>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-success">GET</span></td>
                <td><code>/api/v1/portfolios</code></td>
                <td>List active portfolios (filter by <code>category</code>, <code>industry</code>, <code>featured</code>, <code>search</code>)</td>
                <td>Default</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-primary" onclick="exploreApi('GET', '/api/v1/portfolios')">
                    <i class="fas fa-play mr-1"></i> Explore
                  </button>
                  <a href="{{ url('/api/v1/portfolios') }}" target="_blank" rel="noopener" class="btn btn-xs btn-outline-secondary" title="Open in new tab">
                    <i class="fas fa-external-link-alt"></i>
                  </a>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-success">GET</span></td>
                <td><code>/api/v1/portfolios/{slug}</code></td>
                <td>Single portfolio case study detail</td>
                <td>Default</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-primary" onclick="exploreApi('GET', '/api/v1/portfolios/{slug}')">
                    <i class="fas fa-play mr-1"></i> Explore
                  </button>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-success">GET</span></td>
                <td><code>/api/v1/blogs/categories</code></td>
                <td>List active blog categories (alias: <code>/api/v1/blog/categories</code>)</td>
                <td>Default</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-primary" onclick="exploreApi('GET', '/api/v1/blogs/categories')">
                    <i class="fas fa-play mr-1"></i> Explore
                  </button>
                  <a href="{{ url('/api/v1/blogs/categories') }}" target="_blank" rel="noopener" class="btn btn-xs btn-outline-secondary" title="Open in new tab">
                    <i class="fas fa-external-link-alt"></i>
                  </a>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-success">GET</span></td>
                <td><code>/api/v1/blogs</code></td>
                <td>List published blog articles with filters &amp; pagination</td>
                <td>Default</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-primary" onclick="exploreApi('GET', '/api/v1/blogs')">
                    <i class="fas fa-play mr-1"></i> Explore
                  </button>
                  <a href="{{ url('/api/v1/blogs') }}" target="_blank" rel="noopener" class="btn btn-xs btn-outline-secondary" title="Open in new tab">
                    <i class="fas fa-external-link-alt"></i>
                  </a>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-success">GET</span></td>
                <td><code>/api/v1/blogs/{slug}</code></td>
                <td>Single blog article &amp; related posts</td>
                <td>Default</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-primary" onclick="exploreApi('GET', '/api/v1/blogs/{slug}')">
                    <i class="fas fa-play mr-1"></i> Explore
                  </button>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-success">GET</span></td>
                <td><code>/api/v1/blogs/{slug}/comments</code></td>
                <td>Approved comments for a blog article</td>
                <td>Default</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-primary" onclick="exploreApi('GET', '/api/v1/blogs/{slug}/comments')">
                    <i class="fas fa-play mr-1"></i> Explore
                  </button>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-success">GET</span></td>
                <td><code>/api/v1/careers</code></td>
                <td>Open job positions &amp; categories</td>
                <td>Default</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-primary" onclick="exploreApi('GET', '/api/v1/careers')">
                    <i class="fas fa-play mr-1"></i> Explore
                  </button>
                  <a href="{{ url('/api/v1/careers') }}" target="_blank" rel="noopener" class="btn btn-xs btn-outline-secondary" title="Open in new tab">
                    <i class="fas fa-external-link-alt"></i>
                  </a>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-primary">POST</span></td>
                <td><code>/api/v1/enquiries</code></td>
                <td>Contact page &amp; consultation popup enquiries</td>
                <td>10 / min</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-outline-primary" onclick="exploreApi('POST', '/api/v1/enquiries')">
                    <i class="fas fa-code mr-1"></i> Explore
                  </button>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-primary">POST</span></td>
                <td><code>/api/v1/career-applications</code></td>
                <td>Career application form with CV upload (PDF/DOC/DOCX)</td>
                <td>10 / min</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-outline-primary" onclick="exploreApi('POST', '/api/v1/career-applications')">
                    <i class="fas fa-code mr-1"></i> Explore
                  </button>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-primary">POST</span></td>
                <td><code>/api/v1/newsletter/subscribe</code></td>
                <td>Newsletter subscriptions</td>
                <td>10 / min</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-outline-primary" onclick="exploreApi('POST', '/api/v1/newsletter/subscribe')">
                    <i class="fas fa-code mr-1"></i> Explore
                  </button>
                </td>
              </tr>
              <tr>
                <td><span class="badge badge-primary">POST</span></td>
                <td><code>/api/v1/blog-comments</code></td>
                <td>Submit blog comment (moderated, defaults to pending)</td>
                <td>10 / min</td>
                <td class="text-right">
                  <button type="button" class="btn btn-xs btn-outline-primary" onclick="exploreApi('POST', '/api/v1/blog-comments')">
                    <i class="fas fa-code mr-1"></i> Explore
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="card-footer bg-white text-muted small">
        <i class="fas fa-info-circle mr-1"></i>
        Send <code>Accept: application/json</code> on all requests. Full contract documentation is in <code>docs/API.md</code>.
      </div>
    </div>
  </div>
</div>

<!-- API Explorer Modal -->
<div class="modal fade" id="apiExplorerModal" tabindex="-1" role="dialog" aria-labelledby="apiExplorerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="apiExplorerModalLabel">
          <i class="fas fa-terminal mr-2"></i> API Explorer
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="input-group mb-3">
          <div class="input-group-prepend">
            <span class="input-group-text font-weight-bold" id="apiExplorerMethod">GET</span>
          </div>
          <input type="text" class="form-control font-monospace" id="apiExplorerUrl" placeholder="/api/v1/health">
          <div class="input-group-append">
            <button class="btn btn-primary" type="button" id="apiExplorerSendBtn">
              <i class="fas fa-paper-plane mr-1"></i> Send
            </button>
            <button class="btn btn-outline-secondary" type="button" onclick="copyExplorerUrl()" title="Copy full URL">
              <i class="far fa-copy"></i>
            </button>
          </div>
        </div>

        <div id="apiExplorerPayloadGroup" class="form-group d-none">
          <label for="apiExplorerPayload" class="font-weight-bold small text-muted">Request JSON Payload</label>
          <textarea id="apiExplorerPayload" class="form-control font-monospace" rows="6"></textarea>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="small font-weight-bold text-muted">Response</span>
          <span id="apiExplorerStatus" class="badge badge-secondary">Ready</span>
        </div>
        <pre id="apiExplorerOutput" class="bg-dark text-light p-3 rounded mb-0" style="max-height: 400px; overflow: auto; font-size: 12px;">Click "Send" to inspect the response.</pre>
      </div>
    </div>
  </div>
</div>

@stop

@section('custom-scripts')
<script>
const samplePayloads = {
  '/api/v1/enquiries': {
    name: 'Test User',
    email: 'test@example.com',
    phone: '+91 98765 43210',
    service: 'SEO',
    message: 'Looking for digital marketing support.',
    page: '/contact'
  },
  '/api/v1/newsletter/subscribe': {
    email: 'reader@example.com',
    page: '/blogs'
  },
  '/api/v1/blog-comments': {
    name: 'Reader',
    email: 'reader@example.com',
    comment: 'Great article, thanks for sharing these insights!',
    blog_slug: 'sample-slug'
  },
  '/api/v1/career-applications': {
    note: 'Use multipart/form-data with fields: name, email, phone, role, experience, portfolio, cv (PDF/DOC/DOCX), message, consent=on'
  }
};

function exploreApi(method, path) {
  $('#apiExplorerMethod').text(method);
  $('#apiExplorerUrl').val(path);
  $('#apiExplorerStatus').removeClass().addClass('badge badge-secondary').text('Ready');
  $('#apiExplorerOutput').text('Click "Send" to inspect the response.');

  if (method === 'POST') {
    $('#apiExplorerPayloadGroup').removeClass('d-none');
    $('#apiExplorerPayload').val(JSON.stringify(samplePayloads[path] || {}, null, 2));
  } else {
    $('#apiExplorerPayloadGroup').addClass('d-none');
    $('#apiExplorerPayload').val('');
  }

  $('#apiExplorerModal').modal('show');

  if (method === 'GET' && !path.includes('{')) {
    runExplorerRequest();
  }
}

function runExplorerRequest() {
  const method = $('#apiExplorerMethod').text().trim();
  const path = $('#apiExplorerUrl').val().trim();
  const url = path.startsWith('http') ? path : window.location.origin + (path.startsWith('/') ? path : '/' + path);

  const options = {
    method: method,
    headers: { 'Accept': 'application/json' }
  };

  if (method === 'POST') {
    options.headers['Content-Type'] = 'application/json';
    options.body = $('#apiExplorerPayload').val();
  }

  $('#apiExplorerStatus').removeClass().addClass('badge badge-info').text('Loading...');
  $('#apiExplorerOutput').text('Fetching ' + url + ' ...');

  fetch(url, options)
    .then(async (res) => {
      const text = await res.text();
      let formatted = text;
      try {
        formatted = JSON.stringify(JSON.parse(text), null, 2);
      } catch (e) {}
      $('#apiExplorerStatus')
        .removeClass()
        .addClass('badge ' + (res.ok ? 'badge-success' : 'badge-danger'))
        .text(res.status + ' ' + res.statusText);
      $('#apiExplorerOutput').text(formatted);
    })
    .catch((err) => {
      $('#apiExplorerStatus').removeClass().addClass('badge badge-danger').text('Error');
      $('#apiExplorerOutput').text(String(err));
    });
}

function copyExplorerUrl() {
  const path = $('#apiExplorerUrl').val().trim();
  const url = path.startsWith('http') ? path : window.location.origin + (path.startsWith('/') ? path : '/' + path);
  navigator.clipboard?.writeText(url);
}

$('#apiExplorerSendBtn').on('click', runExplorerRequest);
</script>
@stop
