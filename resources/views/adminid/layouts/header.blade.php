<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    
    <title>School Id Card</title>
    <!-- ================= Favicon ================== -->
    <!-- Standard -->
     <link rel="icon" type="image/x-icon" href="{{ url('public/front/banner/logo.png') }}">
     <link rel="apple-touch-icon"  sizes="144x144" type="image/x-icon" href="{{ url('public/front/banner/logo.png') }}">
     <link rel="pple-touch-icon" type="image/x-icon" sizes="114x114" href="{{ url('public/front/banner/logo.png') }}">
     <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="{{ url('public/front/banner/logo.png') }}">
     <link rel="apple-touch-icon" type="57x57" sizes="72x72" href="{{ url('public/front/banner/logo.png') }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
    <!-- Styles -->
    <link href="{{ url('public/admin/css/lib/calendar2/pignose.calendar.min.css') }}" rel="stylesheet">
    <link href="{{ url('public/admin/css/lib/chartist/chartist.min.css') }}" rel="stylesheet">
    <!-- <link href="{{ url('public/admin/css/lib/font-awesome.min.css') }}" rel="stylesheet"> -->
    <link href="{{ url('public/admin/css/lib/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ url('public/admin/css/lib/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ url('public/admin/css/lib/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ url('public/admin/css/lib/weather-icons.css') }}" rel="stylesheet" />
    <link href="{{ url('public/admin/css/lib/menubar/sidebar.css') }}" rel="stylesheet">
    <link href="{{ url('public/admin/css/lib/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('public/admin/css/lib/helper.css') }}" rel="stylesheet">
    <link href="{{ url('public/admin/css/style.css') }}" rel="stylesheet">
</head>

<body>

    <div class="sidebar sidebar-hide-to-small sidebar-shrink sidebar-gestures">
        <div class="nano">
            <div class="nano-content">
                <ul>
                    <div class="logo"><a href="admincategory">
                        <span>JTECH MEDIA</span></a></div>
                    <li class="label">Main</li>

                    @if(Auth::user()->userrole =='staff' || Auth::user()->userrole =='scl' || Auth::user()->userrole =='stu')
                    <li><a href="{{url('adminid/dashboard')}}"><i class="ti-home"></i>Dashboard</a></li>
                    <li><a href="{{url('sclidcardview')}}"><i class="ti-home"></i>ID Card View</a></li>
                    @else

                    <li><a href="{{url('adminid/dashboard')}}"><i class="ti-home"></i>Dashboard</a></li>
                    <li><a href="{{url('idcardmodel')}}"><i class="fa-solid fa-list-check"></i>ID Card Model Generate</a></li>
                    <li><a href="{{url('schoolreg')}}"><i class="ti-home"></i>School Register</a></li>
                    <li><a href="{{url('schoolreglist')}}"><i class="ti-home"></i>School Register List</a></li>
                    <li><a href="{{url('idcardgenerate')}}"><i class="ti-home"></i>Id Card Generate</a></li>
                    <li><a href="{{url('idcardview')}}"><i class="ti-home"></i>Id Card Details</a></li>
                    <li><a href="{{url('staffreg')}}"><i class="ti-home"></i>Staff Register</a></li>
                    <li><a href="{{url('adminmstuenable')}}"><i class="ti-home"></i>ID Card Correction Details</a></li>
                    @endif
                    <li><a href="{{url('logoutuser')}}"><i class="ti-close"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
    <!-- /# sidebar -->

    <div class="header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="float-left">
                        <div class="hamburger sidebar-toggle">
                            <span class="line"></span>
                            <span class="line"></span>
                            <span class="line"></span>
                        </div>
                    </div>
                    <div class="float-right">

                        <div class="dropdown dib">
                            <div class="header-icon" data-toggle="dropdown">
                                <span class="user-avatar">John
                                    <i class="ti-angle-down f-s-10"></i>
                                </span>
                                <div class="drop-down dropdown-profile dropdown-menu dropdown-menu-right">
                                   
                                    <div class="dropdown-content-body">
                                        <ul>
                                           <!--  <li>
                                                <a href="#">
                                                    <i class="ti-user"></i>
                                                    <span>Profile</span>
                                                </a>
                                            </li> -->
                                            <li>
                                                <a href="logoutuser">
                                                    <i class="ti-power-off"></i>
                                                    <span>Logout</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
