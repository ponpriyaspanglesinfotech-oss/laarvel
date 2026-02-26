@include('layouts.header')
<div class="main-content">
	<div class="content-wrapper">
		<!--Statistics cards Starts-->
		<div class="row">
			<div class="col-md-12">
				<div class="content-header">EMPLOYEE REGISTRATION FORM</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<h4 class="card-title" id="horz-layout-basic"></h4>
					</div>
					<div class="card-body">
						<div class="px-5">
							<form class="form form-horizontal" method="POST" id="image-upload">
								@csrf
								<input type="hidden" name="dataid" value="{{$indiacn->id}}">
								<h4 class="form-section"><b>Teaching Details</b></h4>
								<br>
								<div class="form-group row">
									<label class="col-md-3 label-control" for="projectinput6">Teaching: </label>
									<div class="col-md-7">
										<label class="display-inline-block custom-control custom-radio ml-1">
											<input type="radio" name="sta_non" class="custom-control-input" value="Staff" onclick="getval('Staff')" @if($indiacn->sta_non =='Staff')checked @endif>
											<span class="custom-control-indicator"></span>
											<span class="custom-control-description ml-0">Teaching</span>
										</label>
										<label class="display-inline-block custom-control custom-radio">
											<input type="radio" name="sta_non" class="custom-control-input" value="Non-staff" onclick="getval('Non-staff')" @if($indiacn->sta_non =='Non-staff')checked @endif >
											<span class="custom-control-indicator"></span>
											<span class="custom-control-description ml-0">Non-Teaching</span>
										</label>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-4">
										<div class="form-group">
											<label for="projectinput1">ID No</label>
											<input type="text" value="{{$indiacn->sta_id}}" id="sta_id" class="form-control" name="sta_id" required>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label for="projectinput1">Name</label>
											<input type="text" value="{{$indiacn->sta_name}}" class="form-control" name="sta_name" required>
										</div>
									</div>
									<div class="col-md-4">
										<div  class="form-group">
											<label for="projectinput2">Joining Date</label>
											<input type="date" name="sta_joing_year" class="form-control" value="{{$indiacn->sta_joing_year}}">
										</div>
									</div>
								</div>
								<div class="form-body">
									<div class="exp_vl @if($indiacn->sta_non =='Staff') exp_vlss @endif">
										<div class="form-group row">
											<label class="col-md-3 label-control" for="timesheetinput3">Experience: </label>
											<div class="col-md-7">
												<div class="position-relative has-icon-right">
													<input type="text" value="{{$indiacn->sta_exp}}" class="form-control" name="sta_exp">
												</div>
											</div>
										</div>
									</div>
									<div class="form-group row stf_vl @if($indiacn->sta_non =='Non-staff') exp_vlss @endif" >
										<div class="col-md-4 ">
											<label class="label-control" for="projectinput1">Qualification BSC (N) Experience & Counsling ID </label>
											<div class="row">
												<div class="col-md-5">
													<input type="text" value="{{$indiacn->sta_epx_bsc}}" class="form-control" name="sta_epx_bsc">
												</div>
												<div class="col-md-7">
													<input type="text" value="{{$indiacn->sta_epx_bsc_ci}}" class="form-control" name="sta_epx_bsc_ci">
												</div>
											</div>
										</div>
										<div class="col-md-4 ">
											<label class="label-control" for="projectinput1">Qualification MSC (N) Experience & Counsling ID </label>
											<div class="row">
												<div class="col-md-5">
													<input type="text" class="form-control" name="sta_epx_msc" value="{{$indiacn->sta_epx_msc}}">
												</div>
												<div class="col-md-7">
													<input type="text" class="form-control" name="sta_epx_msc_ci" value="{{$indiacn->sta_epx_msc_ci}}">
												</div>
											</div>
										</div>
										<div class="col-md-4 ">
											<label class="label-control" for="projectinput1">Qualification PhD (N) Experience & Counsling ID</label>
											<div class="row">
												<div class="col-md-5">
													<input type="text" class="form-control" name="sta_epx_phd" value="{{$indiacn->sta_epx_phd}}">
												</div>
												<div class="col-md-7">
													<input type="text" class="form-control" name="sta_epx_phd_ci" value="{{$indiacn->sta_epx_phd_ci}}">
												</div>
											</div>
										</div>
									</div>
									<h4 class="form-section"><b>Personal Details</b></h4>
									<div class="form-group row">
										<label class="col-md-4 label-control" for="projectinput6">Gender: </label>
										<div class="col-md-8">
											<label class="display-inline-block custom-control custom-radio ml-1">
												<input type="radio" value="Male" name="sta_gender" class="custom-control-input" @if($indiacn->sta_gender =='Male')checked @endif >
												<span class="custom-control-indicator"></span>
												<span class="custom-control-description ml-0">Male</span>
											</label>
											<label class="display-inline-block custom-control custom-radio">
												<input type="radio" value="Female" name="sta_gender" class="custom-control-input" @if($indiacn->sta_gender =='Female')checked @endif >
												<span class="custom-control-indicator"></span>
												<span class="custom-control-description ml-0">Female</span>
											</label>
										</div>
									</div>
									<div class="form-group row">
										<div class="col-md-3">
											<div class="form-group">
												<label for="projectinput1">Mobile No</label>
												<input type="text" class="form-control" name="sta_mob" value="{{$indiacn->sta_mob}}">
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="projectinput1">Email Address</label>
												<input type="email" class="form-control" name="sta_email" value="{{$indiacn->sta_email}}">
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="projectinput1">Aadhar Number</label>
												<input type="text" value="{{$indiacn->sta_adhar}}" class="form-control" name="sta_adhar">
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="projectinput1">DOB</label>
												<input type="date" value="{{$indiacn->sta_dob}}" class="form-control" name="sta_dob">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label for="projectinput1">Photo</label>
												<div class="fileinput fileinput-new" data-provides="fileinput">
													<div class="fileinput-new thumbnail fileinput1">
														<img class="img1" src="{{url('public/staff/staff_'.$indiacn->sta_id.'/photo/'.$indiacn->sta_photo)}}">
													</div>
													<input style="display:none;" type="file" name="imageFile" id="images" accept="image/*">
													<div class="fileinput-preview fileinput-exists thumbnail img-no-padding" style="max-width: 370px; max-height: 250px;"></div>
													<div><br/>
														<button type="button" onclick="getimgfun()" class="btn btn-raised btn-default">Select</button>
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label for="projectinput1">Signature</label>
												<div class="fileinput fileinput-new" data-provides="fileinput">
													<div class="fileinput-new thumbnail fileinput2">
														<img src="{{url('public/staff/staff_'.$indiacn->sta_id.'/sign/'.$indiacn->sta_sign)}}">
													</div>
													<input style="display:none;" type="file" name="images_sign" id="images_sign" accept="image/*">
													<div class="fileinput-preview fileinput-exists thumbnail img-no-padding" style="max-width: 370px; max-height: 250px;"></div>
													<div><br/>
														<button type="button" onclick="getimgfunsign()" class="btn btn-raised btn-default">Select</button>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<h4 class="form-section"><b>Bank Details</b></h4>
								@php
								$banks = [
								["name" => "State Bank of India", "type" => "Public Sector"],
								["name" => "Punjab National Bank", "type" => "Public Sector"],
								["name" => "Bank of Baroda", "type" => "Public Sector"],
								["name" => "Canara Bank", "type" => "Public Sector"],
								["name" => "Union Bank of India", "type" => "Public Sector"],
								["name" => "Bank of India", "type" => "Public Sector"],
								["name" => "Central Bank of India", "type" => "Public Sector"],
								["name" => "Indian Bank", "type" => "Public Sector"],
								["name" => "UCO Bank", "type" => "Public Sector"],
								["name" => "Indian Overseas Bank", "type" => "Public Sector"],
								["name" => "Bank of Maharashtra", "type" => "Public Sector"],
								["name" => "Punjab & Sind Bank", "type" => "Public Sector"],
								["name" => "HDFC Bank", "type" => "Private Sector"],
								["name" => "ICICI Bank", "type" => "Private Sector"],
								["name" => "Axis Bank", "type" => "Private Sector"],
								["name" => "Kotak Mahindra Bank", "type" => "Private Sector"],
								["name" => "IndusInd Bank", "type" => "Private Sector"],
								["name" => "Yes Bank", "type" => "Private Sector"],
								["name" => "IDFC First Bank", "type" => "Private Sector"],
								["name" => "RBL Bank", "type" => "Private Sector"],
								["name" => "Federal Bank", "type" => "Private Sector"],
								["name" => "South Indian Bank", "type" => "Private Sector"],
								["name" => "Karnataka Bank", "type" => "Private Sector"],
								["name" => "Karur Vysya Bank", "type" => "Private Sector"],
								["name" => "Bandhan Bank", "type" => "Private Sector"],
								["name" => "CSB Bank", "type" => "Private Sector"],
								["name" => "Dhanlaxmi Bank", "type" => "Private Sector"],
								["name" => "Tamilnad Mercantile Bank", "type" => "Private Sector"],
								["name" => "City Union Bank", "type" => "Private Sector"],
								["name" => "Jammu & Kashmir Bank", "type" => "Private Sector"],
								["name" => "IDBI Bank", "type" => "Private Sector"],
								["name" => "AU Small Finance Bank", "type" => "Small Finance Bank"],
								["name" => "Equitas Small Finance Bank", "type" => "Small Finance Bank"],
								["name" => "Ujjivan Small Finance Bank", "type" => "Small Finance Bank"],
								["name" => "ESAF Small Finance Bank", "type" => "Small Finance Bank"],
								["name" => "Fincare Small Finance Bank", "type" => "Small Finance Bank"],
								["name" => "Jana Small Finance Bank", "type" => "Small Finance Bank"],
								["name" => "Suryoday Small Finance Bank", "type" => "Small Finance Bank"],
								["name" => "Capital Small Finance Bank", "type" => "Small Finance Bank"]
								];
								@endphp
								<div class="form-group row">
									<div class="col-md-6">
										<div class="form-group">
											<label for="projectinput1">Bank Name</label>
											<select name="sta_bnk" id="sta_bnk" class="form-control" >
												@foreach($banks as $bank)
												<option value="{{ $bank['name'] }}" @if($indiacn->sta_bnk ==$bank['name']) selected @endif>{{ $bank['name'] }}</option>
												@endforeach
											</select>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="projectinput1">Branch Name</label>
											<input type="text" class="form-control" value="{{$indiacn->sta_brn}}" name="sta_brn">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="projectinput1">IFSC Code</label>
											<input type="text" class="form-control" value="{{$indiacn->sta_ifsc}}" name="sta_ifsc">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="projectinput1">Account Number</label>
											<input type="text" class="form-control" value="{{$indiacn->sta_acc}}" name="sta_acc">
										</div>
									</div>
								</div>
								<div id="responseMsg" class="mt-3"></div>
								<div class="form-actions">
									<div class="col-md-12 text-center">
										<button type="submit" class="btn btn-raised btn-primary">
										<i class="fa fa-check-square-o"></i> Add
										</button>
										<button type="button" class="btn btn-raised btn-danger">
										<i class="ft-x"></i> Cancel
										</button>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<footer class="footer footer-static footer-light">
	<p class="clearfix text-muted text-sm-center px-2">
		<span>
			Copyright  &copy; <script>document.write(new Date().getFullYear())</script>  <a href="http://srjstechnologies.com" id=" " target="_blank" class="text-bold-800 primary darken-2" ><b> SRJS Technologies</b> </a>, All rights reserved. 
		</span>
	</p>
</footer>
</div><!-- data color-->
</div><!-- wrapper close-->
<!-- ////////////////////////////////////////////////////////////////////////////-->
<style>
	.exp_vlss{display: none;}
</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script type="text/javascript">
	$(document).ready(function() {$('#sta_bnk').select2();});
	function getimgfunsign(event){$('#images_sign').trigger('click');}
	function getval(event){
		if (event=='Staff') {
			$(".exp_vl").hide();$(".stf_vl").show(); 
		}else{
			$(".exp_vl").show();$(".stf_vl").hide(); 
		}
	}
	function getimgfun(event){
		$(".img1").hide();$('#images').trigger('click'); 
	 }
	 $(function() {
	 	var multiImgPreview = function(input, imgPreviewPlaceholder) {
			if (input.files) {
				var filesAmount = input.files.length;
				for (i = 0; i < filesAmount; i++) {
					var reader = new FileReader();
					reader.onload = function(event) {
						$(imgPreviewPlaceholder).html(
						'<img src="' + event.target.result + '" width="180" height="180">'
						);
					}
				reader.readAsDataURL(input.files[0]);
				}
			}
	  };
	  $('#images').on('change', function() {
	      multiImgPreview(this, 'div.fileinput1');
	  });
	
	  var multiImgPreviewsign = function(input, imgPreviewPlaceholder) {
      if (input.files) {
        var filesAmount = input.files.length;
				for (i = 0; i < filesAmount; i++) {
					var reader = new FileReader();
					reader.onload = function(event) {
					$(imgPreviewPlaceholder).html(
					'<img src="' + event.target.result + '" width="180" height="180">'
					);
				}
				reader.readAsDataURL(input.files[0]);
        }
      }
	  };
	  $('#images_sign').on('change', function() {
	      multiImgPreviewsign(this, 'div.fileinput2');
	  });
	 }); 
	 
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
       url: "{{ url('updatestaff')}}",
       data: formData,
       cache:false,
       contentType: false,   
       processData: false,
       beforeSend: function () {
					$('#update').hide();
					$("#responseMsg").html(
					'<div class="alert alert-info">Processing...</div>'
					);
				},
       success: (data) => {
					setTimeout(function() {
					$("#responseMsg").html(
					'<div class="alert alert-success">Teaching staff updated successfully!</div>'
					);
					location.href='manage_teacher';}, 2000);
       },
				error: function () {
					$("#responseMsg").html(
					'<div class="alert alert-danger">Something went wrong. Try again.</div>'
					);
				}
     });
   });
	});
</script>
</script>
@include('layouts.footer')