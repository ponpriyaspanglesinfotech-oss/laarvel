@include('adminid.layouts.header')


    <div class="content-wrap">
        <div class="main">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-8 p-r-0 title-margin-right">
                        <div class="page-header">
                            <div class="page-title">
                                <h1>Hello, <span>Welcome Here</span></h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Home</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <!-- /# row -->
                <section id="main-content">
                    <div class="row">

                        <div class="col-lg-3">
                            <div class="card">
                                <div class="stat-widget-one">
                                    <div class="stat-icon dib"><i class="ti-user color-primary border-primary"></i>
                                    </div>
                                    <div class="stat-content dib">
                                        <div class="stat-text">
                                            @if(Auth::user()->userrole =='scl' || Auth::user()->userrole =='stu')
                                            Total Id card {{$countfirst}}
                                            @else
                                            {{Auth::user()->stu_class }}
                                            @endif
                                        </div>
                                        <div class="stat-digit"></div>
                                        @if(Auth::user()->userrole =='scl' || Auth::user()->userrole =='stu')
                                        <a href="v">view</a>
                                         @else
                                         <a href="{{url('studentidcarddetails?dataid='.$stu_class)}}">view Details</a>
                                            @endif
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="stat-widget-one">
                                    <div class="stat-icon dib"><i class="ti-user color-primary border-primary"></i>
                                    </div>
                                    <div class="stat-content dib">
                                        <div class="stat-text">
                                            @if(Auth::user()->userrole =='scl' ||   Auth::user()->userrole =='stu')
                                            Total Id card {{$countfirst}}
                                            @else
                                            Verification Id card
                                            <span style="color: red">{{$countverf}}</span>
                                            @endif
                                        </div>
                                        <div class="stat-digit"></div>
                                        @if(Auth::user()->userrole =='scl' || Auth::user()->userrole =='stu')
                                        <a href="v">view</a>
                                         @else
                                         <a href="{{url('studentidcardverfydetails?dataid='.$stu_class)}}">view Details</a>
                                            @endif
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
@include('adminid.layouts.footer')