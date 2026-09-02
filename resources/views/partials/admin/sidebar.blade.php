<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ url('admin') }}" class="brand-link px-3">
        <img src="{{ asset('assets-admin/logo_white.svg') }}" alt="{{ config('app.name', 'CRI') }}" style="max-height: 36px; width: auto; max-width: 140px; vertical-align: middle;">
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

      <!-- Sidebar user panel -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('assets-admin/dist/img/user2-160x160.jpg') }}"
               class="img-circle elevation-2"
               alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ auth()->user()->name ?? 'Admin' }}</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column"
            data-widget="treeview"
            role="menu"
            data-accordion="false">

          <!-- Dashboard -->
          <li class="nav-item">
            <a href="{{ url('admin') }}" class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <!-- CMS Pages Management -->
          <li class="nav-header">CMS</li>
          <li class="nav-item">
            <a href="{{ route('admin.pages.index') }}" class="nav-link {{ request()->is('admin/pages*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-file-alt"></i>
              <p>Pages Management</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.capabilities.index') }}" class="nav-link {{ request()->is('admin/capabilities*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-cogs"></i>
              <p>Capabilities</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.hero-slides.index') }}" class="nav-link {{ request()->is('admin/hero-slides*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-images"></i>
              <p>Hero Slides</p>
            </a>
          </li>
          
          <!-- Careers Management -->
          <li class="nav-item {{ request()->is('admin/careers*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->is('admin/careers*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-briefcase"></i>
              <p>
                Careers
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('admin.careers.jobs.index') }}" class="nav-link {{ request()->is('admin/careers/jobs*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-info"></i>
                  <p>Job Posts</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.careers.categories.index') }}" class="nav-link {{ request()->is('admin/careers/categories*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-success"></i>
                  <p>Categories</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.careers.resources.index') }}" class="nav-link {{ request()->is('admin/careers/resources*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-warning"></i>
                  <p>Resources</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.careers.contacts.index') }}" class="nav-link {{ request()->is('admin/careers/contacts*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-danger"></i>
                  <p>Contact Info</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.careers.banners.index') }}" class="nav-link {{ request()->is('admin/careers/banners*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-primary"></i>
                  <p>Career Banner</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.careers.applications.index') }}" class="nav-link {{ request()->is('admin/careers/applications*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-secondary"></i>
                  <p>Applications</p>
                </a>
              </li>
            </ul>
          </li>

          <!-- Contact Management -->
          <li class="nav-item {{ request()->is('admin/contact*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->is('admin/contact*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-envelope"></i>
              <p>
                Contact Us
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('admin.contact.details.index') }}" class="nav-link {{ request()->is('admin/contact/details*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-danger"></i>
                  <p>Contact Details</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.contact.submissions.index') }}" class="nav-link {{ request()->is('admin/contact/submissions*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-primary"></i>
                  <p>Submissions</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.contact.inquiry-types.index') }}" class="nav-link {{ request()->is('admin/contact/inquiry-types*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-info"></i>
                  <p>Inquiry Types</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.contact.job-titles.index') }}" class="nav-link {{ request()->is('admin/contact/job-titles*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-success"></i>
                  <p>Job Titles</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.contact.industries.index') }}" class="nav-link {{ request()->is('admin/contact/industries*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-warning"></i>
                  <p>Industries</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.contact.revenue-ranges.index') }}" class="nav-link {{ request()->is('admin/contact/revenue-ranges*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-secondary"></i>
                  <p>Revenue Ranges</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.contact.employee-ranges.index') }}" class="nav-link {{ request()->is('admin/contact/employee-ranges*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-light"></i>
                  <p>Employee Ranges</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.contact.countries.index') }}" class="nav-link {{ request()->is('admin/contact/countries*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-info"></i>
                  <p>Countries</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.contact.resources.index') }}" class="nav-link {{ request()->is('admin/contact/resources*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-success"></i>
                  <p>Sidebar Resources</p>
                </a>
              </li>
            </ul>
          </li>

          <!-- Insights Management -->
          <li class="nav-item {{ request()->is('admin/insights*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->is('admin/insights*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-lightbulb"></i>
              <p>
                Insights Management
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('admin.insights.articles.index') }}" class="nav-link {{ request()->is('admin/insights/articles*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-info"></i>
                  <p>Articles / Posts</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.insights.categories.index') }}" class="nav-link {{ request()->is('admin/insights/categories*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-success"></i>
                  <p>Categories</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.insights.industries.index') }}" class="nav-link {{ request()->is('admin/insights/industries*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-warning"></i>
                  <p>Industries</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.insights.roles.index') }}" class="nav-link {{ request()->is('admin/insights/roles*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-danger"></i>
                  <p>Roles</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.insights.tags.index') }}" class="nav-link {{ request()->is('admin/insights/tags*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-primary"></i>
                  <p>Tags</p>
                </a>
              </li>
            </ul>
          </li>

          <!-- Divider -->
          <li class="nav-header">ACCOUNT</li>

          <!-- Logout -->
          <li class="nav-item">
            <a href="#" class="nav-link"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->

    </div>
    <!-- /.sidebar -->
</aside>
