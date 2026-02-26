<!DOCTYPE html>
<html lang="en" class="loading">
<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="description" content="">
		<meta name="keywords" content="">
		<meta name="author" content="">
		<title>PSN COLLEGE OF NURSHING </title>
		<link rel="apple-touch-icon" sizes="60x60" href="{{url('public/clg/app-assets/img/ico/apple-icon-60.html')}}">
		<link rel="apple-touch-icon" sizes="76x76" href="{{url('public/clg/app-assets/img/ico/apple-icon-76.html')}}">
		<link rel="apple-touch-icon" sizes="120x120" href="{{url('public/clg/app-assets/img/ico/apple-icon-120.html')}}">
		<link rel="apple-touch-icon" sizes="152x152" href="{{url('public/clg/app-assets/img/ico/apple-icon-152.html')}}">
		<link rel="shortcut icon" type="image/x-icon" href="{{url('public/clg/app-assets/img/ico/favicon.ico')}}">
		<link rel="shortcut icon" type="image/png" href="{{url('public/clg/app-assets/img/ico/favicon-32.png')}}">
		<meta name="csrf-token" id="csrf-token" content="{{ csrf_token() }}">
		
		<meta name="apple-mobile-web-app-capable" content="yes">
		<meta name="apple-touch-fullscreen" content="yes">
		<meta name="apple-mobile-web-app-status-bar-style" content="default">
		<link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500,700,900|Montserrat:300,400,500,600,700,800,900" rel="stylesheet">
		<!-- BEGIN VENDOR CSS-->
		<!-- font icons-->
		<link rel="stylesheet" type="text/css" href="{{url('public/clg/app-assets/fonts/feather/style.min.css') }}">
		<link rel="stylesheet" type="text/css" href="{{url('public/clg/app-assets/fonts/simple-line-icons/style.css') }}">
		<link rel="stylesheet" type="text/css" href="{{url('public/clg/app-assets/fonts/font-awesome/css/font-awesome.min.css') }}">
		<link rel="stylesheet" type="text/css" href="{{url('public/clg/app-assets/vendors/css/perfect-scrollbar.min.css') }}">
		<link rel="stylesheet" type="text/css" href="{{url('public/clg/app-assets/vendors/css/prism.min.css') }}">
		<link rel="stylesheet" type="text/css" href="{{url('public/clg/app-assets/vendors/css/chartist.min.css') }}">
		<link rel="stylesheet" type="text/css" href="{{url('public/clg/app-assets/vendors/css/fullcalendar.min.css') }}">
		<link rel="stylesheet" type="text/css" href="{{url('public/clg/app-assets/vendors/css/tables/datatable/datatables.min.css') }}">
		<!-- END VENDOR CSS-->
		<!-- BEGIN APEX CSS-->
		<link rel="stylesheet" type="text/css" href="{{url('public/clg/app-assets/css/app.css') }}">
		<!-- END APEX CSS-->
		<!-- BEGIN Page Level CSS-->
		<!-- END Page Level CSS-->
		<!-- BEGIN Custom CSS-->
		<link rel="stylesheet" type="text/css" href="{{url('public/clg/app-assets/css/style.css') }}">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

		<!-- END Custom CSS-->
	</head>
	<body data-col="2-columns" class=" 2-columns ">
		<!-- ////////////////////////////////////////////////////////////////////////////-->
		<div class="wrapper">
			<!-- main menu-->
			<!--.main-menu(class="{menuColor} {menuOpenType}", class=(menuShadow == true ? 'menu-shadow' : ''))-->
			<div data-active-color="white" data-background-color="man-of-steel" data-image="{{url('public/clg/app-assets/img/sidebar-bg/08.jpg')}}" class="app-sidebar">
				<!-- main menu header-->
				<!-- Sidebar Header starts-->
				<div class="sidebar-header">
					<div class="logo clearfix"><a href="{{url('dashboard')}}" class="logo-text float-left">
							<div class="logo-img">
								<!-- <img src="https://png.icons8.com/color/50/000000/students.png"/> -->
							</div><span class="text align-middle">CMS</span></a><a id="sidebarToggle" href="javascript:;" class="nav-toggle d-none d-sm-none d-md-none d-lg-block"><i data-toggle="expanded" class="ft-toggle-right toggle-icon"></i></a><a id="sidebarClose" href="javascript:;" class="nav-close d-block d-md-block d-lg-none d-xl-none"><i class="ft-x"></i></a>
					</div>
				</div>
				<!-- Sidebar Header Ends-->
				<!-- / main menu header-->
				 <!-- main menu content-->
				<div class="sidebar-content">
					<div class="nav-container">            
						<ul id="main-menu-navigation" data-menu="menu-navigation" class="navigation navigation-main"> 
							<!--li>
									 <a>
										<form role="search" class="navbar-form navbar-right mt-1">
											<div class="position-relative has-icon-right">
												<input type="text" placeholder="Search" class="form-control"/ style="background-color: transparent; margin: 0 5px 0 5px; color: fff;" >
												<div class="form-control-position" style="right: -8px;"><i class="ft-search"></i></div>
											</div>
										</form>
									</a>
							</li-->
							<li @if(request()->path() =='dashboard') class="active" @endif><a href="{{url('dashboard')}}"><i class="fa fa-tachometer "></i><span data-i18n="" class="menu-title">Dashboard</span></a>
							</li>
							<li class="has-sub nav-item @if(request()->path() =='admit_student' || request()->path() =='student_info' || request()->path() =='student_promotion') open @endif"><a href="#">
								<i class="fa-solid fa-user-graduate"></i>
								<span data-i18n="" class="menu-title">Student</span></a>
								<ul class="menu-content">
									<li @if(request()->path() =='admit_student') class='active' @endif><a href="{{url('admit_student')}}" class="menu-item">Admit Student</a>
									</li>
									<li @if(request()->path() =='student_info') class='active' @endif><a href="{{url('student_info')}}" class="menu-item">Student Info</a>
									</li>
								  <!-- <li><a href="student_marksheet.html" class="menu-item">Student Marksheet</a>
									</li> -->
									<li @if(request()->path() =='student_promotion') class='active' @endif><a href="{{url('student_promotion')}}" class="menu-item">Student Promtion</a>
									</li>
								</ul>
							</li>
							 <li class="nav-item @if(request()->path() =='manage_teacher') active @endif"><a href="{{url('manage_teacher')}}">
							 <i class="fa-solid fa-chalkboard-user"></i>
								<span data-i18n="" class="menu-title">Teacher</span></a>
							</li>
							<li class="nav-item @if(request()->path() =='class_details') active @endif"><a href="{{url('class_details')}}">
								<i class="fa-solid fa-chalkboard fa-2x text-primary"></i><span data-i18n="" class="menu-title">Class</span></a>
							</li>
							<li class="nav-item  @if(request()->path() =='view_syllabus') active @endif"><a href="{{url('view_syllabus')}}"><i class="fa fa-users"></i><span data-i18n="" class="menu-title">Academic Syllabus</span></a>
							</li>  
							<li class="nav-item  @if(request()->path() =='class_routinelist') active @endif"><a href="{{url('class_routinelist')}}">
								<i class="fa fa-spinner"></i><span data-i18n="" class="menu-title">Class Routine</span></a>
							</li>  
							 <li class="has-sub nav-item @if(request()->path() =='student_attendance' || request()->path() =='viewstud_attendance' || request()->path() =='getviewoveratt' || request()->path() =='teacher_attendance' || request()->path() =='manage_attendance_teacher') open @endif"><a href="#"><i class="fa fa-calendar-check-o"></i><span data-i18n="" class="menu-title">Attendance</span></a>
								<ul class="menu-content">                 
									<li class="has-sub nav-item @if(request()->path() =='student_attendance' || request()->path() =='viewstud_attendance' || request()->path() =='getviewoveratt') open @endif"><a href="#" class="menu-item">Student</a>
										<ul class="menu-content">                 
											<li class="nav-item @if(request()->path() =='student_attendance') active @endif"><a href="{{url('student_attendance')}}" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Enter</span></a>
											</li>
											<li class="nav-item @if(request()->path() =='viewstud_attendance') active @endif"><a href="{{url('viewstud_attendance')}}" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">View</span></a>
											<li class="nav-item @if(request()->path() =='getviewoveratt') active @endif"><a href="{{url('getviewoveratt')}}" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Sem View</span></a>
											</li>
										</ul>
									</li>
									<li class="has-sub nav-item @if(request()->path() =='teacher_attendance' || request()->path() =='manage_attendance' || request()->path() =='manage_attendance_teacher') open @endif"><a href="#" class="menu-item">Teacher</a>
										<ul class="menu-content">                 
											<li class="nav-item  @if(request()->path() =='teacher_attendance') active @endif"><a href="{{url('teacher_attendance')}}" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Enter</span></a>
											</li>
											<li class="nav-item  @if(request()->path() =='manage_attendance') active @endif"><a href="{{url('manage_attendance')}}" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">View</span></a>
											<li class="nav-item  @if(request()->path() =='manage_attendance_teacher') active @endif"><a href="{{url('manage_attendance_teacher')}}" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Monthly View</span></a>
											</li>
										</ul>
									</li>
									<!-- <li><a href="employee_attendance.html" class="menu-item">Employee</a>
									</li>  -->
								</ul>
							</li> 
							<li class="has-sub nav-item @if(request()->path() =='weekly_exam' || request()->path() =='view_exam') open @endif"><a href="#"><i class="ft-edit"></i><span data-i18n="" class="menu-title">Exam</span></a>
								<ul class="menu-content">
									<li @if(request()->path() =='weekly_exam') class='active' @endif><a href="{{url('weekly_exam')}}" class="menu-item">Exam</a>
									</li>
									 <li @if(request()->path() =='view_exam') class='active' @endif><a href="{{url('view_exam')}}" class="menu-item">View Exam</a>
									</li>
								</ul>
							</li>
						
							<li class="has-sub nav-item "><a href="#"><i class="fa fa-money"></i><span data-i18n="" class="menu-title">Payment</span></a>
								<ul class="menu-content">
									<li @if(request()->path() =='type_fees') class='active' @endif><a href="{{url('type_fees')}}" class="menu-item">Type of fees</a>
									</li>
									<li @if(request()->path() =='assign_fees') class='active' @endif><a href="{{url('assign_fees')}}" class="menu-item">Assign fees</a>
									</li>
									<li @if(request()->path() =='stud_pay') class='active' @endif><a href="{{url('stud_pay')}}" class="menu-item">Student Payment</a>
									</li>   
									<li @if(request()->path() =='stud_pay_dets') class='active' @endif><a href="{{url('stud_pay_dets')}}" class="menu-item">Student Payment Details</a>
									<li @if(request()->path() =='expense') class='active' @endif><a href="{{url('expense')}}" class="menu-item">Expense</a>
									</li>                  
								</ul>
							</li>
							<li class="has-sub nav-item @if(request()->path() =='hostel_list' || request()->path() =='student_hostel') open @endif">
							<a href="#"><i class="fa fa-home"></i><span data-i18n="" class="menu-title">Hostel </span></a>
								<ul class="menu-content">
									<li @if(request()->path() =='hostel_list') class='active' @endif><a href="{{url('hostel_list')}}" class="menu-item">Add Hostel</a>
									</li>
									<li @if(request()->path() =='student_hostel') class='active' @endif>
										<a href="{{url('student_hostel')}}" class="menu-item"> Student Hostel</a>
									</li>
								</ul>
							</li>
							<li class=" nav-item @if(request()->path() =='add_transport') active @endif"><a href="{{url('add_transport')}}"><i class="fa fa-file-text-o"></i><span data-i18n="" class="menu-title">Transport</span></a>
							<li class=" nav-item"><a href="{{url('logoutuser')}}"><i class="fa fa-file-text-o"></i><span data-i18n="" class="menu-title">logout</span></a>
							</li> 
								<!--    <li class="has-sub nav-item"><a href="#"><i><img src="https://png.icons8.com/metro/20/ffffff/library.png"></i><span data-i18n="" class="menu-title">Library</span></a>
								<ul class="menu-content">
									<li class=""><a href="manage_library_books.html" class="menu-item">Loading Book</a>                    
									</li>
									<li class="has-sub"><a href="#" class="menu-item">Requesting Book</a>
										<ul class="menu-content">
											<li class="has-sub"><a href="#" class="menu-item">Add</a>
											 <ul class="menu-content">
												 <li><a href="add_book_request.html" class="menu-item">Book Request</a>
												 </li>
												 <li><a href="add_borrow_book.html" class="menu-item">Borrow Book</a>
												 </li>
												 <li><a href="add_return_book.html" class="menu-item">Return Book</a>
												 </li>
												 <li><a href="add_unreturn_book.html" class="menu-item">Unreturn Book</a>
												 </li>
											 </ul>
											</li>
											<li><a href="view_library_books.html" class="menu-item">View</a>
											</li>
										</ul>
									</li>
								</ul>
							</li> -->
							<!--  <li class=" nav-item"><a href="noticeboard_list.html"><i class="fa fa-file-text-o"></i><span data-i18n="" class="menu-title">Notice Board</span></a>
							</li> 
							 <li class=" nav-item"><a href="noticeboard_list.html"><i class="fa fa-file-text-o"></i><span data-i18n="" class="menu-title">Reports</span></a>
							</li>     -->            
							<li class=" nav-item"><a href="#"></i><span data-i18n="" class="menu-title"></span></a>
							</li>
						</ul>
					</div>
				</div>
				<!-- main menu content-->
				<div class="sidebar-background"></div>
				<!-- main menu footer-->
				<!-- include includes/menu-footer-->
				<!-- main menu footer-->
			</div>
			<!-- / main menu-->

			<div class="main-panel">
				<!-- Navbar (Header) Starts-->
				<nav class="navbar navbar-expand-lg navbar-light bg-faded" style="border-bottom: 1px solid c4c4c4;">
					<div class="container-fluid">
						<div class="navbar-header" >
							<button type="button" data-toggle="collapse" class="navbar-toggle d-lg-none float-left"><span class="sr-only">Toggle navigation</span><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></button>
						</div>
						<div class="nav-name">
							<h4><b>PSN COLLEGE OF NURSHING</b></h4>
						</div>
						<div class="navbar-container">
							<div id="navbarSupportedContent" class="collapse navbar-collapse">
								<ul class="navbar-nav">                  
									<li class="nav-item mr-2"><a id="navbar-fullscreen" href="javascript:;" class="nav-link apptogglefullscreen"><i class="ft-maximize font-medium-3 blue-grey darken-4"></i>
											<p class="d-none">fullscreen</p></a>
									</li> 
									<li class="dropdown nav-item"><a id="dropdownBasic3" href="" data-toggle="dropdown" class="nav-link position-relative dropdown-toggle"><i class="ft-user font-medium-3 blue-grey darken-4"></i>
											<p class="d-none">User Settings</p></a>
										<div ngbdropdownmenu="" aria-labelledby="dropdownBasic3" class="dropdown-menu dropdown-menu-right">
											<!-- <a href="javascript:;" class="dropdown-item py-1"><i class="ft-settings mr-2"></i><span>Settings</span></a>
											<a href="javascript:;" class="dropdown-item py-1"><i class="ft-edit mr-2"></i><span>Edit Profile</span></a>
											<a href="javascript:;" class="dropdown-item py-1"><i class="ft-mail mr-2"></i><span>My Inbox</span></a> -->
											<div class="dropdown-divider"></div><a href="{{url('logoutuser')}}" class="dropdown-item"><i class="ft-power mr-2"></i><span>Logout</span></a>
										</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</nav>
				<!-- Navbar (Header) Ends-->