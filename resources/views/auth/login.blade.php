<!DOCTYPE html>
<html lang="en">
<head>
  <title>School Login</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="{{url('public/login/images/icons/favicon.ico')}}"/>
  <link rel="stylesheet" type="text/css" href="{{url('public/login/vendor/bootstrap/css/bootstrap.min.css')}}">
  <link rel="stylesheet" type="text/css" href="{{url('public/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css')}}">
  <link rel="stylesheet" type="text/css" href="{{url('public/login/fonts/iconic/css/material-design-iconic-font.min.css')}}">
  <link rel="stylesheet" type="text/css" href="{{url('public/login/css/util.css')}}">
  <link rel="stylesheet" type="text/css" href="{{url('public/login/css/main.css')}}">

</head>
<body>
  
  <div class="limiter col-md-12" style="padding: 0px;">
    <div class="container-login100" style="background-image: url('public/login/images/bg-05.jpg');">
      <div class="row col-md-12">
        <div class="wrap-login100" style="margin: 0 auto;">
          <form class="login100-form validate-form"  method="POST" action="">
             @csrf
            <span class="login100-form-title p-b-15 ">
              PSN COLLEGE OF NURSHING
            </span>
            <span class="login100-form-logo">
              <i class="zmdi zmdi-balance"></i>
            </span>         
            <div class="wrap-input100 validate-input" data-validate = "Enter username">
              <input class="input100" type="text" id="email" name="email"  placeholder="Email">
              <span class="focus-input100" data-placeholder="&#xf207;"></span>
            </div>
            <div class="wrap-input100 validate-input" data-validate="Enter password">
              <input class="input100" type="password" id="password" name="password" placeholder="Password">
              <span class="focus-input100" data-placeholder="&#xf191;"></span>
            </div>
            <div class="container-login100-form-btn">
              <button class="login100-form-btn">
                Login
              </button>
            </div>
          <!--   <div class="text-center p-t-30">
              <a class="txt1" href="#">
                Forgot Password?
              </a>              
            </div>   -->          
          </form>
        </div>  
      </div>  
      <div class="col-md-12 col-sm-12">
        <div class="text-center" style="margin: 0 auto;color: #fff;">
          <span>Copyright  &copy; 2017 - <script>document.write(new Date().getFullYear())</script>  
            <a href="http://srjstechnologies.com" target="_blank" class="text-bold-800" style="color: #71bd46 ;" >&nbsp;<b>SRJS Technologies</b> </a> , &nbsp;All rights reserved. 
          </span>         
        </div>
      </div>  
    </div>
  </div>  
  
  <script src="{{url('public/login/vendor/jquery/jquery-3.2.1.min.js')}}"></script>
  <script src="{{url('public/login/vendor/bootstrap/js/popper.js')}}"></script>
  <script src="{{url('public/login/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
  <script src="{{url('public/login/js/main.js')}}"></script>

</body>
</html>