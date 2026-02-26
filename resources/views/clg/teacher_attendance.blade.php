@include('layouts.header')
			<div class="main-content">
				<div class="content-wrapper">
					<div class="row">
						<div class="col-md-12">
							<div class="content-header">TEACHER ATTENDANCE</div>
						</div>
					</div>
					<div class="card">
						<div class="card-body">
							<div class="px-3">
								<form class="form form-horizontal" method="POST" action="" id="image-upload">
									<div class="form-body">
										<h4 class="form-section">
											<b>Manage Teacher Attendance</b>
										</h4>
										<section id="configuration">
											@csrf
												<div class="row">
													<div class="col-12">
														<div class="card">
															<div class="card-header">
																<h4 class="card-title">View Student</h4>
															</div>
															<div class="card-body collapse show">
																<div class="card-block card-dashboard">
																	<table id="example" class="table table-striped table-bordered">
																		<thead>
																			<tr>
																				<th>ID Number</th>
																				<th>Staff Name</th>
																				<th>Teaching or Non Teaching</th>
																				<th>ATTENDANCE</th>
																				<th>Date</th>
																			</tr>
																		</thead>
																		<tbody>
																			@foreach($indiacn as $index=>$indiacns)
																			<tr>
																				<td>{{$indiacns->sta_id}}</td>
																				<td>{{$indiacns->sta_name}}</td>
																				<td>{{$indiacns->sta_non}}</td>
																				<td>
																					<div class="row">
																						<div class="col-md-5">
																							<label class="display-inline-block custom-control custom-radio ml-1">
																							<input type="radio" value="Present" name="stu_quota{{$index+1}}" checked class="custom-control-input">
																							<span class="custom-control-indicator"></span>
																							<span class="custom-control-description ml-0">Present</span>
																							</label>
																							<label class="display-inline-block custom-control custom-radio">
																							<input type="radio"  value="Absent" name="stu_quota{{$index+1}}" class="custom-control-input">
																							<span class="custom-control-indicator"></span>
																							<span class="custom-control-description ml-0">Absent</span>
																							</label>
																						</div>
																						<div class="col-md-5">
																							<label class="display-inline-block custom-control custom-radio ml-1">
																							<input type="radio" value="onduty" name="stu_onduty{{$index+1}}"  class="custom-control-input">
																							<span class="custom-control-indicator"></span>
																							<span class="custom-control-description ml-0">On Dutty</span>
																							</label>
																							<label class="display-inline-block custom-control custom-radio ml-1">
																							<input type="radio" value="1" name="stu_onduty{{$index+1}}" checked class="custom-control-input">
																							<span class="custom-control-indicator"></span>
																							<span class="custom-control-description ml-0">In College</span>
																							</label>
																						</div>
																					</div>
																					<input type="hidden" name="sta_id{{$index+1}}" value="{{$indiacns->sta_id}}">
																					<input type="hidden" name="sta_name{{$index+1}}" value="{{$indiacns->sta_name}}">
																				</td>
																				<td>{{ now()->toDateString() }}</td>
																			</tr>
																			@endforeach
																		</tbody>                          
																	</table>
																  <input type="hidden" name="hidden" value="{{$count}}">
																  <div id="responseMsg" class="mt-3"></div>
																  <!-- <p style="color:red;text-align: center;" id="updu"></p> -->
																	<div class="col-md-12" id="update" style="text-align: center;">
																		<div class="form-group text-center"  style="margin-top: 30px;">
																			<button type="submit" class="btn btn-raised gradient-ibiza-sunset white sidebar-shadow"><font color="white">Update</font>
																			</button>
																		</div>
																	</div> 
																</div>
															</div>
														</div>
													</div>
												</div>
										</section>
									</div>
								</form>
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
			</div>
		</div>
		<!-- ////////////////////////////////////////////////////////////////////////////-->
@include('layouts.footer')
<script type="text/javascript">
	$(document).ready(function (e) {
		$.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }});
		$('#image-upload').submit(function(e) {
			e.preventDefault();
			var formData = new FormData(this);
			$.ajax({
				type:'POST',url: "{{ url('updatestaffaten')}}",data: formData,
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
					location.href='teacher_attendance';}, 2000);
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
