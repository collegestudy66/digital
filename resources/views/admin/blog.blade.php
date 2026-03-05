<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Clicknix Admin </title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">
    <!-- Bootstrap CSS-->
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/bootstrap/css/bootstrap.min.css') }} ">
    <!-- Font Awesome CSS-->
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/font-awesome/css/font-awesome.min.css') }}">
    <!-- Custom Font Icons CSS-->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/font.css') }}">
    <!-- Google fonts - Muli-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Muli:300,400,700">
    <!-- theme stylesheet-->
    <link rel="stylesheet" href=" {{ asset('assets/admin/css/style.default.css') }}" id="theme-stylesheet">
    <!-- Custom stylesheet - for your changes-->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/custom.css') }} ">
    <!-- Favicon-->
    <link rel="shortcut icon" href="{{ asset('assets/admin/img/favicon.ico') }} ">
   <style>
    .notify {
        z-index: 9999 !important;
        position: fixed !important;
    }
</style>
    @notifyCss
  </head>
  <body>
    <header class="header">
      <nav class="navbar navbar-expand-lg">
        <div class="container-fluid d-flex align-items-center justify-content-between">
          <div class="navbar-header">
            <!-- Navbar Header--><a href="index.html" class="navbar-brand">
              <div class="brand-text brand-big visible text-uppercase"><strong class="text-primary">clicknix</strong><strong>Admin</strong></div>
              <div class="brand-text brand-sm"><strong class="text-primary">CN</strong><strong>A</strong></div></a>
            <!-- Sidebar Toggle Btn-->
            <button class="sidebar-toggle"><i class="fa fa-long-arrow-left"></i></button>
          </div>
          <div class="right-menu list-inline no-margin-bottom">
            <div class="list-inline-item dropdown">
              <div aria-labelledby="navbarDropdownMenuLink1" class="dropdown-menu messages"><a href="#" class="dropdown-item message d-flex align-items-center">
                  <div class="profile"><img src="img/avatar-3.jpg" alt="..." class="img-fluid">
                    <div class="status online"></div>
                  </div>
                  <div class="content">   <strong class="d-block">Nadia Halsey</strong><span class="d-block">lorem ipsum dolor sit amit</span><small class="date d-block">9:30am</small></div></a><a href="#" class="dropdown-item message d-flex align-items-center">
                  <div class="profile"><img src="img/avatar-2.jpg" alt="..." class="img-fluid">
                    <div class="status away"></div>
                  </div>
                  <div class="content">   <strong class="d-block">Peter Ramsy</strong><span class="d-block">lorem ipsum dolor sit amit</span><small class="date d-block">7:40am</small></div></a><a href="#" class="dropdown-item message d-flex align-items-center">
                  <div class="profile"><img src="img/avatar-1.jpg" alt="..." class="img-fluid">
                    <div class="status busy"></div>
                  </div>
                  <div class="content">   <strong class="d-block">Sam Kaheil</strong><span class="d-block">lorem ipsum dolor sit amit</span><small class="date d-block">6:55am</small></div></a><a href="#" class="dropdown-item message d-flex align-items-center">

                  <div class="content">   <strong class="d-block">Sara Wood</strong><span class="d-block">lorem ipsum dolor sit amit</span><small class="date d-block">10:30pm</small></div></a><a href="#" class="dropdown-item text-center message"> <strong>See All Messages <i class="fa fa-angle-right"></i></strong></a></div>
            </div>
            <!-- Tasks-->

            <!-- Tasks end-->
            <!-- Megamenu-->
            <div class="list-inline-item dropdown menu-large text-light">Welcome {{Auth::user()->name}}
            </div>
            <!-- Megamenu end     -->
            <!-- Log out               -->
            <div class="list-inline-item text-white logout "><a id="logout" href="{{route('admin.logout')}}" class="nav-link">Logout <i class="icon-logout"></i></a></div>
          </div>
        </div>
      </nav>
    </header>
    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      <nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="img/avatar-6.jpg" alt="..." class="img-fluid rounded-circle"></div>
          <div class="title">
            <h1 class="h5">Mark Stephen</h1>
            <p>Web Designer</p>
          </div>
        </div>
        <!-- Sidebar Navidation Menus-->
        <ul class="list-unstyled">
                <li class="active text-white"><a href="index.html"> <i class="icon-home"></i>Dashboard </a></li>
                <li><a href="#exampledropdownDropdown"
                aria-expanded="false" data-toggle="collapse" class="text-white">
                     <i class="icon-windows" ></i>Main Menu</a>
                  <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                    <li><a href="{{route('admin.blog')}}" class="text-white">Blog</a></li>
                    <li><a href="#" class="text-white">Users</a></li>
                    <li><a href="#" class="text-white">Enquiry</a></li>
                  </ul>
                </li>
                <li><a href="{{route('admin.logout')}}" class="text-white"> <i class="icon-logout"></i>Login page </a></li>
      </nav>
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
            <h2 class="h5 no-margin-bottom text-white">Dashboard</h2>
          </div>
        </div>
         <section class="no-padding-top">
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-12">
                <div class="block">
                  <div class="title"><strong class="d-block">Blog Details</strong><span class="d-block">Lorem ipsum dolor sit amet consectetur.</span></div>
                  <div class="block-body">
                    <form method="POST" action="{{route('blog.store')}}" enctype="multipart/form-data">
                      @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label class="form-control-label">Title </label>
                                     <input type="text" name="blog_title" placeholder="Title" class="form-control">
                                </div>
                            </div>
                          <div class="col-md-4">
                                <div class="form-group">
                                     <label class="form-control-label">Meta Image URL</label>
                                     <input type="text" name="meta_img_url" placeholder="Title" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label class="form-control-label">Published On</label>
                                     <input type="date" name="publish_date" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label class="form-control-label">Meta Title </label>
                                     <input type="text" name="meta_title" placeholder="Title" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label class="form-control-label">Latest Post Image URL</label>
                                     <input type="file" name="post_image" placeholder="Description" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label class="form-control-label">Meta Keyword</label>
                                     <input type="text" name="meta_keyword" class="form-control">
                                </div>
                            </div>
                        </div>
                         <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                     <label class="form-control-label">Blog Description</label>
                                      <textarea name="blog_description" class="form-control" placeholder="Description" rows="4"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                     <label class="form-control-label">Meta Description</label>
                                      <textarea name="meta_description" class="form-control" placeholder="Description" rows="4"></textarea>
                                </div>
                            </div>
                        </div>
                      <div class="form-group">
                        <input type="submit" value="add blog" class="btn btn-primary">
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <footer class="footer">
          <div class="footer__block block no-margin-bottom">
            <div class="container-fluid text-center">
              <!-- Please do not remove the backlink to us unless you support us at https://bootstrapious.com/donate. It is part of the license conditions. Thank you for understanding :)-->
               <p class="no-margin-bottom">2026 &copy;  Copyright Clicknix. All rights reserved.</p>
            </div>
          </div>
        </footer>
      </div>
    </div>
    <!-- JavaScript files-->
    <script src="{{ asset('assets/admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/popper.js/umd/popper.min.js') }}"> </script>
    <script src="{{ asset('assets/admin/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/jquery.cookie/jquery.cookie.js') }}"> </script>
    <script src="{{ asset('assets/admin/vendor/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/charts-home.js') }}"></script>
    <script src="{{ asset('assets/admin/js/front.js') }} "></script>
    <script>
    setTimeout(function() {
        $('.notify').fadeOut('slow');
    }, 3000);
   </script>
   @notifyJs
  <x-notify::notify />
  </body>
</html>
