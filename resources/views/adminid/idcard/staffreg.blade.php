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
                          <div class="col-lg-4">
                            <div class="form-group d-flex align-items-center justify-content-between ">
                              <label for="">Select School </label>
                              <select id="school" name="school" class="form-control" onchange="getdes()">
                                <option>select School</option>
                                @foreach($db_val as $index=>$categorys)
                                <option value="{{$categorys->id}}">{{$categorys->name}}</option>
                                @endforeach
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="form-group d-flex align-items-center justify-content-between ">
                              <label for="">Class Name</label>
                              <input class="form-control form-control-sm w-75" type="text" name="class_name" >
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="form-group d-flex align-items-center justify-content-between ">
                              <label for="">Staff Name</label>
                              <input class="form-control form-control-sm w-75" type="text" name="staff_name" >
                            </div>
                          </div>
                         
                          <div class="col-lg-4">
                            <div class="form-group d-flex align-items-center justify-content-between ">
                              <label for="">Contact No</label>
                              <input class="form-control form-control-sm w-75" type="text" name="contact_no" >
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="form-group d-flex align-items-center justify-content-between ">
                              <label for="">Password</label>
                              <input class="form-control form-control-sm w-75" type="password" name="password" >
                            </div>
                          </div>
                          <input  type="hidden" id="idselet" name="idselet">
                        </div>
                        <div class="d-flex justify-content-center">
                          <div>
                            <button type="submit" style="cursor:pointer;"  class="btn btn-success btn-sm">save</button>
                            <button type="button" class="btn btn-danger btn-sm">cancel</button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                  
                </div>
              </div>
            </div>
          </div>
          <!-- /# card -->
        </div>
        <!-- /# column -->
      </section>
       <section id="main-content">
                <div class="row">
                    <div class="col-lg-12">
                        
                        <div class="card">
                            <div class="bootstrap-data-table-panel">
                                <div class="table-responsive">
                                    <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>sl </th>
                                                <th>Staff Name</th>
                                                <th>School </th>
                                                <th>Class </th>
                                                <th>Number</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($st_val as $index=>$st_vals)
                                            <tr>
                                                <td>{{$index+1}}</td>
                                                <td>{{$st_vals->name}}</td>
                                                <td>{{$st_vals->web_count}}</td>
                                                <td>{{$st_vals->stu_class}}</td>
                                                <td>{{$st_vals->mobile}}</td>
                                                <td>
                                                    <button type="button" onclick="remo('{{$categorys->id}}')">Remove Access</button>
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
               url: "{{ route('staffregupl')}}",
               data: formData,
               cache:false,
               contentType: false,   
               processData: false,
               success: (data) => {
                 this.reset();
                 alert('success')
                 location.href="staffreg";
               }
             });
           });
         });
         function getid(event){
           // alert(event)
           $('#idselet').val(event);
         }
         
      </script>