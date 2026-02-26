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
                <li class="breadcrumb-item active">Package</li>
              </ol>
            </div>
          </div>
        </div>
        <!-- /# column -->
        <section id="main-content">
          <div class="row">
            <div class="col-lg-12">
              <div class="card">
                <div class="card-title">
                  <h3>Category</h3>
                </div>
                <div class="container mn-cnt" >
                  <div class="d-flex justify-content-center">
                    <div class="d-80p p-20">
                        <form id="image-upload" >
                          @csrf
                          <div class="form-group d-flex align-items-center justify-content-between ">
                            <label for="">Package Name</label>
                            <input type="text" class="form-control form-control-sm w-75"  placeholder="Package Name" name="package">
                          </div>
                           <div class="form-group d-flex align-items-center justify-content-between ">
                            <label for="">Season </label>
                            <select  class="form-control form-control-sm w-75"  placeholder="Season" name="season">
                            	<option>Yes</option>
                            	<option>No</option>
                            </select>
                          </div>
                          <div class="form-group d-flex align-items-center justify-content-between ">
                            <label for="">No of Slides </label>
                            <input type="text" class="form-control form-control-sm w-75"  placeholder="no of slide" name="slide">
                          </div>
                          <div class="form-group d-flex align-items-center justify-content-between ">
                            <label for="">No of Days </label>
                            <input type="text" class="form-control form-control-sm w-75"  placeholder="no of days" name="days">
                          </div>
                          <div class="form-group d-flex align-items-center justify-content-between ">
                            <label for="">Amount </label>
                            <input type="text" class="form-control form-control-sm w-75"  placeholder="amount" name="amount">
                          </div>
                          <div class="d-flex justify-content-center">
                            <div>
                              <button type="submit" style="cursor:pointer;"  onclick="postcat()"  class="btn btn-success btn-sm">save</button>
                              <button type="button" class="btn btn-danger btn-sm">cancel</button>
                            </div>
                          </div>
                        </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- /# row -->
          </div>
          <section id="main-content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="bootstrap-data-table-panel">
                                    <div class="table-responsive">
                                        <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Sl no</th>
                                                    <th>Pack Name</th>
                                                    <th>Price</th>
                                                    <th>Valid Days</th>
                                                    <th>Slide</th>
                                                    <th>Seasonale</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($db_val as $index=> $db_vals)
                                                <tr>
                                                    <td>{{$index+1}}</td>
                                                    <td>{{$db_vals->package}}</td>
                                                    <td>{{$db_vals->amount}}</td>
                                                    <td>{{$db_vals->days}}</td>
                                                    <td>{{$db_vals->slide}}</td>
                                                    <td>{{$db_vals->season}}</td>
                                                </tr>
                                                @endforeach
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- /# card -->
                        </div>
                        <!-- /# column -->
                    </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="footer">
                <p>2022 © Admin Board. - <a href="https://srjstechnologies.com/">SRJS Technologies</a></p>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</div>
  <script src="{{ url('public/admin/js/lib/jquery.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/jquery.nanoscroller.min.js') }}"></script>
    <!-- nano scroller -->
    <script src="{{ url('public/admin/js/lib/menubar/sidebar.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/preloader/pace.min.js') }}"></script>
    <!-- sidebar -->

    <script src="{{ url('public/admin/js/lib/bootstrap.min.js') }}"></script>
    <script src="{{ url('public/admin/js/scripts.js') }}"></script>
    <!-- bootstrap -->

    <script src="{{ url('public/admin/js/lib/calendar-2/moment.latest.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/calendar-2/pignose.calendar.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/calendar-2/pignose.init.js') }}"></script>


    <script src="{{ url('public/admin/js/lib/weather/jquery.simpleWeather.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/weather/weather-init.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/circle-progress/circle-progress.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/circle-progress/circle-progress-init.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/chartist/chartist.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/sparklinechart/jquery.sparkline.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/sparklinechart/sparkline.init.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/owl-carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/owl-carousel/owl.carousel-init.js') }}"></script>
    <!-- scripit init-->
    <script src="{{ url('public/admin/js/dashboard2.js') }}"></script>

        <!-- scripit init-->
    <script src="{{ url('public/admin/js/lib/data-table/datatables.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/data-table/dataTables.buttons.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/data-table/buttons.flash.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/data-table/jszip.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/data-table/pdfmake.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/data-table/vfs_fonts.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/data-table/buttons.html5.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/data-table/buttons.print.min.js') }}"></script>
    <script src="{{ url('public/admin/js/lib/data-table/datatables-init.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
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
        url: "{{ url('postpack')}}",
        data: formData,
        cache:false,
        contentType: false,
        processData: false,
        success: (data) => {
         location.href='adminpackage';
        }
      });
    });
  });

</script>
</body>

</html>
