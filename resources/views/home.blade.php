<!DOCTYPE html>
<html lang="en" class="loading">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <title>SMS DashBoard</title>
    <link rel="apple-touch-icon" sizes="60x60" href="app-assets/img/ico/apple-icon-60.html">
    <link rel="apple-touch-icon" sizes="76x76" href="app-assets/img/ico/apple-icon-76.html">
    <link rel="apple-touch-icon" sizes="120x120" href="app-assets/img/ico/apple-icon-120.html">
    <link rel="apple-touch-icon" sizes="152x152" href="app-assets/img/ico/apple-icon-152.html">
    <link rel="shortcut icon" type="image/x-icon" href="app-assets/img/ico/favicon.ico">
    <link rel="shortcut icon" type="image/png" href="app-assets/img/ico/favicon-32.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-touch-fullscreen" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500,700,900|Montserrat:300,400,500,600,700,800,900" rel="stylesheet">
    <!-- BEGIN VENDOR CSS-->
    <!-- font icons-->
    <link rel="stylesheet" type="text/css" href="app-assets/fonts/feather/style.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/fonts/simple-line-icons/style.css">
    <link rel="stylesheet" type="text/css" href="app-assets/fonts/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/perfect-scrollbar.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/prism.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/chartist.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/fullcalendar.min.css">
    <!-- END VENDOR CSS-->
    <!-- BEGIN APEX CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/css/app.css">
    <!-- END APEX CSS-->
    <!-- BEGIN Page Level CSS-->
    <!-- END Page Level CSS-->
    <!-- BEGIN Custom CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/css/style.css">
    <!-- END Custom CSS-->
  </head>
  <body data-col="2-columns" class=" 2-columns ">
    <!-- ////////////////////////////////////////////////////////////////////////////-->
    <div class="wrapper">
      <!-- main menu-->
      <!--.main-menu(class="{menuColor} {menuOpenType}", class=(menuShadow == true ? 'menu-shadow' : ''))-->
      <div data-active-color="white" data-background-color="man-of-steel" data-image="app-assets/img/sidebar-bg/08.jpg" class="app-sidebar">
        <!-- main menu header-->
        <!-- Sidebar Header starts-->
        <div class="sidebar-header">
          <div class="logo clearfix"><a href="index-2.html" class="logo-text float-left">
              <div class="logo-img"><img src="https://png.icons8.com/color/50/000000/students.png"/></div><span class="text align-middle">SMS</span></a><a id="sidebarToggle" href="javascript:;" class="nav-toggle d-none d-sm-none d-md-none d-lg-block"><i data-toggle="expanded" class="ft-toggle-right toggle-icon"></i></a><a id="sidebarClose" href="javascript:;" class="nav-close d-block d-md-block d-lg-none d-xl-none"><i class="ft-x"></i></a>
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
              <li><a href="dashboard1.html"><i class="fa fa-tachometer "></i><span data-i18n="" class="menu-title">Dashboard</span></a>
              </li>
              <li class="has-sub nav-item"><a href="#"><i><img src="https://png.icons8.com/ios/20/ffffff/students-filled.png"></i><span data-i18n="" class="menu-title">Student</span></a>
                <ul class="menu-content">
                  <li><a href="admit_student.html" class="menu-item">Admit Student</a>
                  </li>
                  <li><a href="student_info.html" class="menu-item">Student Info</a>
                  </li>
                  <li><a href="student_marksheet.html" class="menu-item">Student Marksheet</a>
                  </li>
                  <li><a href="student_promotion.html" class="menu-item">Student Promtion</a>
                  </li>
                </ul>
              </li>
              <li class="nav-item"><a href="manage_teacher.html"><i><img src="https://png.icons8.com/material/20/ffffff/classroom.png"></i><span data-i18n="" class="menu-title">Teacher</span></a>
              </li>
              <li class="nav-item"><a href="all_employee.html"><i class="fa fa-users"></i><span data-i18n="" class="menu-title">Employee</span></a>
              </li>
               <li class="nav-item"><a href="class_list.html"><i><img src="https://png.icons8.com/ios/20/ffffff/class.png"></i><span data-i18n="" class="menu-title">Class</span></a>
              </li>
               <li class="nav-item"><a href="view_syllabus.html"><i class="fa fa-users"></i><span data-i18n="" class="menu-title">Academic Syllabus</span></a>
              </li>             
              <li class=" nav-item"><a href="subject_list.html"><i class="fa fa-files-o"></i><span data-i18n="" class="menu-title">Subject</span></a>
              </li>
              <li class=" nav-item"><a href="class_routinelist.html"><i class="fa fa-spinner"></i><span data-i18n="" class="menu-title">Class Routine</span></a>
              </li>
              <li class="has-sub nav-item"><a href="#"><i class="fa fa-calendar-check-o"></i><span data-i18n="" class="menu-title">Attendance</span></a>
                <ul class="menu-content">                 
                  <li class="has-sub nav-item"><a href="#" class="menu-item">Student</a>
                    <ul class="menu-content">                 
                      <li class="nav-item"><a href="student_attendance.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Enter</span></a>
                      </li>
                      <li class="nav-item"><a href="viewstud_attendance.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">View</span></a>
                      </li>
                    </ul>
                  </li>
                  <li><a href="teacher_attendance.html" class="menu-item">Teacher</a>
                  </li>
                  <li><a href="employee_attendance.html" class="menu-item">Employee</a>
                  </li>
                </ul>
              </li>             
              <li class=" nav-item"><a href="invoice_payment.html"><i class="fa fa-money"></i><span data-i18n="" class="menu-title">Payment</span></a>
              </li>
              <li class="has-sub nav-item"><a href="#"><i class="ft-edit"></i><span data-i18n="" class="menu-title">Accounts</span></a>
                <ul class="menu-content">
                  <li class="has-sub nav-item"><a href="#" class="menu-item">Income</a>
                    <ul class="menu-content">                 
                      <li class="nav-item"><a href="opening_balance_income.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Opening Balance</span></a>
                      </li>
                      <li class="nav-item"><a href="interest_from_bank_income.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Interest From Bank</span></a>
                      </li>
                      <li class="nav-item"><a href="other_income_income.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Other Income</span></a>
                      </li>
                      <li class="nav-item"><a href="current_liablities_income.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Current Liabilities</span></a>
                      </li>
                      <li class="nav-item"><a href="loans_advances_income.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Loans & Advances</span></a>
                      </li>
                      <li class="nav-item"><a href="fixed_deposit_withdrawn_income.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Fixed Deposit Withdrawn</span></a>
                      </li>
                      <li class="nav-item"><a href="inter_transfer_income.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Inter Account Transfers</span></a>
                      </li>
                      <li class="nav-item"><a href="inter_unit_loans_income.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Inter Unit Loans</span></a>
                      </li>
                      <li class="nav-item"><a href="prior_period_income_income.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Prior Period Income</span></a>
                      </li>
                    </ul>
                  </li>
                <li class="has-sub nav-item"><a href="#" class="menu-item">Expense</a>
                    <ul class="menu-content">                 
                      <li class="nav-item"><a href="stati_payment_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Stationary Payments</span></a>
                      </li>
                      <li class="nav-item"><a href="contribution_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Contributions</span></a>
                      </li>
                       <li class="nav-item"><a href="establishment_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Establishments</span></a>
                      </li>
                       <li class="nav-item"><a href="adminst_expenses_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Administrative Expense</span></a>
                      </li>
                       <li class="nav-item"><a href="fixed_deposit_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Fixed Deposit</span></a>
                      </li>
                       <li class="nav-item"><a href="loans_advances_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Loans & Advances</span></a>
                      </li>
                       <li class="nav-item"><a href="inter_acnt_trans_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Inter Account Transfers</span></a>
                      </li>
                       <li class="nav-item"><a href="contri_diocese_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Contribution to Diocese</span></a>
                      </li>
                       <li class="nav-item"><a href="contri_other_insti_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Contribution to other institutions</span></a>
                      </li>
                       <li class="nav-item"><a href="fixed_asset_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Fixed Asset</span></a>
                      </li>
                       <li class="nav-item"><a href="inter_unit_loans_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Inter Unit Loans</span></a>
                      </li>
                       <li class="nav-item"><a href="surplus_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Surplus</span></a>
                      </li>
                       <li class="nav-item"><a href="closing_balance_expense.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Closing Balance</span></a>
                      </li>
                    </ul>
                  </li>
                   <li class="has-sub nav-item"><a href="#"><span data-i18n="" class="menu-title">Assign</span></a>
                <ul class="menu-content">
                  <li class="has-sub nav-item"><a href="#" class="menu-item">Income</a>
                    <ul class="menu-content">                 
                      <li class="nav-item"><a href="income_opening_balance.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Opening Balance</span></a>
                      </li>
                      <li class="nav-item"><a href="income_interest_from_bank.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Interest From Bank</span></a>
                      </li>
                      <li class="nav-item"><a href="income_other_income.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Other Income</span></a>
                      </li>
                      <li class="nav-item"><a href="income_current_liablities.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Current Liabilities</span></a>
                      </li>
                      <li class="nav-item"><a href="income_loans_advances.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Loans & Advances</span></a>
                      </li>
                      <li class="nav-item"><a href="income_fixed_deposit_withdrawn.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Fixed Deposit Withdrawn</span></a>
                      </li>
                      <li class="nav-item"><a href="income_inter_transfer.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Inter Account Transfers</span></a>
                      </li>
                      <li class="nav-item"><a href="income_inter_unit_loans.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Inter Unit Loans</span></a>
                      </li>
                      <li class="nav-item"><a href="income_prior_period_income.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Prior Period Income</span></a>
                      </li>
                    </ul>
                  </li>
                  <li class="has-sub nav-item"><a href="#" class="menu-item">Expense</a>
                    <ul class="menu-content">                 
                       <li class="nav-item"><a href="expense_stati_payment.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Stationary Payments</span></a>
                      </li>
                      <li class="nav-item"><a href="expense_contributions.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Contributions</span></a>
                      </li>
                       <li class="nav-item"><a href="expense_establishment.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Establishments</span></a>
                      </li>
                       <li class="nav-item"><a href="expense_admininstrative_expenses.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Administrative Expense</span></a>
                      </li>
                       <li class="nav-item"><a href="expense_fixed_deposit.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Fixed Deposit</span></a>
                      </li>
                       <li class="nav-item"><a href="expense_loans_advances.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Loans & Advances</span></a>
                      </li>
                       <li class="nav-item"><a href="expense_inter_account_transfer.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Inter Account Transfers</span></a>
                      </li>
                       <li class="nav-item"><a href="expense_contribution_diocese.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Contribution to Diocese</span></a>
                      </li>
                       <li class="nav-item"><a href="expense_contribution_other_insti.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Contribution to other institutions</span></a>
                      </li>
                       <li class="nav-item"><a href="expense_fixed_assets.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Fixed Asset</span></a>
                      </li>
                       <li class="nav-item"><a href="expense_inter_unit_loans.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Inter Unit Loans</span></a>
                      </li>
                       <li class="nav-item"><a href="expense_surplus.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Surplus</span></a>
                      </li>
                       <li class="nav-item"><a href="expense_closing_balance.html" class="menu-item"><i class="fa fa-circle-o"></i><span data-i18n="" class="menu-title">Closing Balance</span></a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </li>
                </ul>
              </li>        
               <li class="has-sub nav-item"><a href="#"><i><img src="https://png.icons8.com/metro/20/ffffff/library.png"></i><span data-i18n="" class="menu-title">Library</span></a>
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
              </li>
              <li class="has-sub nav-item"><a href="#"><i><img src="https://png.icons8.com/ios/20/ffffff/bus-filled.png"></i><span data-i18n="" class="menu-title">Transport</span></a>
                  <ul class="menu-content">
                         <li><a href="transport_list.html" class="menu-item">View Transport</a>
                         </li>
                         <li><a href="bus_route_identifier.html" class="menu-item">Route Identifier</a>
                         </li>                        
                  </ul>
              </li>
               <li class="has-sub nav-item"><a href="#"><i class="fa fa-home"></i><span data-i18n="" class="menu-title">Hostel</span></a>
                  <ul class="menu-content">
                         <li><a href="hostel_list.html" class="menu-item">Add Hostel</a>
                         </li>
                         <li><a href="add_student_hostel.html" class="menu-item">Add Student Hostel</a>
                         </li>                        
                  </ul>
              </li>
               <li class=" nav-item"><a href="noticeboard_list.html"><i class="fa fa-file-text-o"></i><span data-i18n="" class="menu-title">Notice Board</span></a>
              </li> 
               <li class=" nav-item"><a href="noticeboard_list.html"><i class="fa fa-file-text-o"></i><span data-i18n="" class="menu-title">Reports</span></a>
              </li>                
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
              <h4><b>ABC MATRIC SCHOOL</b></h4>
            </div>
            <div class="navbar-container">
              <div id="navbarSupportedContent" class="collapse navbar-collapse">
                <ul class="navbar-nav">                  
                  <li class="nav-item mr-2"><a id="navbar-fullscreen" href="javascript:;" class="nav-link apptogglefullscreen"><i class="ft-maximize font-medium-3 blue-grey darken-4"></i>
                      <p class="d-none">fullscreen</p></a>
                  </li> 
                  <li class="dropdown nav-item"><a id="dropdownBasic3" href="" data-toggle="dropdown" class="nav-link position-relative dropdown-toggle"><i class="ft-user font-medium-3 blue-grey darken-4"></i>
                      <p class="d-none">User Settings</p></a>
                    <div ngbdropdownmenu="" aria-labelledby="dropdownBasic3" class="dropdown-menu dropdown-menu-right"><a href="javascript:;" class="dropdown-item py-1"><i class="ft-settings mr-2"></i><span>Settings</span></a><a href="javascript:;" class="dropdown-item py-1"><i class="ft-edit mr-2"></i><span>Edit Profile</span></a><a href="javascript:;" class="dropdown-item py-1"><i class="ft-mail mr-2"></i><span>My Inbox</span></a>
                      <div class="dropdown-divider"></div><a href="javascript:;" class="dropdown-item"><i class="ft-power mr-2"></i><span>Logout</span></a>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </nav>
        <!-- Navbar (Header) Ends-->

        <div class="main-content">
          <div class="content-wrapper" style="padding: 25px 30px;"><!--Statistics cards Starts-->
              <!--row start-->
              <div class="col-12">
                <div class="row">                
                  <div ><h4><b>Running Session :&nbsp;</b></h4></div>
                  <div>                  
                      <select class="form-control form-control-sm" id="SmallSelect" style="background-color: transparent; ">
                              <option selected="">Select Session</option>
                              <option value="1">2018-2019</option>
                              <option value="2">2019-2020</option>
                              <option value="3">2020-2021</option>
                      </select>
                  </div>
                </div>                
              </div>
              <!--row ends-->
              <!--first row start-->              
              <div class="row">
                <!-- Card Start -->
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                  <div class="card gradient-nepal">
                    <div class="card-body">
                      <div class="card-block pt-2 pb-0">
                        <div class="media">
                          <div class="media-body white text-left">
                            <h3 class="font-large-1 mb-0">50</h3>
                            <span>STUDENT</span>
                          </div>
                          <div class="media-right white text-right">
                            <img src="https://png.icons8.com/ios/50/ffffff/students-filled.png"></i>
                          </div>
                        </div>
                      </div>
                      <div id="Widget-line-chart" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2"></div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                  <div class="card gradient-ibiza-sunset">
                    <div class="card-body">
                      <div class="card-block pt-2 pb-0">
                        <div class="media">
                          <div class="media-body white text-left">
                            <h3 class="font-large-1 mb-0">50</h3>
                            <span>TEACHER</span>
                          </div>
                          <div class="media-right white text-right">
                            <i><img src="https://png.icons8.com/material/60/ffffff/classroom.png"></i>
                          </div>
                        </div>
                      </div>
                      <div id="Widget-line-chart1" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">                              
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                  <div class="card gradient-green-tea">
                    <div class="card-body">
                      <div class="card-block pt-2 pb-0">
                        <div class="media">
                          <div class="media-body white text-left">
                            <h3 class="font-large-1 mb-0">50</h3>
                            <span>PARENT</span>
                          </div>
                          <div class="media-right white text-right">
                            <i><img src="https://png.icons8.com/metro/50/ffffff/family.png"></i>
                          </div>
                        </div>
                      </div>
                      <div id="Widget-line-chart2" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">                       
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                  <div class="card gradient-pomegranate">
                    <div class="card-body">
                      <div class="card-block pt-2 pb-0">
                        <div class="media">
                          <div class="media-body white text-left">
                            <h3 class="font-large-1 mb-0">50</h3>
                            <span>ACCOUNTANT</span>
                          </div>
                          <div class="media-right white text-right">
                            <i><img src="https://png.icons8.com/ios/55/ffffff/calculator-filled.png"></i>
                          </div>
                        </div>
                      </div>
                      <div id="Widget-line-chart3" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">                              
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Card end -->
              </div>
              <!--first row end-->
              <!--second row start-->
              <div class="row">
                <!-- Card Start -->
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                  <div class="card gradient-purple-bliss">
                    <div class="card-body">
                      <div class="card-block pt-2 pb-0">
                        <div class="media">
                          <div class="media-body white text-left">
                            <h3 class="font-large-1 mb-0">50</h3>
                            <span>TRANSPORT</span>
                          </div>
                          <div class="media-right white text-right">
                            <img src="https://png.icons8.com/ios/50/ffffff/bus-filled.png"></i>
                          </div>
                        </div>
                      </div>
                      <div id="Widget-line-chart4" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2"></div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                  <div class="card gradient-pomegranate">
                    <div class="card-body">
                      <div class="card-block pt-2 pb-0">
                        <div class="media">
                          <div class="media-body white text-left">
                            <h3 class="font-large-1 mb-0">50</h3>
                            <span>LAB</span>
                          </div>
                          <div class="media-right white text-right">
                            <i><img src="https://png.icons8.com/ios/55/ffffff/lab-items-filled.png"></i>
                          </div>
                        </div>
                      </div>
                      <div id="Widget-line-chart5" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">                              
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                  <div class="card gradient-blackberry">
                    <div class="card-body">
                      <div class="card-block pt-2 pb-0">
                        <div class="media">
                          <div class="media-body white text-left">
                            <h3 class="font-large-1 mb-0">50</h3>
                            <span>ATTENDANCE</span>
                          </div>
                          <div class="media-right white text-right">
                            <i><img src="https://png.icons8.com/ios/50/ffffff/attendance-mark-filled.png"></i>
                          </div>
                        </div>
                      </div>
                      <div id="Widget-line-chart6" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">                       
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                  <div class="card gradient-ibiza-sunset">
                    <div class="card-body">
                      <div class="card-block pt-2 pb-0">
                        <div class="media">
                          <div class="media-body white text-left">
                            <h3 class="font-large-1 mb-0">50</h3>
                            <span>QUERIES</span>
                          </div>
                          <div class="media-right white text-right">
                            <i><img src="https://png.icons8.com/ios/50/ffffff/questions-filled.png"></i>
                          </div>
                        </div>
                      </div>
                      <div id="Widget-line-chart7" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">                              
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Card end -->
              </div>
              <!--second row end-->              
              <div class="row">
                <!--Calender cards Start-->
                      <div class="col-sm-12 col-xl-8 col-lg-12 col-md-12 col-12">
                          <div class="card">
                              <div class="card-body">
                                  <div class="card-block">
                                      <br/>
                                      <div id='fc-default'></div>
                                  </div>
                              </div>
                          </div>
                      </div>
                <!--Calender cards Ends-->
                <!--New Student Start-->
                      <div class="col-sm-12 col-xl-4 col-lg-6 col-md-6 col-12">
                        <div class="card">
                          <div class="card-header">
                            <h4 class="card-title mb-0">User List</h4>
                          </div>
                          <div class="card-body">
                            <div class="card-block">
                              <div class="media mb-1">
                                <a> 
                                  <img alt="96x96" class="media-object d-flex mr-3 bg-primary height-50 rounded-circle" src="app-assets/img/portrait/small/avatar-s-12.png">
                                </a>
                                <div class="media-body">
                                  <h4 class="font-medium-1 mt-1 mb-0">Jessica Rice</h4>
                                  <p class="text-muted font-small-3 mb-0">Class 12/Section B</p>
                                  <p class="text-muted mb-1 mt-0">12345678</p>                                  
                                </div>                                
                              </div>
                              <div class="media mb-1">
                                <a> 
                                  <img alt="96x96" class="media-object d-flex mr-3 bg-danger height-50 rounded-circle" src="app-assets/img/portrait/small/avatar-s-11.png">
                                </a>
                                <div class="media-body">
                                  <h4 class="font-medium-1 mt-1 mb-0">Jacob Rios</h4>
                                  <p class="text-muted font-small-3 mb-0">HTML Developer</p>
                                  <p class="text-muted mb-1 mt-0">dsfsd</p>
                                </div>                                
                              </div>
                              <div class="media mb-1">
                                <a> 
                                  <img alt="96x96" class="media-object d-flex mr-3 bg-success height-50 rounded-circle" src="app-assets/img/portrait/small/avatar-s-3.png">
                                </a>
                                <div class="media-body">
                                  <h4 class="font-medium-1 mt-1 mb-0">Russell Delgado</h4>
                                  <p class="text-muted font-small-3 mb-0">Database Designer</p>
                                  <p class="text-muted mb-1 mt-0">dsfsd</p>
                                </div>
                              </div>
                              <div class="media mb-1">
                                <a> 
                                  <img alt="96x96" class="media-object d-flex mr-3 bg-warning height-50 rounded-circle" src="app-assets/img/portrait/small/avatar-s-6.png">
                                </a>
                                <div class="media-body">
                                  <h4 class="font-medium-1 mt-1 mb-0">Sara McDonald</h4>
                                  <p class="text-muted font-small-3 mb-0">Team Leader</p>
                                  <p class="text-muted mb-1 mt-0">dsfsd</p>
                                </div>
                              </div>
                              <div class="media mb-1">
                                <a> 
                                  <img alt="96x96" class="media-object d-flex mr-3 bg-warning height-50 rounded-circle" src="app-assets/img/portrait/small/avatar-s-6.png">
                                </a>
                                <div class="media-body">
                                  <h4 class="font-medium-1 mt-1 mb-0">Sara McDonald</h4>
                                  <p class="text-muted font-small-3 mb-0">Team Leader</p>
                                  <p class="text-muted mb-1 mt-0">dsfsd</p>
                                  <p class="text-muted mb-1 mt-3">.................................</p>
                                </div>
                              </div>                              
                              <!--div class="action-buttons mt-2 text-center">
                                <a class="btn btn-raised gradient-blackberry py-2 px-4 white mr-2">Add New</a>
                              </div-->
                            </div>
                          </div>
                        </div>
                      </div>
                <!--New Student End-->
              </div>
          </div>
          <!--Statistics cards Ends-->
        </div>
        <!--Main Content Ends-->

        <footer class="footer footer-static footer-light">
          <p class="clearfix text-muted text-sm-center px-2">
            <span>
              Copyright  &copy; <script>document.write(new Date().getFullYear())</script>  <a href="http://digitalgreenfield.in" id=" " target="_blank" class="text-bold-800 primary darken-2" ><b>Digital GreenField</b> </a>, All rights reserved. 
            </span>
          </p>
        </footer>

      </div><!-- data color-->
    </div><!-- wrapper close-->
    <!-- ////////////////////////////////////////////////////////////////////////////-->

    <!-- BEGIN VENDOR JS-->
    <script src="app-assets/vendors/js/core/jquery-3.2.1.min.js" type="text/javascript"></script>
    <script src="app-assets/vendors/js/core/popper.min.js" type="text/javascript"></script>
    <script src="app-assets/vendors/js/core/bootstrap.min.js" type="text/javascript"></script>
    <script src="app-assets/vendors/js/perfect-scrollbar.jquery.min.js" type="text/javascript"></script>
    <script src="app-assets/vendors/js/prism.min.js" type="text/javascript"></script>
    <script src="app-assets/vendors/js/jquery.matchHeight-min.js" type="text/javascript"></script>
    <script src="app-assets/vendors/js/screenfull.min.js" type="text/javascript"></script>
    <script src="app-assets/vendors/js/pace/pace.min.js" type="text/javascript"></script>
    <!-- BEGIN VENDOR JS-->
    <!-- BEGIN PAGE VENDOR JS-->
    <script src="app-assets/vendors/js/chartist.min.js" type="text/javascript"></script>
    <!-- END PAGE VENDOR JS-->
    <!-- BEGIN APEX JS-->
    <script src="app-assets/js/app-sidebar.js" type="text/javascript"></script>
    <script src="app-assets/js/notification-sidebar.js" type="text/javascript"></script>
    <script src="app-assets/js/customizer.js" type="text/javascript"></script>

    <!-- BEGIN PAGE VENDOR JS-->
    <script src="app-assets/vendors/js/moment.min.js" type="text/javascript"></script>
    <script src="app-assets/vendors/js/fullcalendar.min.js" type="text/javascript"></script>
    <script src="app-assets/vendors/js/jquery-ui.min.js" type="text/javascript"></script>
    <!-- END PAGE VENDOR JS-->
    
    <!-- BEGIN PAGE LEVEL JS-->
    <script src="app-assets/js/dashboard.js" type="text/javascript"></script>
    <script src="app-assets/js/fullcalendar.js" type="text/javascript"></script>
    <!-- END PAGE LEVEL JS-->
  </body>
</html>