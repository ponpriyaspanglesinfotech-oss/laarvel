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
                <h3>Id Card Models</h3>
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
                              <label for="">Upload Front Id Card Design</label>
                              <input class="form-control form-control-sm w-75"  type="file" name="imageFile[]" id="images" multiple="multiple">
                            </div>
                          </div>
                          <div class="col-lg-6">
                            <div class="form-group d-flex align-items-center justify-content-between ">
                              <label for="">Upload Back Id Card Design</label>
                              <input class="form-control form-control-sm w-75" type="file" name="back_imageFile[]" id="back_images" multiple="">
                            </div>
                          </div>
                          <div class="user-image mb-3 text-center">
                            <div class="col-lg-12">
                              <div class="row">
                                <div class="col-lg-6">
                                  <div class="imgPreview" id="imgPreview" >
                                    
                                  </div>
                                </div>
                                <div class="col-lg-6">
                                  <div class="imgPreview1" id="imgPreview1" >
                                    
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          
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
<script type="text/javascript">
  $(function() {
         // Multiple images preview with JavaScript
   var multiImgPreview = function(input, imgPreviewPlaceholder) {
       if (input.files) {
           var filesAmount = input.files.length;
           for (i = 0; i < filesAmount; i++) {
               var reader = new FileReader();
               reader.onload = function(event) {
                $(".imgPreview").css({"background-image": "url("+event.target.result+")"});  
                   // $($.parseHTML('<img>')).attr('src', event.target.result).appendTo(imgPreviewPlaceholder);
                   $('.disnone').show();
                   $('.imgPreview').show();
               }
               reader.readAsDataURL(input.files[i]);
           }
       }
   };
   $('#images').on('change', function() {
       multiImgPreview(this, 'div.imgPreview');
   });
   var multiImgbackPreview = function(input, imgPreviewPlaceholder) {
       if (input.files) {
           var filesAmount = input.files.length;
           for (i = 0; i < filesAmount; i++) {
               var reader = new FileReader();
               reader.onload = function(event) {
                $(".imgPreview1").css({"background-image": "url("+event.target.result+")"});  
                   // $($.parseHTML('<img>')).attr('src', event.target.result).appendTo(imgPreview1Placeholder);
                   $('.disnone').show();
                   $('.imgPreview1').show();
               }
               reader.readAsDataURL(input.files[i]);
           }
       }
   };
    $('#back_images').on('change', function() {
       multiImgbackPreview(this, 'div.imgPreview1');
   });
  }); 
  
  $(document).ready(function (e) {
   $.ajaxSetup({
     headers: {
       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
     }
   });
  
   $('#image-upload').submit(function(e) {
           alert('Image Add Processing');
     e.preventDefault();
     var formData = new FormData(this);
     $.ajax({
       type:'POST',
       url: "{{ url('uploadidcardmodel')}}",
       data: formData,
       cache:false,
       contentType: false,   
       processData: false,
       success: (data) => {
         this.reset();
           alert('Image Add Successfully');
         // setTimeout(function() {  
         //     location.href='profile';
         // }, 3000);
       }
     });
   });
  });
  
  function remo(event){
   // alert(event)
   $.ajax({
     type:'get',
     url:"{{ url('removeid')}}",
     type: 'get',
     data: {
         img: event,
     },
     success: (data) => {
         location.href='idcardmodel';
       }
   });
  }
  
  
 
  function getnewcol(){
   var cntid =parseInt($('#cntid').val());
   var cunt =parseInt(1); 
   $('#cntid').val(cntid+cunt);
   // alert(cntid);
    $.ajax({
     type:'get',
     url:"{{ url('getupde')}}",
     type: 'get',
     data: {
         cntid: cntid,
     },
     success: (data) => {
      var data1= "<p id=prof"+cntid+">"
      $('#getv').append(data);
      $('#photo').append(data1);

    }
   });
  }
</script>
<style type="text/css">
  .imgPreview {
    width: 300px;
    height: 700px;
  padding: 25px;
  /*background: url('public/admin/images/1.jpeg');*/
  background-repeat: no-repeat;
  /*background-size: 500px 1000px;*/
  background-size: 100%;
  }
  .imgPreview1 {
    width: 300px;
    height: 700px;
  padding: 25px;
  background-repeat: no-repeat;
  /*background-size: 500px 1000px;*/
  background-size: 100%;
  }
 .imgPreview p {
     margin-top: 0 !important; 
     margin-bottom: 0rem !important; 
  }
</style>