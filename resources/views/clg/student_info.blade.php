@include('layouts.header')
			<div class="main-content">
				<div class="content-wrapper">
					<div class="row">
							<div class="col-md-12">
								<div class="content-header">STUDENT INFORMATION</div>
							</div>
						</div>
						<div class="card">
							<div class="card-body">
									<div class="px-3">
										<form class="form form-horizontal">
											<div class="form-body">
												<h4 class="form-section"><b>Information</b></h4>
												<div class="form-group row">
													<div class="col-md-4 text-center">
														<div class="form-group">
															<label for="firstName2">Select Year</label>
															<select id="seyear" class="form-control" onchange="getstud()">
																<option value="" selected="selected">
																-- Select Year --
																</option>
																@foreach(range(1, 4) as $year)
																<option value="{{ $year }}" >{{ $year }} year</option>
																@endforeach
														</select>
														</div>
													</div>
													<div class="col-md-4 text-center">
														<div class="form-group">
															<label for="lastName2">Register Number</label>
															<select id="regnumb" class="form-control" onchange="getdetails()">
																<option value="" selected="selected">
																-- Select Student --
																</option>
															</select>
														</div>
													</div>
												</div>
											</div>
										</form>
									</div>
							</div>
						</div>
						<!-- Zero configuration table -->
						<section id="configuration">
							<div class="row">
								<div class="col-12">
									<div class="card">
										<div class="card-header">
											<h4 class="card-title">View Information</h4>
										</div>

										<div class="card-body collapse show">
											<div class="card-block card-dashboard">
												<table id="example" class="table table-striped table-bordered">
													<thead>
														<tr>
															<th>REG ID</th>
															<th>Name</th>
															<th>Year</th>
															<th>Photo</th>
															<th>Mobile</th>
															<th>Email</th>
															<th>Options</th>
														</tr>
													</thead>
													<tbody>
														@foreach($indiacn as $indiacns)
															<tr>
																<td>{{$indiacns->stu_reg_numb}}</td>
																<td>{{$indiacns->stu_name}}</td>
																<td>{{$indiacns->stu_year}}</td>
																<td>
																	<div class="fileinput-new thumbnail">
																		<img src="{{url('public/student/student_'.$indiacns->stu_reg_numb.'/photo/'.$indiacns->stu_photo)}}" width="80" height="80">
																	</div>
																	<div class="fileinput-preview fileinput-exists thumbnail img-no-padding" >
																	</div>
																</td>
																<td>{{$indiacns->stu_mob}}</td>
																<td>{{$indiacns->stu_email}}</td>
																<td>
																	<div class="col-sm-2 col-2">
																		<div class="btn-group mr-1 mb-1">
																			<button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																			Action
																			</button>
																			<div class="dropdown-menu arrow">
																				<!-- <button class="dropdown-item" type="button">Marksheet</button> -->
																				<!-- <button class="dropdown-item" onclick="viewid({{$indiacns->id}})"type="button">Profile</button> -->
																				<button class="dropdown-item" onclick="editid({{$indiacns->id}})" type="button">Edit</button>
																				<!-- <button class="dropdown-item" type="button">Generate Id</button>
																				<button class="dropdown-item" type="button">Delete</button> -->
																			</div>
																		</div>
																	</div>
																</td>
															</tr>
														@endforeach
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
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
	$(document).ready(function() {$('#seyear').select2();$('#regnumb').select2();});
	function editid(event){location.href='editstudentid?dataid='+event;}
	function viewid(event){location.href='editstudentid?dataid='+event;}
	function getstud() {
		$.ajax({
			type:'get',url:"{{ url('getstud_year')}}",type: 'get',
			data: {seyear: $('#seyear').val()},
			success: (data) => {$('#regnumb').html(data);}
		});
	}
	function getdetails() {
		$.ajax({
			type:'get',url:"{{ url('getstud')}}",type: 'get',
			data: {seyear: $('#seyear').val(),regnumb: $('#regnumb').val(),},
			success: (data) => {$('.show').html(data);}
		});
	}
</script>