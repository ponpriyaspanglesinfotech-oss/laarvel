@include('layouts.header')
<div class="main-content">
	<div class="content-wrapper">
		<!--Statistics cards Starts-->
		<div class="row">
			<div class="col-md-12">
				<div class="content-header">ADMIT STUDENT</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-9">
				<div class="card">
					<div class="card-header">
						<h4 class="card-title" id="horz-layout-basic"></h4>
					</div>
					<div class="card-body">
						<div class="px-5">
							<form class="form form-horizontal" method="POST" action="" id="image-upload">
								@csrf
								<div class="form-body">
									<h4 class="form-section"><b>Official Details</b></h4>
									<div class="row">
										<div class="col-md-3">
											<div class="form-group">
												<label for="projectinput4">Date of Joining: </label>
												<input type="date" name="stu_joing_year" class="form-control">
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<label for="projectinput2">Registration Number</label>
												<input type="text" value="AD_000{{$indiacn}}" id="stu_reg_numb" class="form-control" name="stu_reg_numb" required>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<label for="projectinput2">Quota</label>
												<div class="row">
													<div class="col-md-6">
														<label class="display-inline-block custom-control custom-radio ml-1">
														<input type="radio" value="Management" name="stu_quota" checked class="custom-control-input">
														<span class="custom-control-indicator"></span>
														<span class="custom-control-description ml-0">Management</span>
														</label>
													</div>
													<div class="col-md-6">
														<label class="display-inline-block custom-control custom-radio ml-1">
														<input type="radio" value="Government" name="stu_quota" checked class="custom-control-input">
														<span class="custom-control-indicator"></span>
														<span class="custom-control-description ml-0">Government</span>
														</label>
													</div>
												</div>
											</div>
										</div>
									</div>
									<h4 class="form-section"><b>Personal Details</b></h4>
									<div class="row">
										<div class="row col-md-9">
											<div class="col-md-6">
												<div class="form-group">
													<label for="projectinput4">Name </label>
													<input type="text" id="stu_name" class="form-control" name="stu_name" required>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="projectinput4">Father Name </label>
													<input type="text" class="form-control" name="stu_fa_name" required>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="projectinput4">Mother Name </label>
													<input type="text" class="form-control" name="stu_mt_name" required>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="projectinput4">Occupation </label>
													<input type="text" class="form-control" name="stu_fa_occu" required>
												</div>
											</div>
										</div>
										<div class="col-md-3" >
											<div class="form-group row">
												<div class="fileupload fileupload-new">
													<div class="fileupload-new thumbnail fileinput1" style="width: 200px; height: 150px;">
														<img class="img1" onclick="getimgfun()" src="{{url('public/clg/app-assets/img/face.jpg')}}">
														
													</div>
													<div>
														<input style="display:none;" type="file" name="imageFile" id="images" accept="image/*">
														<button type="button" onclick="getimgfun()" class="btn btn-raised btn-default">Select Photo</button>
													</div>
												</div>
											</div>
										</div>
									</div>
									<h4 class="form-section"><b>Personal Details</b></h4>
									<div class="row">
										<div class="col-md-4">
											<div class="form-group">
												<label for="projectinput2">Gender</label>
												<div class="row">
													<div class="col-md-6">
														<label class="display-inline-block custom-control custom-radio ml-1">
														<input type="radio" value="Male" name="stu_gender" checked class="custom-control-input">
														<span class="custom-control-indicator"></span>
														<span class="custom-control-description ml-0">Male</span>
														</label>
													</div>
													<div class="col-md-6">
														<label class="display-inline-block custom-control custom-radio ml-1">
														<input type="radio" value="Female" name="stu_gender" checked class="custom-control-input">
														<span class="custom-control-indicator"></span>
														<span class="custom-control-description ml-0">Female</span>
														</label>
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="projectinput4">DOB </label>
												<input type="date" class="form-control" name="stu_dob" required>
											</div>
										</div>
										<div class="col-md-5">
											<div class="form-group">
												<label for="projectinput4">Email Address </label>
												<input type="text" class="form-control" name="stu_email" required>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<label for="projectinput4">Mobile Number </label>
												<input type="text" class="form-control mob" name="stu_mob" required>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<label for="projectinput4">Aadhar Number </label>
												<input type="text" class="form-control" name="stu_adhar" required>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<label for="projectinput4">Extra Curricular Activites </label>
												<input type="text" class="form-control" name="stu_extra">
											</div>
										</div>
									</div>
									<h4 class="form-section"><b>Course Details</b></h4>
									<div class="row">
										<div class="row col-md-9">
											<div class="col-md-6">
												<div class="form-group">
													<label for="projectinput4">Year</label>
													<select id="stu_year" class="form-control" name="stu_year">
														@foreach(range(1, 4) as $year)
														<option value="{{ $year }}" >{{ $year }} year</option>
														@endforeach
													</select>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="projectinput4">Semester</label>
													<select id="stu_sem" class="form-control" name="stu_sem">
														@foreach(range(1, 8) as $sem)
														<option value="{{ $sem }}" >{{ $sem }} sem</option>
														@endforeach
													</select>
												</div>
											</div>
											<div class="col-md-12">
												<label for="projectinput4">Transport/Hostel</label>
												<div class="row">
													<div  class="col-md-4">
														<label class="display-inline-block custom-control custom-radio ml-1">
														<input type="radio" value="Hostel" name="stu_tran_hos" class="custom-control-input" onclick="getstud_be('Hostel')">
														<span class="custom-control-indicator"></span>
														<span class="custom-control-description ml-0">Hostel</span>
														</label>
													</div>
													<div  class="col-md-4">
														<label class="display-inline-block custom-control custom-radio">
														<input type="radio" value="Transport" name="stu_tran_hos" class="custom-control-input" onclick="getstud_be('Transport')">
														<span class="custom-control-indicator"></span>
														<span class="custom-control-description ml-0">Transport</span>
														</label>
													</div>
													<div  class="col-md-4">
														<label class="display-inline-block custom-control custom-radio">
														<input type="radio" value="Others" checked name="stu_tran_hos" class="custom-control-input" onclick="getstud_be('Others')">
														<span class="custom-control-indicator"></span>
														<span class="custom-control-description ml-0">Others</span>
														</label>
													</div>
												</div>
												<div class="show_val"></div>
											</div>
										</div>
										<div class="col-md-3" >
											<div class="form-group row">
												<div class="fileupload fileupload-new">
													<div class="fileupload-new thumbnail fileinput2" style="width: 200px; height: 150px;">
														<img src="{{url('public/clg/app-assets/img/face.jpg')}}">
														
													</div>
													<div>
														<input style="display:none;" type="file" name="images_sign" id="images_sign" accept="image/*">
														<button type="button" onclick="getimgfunsign()" class="btn btn-raised btn-default">Select Signature</button>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<h4 class="form-section"><b>Contact Detail</b></h4>
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label for="projectinput4">Permanent Address </label>
												<textarea rows="3" class="form-control" name="stu_address" placeholder="Permanent Address"></textarea>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label for="projectinput4">Present  Address </label>
												<textarea rows="3" class="form-control" name="stu_pre_address" placeholder="Permanent Address"></textarea>
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="projectinput2">Pincode</label>
												<input type="number" class="form-control" name="stu_pin" placeholder="Pincode">
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="projectinput2">Country</label>
												<input type="text" class="form-control" name="stu_country" value="India" readonly>
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="projectinput2">State</label>
												<select name="stu_state" id="stu_state" class="form-control" >
													<option value="">-- Select State --</option>
													<option value="Andhra Pradesh">Andhra Pradesh</option>
													<option value="Arunachal Pradesh">Arunachal Pradesh</option>
													<option value="Assam">Assam</option>
													<option value="Bihar">Bihar</option>
													<option value="Chhattisgarh">Chhattisgarh</option>
													<option value="Goa">Goa</option>
													<option value="Gujarat">Gujarat</option>
													<option value="Haryana">Haryana</option>
													<option value="Himachal Pradesh">Himachal Pradesh</option>
													<option value="Jharkhand">Jharkhand</option>
													<option value="Karnataka">Karnataka</option>
													<option value="Kerala">Kerala</option>
													<option value="Madhya Pradesh">Madhya Pradesh</option>
													<option value="Maharashtra">Maharashtra</option>
													<option value="Manipur">Manipur</option>
													<option value="Meghalaya">Meghalaya</option>
													<option value="Mizoram">Mizoram</option>
													<option value="Nagaland">Nagaland</option>
													<option value="Odisha">Odisha</option>
													<option value="Punjab">Punjab</option>
													<option value="Rajasthan">Rajasthan</option>
													<option value="Sikkim">Sikkim</option>
													<option value="Tamil Nadu">Tamil Nadu</option>
													<option value="Telangana">Telangana</option>
													<option value="Tripura">Tripura</option>
													<option value="Uttar Pradesh">Uttar Pradesh</option>
													<option value="Uttarakhand">Uttarakhand</option>
													<option value="West Bengal">West Bengal</option>
													<option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
													<option value="Chandigarh">Chandigarh</option>
													<option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and Daman and Diu</option>
													<option value="Delhi">Delhi</option>
													<option value="Jammu and Kashmir">Jammu and Kashmir</option>
													<option value="Ladakh">Ladakh</option>
													<option value="Lakshadweep">Lakshadweep</option>
													<option value="Puducherry">Puducherry</option>
												</select>
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="projectinput2">City</label>
												<input type="text" class="form-control" name="stu_city" placeholder="City">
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
			<div class="col-md-3">
				<div class="card" style="background-color: #ccccb3;"">
					<div class="card-header">
						<h5><b><b>Student Admission Notes:</b></b></h5>
					</div>
					<div class="px-3">
						<p>Admitting new students will automatically generate an enrollment to the selected class in the running session. Please check and recheck the informations you have inserted because once you admit new student, you won't be able to edit his/her class,roll,section without promoting to the next session.</p>
						<br>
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
<style type="text/css">
	.show_val{display: none;}
</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script type="text/javascript">
	$(document).ready(function() {$('#hos_trans').select2();$('#stu_state').select2();});
	function getimgfunsign(event){$('#images_sign').trigger('click');}
	function getimgfun(event){$(".img1").hide(); $('#images').trigger('click');}
	function getstud_be(event){
		$.ajax({
			type:'get',url:"{{ url('getstud_be')}}",type: 'get',
			data: {stu_id:event,},
			success: (data) => {$('.show_val').html(data);$('.show_val').show();}
		});
	}  
	 $(function() {
	 	// Multiple images preview with JavaScript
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
		$('#images').on('change', function() {multiImgPreview(this, 'div.fileinput1');});
		var multiImgPreviewsign = function(input, imgPreviewPlaceholder) {
			if (input.files) {
				var filesAmount = input.files.length;
				for (i = 0; i < filesAmount; i++) {
					var reader = new FileReader();
					reader.onload = function(event) {
						$(imgPreviewPlaceholder).html('<img src="' + event.target.result + '" width="180" height="180">');
					}
					reader.readAsDataURL(input.files[0]);
				}
			}
		};
		$('#images_sign').on('change', function() {multiImgPreviewsign(this, 'div.fileinput2');});
	}); 
	 
	 $(document).ready(function (e) {
		$.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
		$('#image-upload').submit(function(e) {
			e.preventDefault();
			var formData = new FormData(this);
			$.ajax({
				type:'POST',
				url: "{{ url('uploadidcardmodel')}}",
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
					'<div class="alert alert-success">Staff added successfully!</div>'
					);
					location.href='admit_student';
				}, 2000);
				},
				error: function () {
					$("#responseMsg").html(
					'<div class="alert alert-danger">Something went wrong. Try again.</div>'
					);
				}
				
			});
		});
		$('.mob').on('keypress', function(e) {
			var $this = $(this);
			var regex = new RegExp("^[0-9\b]+$");
			var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
			if ($this.val().length > 9) {
				e.preventDefault();
				return false;
			}
			if (e.charCode < 54 && e.charCode > 47) {
				if ($this.val().length == 0) {
					e.preventDefault();
					return false;
				} else {
					return true;
				}
			}
			if (regex.test(str)) {
				return true;
			}
			e.preventDefault();
			return false;
		});
	});
</script>
@include('layouts.footer')