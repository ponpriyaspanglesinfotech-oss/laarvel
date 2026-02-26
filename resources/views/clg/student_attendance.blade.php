@include('layouts.header')
				<div class="main-content">
					<div class="content-wrapper">
						<div class="row">
							<div class="col-md-12">
								<div class="content-header">STUDENT ATTENDANCE</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title" id="horz-layout-basic"></h4>
									</div>
									<div class="card-body">
										<div class="px-3">
											<form class="form form-horizontal">
												<div class="form-body">
													<h4 class="form-section"><b>Attendance</b></h4>
													<div class="form-group row">
														<div class="col-md-4">
															<div class="form-group">
																<label for="lastName2"> Select Year </label>
																<select id="year" name="interested" class="form-control">
																	<option value="Month" selected="selected">
																				--Select Year--
																	</option>
																	@foreach(range(1, 4) as $year)
																	<option value="{{ $year }}" >{{ $year }} year</option>
																	@endforeach
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="lastName2"> Select Sem </label>
																<select id="sem" name="interested" class="form-control">
																	<option value="Year" selected="selected">
																				-- Select Sem --
																	</option>
																	@foreach(range(1, 8) as $sem)
																	<option value="{{ $sem }}" >{{ $sem }} sem</option>
																	@endforeach
																</select>
															</div>
														</div>
														 <div class="col-md-4">
															<div class="form-group text-center"  style="margin-top: 30px;">
																<button onclick="getdetails()" type="button" class="btn btn-raised gradient-ibiza-sunset white sidebar-shadow">
																<font color="white">Go</font>
																</button>
															</div>
														</div>                                             
													</div>
												</div>
											</form>
										</div>
									</div>
								</div>
									<section id="configuration">
										<form method="POST" action="" id="image-upload">
										@csrf
											<div class="row">
												<div class="col-12">
													<div class="card">
														<div class="card-header">
															<h4 class="card-title">View Student</h4>
														</div>
														<div class="card-body collapse show">
															<div class="card-block card-dashboard">
																<table id="example" class="table table-striped ">
																	<thead>
																		<tr>
																			<th>REG ID</th>
																			<th>Name</th>
																			<th>ATTENDANCE</th>
																		</tr>
																	</thead>
																	<tbody></tbody>
																</table>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div id="responseMsg" class="mt-3"></div>
										</form>
									</section>
						<!--/ Language - Comma decimal place table -->
							</div>
						</div>
					<footer class="footer footer-static footer-light">
						<p class="clearfix text-muted text-sm-center px-2">
							<span>
								Copyright  &copy; <script>document.write(new Date().getFullYear())</script>  <a href="http://srjstechnologies.com" id=" " target="_blank" class="text-bold-800 primary darken-2" ><b> SRJS Technologies</b> </a>, All rights reserved. 
							</span>
						</p>
					</footer>
				</div>
			</div>
		<!-- ////////////////////////////////////////////////////////////////////////////-->
@include('layouts.footer')
<script type="text/javascript">
	function getdetails(){
		$.ajax({
			type:'get',url:"{{ url('getstuddet')}}",type: 'get',
      data: {seyear: $('#year').val(),sem: $('#sem').val(),},
      success: (data) => {$('.show').html(data);}
    });
	}
	$(document).ready(function (e) {
   $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }});
   $('#image-upload').submit(function(e) {
   	e.preventDefault();
   	var formData = new FormData(this);
   	$.ajax({
			type:'POST',
			url: "{{ url('updateaten')}}",data: formData,
				cache:false,contentType: false,processData: false,
				beforeSend: function () {
					$('#update').hide();
					$("#responseMsg").html(
					'<div class="alert alert-info">Processing...</div>'
					);
				},
				success: (data) => {
				setTimeout(function() {
					$("#responseMsg").html(
					'<div class="alert alert-success">Attendance Updated successfully!</div>'
					);
					location.href='student_attendance';}, 2000);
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
