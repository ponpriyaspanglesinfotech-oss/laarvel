<!DOCTYPE html>
<html lang="en-US" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="{{url('public/frontid/assets/logo/enkasite2.jpeg') }}">
    <title>Enka Site</title>
    <link href="{{url('public/frontid/assets/lib/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{url('public/frontid/assets/lib/animate.css/animate.css') }}" rel="stylesheet">
    <link href="{{url('public/frontid/assets/lib/components-font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{url('public/frontid/assets/lib/et-line-font/et-line-font.css') }}" rel="stylesheet">
    <link href="{{url('public/frontid/assets/lib/flexslider/flexslider.css') }}" rel="stylesheet">
    <link href="{{url('public/frontid/assets/lib/owl.carousel/dist/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{url('public/frontid/assets/lib/owl.carousel/dist/assets/owl.theme.default.min.css') }}" rel="stylesheet">
    <link href="{{url('public/frontid/assets/lib/magnific-popup/dist/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{url('public/frontid/assets/lib/simple-text-rotator/simpletextrotator.css') }}" rel="stylesheet">
    <link href="{{url('public/frontid/assets/css/style.css') }}" rel="stylesheet">
    <link id="color-scheme" href="{{url('public/frontid/assets/css/colors/default.css') }}" rel="stylesheet">
    <style>
      @media (min-width: 991.98px){ 
        .class-subwin{
          margin-left: -141px !important;
        }
        .class-wind{
          margin:10px 100px 0 100px ;
        }
      }
    </style>
  </head>
  <body data-spy="scroll" data-target=".onpage-navigation" data-offset="60">
    <main>
      <div class="main">
        <div class="container-fluid" >
            <form id="image-upload" class="well form-horizontal" method="POST" >
               @csrf
            <fieldset>
              <!-- Form Name -->
              <legend>
                <center>
                  <img src="{{url('public/frontid/assets/logo/enkasite2.jpeg') }}" width="70" height="90">
                  <h2><b>Registration Form</b></h2>
                </center>
              </legend>
              <br>
              <div class="card m-3">
                <div class="col-md-6">
                  <div class="form-group">
                    <label class="col-md-6 control-label">Customer or Shop Name</label>  
                    <div class="col-md-6 inputGroupContainer">
                      <div class="input-group">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                        <input  name="name" placeholder="Shop Name" class="form-control"  type="text">
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                <label class="col-md-6 control-label">E-Mail</label>  
                <div class="col-md-6 inputGroupContainer">
                  <div class="input-group">
                    <span class="input-group-addon"><i class="glyphicon glyphicon-envelope"></i></span>
                    <input name="email" placeholder="E-Mail Address" class="form-control"  type="text">
                  </div>
                </div>
              </div>

              <!-- Text input-->
              <div class="form-group">
                <label class="col-md-6 control-label">Whatsapp No.</label>  
                <div class="col-md-6 inputGroupContainer">
                  <div class="input-group">
                    <span class="input-group-addon"><i class="glyphicon glyphicon-earphone"></i></span>
                    <input name="contact_no" placeholder="(+91)" class="form-control" type="text">
                  </div>
                </div>
              </div>
                   <!-- Text input-->
              <div class="form-group">
                <label class="col-md-6 control-label" >Password</label> 
                <div class="col-md-6 inputGroupContainer">
                  <div class="input-group">
                    <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                    <input name="password" placeholder="Password" class="form-control"  type="password">
                  </div>
                </div>
              </div>
              </div>
                <div class="col-md-6 class-subwin" >
            
                 <!-- Text input-->
                 <div class="form-group">
                <label class="col-md-6 control-label" >Logo</label> 
                <div class="col-md-6 inputGroupContainer">
                    <input type="hidden" value="cus" id="sell" name="sell" style="display:none" required="" />
                    <input type="file" id="imgInp1" name="imgInp1" style="display:none" required="" />
                  <div class="text-center">
                    <img id="blah1" src="{{url('public/adminid/images/jpg-6.png') }}" alt="your image" width="100" height="100" />
                  </div>

                  <span style="color: red">notice: Size 120*120 pixel only</span>
                </div>
              </div>
                </div>
              <!-- Text input-->
           
              <!-- Select Basic -->
              <!-- Success message -->
              <!-- Button -->
              <div class="form-group">
                <label class="col-md-4 control-label"></label>
                <div class="col-md-4"><br>
                  &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<button type="submit" class="btn btn-warning" >&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspSUBMIT <span class="glyphicon glyphicon-send"></span>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</button>
                </div>
              </div>
            </fieldset>
          </form>
        </div>
      </div>
      <!-- /.container -->
      </div>
      <div class="scroll-up"><a href="#totop"><i class="fa fa-angle-double-up"></i></a></div>
    </main>
    <!--  
      JavaScripts
      =============================================
      -->
    <script src="{{url('public/frontid/assets/lib/jquery/dist/jquery.js') }}"></script>
    <script src="{{url('public/frontid/assets/lib/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{url('public/frontid/assets/lib/wow/dist/wow.js') }}"></script>
    <script src="{{url('public/frontid/assets/lib/jquery.mb.ytplayer/dist/jquery.mb.YTPlayer.js') }}"></script>
    <script src="{{url('public/frontid/assets/lib/isotope/dist/isotope.pkgd.js') }}"></script>
    <script src="{{url('public/frontid/assets/lib/imagesloaded/imagesloaded.pkgd.js') }}"></script>
    <script src="{{url('public/frontid/assets/lib/flexslider/jquery.flexslider.js') }}"></script>
    <script src="{{url('public/frontid/assets/lib/owl.carousel/dist/owl.carousel.min.js') }}"></script>
    <script src="{{url('public/frontid/assets/lib/smoothscroll.js') }}"></script>
    <script src="{{url('public/frontid/assets/lib/magnific-popup/dist/jquery.magnific-popup.js') }}"></script>
    <script src="{{url('public/frontid/assets/lib/simple-text-rotator/jquery.simple-text-rotator.min.js') }}"></script>
    <script src="{{url('public/frontid/assets/js/plugins.js') }}"></script>
    <script src="{{url('public/frontid/assets/js/main.js') }}"></script>
    <script>

      function readURL(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        if(this.width > 300 || this.height > 300) {
          alert('Please upload proper image with exact size : 120 x 130');
        } else{
          $('#blah1').attr('src', e.target.result);
        }
      }
      reader.readAsDataURL(input.files[0]); // convert to base64 string
    }
  }
  $("#imgInp1").change(function() {
    readURL(this);
  });
      
    </script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script type="text/javascript">
  $(document).ready(function (e) {
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
    $('#blah1').click(function(){ $('#imgInp1').trigger('click'); });
    $('#blah2').click(function(){ $('#imgInp2').trigger('click'); });
    $('#blah3').click(function(){ $('#imgInp3').trigger('click'); });
    $('#image-upload').submit(function(e) {
      e.preventDefault();
      var formData = new FormData(this);
      $.ajax({
        type:'POST',
        url: "{{ route('register')}}",
        data: formData,
        cache:false,
        contentType: false,   
        processData: false,
        success: (data) => {
          this.reset();
          location.href="welcome";
        }
      });
    });
  });
</script>
  </body>
</html>