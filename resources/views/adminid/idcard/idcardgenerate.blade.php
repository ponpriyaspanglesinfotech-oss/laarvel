@include('adminid.layouts.header')
<style type="text/css">
	@media (min-width: 1200px) {
	 .container {
		  max-width: 100% !important;
	 }
	}
.modal {
    position: absolute;
    top: 215px !important;
    right: 215px !important;
    bottom: 0;
    left: 215px !important;
    z-index: 1050;
    display: none;
    overflow: hidden;
    outline: 0;
}
</style>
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
															<select id="school" name="school" class="form-control" onchange="getdes()" required>
																<option>select School</option>
																@foreach($db_val as $index=>$categorys)
																<option value="{{$categorys->id}}">{{$categorys->name}}</option>
																@endforeach
															</select>
														</div>
													</div>
													<div class="col-md-4 inputGroupContainer">
														<div class="input-group">
															<input id="class_name" name="class_name" class="form-control" placeholder="Enter Class Name" required>
														 </div>
													</div>
													 <div class="col-md-4 inputGroupContainer">
														<div class="input-group">
														  <input id="class_mobile" name="class_mobile" class="form-control" placeholder="Enter Mobile Number" required>
														 </div>
													</div>
													<div class="col-md-12 user-image mb-3 ">
													 <div class="imgPreview" id="imgPreview">

													 </div>
												  </div>
													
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
					<div id="modalDialog" class="modal">
						<div class="modal-content animate-top">
							<div class="modal-header">
							<h5>Card View</h5>
							<button class="close">×</button>
							</div>
							<div class="modal-body">
								<div id="viewout">
									
								</div>
							</div>
							<div class="modal-footer">
							<button class="close"  id="closeModal">Close</button>
							</div>
						</div>
					</div>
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
				$($.parseHTML('<img id="propho" width="180" height="180">')).attr('src', event.target.result).appendTo(imgPreviewPlaceholder);
		  }
		  reader.readAsDataURL(input.files[0]);
		}
	};
	$('#images').on('change', function() {

		var imgid =$('#imgid').val();
		var totid = 'prof'+imgid;
		$("p#"+totid).empty();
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
		alert('Uploading Processing');
		e.preventDefault();
		var formData = new FormData(this);
		$.ajax({
		  type:'POST',
		  url: "{{ url('uploadidcard')}}",
		  dataType: 'json',
		  data: formData,
		  cache:false,
		  contentType: false,   
		  processData: false,

		  success: function(response) {
		  	$('#viewout').append(response.output);
			alert('IDCARD Upload Successfully');

			$("#modalDialog").show();

			// setTimeout(function() {  
			//     location.href='profile';
			// }, 3000);
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
        }
		});
	 });
	});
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
		}
		// alert(event);
		// alert(event1);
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
	
	 function getdes(){
		var school = $('#school').val();
		$.ajax({
		  method: 'GET',
		  url:"{{ route('getimgid')}}",
		  dataType: 'json',
		  data: {
				img: school,
		  },
		  success: function(response) {
            // If 'out_img' contains a URL or HTML:
                $('.user-image').html(response.output);
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
        }
	
		});
	 }

	$('#closeModal').click(function(){
		$("#modalDialog").hide();
		$('#modalDialog').fadeOut();
	});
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