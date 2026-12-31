<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ url('admin') }}" class="brand-link px-3">
        <img src="{{ asset('assets-admin/logo_white.png') }}" alt="{{ config('app.name', 'Adox Global') }}" style="max-height: 36px; width: auto; max-width: 140px; vertical-align: middle;">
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

          <!-- API Content Management -->
          <li class="nav-header">API CONTENT</li>

          <!-- Services Management -->
          <li class="nav-item {{ request()->is('admin/service*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->is('admin/service*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-concierge-bell"></i>
              <p>
                Services
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('admin.service-categories.index') }}" class="nav-link {{ request()->is('admin/service-categories*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-success"></i>
                  <p>Categories</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->is('admin/services*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-info"></i>
                  <p>All Services</p>
                </a>
              </li>
            </ul>
          </li>

          <!-- Portfolios Management -->
          <li class="nav-item {{ request()->is('admin/portfolio*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->is('admin/portfolio*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-images"></i>
              <p>
                Portfolios
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('admin.portfolio-categories.index') }}" class="nav-link {{ request()->is('admin/portfolio-categories*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-success"></i>
                  <p>Categories</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.portfolios.index') }}" class="nav-link {{ request()->is('admin/portfolios*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-info"></i>
                  <p>All Portfolios</p>
                </a>
              </li>
            </ul>
          </li>

          <!-- Blogs / Articles -->
          <li class="nav-item {{ request()->is('admin/insights*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->is('admin/insights*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-newspaper"></i>
              <p>
                Blogs
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('admin.insights.articles.index') }}" class="nav-link {{ request()->is('admin/insights/articles*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-info"></i>
                  <p>Articles</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.insights.categories.index') }}" class="nav-link {{ request()->is('admin/insights/categories*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-success"></i>
                  <p>Categories</p>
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
                <a href="{{ route('admin.careers.applications.index') }}" class="nav-link {{ request()->is('admin/careers/applications*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon text-warning"></i>
                  <p>Applications</p>
                </a>
              </li>
            </ul>
          </li>

          <!-- Submissions -->
          <li class="nav-header">SUBMISSIONS</li>
          @php
            $newEnquiriesCount = \Illuminate\Support\Facades\Schema::hasTable('enquiries')
              ? \App\Models\Enquiry::where('status', 'new')->count()
              : 0;
          @endphp
          <li class="nav-item">
            <a href="{{ route('admin.enquiries.index') }}" class="nav-link {{ request()->is('admin/enquiries*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-envelope-open-text"></i>
              <p>
                Enquiries
                @if($newEnquiriesCount > 0)
                  <span class="right badge badge-primary">{{ $newEnquiriesCount }}</span>
                @endif
              </p>
            </a>
          </li>

          <!-- Divider -->
          <li class="nav-header">ACCOUNT</li>

          <!-- Two-Factor Auth -->
          <li class="nav-item">
            <a href="{{ route('admin.two-factor.show') }}" class="nav-link {{ request()->is('admin/two-factor*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-shield-alt"></i>
              <p>Two-Factor Auth</p>
            </a>
          </li>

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
