<!DOCTYPE html>
<html lang="en-US" dir="ltr">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <!--  <link rel="icon" type="image/x-icon" href="{{url('public/frontid/assets/logo/enkasite2.jpeg') }}"> -->
      <title>New School</title>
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
                           <h2><b>IDCARD Generate</b></h2>
                        </center>
                     </legend>
                     <br>
                     <div class="card m-3">
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="col-md-6 control-label">{{$db_val->stu_name}}</label>  
                              <div class="col-md-6 inputGroupContainer">
                                 <div class="input-group">
                                    <img 
                                        src="{{
                                        url('public/stud/stud_000'.$db_val->id.'/'.$db_val->stu_name.'.jpg') }}">
                                 </div>
                              </div>
                           </div>
                          
                     </div>
                     <div class="col-md-6 class-subwin" >
                        <!-- Text input-->
                        <div class="form-group">
                           <label class="col-md-6 control-label" >ID CARD</label> 
                           <div class="col-md-6 inputGroupContainer">
                              <div id="blah1">
                                    <div class="imgPreview" id="imgPreview" style="background-image: url({{$db_val->school}});width: 250px;height: 157px;" > 
                                       <p id="name_set" style="padding-left: 130px;padding-top: 55px;font-size: 14px;">{{$db_val->stu_name}}</p>
                                       <p id="mob_set" style="padding-left: 161px;padding-top: 3px;font-size: 9px;">{{$db_val->contact_no}}</p>
                                       <p id="dob_set" style="margin-top: -33px;padding-left: 97px;
                                        padding-top: 0px;font-size: 8px;">{{$db_val->stu_dob}}</p>
                                       <p id="email_set" style="margin-top:13px;padding-left:141px;padding-top:-6px;
                                       font-size:9px;">{{$db_val->email}}</p>
                                       <p id="address_set" style="margin-top: -41px;
                                        padding-left: 91px;
                                        padding-top: 0px;
                                        font-size: 10px;">
                                        @if($db_val->stu_add !='')
                                        {{$db_val->stu_add}}
                                        @else
                                        -
                                        @endif
                                     </p>
                                       <p id="img_set" style="padding-left: 76px;
                                        padding-top: 3px;
                                        font-size: 14px;">
                                       <img id="im_prv" style="margin-left: -62px !important;
                                        margin-top: -159px !important;
                                        height: 93px !important;
                                        width: 72px !important;" 
                                        src="{{
                                        url('public/stud/stud_000'.$db_val->id.'/'.$db_val->stu_name.'.jpg') }}"></p>
                                    </div>
                              </div>
                           </div>
                        </div>
                     </div>
                        <!-- Text input-->
                        <!-- Select Basic -->
                        <!-- Success message -->
                        <!-- Button -->
                    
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
         function getname(){
            var stu_name =$('#stu_name').val();
            var stu_dob =$('#stu_dob').val();
            var contact_no =$('#contact_no').val();
            var email =$('#email').val();
            var stu_add =$('#stu_add').val();

            $('#name_set').html(stu_name);
            $('#dob_set').html(stu_dob);
            $('#email_set').html(email);
            $('#address_set').html(stu_add);
            $('#img_set').html(stu_dob);
            $('#mob_set').html(contact_no);
            // $('#dob_set').html(stu_dob);
         }

         function readURL(input) {
            if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#stud_photo').attr('src', e.target.result);
                $('#im_prv').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]); // convert to base64 string
            }
         }
         $("#stud_photoval").change(function() {
            readURL(this);
         });

         function readURL1(input) {
            if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#school_logo').attr('src', e.target.result);
                // $('#img_set img').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]); // convert to base64 string
            }
         }
         $("#school_logoval").change(function() {
            readURL1(this);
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
           $('#image-upload').submit(function(e) {
             e.preventDefault();
             var formData = new FormData(this);
             $.ajax({
               type:'POST',
               url: "{{ route('studentdetailsentry')}}",
               data: formData,
               cache:false,
               contentType: false,   
               processData: false,
               success: (data) => {
                 this.reset();
                 alert('success')
                 location.href="idcardgenerate";
               }
             });
           });
         });
         function getdes(){
           var school = $('#school').val();
           // alert(school)
           // $('#blah1').attr('src', profileimg);
           $.ajax({
             type:'get',
             url:"{{ url('getimgid')}}",
             type: 'get',
             data: {
                 img: school,
             },
             success: (data) => {
               $('#blah1').append(data);
               }
           });
         }
         
      </script>
      <style type="text/css">
      <style type="text/css">
         .imgshow-w {
         float: left;
         margin: 10px;
         cursor: pointer;
         width: 120px;
         height: 120px;
         position: relative;
         }
         .close{
         position: absolute;
         top: 0;
         right: 0;
         z-index: 9999;
         }
         #imgInp1,#imgInp2,#imgInp3,#imgInp4,#imgInp5,
         #imgInp6,#imgInp7,#imgInp8,#imgInp9,#imgInp10,
         .up_det,.disnonedet,.disnonecatdet,.up_catdet{
         display: none;
         }
         .imgshow-w{
         width: 210px;
         height: 222px;
         margin-top: 40px;
         }
         .imgPreview {
         /*display: none;*/
         height: 158px;
         width: 250px;
         }
         #name_set {
         padding-left: 76px;
         padding-top: 55px;
         font-size: 14px;
         }
         #mob_set {
         padding-left: 141px;
         padding-top: 3px;
         font-size: 9px;
         }
         #email_set {
         margin-top: 13px;
         padding-left: 141px;
         padding-top: -6px;
         font-size: 9px;
         }
         #address_set {
         margin-top: -30px;
         padding-left: 0px;
         padding-top: 0px;
         font-size: 10px;
         }
         #dob_set {
         margin-top: -28px;
         padding-left: 0px;
         padding-top: 0px;
         font-size: 8px;
         }
         #email_set {
         margin-top: 12px;
         padding-left: 156px;
         padding-top: 0px;
         font-size: 9px;
         }
         #img_set img
         {
         margin-left: -151px !important;
         margin-top: -147px !important;
         height: 87px !important;
         width: 72px !important;
         }
         .imgPreview img {
         width: 210px;
         height: 222px;
         margin-top: 40px;
         } 
         .imgshow-w{
         width: 210px;
         height: 222px;
         margin-top: 40px;
         }
         .imgshow-w img{
         width: 100%;
         height: 100%;
         }
         .disnone{
         display: none;
         }
      </style>
      </style>
   </body>
</html>