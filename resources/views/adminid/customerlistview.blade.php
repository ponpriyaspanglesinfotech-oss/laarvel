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
                    <li class="breadcrumb-item active">User Details</li>
                </ol>
            </div>
        </div>
    </div>
    <!-- /# column -->
</div>
<section id="main-content">
    <div class="row">
        <div class="col-lg-12 p-r-0 title-margin-right">
            <div class="page-header card">
                <div class="row">
                    <div class="col-lg-2 p-r-0 title-margin-right">
                        <div class="page-title">
                            <h1>Name: <span>{{$db_val->name}}</span></h1>
                        </div>
                    </div>
                    <div class="col-lg-3 p-r-0 title-margin-right">
                        <div class="page-title">
                            <h1>Email: <span>{{$db_val->email}}</span></h1>
                        </div>
                    </div>
                    <div class="col-lg-2 p-r-0 title-margin-right">
                        <div class="page-title">
                            <h1>Mob: <span>{{$db_val->mobile}}</span></h1>
                        </div>
                    </div>
                    <div class="col-lg-2 p-r-0 title-margin-right">
                        <div class="page-title">
                            <h1>Reg Date: <span>{{$db_val->created_at->format('Y-m-d ')}}
                                </span>
                            </h1>
                        </div>
                    </div>
                    <div class="col-lg-2 p-r-0 title-margin-right">
                        <div class="page-title">
                            <h1>Role: <span>{{$cus_reg}}</span></h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 row p-r-0 title-margin-right text-center">
                    <div class="col-lg-3 p-r-0 title-margin-right text-center">
                        <h1> Profile </h1>
                        <p>
                            <?php
                              $folderPath = 'public/projects/projects_000'.$db_val->id;
                              $fileCount = count(glob($folderPath . '/*'));
                              $folderPathphoto = 'public/projectwebsite/projectwebsite_000'.$db_val->id;
                              $fileCountphoto = count(glob($folderPathphoto . '/*'));
                            ?>
                              @if($fileCount =='0')
                              <img src="https://bootdey.com/img/Content/avatar/avatar7.png" alt="Admin" class="rounded-circle" width="120">
                              @else
                              <img id="profile" src="{{url('public/projects/projects_000'.$db_val->id)}}/srjs1.png" alt="Admin" class="rounded-circle" width="150" height="150" >
                              @endif
                        </p>
                    </div>
                    <div class="col-lg-3 p-r-0 title-margin-right text-center">
                        <h1>Pack Details </h1>
                        <p>Pack Name : {{$cus_pack->pack_name}} ({{Carbon\Carbon::parse($cus_pack->created_date)->addDays(28)->diffInDays( \Carbon\Carbon::now()) }} day left)</p>
                        <p>Pack Active Date : 
                            {{ Carbon\Carbon::parse($cus_pack->created_date)->format('d-m-Y') }}
                        </p>
                        <p>Pack Expired Date : {{ Carbon\Carbon::parse($cus_pack->created_date)->addDays(28)->format('d-m-Y') }}</p>
                    </div>
                    <div class="col-lg-3 p-r-0 title-margin-right text-center">
                        <h1>Post Details </h1>
                        <p>no of Posts : {{$fileCountphoto}}</p>
                        <p>Active Posts : {{$post_act}}</p>
                        <p>InActive Posts : {{$post_inact}}</p>
                    </div>
                    <div class="col-lg-3 p-r-0 title-margin-right text-center">
                        <h1>Social Media </h1>
                        <p>Instagram : {{$db_val->inst}}</p>
                        <p>Facebook : {{$db_val->fb}}</p>
                        <p>Location : {{$db_val->location}} </p>
                    </div>

                     @if (!empty($db_val->id))
                      @if (!empty(File::glob('public/projectwebsite/projectwebsite_000'.$db_val->id)) )
                      @foreach (File::glob('public/projectwebsite/projectwebsite_000'.$db_val->id.'/*') as $file)
                      <div class=" col-sm-4 col-md-4 col-lg-4 col-xl-4 pt-5">
                        <div class="text-center imgshow-w">
                          <button class="close" type="button" onclick="remo('{{$file}}')">×</button>
                          <img  class="imgval" src="{{ $file }}">
                        </div>
                      </div>
                      @endforeach
                      @endif
                      @endif
                </div>

            </div>
            <!-- /# card -->
        </div>
        <!-- /# column -->
    </div>
    <!-- /# row -->
</section>
@include('adminid.layouts.footer')
<script type="text/javascript">
    function viewpost(event){
        location.href='adminpostview?dataid='+event+'&&userid=shop';
    }
</script>