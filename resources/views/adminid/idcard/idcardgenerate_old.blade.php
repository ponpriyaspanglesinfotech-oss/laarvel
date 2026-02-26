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
                        <h3>Student Id Card </h3>
                     </div>
                     <div class="container mn-cnt" >
                        <div class="d-flex justify-content-center">
                           <div class=" p-20">
                              <div class="">
                                 <form id="image-upload" >
                                    <!-- @csrf -->
                                    <div class="row">
                                       <div class="col-md-4 inputGroupContainer">
                                          <div class="input-group">
                                             <select id="school" name="school" class="form-control" onchange="getdes()">
                                                <option>select School</option>
                                                @foreach($db_val as $index=>$categorys)
                                                <option value="{{$categorys->id}}">{{$categorys->name}}</option>
                                                @endforeach
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-md-4 inputGroupContainer">
                                          <div class="input-group">
                                             <input id="class_name" name="class_name" class="form-control" placeholder="Enter Class Name" >
                                           </div>
                                       </div>
                                        <div class="col-md-4 inputGroupContainer">
                                          <div class="input-group">
                                            <input id="class_mobile" name="class_mobile" class="form-control" placeholder="Enter Mobile Number" >
                                           </div>
                                       </div>
                                       <div class="col-md-12 user-image mb-3 ">
                                        <div class="imgPreview" id="imgPreview">
                                        </div>
                                      </div>
                                       <input type="hidden" id="imgid" value="1">
                                      <!--  <div class="col-lg-12 table-responsive">
                                          <input type="hidden" id="cntid" value="0">
                                         
                                          <button type="button" class="btn btn-success" onclick="getnewcol('text')">Add Content</button>
                                          <button type="button" class="btn btn-danger" onclick="getnewcol('file')">photo</button>
                                          
                                          <table class="bootstrap-data-table-export" class="table table-striped table-bordered">
                                             <thead>
                                                <tr>
                                                   <th style="width: 360px">Content </th>
                                                   <th style="width: 380px">Margin (px)<br>T R B L
                                                   </th>
                                                   <th style="width: 315px">Padding (px)<br>T R B L</th>
                                                   <th style="width: 250px">Font-size(px)</th>
                                                   <th style="width: 250px">Color</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <tr>
                                                   <td></td>
                                                   <td></td>
                                                   <td></td>
                                                   <td></td>
                                                 </tr>
                                             </tbody>
                                          </table>
                                          <div id="getv"></div>
                                       </div> -->
                                    </div>
                                    <div class="custom-file">
                                       <input style="display:none;" type="file" name="imageFile" id="images" ></div>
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
   var multiImgPreview = function(input,imgPreviewPlaceholder) {
      if (input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(event) {
            $($.parseHTML('<img id="propho" width="80" height="80">')).attr('src', event.target.result).appendTo(imgPreviewPlaceholder);
        }
        reader.readAsDataURL(input.files[0]);
      }
   };
   $('#images').on('change', function() {
      var imgid =$('#imgid').val();
      var totid = 'prof'+imgid;
      alert(totid)
      multiImgPreview(this, 'p#'+totid);
   });
}); 

  function getimgfun(event){
   $('#images').trigger('click'); 
  } 
   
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
        url: "{{ url('uploadidcard')}}",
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
   function prof(){
      $('.images').on('change', function() {
         multiImgPreview(this, 'div.imgPreview');
      });

      var prof_mt = $('#prof_mt').val();
      var prof_mr = $('#prof_mr').val();
      var prof_mb = $('#prof_mb').val();
      var prof_ml = $('#prof_ml').val();
      var prof_pt = $('#prof_pt').val();
      var prof_pr = $('#prof_pr').val();
      var prof_pb = $('#prof_pb').val();
      var prof_pl = $('#prof_pl').val();
      var prof_fonsize = $('#prof_fonsize').val();
      var prof_fonfmly = $('#prof_fonfmly').val();
   $('#img_set img').attr('style', 
     'margin-top: '+prof_mt+'px !important;margin-right:'+prof_mr+'px !important;margin-bottom:'+prof_mb+'px !important;margin-left:'+prof_ml+'px !important;padding-top: '+prof_pt+'px !important;padding-right:'+prof_pr+'px !important;padding-bottom:'+prof_pb+'px !important;padding-left:'+prof_pl+'px !important;Font-size:'+prof_fonsize+'px !important;Font-family:'+prof_fonfmly+'px !important;');
   }
   function contentchnge(event,event1){
    // if($("#frnt").is(':checked')){
    //   alert('1');
    // }else{
    //   alert('0')
    // }
    var id_pl = $('#id_pl'+event).val();
    var prof = $('#prof'+event).html(id_pl);
   }
   
   function shlogo(event,event1){
   
      var id_pl = $('#id_pl'+event).val();
      if (event1 !='1') {
         var prof = $('#prof'+event).html(id_pl);
         // alert(id_pl);
      }
      var shlogo_mt = $('#shlogo_mt'+event).val();
      var shlogo_mr = $('#shlogo_mr'+event).val();
      var shlogo_mb = $('#shlogo_mb'+event).val();
      var shlogo_ml = $('#shlogo_ml'+event).val();
      var shlogo_pt = $('#shlogo_pt'+event).val();
      var shlogo_pr = $('#shlogo_pr'+event).val();
      var shlogo_pb = $('#shlogo_pb'+event).val();
      var shlogo_pl = $('#shlogo_pl'+event).val();
      var shlogo_fonsize = $('#shlogo_fonsize'+event).val();
      var shlogo_fonfmly = $('#shlogo_fonfmly'+event).val();
      $('#prof'+event).attr('style','margin-top:'+shlogo_mt+'px !important;margin-right:'+shlogo_mr+'px !important;margin-bottom:'+shlogo_mb+'px !important;margin-left:'+shlogo_ml+'px !important;padding-top:'+shlogo_pt+'px !important;padding-right:'+shlogo_pr+'px !important;padding-bottom:'+shlogo_pb+'px !important;padding-left:'+shlogo_pl+'px !important;Font-size:'+shlogo_fonsize+'px !important;color:'+shlogo_fonfmly+' !important;'); 
   }
   
   function getnewcol(event){
    if($("#frnt").is(':checked')){
      var dataid ='front';
    }else{
      var dataid ='back';
    }
      var cntid =parseInt($('#cntid').val());
      var cunt =parseInt(1); 
      $('#cntid').val(cntid+cunt);
      // alert(event);
      $.ajax({
         type:'get',
         url:"{{ url('getupde')}}",
         type: 'get',
         data: {
             cntid: cntid,
             event: event,
             dataid: dataid,
         },
         success: (data) => {
            var data1= "<p id=prof"+cntid+">"
            $('#getv').append(data);
            if (dataid =='front') {
              $('#photo').append(data1);
            }else{
              $('#photo_back').append(data1);
            }

            if (event =='file') {
               $('#imgid').val(cntid);
            }
         }
       });
   }
   
    function getdes(){
      var school = $('#school').val();
      $.ajax({
        type:'get',
        url:"{{ url('getimgid')}}",
        type: 'get',
        data: {
            img: school,
        },
        success: (data) => {
         // $("#imgPreview").append(data);
          $('.user-image').html(data);
          }
      });
    }
</script>
<style type="text/css">
   .uppercase-text {
      text-transform: uppercase;
    }
   .imgPreview {
   /*height: 300px;*/
   /*height: 733px;*/
   padding: 25px;
   /*background: url('public/admin/images/1.jpeg');*/
   background-repeat: no-repeat;
   /*background-size: 100%;*/
   background-size: auto;
   }
   .imgPreview1 {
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