@include('adminid.layouts.header')
<div class="content-wrap">
  <div class="main">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-8 p-r-0 title-margin-right">
          <div class="page-header">
            <div class="page-title">
              <h1>Hello,  <span>{{Auth::user()->mobile}}</span></h1>
            </div>
          </div>
        </div>
        <!-- /# column -->
        <div class="col-lg-4 p-l-0 title-margin-left">
          <div class="page-header">
            <div class="page-title">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('adminid/dashboard')}}">Dashboard</a></li>
                <li class="breadcrumb-item active">IDCARD VIEW</li>
              </ol>
            </div>
          </div>
        </div>
        <!-- /# column -->
      </div>
      <style type="text/css">
        #down{
          display: none;
        }
      </style>
      <!-- /# row -->
      <section id="main-content">
    
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-title">
                <h3>Student Id Card Details </h3>
                <button type="button" id="down"  onclick="getPDF()">Download Pdf</button>
              </div>
              <div class="container mn-cnt canvas_div_pdf" >
                <form id="image-upload" >

                  <section id="main-content">
                <div class="row">
                    <div class="col-lg-12">
                        
                        <div class="card">
                            <div class="bootstrap-data-table-panel">
                                <div class="table-responsive">
                                    <table id="" class="table table-striped table-bordered">
                                        <thead>

                                            <tr>
                                            <th>sl </th>
                                                <!-- <th>School Name</th> -->
                                                <th>Content</th>
                                                <th>Photo</th>
                                                <th>Class</th>
                                                <th>Correction Details</th>
                                            </tr>

                                        </thead>
                                        <tbody>
                                            @foreach($totalusers as $index=>$categorys)
                                            <tr>
                                                <td>{{$index+1}} </td>
                                                <!-- <th>School Name</th> -->
                                                <td>{{$categorys['name']}}
                                                   @foreach($categorys['detail'] as $detail) 
                                                    <p>{{$detail->id_content}} : {{$detail->id_value}}</p>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @foreach(glob(('storage/app/idcardstudent/'.$categorys['imgphoto']).'*') as $path) 
                                                        <img src="{{$path}}" width="150" height="150">
                                                    @endforeach
                                                    
                                                </td>
                                                <td id="class_name">{{$categorys['stu_class']}}</td>
                                                <td>
                                                  @if($categorys['delflag']=='1')
                                                    <span class="btn-success p-3 ">Verified</span>
                                                  @endif
                                                   <div id="updatedata" style="display: none;">
                                                       <span class="btn-success p-3 ">pending</span>
                                                     </div>
                                                  <div id="change" >
                                                    @foreach($categorys['detailup'] as $ind=>$detailup) 
                                                    <p>{{$detailup->contentid}} : 
                                                    {{$detailup->contentval}}</p>
                                                    @endforeach
                                                    <button type="button" class="btn btn-danger" onclick="ve({{$categorys['id']}})" >Verify</button>
                                                  </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                          </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /# card -->
                </div>
                <!-- /# column -->
            </section>
                  <!-- @csrf -->
                  <div class="col-md-12 user-image mb-3 ">
                    <div class="row">

                      @foreach($totalusers as $totaluserss)
                      <div class="col-md-4 ">
                        <div class="imgPreview" id="imgPreview" style="background-image: url({{$totaluserss['scldes']}}/front.jpg);">
                          <div style="height: 380px;">
                          @foreach($totaluserss['detail'] as $detail)
                            @if($detail->id_design =='front')
                              <?php
                                $str = $detail->id_margin;
                                $val=explode(" ",$str);
                                $str_pad = $detail->id_padding;
                                $val_pad=explode(" ",$str_pad);
                                // print_r ($val[0]);
                              ?>
                              @if($detail->id_content =='photo ')
                              <p style="
                                margin-top: {{$val[0]}}px !important;
                                margin-bottom: {{$val[1]}}px !important;
                                margin-right: {{$val[2]}}px !important;
                                margin-left: {{$val[3]}}px !important;
                                padding-top: {{$val_pad[0]}}px !important;
                                padding-bottom: {{$val_pad[1]}}px !important;
                                padding-right: {{$val_pad[2]}}px !important;
                                padding-left: {{$val_pad[3]}}px !important;" >
                                @foreach(glob(('storage/app/idcardstudent/'.$totaluserss['imgphoto']).'*') as $path) 
                                    <img src="{{$path}}" width="80" height="80">
                                @endforeach
                               
                              </p>
                              @else
                              <p style="margin-top: {{$val[0]}}px !important;
                                margin-bottom: {{$val[1]}}px !important;
                                margin-right: {{$val[2]}}px !important;
                                margin-left: {{$val[3]}}px !important;
                                padding-top: {{$val_pad[0]}}px !important;
                                padding-bottom: {{$val_pad[1]}}px !important;
                                padding-right: {{$val_pad[2]}}px !important;
                                padding-left: {{$val_pad[3]}}px !important;
                                color:{{$detail->id_font_family}} ">
                                {{$detail->id_content}} : {{$detail->id_value}}
                              </p>
                              @endif
                            @endif
                          @endforeach
                          </div>
                        </div>
                      </div>
                      @endforeach
                     

                       
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <!-- /# card -->
        </div>
        <!-- /# column -->
      </section>
    </div>
    <!-- /# row -->
  </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
@include('adminid.layouts.footer')                   
<script type="text/javascript">
  function ve(event){
    $.ajax({
     type:'get',
     url:"{{ url('getadminup')}}",
     type: 'get',
     data: {
         event: event,
     },
      success: (data) => {
        $('#updatedata').show();
        $('#change').hide();
      }
   });
  }
     
</script>


<style type="text/css">
  .uppercase-text {
  text-transform: uppercase;
  }
  .imgPreview {
  /*height: 733px;*/
  padding: 25px;
  /*background: url('public/admin/images/1.jpeg');*/
  background-repeat: no-repeat;
  /*background-size: 100%;*/
  background-size: auto;
  }
</style>