<!DOCTYPE html>
<html lang="en-US" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>saaboo</title>
    <link href="front/assets/lib/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="front/assets/lib/animate.css/animate.css" rel="stylesheet">
    <link href="front/assets/lib/components-font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="front/assets/lib/et-line-font/et-line-font.css" rel="stylesheet">
    <link href="front/assets/lib/flexslider/flexslider.css" rel="stylesheet">
    <link href="front/assets/lib/owl.carousel/dist/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="front/assets/lib/owl.carousel/dist/assets/owl.theme.default.min.css" rel="stylesheet">
    <link href="front/assets/lib/magnific-popup/dist/magnific-popup.css" rel="stylesheet">
    <link href="front/assets/lib/simple-text-rotator/simpletextrotator.css" rel="stylesheet">
    <link href="front/assets/css/style.css" rel="stylesheet">
    <link id="color-scheme" href="front/assets/css/colors/default.css" rel="stylesheet">
  </head>
  <body data-spy="scroll" data-target=".onpage-navigation" data-offset="60">
    <main>
      
      <div class="announcement">
        <p>Protective Cases!&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<a href="">From Rs.149 -></a></p>
      </div>
      <nav class="navbar navbar-custom navbar-transparent" role="navigation" style="margin-bottom: 0px;">
        <div class="container">
          <div class="navbar-header">
            <button class="navbar-toggle" type="button" data-toggle="collapse" data-target="#custom-collapse"><span class="sr-only">Toggle navigation</span><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></button><a class="navbar-brand" href="index.html">saaboo.com</a>
          </div>



<!-- editsablee -->

<div class="site-header site-header-search align hide  ">
  <div class="sam">
    <a href="products.html"><i class="site-search searcher"></i></a>
  
<input type="text" class="site-search-input"  placeholder="search">
</div>
<button type="reset" class="site-search site-search-reset bttn"> <i class="fa fa-close" ></i></button>
</div>

<!-- editable -->





          <div class="collapse navbar-collapse" id="custom-collapse">
            <ul class="nav navbar-nav navbar-right">
              <li><a class="" href="Back_cases.html">Back cases</a></li>
              <li><a class="" href="Mobile.html">Mobile</a></li>
              <li><a class="" href="single_product.html">Single product</a></li>
              <li><a class="" href="products.html">Products</a></li>
              <li><a class="" href="Mobile_Shoppie.html">Mobile shop</a></li>
              <li><a class="" href="phone_cases.html">Phone Cases</a></li>              
              <li class="dropdown"><a class="dropdown-toggle" href="#" data-toggle="dropdown">More Products</a>
                <ul class="dropdown-menu" role="menu">
                  <li><a href="#">Smoke Cases</a></li>
                  <li class="dropdown"><a class="dropdown-toggle" href="#" data-toggle="dropdown">Accessories</a>
                    <ul class="dropdown-menu">
                      <li><a href="#">Cartoon Mobile Gripper</a></li>
                    </ul>
                  </li>
                  <li class="dropdown"><a class="dropdown-toggle" href="#" data-toggle="dropdown">Apparels</a>
                    <ul class="dropdown-menu">
                      <li><a href="#">Unisex T-shirts</a></li>
                    </ul>
                  </li>
                </ul>
              </li>
             <li><a href="track.html">Track Your Order</a></li>
             <li><a href="faq.html">FAQ's&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
             <li class=""><a href="products.html"><i class="fa fa-search   site-search"></i></a></li>
             <li><a><i class="fa fa-user"></i></a></li>
             <li><a href="shop_checkout.html"><i class="fa fa-shopping-cart "></i></a></li>
            </ul>
          </div>
        </div>
      </nav>
      <div class="main">
        <section class="module">
          <div class="container">
            <div class="row">
              <div class="col-sm-6 col-sm-offset-3">
                <h1 class="module-title font-alt">Account</h1>
                <a href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">Logout</a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                      @csrf
                  </form>
              </div>
            </div>
           
            <hr class="divider-w">
            <div class="row mt-70">
              <div class="col-sm-5 col-sm-offset-7">
                <div class="shop-Cart-totalbox">
                  <h4 class="font-alt">Account Details</h4>
                  <table class="table table-striped table-border checkout-table">
                    <tbody>
                      <tr>
                        <th>Cart Subtotal :</th>
                        <td>Rs.40.00</td>
                      </tr>
                      <tr>
                        <th>Shipping Total :</th>
                        <td>Rs.2.00</td>
                      </tr>
                      <tr class="shop-Cart-totalprice">
                        <th>Total :</th>
                        <td>Rs.42.00</td>
                      </tr>
                    </tbody>
                  </table>
                  <button class="btn btn-lg btn-block btn-round btn-d" type="submit">Proceed to Checkout</button>
                </div>
              </div>
            </div>
          </div>
        </section><div class="module-small bg-dark">
          <div class="container">
            <div class="row">
              
              <div class="col-sm-6">
                <div class="widget">
                  <h5 class="widget-title font-alt">Get Help</h5>
                  <ul class="help">
                  <li>  <a href="#">Account</a></li>
                  <li> <a href="#">Offers</a></li>
                  <li>  <a href="#">FAQs</a></li>
                 <li> <a href="#">About Us</a></li> 
                   <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Track Your Order</a></li>
                  </ul>
                </div> <br>

                <!-- e -->
                <div class="widget">
                  <h5 class="widget-title font-alt">Subscribe To E-mail</h5>
                  <ul class="widget-posts">
                    <li class="clearfix">
                      <div class="form-group">
                        <input class="form-control" id="username" type="text" name="username" placeholder="Username"/>
                      </div>
                    </li>
                  </ul>
                </div>
                <!-- e -->




              </div>
              <div class="col-sm-6">
                <div class="widget">
                  <h5 class="widget-title font-alt">Legal</h5>
                <ul class="legal"> <li> <a href="#">Privacy policy</a></li>
                  <li>  <a href="#">Refund Policy</a></li>
                  <li> <a href="#">Shipping POlicy</a> </li>
                  <li></li> <a href="#">Terms of service</a></li>
                </ul> 
                    
                  <ul class="icon-list">
                  </ul>
                </div>
              </div><br>


            </div>
          </div>
        </div>
        <hr class="divider-d">
        <footer class="footer bg-dark">
          <div class="container">
            <div class="row">
              <div class="col-sm-6">
                <p class="copyright font-alt">&copy; 2022&nbsp;<a href="index.html">Saaboo</a>, All Rights Reserved</p>
              </div>
              <div class="col-sm-6">
                <div class="footer-social-links"><a href="#"><i class="fa fa-facebook"></i></a><a href="#"><i class="fa fa-twitter"></i></a><a href="#"><i class="fa fa-instagram"></i></a><a href="#">
                </div>
              </div>
            </div>
          </div>
        </footer>
      </div>
      <div class="scroll-up"><a href="#totop"><i class="fa fa-angle-double-up"></i></a></div>
    </main>
    <!--  
    JavaScripts
    =============================================
    -->
    <script src="front/assets/lib/jquery/dist/jquery.js"></script>
    <script src="front/assets/lib/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="front/assets/lib/wow/dist/wow.js"></script>
    <script src="front/assets/lib/jquery.mb.ytplayer/dist/jquery.mb.YTPlayer.js"></script>
    <script src="front/assets/lib/isotope/dist/isotope.pkgd.js"></script>
    <script src="front/assets/lib/imagesloaded/imagesloaded.pkgd.js"></script>
    <script src="front/assets/lib/flexslider/jquery.flexslider.js"></script>
    <script src="front/assets/lib/owl.carousel/dist/owl.carousel.min.js"></script>
    <script src="front/assets/lib/smoothscroll.js"></script>
    <script src="front/assets/lib/magnific-popup/dist/jquery.magnific-popup.js"></script>
    <script src="front/assets/lib/simple-text-rotator/jquery.simple-text-rotator.min.js"></script>
    <script src="front/assets/js/plugins.js"></script>
    <script src="front/assets/js/main.js"></script>


    <script>
      $('.site-search').click(function() {
          
      $('.site-header').toggleClass('hide');
      $('.navbar-right').hide();
      
      
      if (!$('.site-header-search').is('.hide')) {
        $('.site-search-input').focus();
      }else{
      $('.navbar-right').show();
    
      }
    });
    
    </script>
  </body>
</html>