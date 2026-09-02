@include('partials/admin.header')
<body class="hold-transition layout-top-nav">
<div class="wrapper">
 
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
 <div class="content-header">
      <div class="container-fluid">
        @yield('pageheader')
      </div><!-- /.container-fluid -->
    </div>
    @yield('messages')
    @if(Session::has('success'))
    <div class="content-header">
      <div class="container-fluid">
    <div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Alert!</h5>
                 {{Session::get('success')}}
                </div>
</div>
</div>
    @endif
    @if(Session::has('error'))
    <div class="content-header">
      <div class="container-fluid">
    <div class="alert alert-danger alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5><i class="icon fas fa-check"></i> Alert!</h5>
                 {{Session::get('error')}}
                </div>
</div>
</div>
    @endif
    @if (count($errors) > 0)
    <div class="content-header">
        <div class="container-fluid">
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-check"></i> Alert!</h5>
                <strong>Whoops!</strong> There were some problems ith your input.

                <ul>

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>
          </div>
        </div>
        @endif
    <!-- /.content-header -->
     <!-- Main content -->
     <section class="content">
      <div class="container-fluid">
   @yield('content')
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
@include('partials/admin.scripts')
@yield('custom-scripts')

</body>
</html>
