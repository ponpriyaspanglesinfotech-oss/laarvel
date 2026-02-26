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
                <li class="breadcrumb-item active">Table-Row-Select</li>
              </ol>
            </div>
          </div>
        </div>
        <!-- /# column -->
      </div>
      <!-- /# row -->
      <section id="main-content">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-title">
                <h3>School Register</h3>
              </div>
              <div class="container mn-cnt" >
                <div class="d-flex justify-content-center">
                  <div class=" p-20">
                    <div class="">
                      <form id="image-upload" >
                        <!-- @csrf -->
                        <div class="row">
                          <div class="col-lg-6">
                            <div class="form-group d-flex align-items-center justify-content-between ">
                              <label for="">School Name</label>
                              <input class="form-control form-control-sm w-75"  type="text" name="name" value="{{$db_val->name}}" >
                            </div>
                          </div>

                          <div class="col-lg-6">
                            <div class="form-group d-flex align-items-center justify-content-between ">
                              <label for="">E-Mail</label>
                              <input class="form-control form-control-sm w-75" type="email" name="email" value="{{$db_val->email}}">
                            </div>
                          </div>
                          <div class="col-lg-6">
                            <div class="form-group d-flex align-items-center justify-content-between ">
                              <label for="">Whatsapp No</label>
                              <input class="form-control form-control-sm w-75" type="text" name="contact_no" value="{{$db_val->mobile}}" >
                            </div>
                          </div>
                          <div class="col-lg-6">
                            <div class="form-group d-flex align-items-center justify-content-between ">
                              <label for="">Change Password</label>
                              <input class="form-control form-control-sm w-75" type="text" name="password" >
                            <input  type="hidden" name="dataid" value="{{$dat}}">

                            </div>
                          </div>
                          <input  type="hidden" id="idselet" name="idselet">
                          <h4 >Select Model</h4> 
                          @foreach(File::glob(('public/idcard').'/*') as $path)
                          <?php 
                            $img=$path.'/front.jpg';
                          ?>
                          <div class=" col-sm-3 col-md-3 col-lg-3 col-xl-3 pt-5">
                            <div class="text-center imgshow-w">
                               <input class="close" type="checkbox" name="choose[]" value="{{ $path }}"  
                                  onclick="getid('{{ $path }}')">
                               <img  class="imgval" src="{{ str_replace(public_path(), '', $img) }}">
                            </div>
                          </div>
                          @endforeach

                        
                        </div>
                        <div class="d-flex justify-content-center">
                          <div>
                            <button type="submit" style="cursor:pointer;"  class="btn btn-success btn-sm">Update</button>
                            <button type="button" class="btn btn-danger btn-sm">cancel</button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                  <div class="disnonebtn" >
                  </div>
                </div>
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
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
      <script type="text/javascript">
         $(document).ready(function (e) {
           $.ajaxSetup({
             headers: {
               'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
             }
           });
           $('#image-upload').submit(function(e) {
             e.preventDefault();
             var formData = new FormData(this);
             $.ajax({
               type:'POST',
               url: "{{ route('schoolregupdate')}}",
               data: formData,
               cache:false,
               contentType: false,   
               processData: false,
               success: (data) => {
                 this.reset();
                 alert('success')
                 location.href="schoolreglist";
               }
             });
           });
         });
         function getid(event){
           // alert(event)
           $('#idselet').val(event);
         }
      </script>