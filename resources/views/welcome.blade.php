@include('layouts.header')
<!--**************** banner start ****************-->
<div class="indexbanner">
  <div id="myCarousel" class="carousel slide" data-ride="carousel">
    <!-- Indicators -->
    <!-- Wrapper for slides -->
    <div class="carousel-inner">
      <div class="item active">
        <img class="img-id" src="{{url('public/assets/slider/enkasite_banner_1.jpeg') }}" title="best site in {{$city}}" alt="best site in {{$city}}" style="width:100%;">
      </div>
      <div class="item">
        <img  class="img-id" src="{{url('public/assets/slider/enkasite_banner_2.jpeg') }}" title="best site in {{$city}}" alt="best site in {{$city}}" style="width:100%;">
      </div>
      <div class="item">
        <img  class="img-id" src="{{url('public/assets/slider/Banner-03.jpg') }}" title="best site in {{$city}}" alt="best site in {{$city}}" style="width:100%;">
      </div>
      <div class="item">
        <img  class="img-id" src="{{url('public/assets/slider/Banner-04.jpg') }}" title="best site in {{$city}}" alt="best site in {{$city}}" style="width:100%;">
      </div>
      <div class="item">
        <img  class="img-id" src="{{url('public/assets/slider/Banner-05.jpg') }}" title="best site in {{$city}}" alt="best site in {{$city}}" style="width:100%;">
      </div>
      <div class="item">
        <img  class="img-id" src="{{url('public/assets/slider/Banner-06.jpg') }}" title="best site in {{$city}}" alt="best site in {{$city}}" style="width:100%;">
      </div>
      <div class="item">
        <img  class="img-id" src="{{url('public/assets/slider/Banner-07.jpg') }}" title="best site in {{$city}}" alt="best site in {{$city}}" style="width:100%;">
      </div>
    </div>
  </div>
</div>
<br>
<style type="text/css">
  @media (min-width: 100px) and (max-width: 767px){
      p.listproductloc {
        font-size: 10px !important;
      }
      img.img-responsive.non-premium {
        margin: 20px auto;
        padding: 15px !important;
      }
      .productlistrate .pull-right {
        float: left !important;
      }
  }

</style>
<!-- box 1 ad --> 
<div class="container-fluid">
  <div class="container containernospacep2">
    <div class="clearfix">&nbsp;</div>
    <div id="post-data">
      <div id="dl_skeleton" >
        @foreach($use_productphone as $use_productphones)
        <!-- skeleton loader start -->
        <div class="col-md-6 col-xs-12 col-sm-12 column">
          <div class="decorationnone" >
            <div class="listbox " >
              <div class="listboxleft">
                 <?php
                $folderPath = 'public/projects/projects_000'.$use_productphones->id;
                $fileCount = count(glob($folderPath . '/*'));
                ?> 
                @if($fileCount =='0')
                <img src="{{url('public/frontid/assets/logo/enkasite2.jpeg') }}" title="{{$use_productphones->p_name}} near by {{$city}}" alt="{{$use_productphones->p_name}} near by {{$city}}" class="img-responsive non-premium non-premiumimgp2" width="150" height="150" >
                @else
                  <img src="{{url('public/projects/projects_000'.$use_productphones->id
            .'/srjs1.png')}}" title="{{$use_productphones->p_name}} near by {{$city}}" alt="{{$use_productphones->p_name}} near by {{$city}}" class="img-responsive non-premium non-premiumimgp2" >
              @endif
                <div class="icon-wishlist pull-right"></div>
              
                <div class="listboxright">
                  <h5 class="productlisttitle">{{$use_productphones->p_name }}</h5>
                  <p class="productlistrate"><i class="fas fa-map-marker-alt map"></i>&nbsp;<span class="spanc">
                    @if($use_productphones->p_land != '')
                    {{$use_productphones->p_land}},
                    @endif
                    {{$use_productphones->p_city}} </span></p>
                                 
                  <p class="productlistrate listproductloc" style="padding-top: 30px;"> Rating
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star checked"></span>
                    <span class="fa fa-star"></span>
                    <span class="fa fa-star"></span>
                  </p>
                  <p class="productlistrate" style="margin-top: 30px;"><span class="spanc listproductloc1 pull-right"><i class="fa fa-calendar-o" aria-hidden="true"></i>&nbsp;{{Carbon\Carbon::parse($use_productphones->created_at)->format('M d') }}
                    </span></p>
                  <p style="padding-top: 60px;">
                      <button type="button" id="{{$use_productphones->id}}" 
                        onclick="getid({{$use_productphones->id}})" 
                        data-id="{{$use_productphones->p_name}}" 
                        class="hiddensmsize custom-btn-head btn-3-head ">View Details</button></p>
                  
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- skeleton loader end -->
        @endforeach
      </div>
    </div>
  </div>
</div>
<br>
@include('layouts.footer')
 <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js'></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js'></script>
  <script type="text/javascript">
    function getid(event){
       var idval =$('#'+event).attr("data-id");
       // alert(idval);
               location.href = 'Kanyakumari?'+idval+'&&dataid='+event+'&&dataval='+idval;
     }
    function getproductall(event){
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
         // alert(CSRF_TOKEN);
        location.href = "allproduct?dataid="+event+"&product="+CSRF_TOKEN;
    }

    var page =1;
    var pagetotal = '<?php echo count($use_productphone); ?>';

    $(window).scroll(function() { 
      var height1=$('footer').height();
      var height2=0;
      var height4=$("#post-data").height();
      var footer_height=parseInt(height1)+parseInt(height2)+parseInt(height4);
      if(pagetotal >= page){
        if ($(document).height() - $(this).height() - footer_height < $(this).scrollTop()) {
          page++;
          $('#dl_skeleton_second').hide();
          hompageads_loadmore(page);
        }
      }
      });
    
    function hompageads_loadmore(page) {
      $('#dl_skeleton_second').show();
      var  url= "getloaddata";
      $.ajax({
        url: url,
        type: 'GET',
        dataType: 'html',
        data: { page: page} ,
        success: function(data) {
          // alert(data)
          $('#dl_skeleton_second').hide();
          $("#post-data").append(data);
        }
      });
    }
    function hompageads(page) {
      var  url= "getloaddata";
      $.ajax({
        url: url,
        type: 'GET',
        dataType: 'html',
        data: { page: page} ,
        success: function(data) {
          // alert(page)
          $('#dl_skeleton').hide();
          $("#post-data").append(data);
        }
      });
    }
    hompageads(1); 

  </script>