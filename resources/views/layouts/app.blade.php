    @if(request()->segment(count(request()->segments()))  === 'login')


<!DOCTYPE html>
<html lang="en-US" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="{{url('public/frontid/assets/logo/enkasite2.jpeg') }}">
    <title>Enka Site</title>
    <link rel="icon" type="image/x-icon" href="{{ url('public/frontid/assets/logo/enkasite2.jpeg') }}">
  </head>

<!-- SEO -->
<meta name="apple-mobile-web-app-capable" content="yes"/>
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<meta content="True" name="HandheldFriendly"/>
<meta id="viewport-tag" name="viewport" content="width=device-width, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0, initial-scale=1, shrink-to-fit=no, viewport-fit=cover"/>
<title>Tamilnadu No.1 Local Search & Business Listing Website |  Enkasite</title>
<meta name="Title" content="Tamilnadu No.1 Local Search & Business Listing Website |  Enkasite" />
<meta name="description" content="Enkasite Best Local Search Website, Business Directory, Business Website, Tamilnadu Local Search Engine, Online Advertising in Madurai, Business Search Website, Digital Marketing in Madurai">
<meta name="keywords" content="Enkasite Best Local Search Website, Business Directory, Business Website, Tamilnadu Local Search Engine, Online Advertising in Madurai, Business Search Website, Digital Marketing in Madurai" />
<link rel="canonical" href="https://www.enkasite.com/">
<meta name="distribution" content="global">
<meta http-equiv="content-language" content="en-gb">
<meta name="city" content="Madurai">
<meta name="geo.region" content="IN">
<meta name="state" content="Tamil Nadu">

<meta name="key-phrases" content="Enkasite Best Local Search Website, Business Directory, Business Website, Tamilnadu Local Search Engine, Online Advertising in Madurai, Business Search Website, Digital Marketing in Madurai">
<meta name="classification" content="Enkasite Best Local Search Website, Business Directory, Business Website, Tamilnadu Local Search Engine, Online Advertising in Madurai, Business Search Website, Digital Marketing in Madurai">
<meta name="topic" content="Enkasite Best Local Search Website, Business Directory, Business Website, Tamilnadu Local Search Engine, Online Advertising in Madurai, Business Search Website, Digital Marketing in Madurai">
<meta name="subject" content="Enkasite Best Local Search Website, Business Directory, Business Website, Tamilnadu Local Search Engine, Online Advertising in Madurai, Business Search Website, Digital Marketing in Madurai" >

<meta name="theme-color" content="#662e8e"/>
<meta name="publisher" content="www.enkasite.com" />
<meta name="author" content="www.enkasite.com" />
<meta name="copyright" content="www.enkasite.com" />
    
<meta name="rating" content="General" />
<meta name="ROBOTS" content="index, follow"/>
<meta name="revisit-after" content="Daily">
<meta name="googlebot" content="index, follow">
<meta name="bingbot" content="index, follow">
    
<meta name="audience" content="All" />
<meta name="resource-type" content="Web Page" />
<meta name="doc-type" content="Web Page" />
<meta name="doc-class" content="Published" />
<meta name="doc-rights" content="Public Domain" />
<meta name="Email" content="support@enkasite.com" />

<!-- Open Graph / Facebook -->
<meta property="og:locale" content="en_US" />  
<meta property="og:site_name" content="Enkasite" />
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.enkasite.com/login">
<meta property="og:title" content="Tamilnadu No.1 Local Search & Business Listing Website | Enkasite">
<meta property="og:description" content="The Enkasite for Business website helps you to connect & reach out to potential customers in your area/town directly. An opportunity to grow your business many times">
<meta property="og:image" content="">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="https://www.enkasite.com/">
<meta property="twitter:title" content="Tamilnadu No.1 Local Search & Business Listing Website | Enkasite">
<meta property="twitter:description" content="The Enkasite for Business website helps you to connect & reach out to potential customers in your area/town directly. An opportunity to grow your business many times">
<meta property="twitter:image" content="">
<meta name="twitter:site" content="@enkasite"com> 
<meta name="twitter:creator" content="@enkasite"com>


<link href="//netdna.bootstrapcdn.com/bootstrap/3.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//netdna.bootstrapcdn.com/bootstrap/3.0.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
<!------ Include the above in your HEAD tag ---------->


  <div class="tile">
  <div class="tile-header">
    <h2 style="color: white; opacity: .75; font-size: 4rem; display: flex; justify-content: center; align-items: center; height: 100%;">SIGN IN</h2>

  </div>

  
  <div class="tile-body">
    <form  method="POST" action="">
      @csrf
      
       <label class="form-input">
        <i class="material-icons"></i>
        <input type="text" autofocus="true" id="email" name="email" required />
        <span class="label">Username</span>
        <div class="underline"></div>
      </label>
      
      <label class="form-input">
        <i class="material-icons"></i>
        <input type="password" id="password" name="password" required />
        <span class="label">Password</span>
        <div class="underline"></div>
      </label>
      
      <div class="submit-container clearfix" style="margin-top: 2rem;">          
        <div id="submit" role="button" type="button" class="btn btn-primary float-left" tabindex="0">
          <a href="{{url('welcome')}}" style="float: right;"> 
            <span>HOME</span>
          </a>
        </div>
      
         <button role="button" type="submit" class="btn btn-irenic float-right">
          <span>SIGN IN</span>

        </button>
        <br>
        <a class="reg" href="register">New Customer <span> Register here</span> </a>
        
        <div class="login-pending">
          <div class=spinner>
            <span class="dot1"></span>
            <span class="dot2"></span>
          </div>
          
          <div class="login-granted-content">
            <i class="material-icons">done</i>
          </div>
        </div>
      </div>
    </form>
  </div>

</div>
<style type="text/css">
  .reg {
    color: #000 !important;
    text-decoration: none;
    }
    .reg span {
    color: green !important;
    text-decoration: none;
    }
  @import url("https://fonts.googleapis.com/css?family=Source+Sans+Pro:200,200i,300,300i,400,400i,600,600i,700,700i,900,900i|Monoton");
@import url("https://fonts.googleapis.com/icon?family=Material+Icons");
* {
  box-sizing: border-box;
}
a {
     color: #fff !important; 
    text-decoration: none;
}

html {
  font-size: 14px;
}

body {
  background: linear-gradient(to bottom, #68d8d6, #ffffff);
  color: #454749;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Source Sans Pro', sans-serif;
  min-height: 100vh;
}

h1, h2, h3, h4, h5, h6 {
  font-family: Monoton, sans-serif;
  margin-bottom: .5rem;
}

/**
 * Tiles
 */
.tile {
  background-color: #ffffff;
  border-radius: .1rem;
  box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.2), 0 0.25rem 0.25rem rgba(0, 0, 0, 0.2);
  position: relative;
  width: 100%;
  min-width: 320px;
  max-width: 24rem;
  overflow: hidden;
}
.tile .tile-header {
  background-image: url("https://res.cloudinary.com/dgmilxzy7/image/upload/c_scale,w_500,o_75,b_rgb:07beb8/v1506735375/CodePen/ViddenPixel.jpg");
  background-position: center;
  background-size: cover;
  height: 12rem;
}
.tile .tile-body {
  padding: 2rem;
}

/**
 * Forms
 */
.form-input {
  display: block;
  position: relative;
  margin-bottom: 1rem;
}
.form-input > .material-icons {
  position: absolute;
  font-size: 1.5rem;
  top: 1.2rem;
}
.form-input > .material-icons ~ input, .form-input > .material-icons ~ .label, .form-input > .material-icons ~ .underline {
  margin-left: 2.25rem;
  width: calc(100% - 2.25rem);
}
.form-input input {
  border: none;
  box-shadow: none;
  padding-top: 1.5rem;
  padding-right: 0;
  padding-bottom: 0.5rem;
  padding-left: 0;
  outline-style: none;
  width: 100%;
}
.form-input input ~ .label {
  color: #868e96;
  font-size: 1rem;
  margin: 0;
  pointer-events: none;
  position: absolute;
  top: 1.5rem;
  left: 0;
  transition: top .2s,font .2s;
  z-index: 1;
}
.form-input input ~ .underline {
  background-color: #bdc1c5;
  height: 1px;
  width: 100%;
  position: absolute;
  bottom: 0;
}
.form-input input:hover ~ .underline, .form-input input:focus ~ .underline {
  background-color: #07beb8;
}
.form-input input:hover ~ .label, .form-input input:focus ~ .label {
  color: #07beb8;
}
.form-input input:focus ~ .underline {
  height: 2px;
}
.form-input input:focus ~ .label, .form-input input:valid ~ .label {
  top: 0;
  font-size: 0.85rem;
}
.form-input input:-webkit-autofill ~ .label {
  top: 0;
  font-size: 0.85rem;
}

/**
 * Buttons
 */
.btn {
  border-radius: .2rem;
  display: inline-block;
  padding-top: 0.5rem;
  padding-right: 1rem;
  padding-bottom: 0.5rem;
  padding-left: 1rem;
}

.btn, [role="button"], [type="button"] {
  -ms-touch-action: manipulation;
  touch-action: manipulation;
  cursor: pointer;
}

.btn-irenic {
  background-color: #07beb8;
  color: white;
}
.btn-irenic:hover, .btn-irenic:focus, .btn-irenic:active {
  background-color: #06a5a0;
}

.btn-serene {
  background-color: #3dccc7;
  color: white;
}
.btn-serene:hover, .btn-serene:focus, .btn-serene:active {
  background-color: #32beb9;
}

.btn-tranquil {
  background-color: #68d8d6;
  color: white;
}
.btn-tranquil:hover, .btn-tranquil:focus, .btn-tranquil:active {
  background-color: #54d3d0;
}

.btn-calm {
  background-color: #9ceaef;
  color: white;
}
.btn-calm:hover, .btn-calm:focus, .btn-calm:active {
  background-color: #86e5eb;
}

.btn-cool {
  background-color: #c4fff9;
  color: white;
}
.btn-cool:hover, .btn-cool:focus, .btn-cool:active {
  background-color: #abfff6;
}

.btn-ice {
  background-color: #ffffff;
  color: white;
}
.btn-ice:hover, .btn-ice:focus, .btn-ice:active {
  background-color: #f2f2f2;
}

.btn-base {
  background-color: #454749;
  color: white;
}
.btn-base:hover, .btn-base:focus, .btn-base:active {
  background-color: #393a3c;
}

/**
 * Utilities
 */
.clearfix:after {
  content: "";
  display: table;
  clear: both;
}

.float-right {
  float: right;
}

/**
 *
 */
.submit-container {
  position: relative;
}
.submit-container #submit {
  position: relative;
  z-index: 2;
  outline: none;
  opacity: 1;
  transition: transform .1s ease-in, opacity .1s ease-in, border-radius .1s ease-in;
  right: -1px;
}
.submit-container #submit span {
  opacity: 1;
  transition: opacity .1s ease-in;
}
.submit-container #submit.pending {
  transform: scale(0.55, 1.5);
  background-color: #07beb8;
  border-radius: 50%;
  opacity: 1;
}
.submit-container #submit.pending span {
  opacity: 0;
}
.submit-container #submit.pending ~ .login-pending {
  opacity: 1;
  transform: scale(1, 1);
  z-index: 3;
}
.submit-container #submit.granted ~ .login-pending {
  opacity: 1;
  transform: translate(-9rem, -11rem) scale(18, 18);
  z-index: 3;
}
.submit-container #submit.granted ~ .login-pending .spinner {
  opacity: 0;
}
.submit-container #submit.granted ~ .login-pending .login-granted-content {
  opacity: 1;
}
.submit-container .login-pending {
  height: 3rem;
  width: 3rem;
  background-color: #07beb8;
  position: absolute;
  border-radius: 50%;
  right: 1rem;
  bottom: -0.5rem;
  opacity: 0;
  overflow: hidden;
  transform: translate(0, 0) scale(0.5, 0.5);
  transition: transform .2s ease-in, scale .2s ease-in;
  z-index: 1;
}
.submit-container .login-pending .login-granted-content {
  background-image: url(https://res.cloudinary.com/dgmilxzy7/image/upload/c_scale,w_700,o_25,b_rgb:07beb8/v1506735375/CodePen/ViddenPixel.jpg);
  background-position: center;
  background-size: cover;
  color: #ffffff;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100%;
  width: 100%;
  opacity: 0;
  position: absolute;
  top: 0;
  left: 0;
  transition: opacity .2s ease-in .2s;
  text-shadow: 0px 0px 20px #ffffff;
}
.submit-container .login-pending .login-granted-content .material-icons {
  font-size: 5px;
  position: relative;
  left: 1.25px;
}

.spinner {
  width: 3rem;
  height: 3rem;
  position: relative;
  margin: 0 auto;
}
.spinner .dot1, .spinner .dot2 {
  width: 100%;
  height: 100%;
  border-radius: 50%;
  background-color: #68d8d6;
  opacity: 0.6;
  position: absolute;
  top: 0;
  left: 0;
  -webkit-animation: dot-bounce 2.0s infinite ease-in-out;
  animation: dot-bounce 2.0s infinite ease-in-out;
}
.spinner .dot2 {
  -webkit-animation-delay: -1.0s;
  animation-delay: -1.0s;
}
@-webkit-keyframes dot-bounce {
  0%, 100% {
    -webkit-transform: scale(0);
  }
  50% {
    -webkit-transform: scale(1);
  }
}
@keyframes dot-bounce {
  0%, 100% {
    transform: scale(0);
    -webkit-transform: scale(0);
  }
  50% {
    transform: scale(1);
    -webkit-transform: scale(1);
  }
}
.label {
    display: inline;
    padding: .2em .6em .3em;
    font-size: 75%;
    font-weight: 400;
    line-height: 1;
    color: #fff;
    text-align: left;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: .25em;
}

</style>
@else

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
                        <input  name="cus_name" placeholder="Shop Name" class="form-control"  type="text">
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
                <label class="col-md-6 control-label">Contact No.</label>  
                <div class="col-md-6 inputGroupContainer">
                  <div class="input-group">
                    <span class="input-group-addon"><i class="glyphicon glyphicon-earphone"></i></span>
                    <input name="contact_no" placeholder="(+91)" class="form-control" type="text">
                  </div>
                </div>
              </div>
                   <!-- Text input-->
              <div class="form-group">
                <label class="col-md-6 control-label" >Address</label> 
                <div class="col-md-6 inputGroupContainer">
                  <div class="input-group">
                    <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                    <textarea name="cus_add" placeholder="enter your Address" class="form-control"  type="text"></textarea>
                  </div>
                </div>
              </div>
                </div>
                <div class="col-md-6 class-subwin" >
                  <div class="form-group" >
                    <label class="col-md-6 control-label">Username</label>  
                    <div class="col-md-6 inputGroupContainer">
                      <div class="input-group">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                        <input  name="name" placeholder="Your user Name" class="form-control"  type="text">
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
                 <!-- Text input-->
              <div class="form-group">
                <label class="col-md-6 control-label" >location</label> 
                <div class="col-md-6 inputGroupContainer">
                  <div class="input-group">
                    <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                    <input name="cus_location" placeholder="(e.g: Kanyakumari)" class="form-control"  type="text">
                  </div>
                </div>
              </div>
              <!-- Text input-->
                 <div class="form-group">
                <label class="col-md-6 control-label" >Logo</label> 
                <div class="col-md-6 inputGroupContainer">
                    <input type="hidden" value="cus" id="sell" name="sell" style="display:none" required="" />
                    <input type="file" id="imgInp1" name="imgInp1" style="display:none" required="" />
                  <div class="text-center">
                    <img id="blah1" src="{{url('public/adminid/profilelogo/aal.jpg') }}" alt="enakasite_customer_logo " width="100" height="100" />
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
    @endif