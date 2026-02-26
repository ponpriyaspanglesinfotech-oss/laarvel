@include('layouts.header')
				<div class="main-content">
					<div class="content-wrapper">
						<div class="row">
							<div class="col-md-12">
								<div class="content-header">Exam Mark</div>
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
													<h4 class="form-section"><b>Exam Marks</b></h4>
													<div class="form-group row">
														<div class="col-md-3">
															<div class="form-group">
																<label for="lastName2"> Reg ID / Student Name </label>
																<select id="stu_id" name="stu_id" class="form-control">
																	<option value="Month" selected="selected">
																				--Select Student--
																	</option>
																	@foreach($indiacn as $indiacns)
																	<option value="{{ $indiacns->stu_id }}">{{ $indiacns->stu_id }} / {{ $indiacns->stu_name }}</option>
																	@endforeach
																</select>
															</div>
														</div>
														<div class="col-md-2">
															<div class="form-group">
																<label for="lastName2"> Select year </label>
																<select id="year" name="year" class="form-control">
																	<option value="Year" selected="selected">
																				-- Select year --
																	</option>
																	@foreach(range(1, 4) as $year)
																	<option value="{{ $year }}" >{{ $year }} year</option>
																	@endforeach
																</select>
															</div>
														</div>
														<div class="col-md-2">
															<div class="form-group">
																<label for="lastName2"> Select Sem </label>
																<select id="sem" name="sem" class="form-control" >
																	<option value="Year" selected="selected">
																				-- Select Sem --
																	</option>
																	@foreach(range(1, 8) as $sem)
																	<option value="{{ $sem }}" >{{ $sem }} sem</option>
																	@endforeach
																</select>
															</div>
														</div>
														
														<div class="col-md-2">
															<div class="form-group">
																<label for="lastName2"> Select Month </label>
																<select id="month" name="month" class="form-control">
																	<option value="Year" selected="selected">
																				-- Select Month --
																	</option>
																	@foreach(range(1,12) as $m)
																	<option value="{{ \Carbon\Carbon::create()->month($m)->format('m') }}">{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
																	@endforeach
																</select>
															</div>
														</div>
														<div class="col-md-2">
															<div class="form-group">
																<label for="lastName2"> Select Exam </label>
																<select id="exam" name="exam" class="form-control">
																	<option value="Year" selected="selected">
																				-- Select Exam --
																	</option>
																	<option>Weekly</option>
																	<option>Monthly</option>
																	<option>Sem</option>
																</select>
															</div>
														</div>
														 <div class="col-md-1">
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
											<div class="row">
												<div class="col-12">
													<div class="card">
														<div class="card-header">
															<h4 class="card-title">View Student Mark</h4>
														</div>
														<div class="card-body collapse show">
															<div class="card-block card-dashboard">
																<table class="table table-striped table-bordered zero-configuration language-file">
																	<thead>
																			<tr>
																				<th>REG ID</th>
																				<th>Name</th>
																				<th>Mark</th>
																			</tr>
																		</thead>
																		<tbody>
																		                                                 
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
	$(document).ready(function() {
			$('#stu_id').select2();
			$('#regnumb').select2();
		});
	function getdetails(){
		$.ajax({
			type:'get',
			url:"{{ url('getstudentmark')}}",
			type: 'get',
			data: {
				year: $('#year').val(),
				sem: $('#sem').val(),
				stu_id: $('#stu_id').val(),
				month: $('#month').val(),
				exam: $('#exam').val(),
			},
			success: (data) => {
				$('.show').html(data);
			}
		});
	}	
</script>
