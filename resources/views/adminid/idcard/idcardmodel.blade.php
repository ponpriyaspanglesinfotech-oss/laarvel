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
                            <div class="card-title"><h3>Id Card Models</h3></div>
                            <div class="container mn-cnt" >
                                <div class="d-flex justify-content-center">
                                    <div class="d-80p p-20">
                                        <div class="">
                                            <form id="image-upload" >
                                            <!-- @csrf -->
                                            <div class="form-group d-flex align-items-center justify-content-between ">
                                                <label for="">Upload Id Card Design</label>
                                                <input class="form-control form-control-sm w-75"  type="file" name="imageFile[]" id="images" multiple="multiple" multiple="">
                                              </div>
                                             <div class="d-flex justify-content-center">
                                                <div>
                                                    <button type="submit" style="cursor:pointer;"  onclick="postcat()"  class="btn btn-success btn-sm">save</button>
                                                    <button type="button" class="btn btn-danger btn-sm">cancel</button>
                                                </div>
                                             </div>
                                         </form>
                                            <div class="user-image mb-3 text-center">
                                                <div class="imgPreview" > </div>
                                            </div> 
                                            @if (!empty(File::glob('public/idcard/idcard_000')) )
                                                @foreach (File::glob('public/idcard/idcard_000/*') as $file)
                                              <div class=" col-sm-4 col-md-4 col-lg-4 col-xl-4 pt-5">
                                                <div class="text-center imgshow-w">
                                                  <button class="close" type="button" onclick="remo('{{$file}}')">×</button>
                                                  <img  class="imgval" src="{{ $file }}">
                                                </div>
                                              </div>
                                              @endforeach
                                          @endif
                                        </div>
                                    </div>
                                    <div class="disnonebtn"></div>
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
                        $($.parseHTML('<img>')).attr('src', event.target.result).appendTo(imgPreviewPlaceholder);
                        $('.disnone').show();
                    }
                    reader.readAsDataURL(input.files[i]);
                }
            }
        };
        $('#images').on('change', function() {
            multiImgPreview(this, 'div.imgPreview');
        });
        });  
    $('#blah1').click(function(){$('#images').trigger('click'); });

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

</script>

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

