@include('partials.admin.header')
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper" id="app">
  <!-- Navbar -->
  @include('partials.admin.navbar')
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
@include('partials.admin.sidebar')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
 <div class="content-header">
      <div class="container-fluid">
        @yield('pageheader')
      </div><!-- /.container-fluid -->
    </div>
    @yield('messages')
    <audio id="success-audio">
        <source src="{{asset('assets/audio/success.ogg?v=54')}}" type="audio/ogg">
        <source src="{{asset('assets/audio/success.mp3?v=54')}}" type="audio/mpeg">
      </audio>
      <audio id="error-audio">
        <source src="{{asset('assets/audio/error.ogg?v=54')}}" type="audio/ogg">
        <source src="{{asset('assets/audio/error.mp3?v=54')}}" type="audio/mpeg">    
      </audio>
      <audio id="warning-audio">
        <source src="{{asset('assets/audio/warning.ogg?v=54')}}" type="audio/ogg">
        <source src="{{asset('assets/audio/varning.mp3?v=54')}}" type="audio/mpeg">
      </audio>
    @if(Session::has('success'))
    <script>
var audio = document.getElementById("error-audio");
            if (audio !== undefined) {
                audio.play();
            }       </script>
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
      <div class="container-fluid" >
      <router-view></router-view>
      <vue-progress-bar></vue-progress-bar>
   @yield('content')
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
 @include('partials.admin.footer')
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
@include('partials.admin.scripts')
@yield('custom-scripts')

</body>
</html>
