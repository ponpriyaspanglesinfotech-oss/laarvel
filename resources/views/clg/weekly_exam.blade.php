@include('layouts.header')
				<div class="main-content">
					<div class="content-wrapper">
						<div class="row">
							<div class="col-md-12">
								<div class="content-header">STUDENT EXAM MARK</div>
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
													<h4 class="form-section"><b>EXAM MARK</b></h4>
													<div class="form-group row">
														<div class="col-md-2">
															<div class="form-group">
																<label for="lastName2"> Select Year </label>
																<select id="year" name="year" class="form-control">
																	<option value="Month" selected="selected">
																				--Select Year--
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
																<select id="sem" name="sem" class="form-control" onchange="getsub()">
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
																<label for="lastName2"> Select Subject </label>
																<select id="subject" name="subject" class="form-control">
																	<option value="Year" selected="selected">
																				-- Select Subject --
																	</option>
																	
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
														 <div class="col-md-2">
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
																<table id="example" class="table table-striped table-bordered">
																	<thead>
																		<tr>
																			<th>REG ID</th>
																			<th>Name</th>
																			<th>Mark</th>
																		</tr>
																	</thead>
																	<tbody></tbody>                          
																</table>
															</div>
														</div>
													</div>
												</div>
											</div>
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
	function getsub(){
		$.ajax({
			type:'get',
			url:"{{ url('getsubject')}}",
			type: 'get',
			data: {year: $('#year').val(),sem: $('#sem').val(),},
			success: (data) => {
				$('#subject').append(data);
			}
		});
	}
	function getdetails(){
		$.ajax({
			type:'get',
			url:"{{ url('getstudent')}}",
			type: 'get',
			data: {
				year: $('#year').val(),
				sem: $('#sem').val(),
				subject: $('#subject').val(),
				month: $('#month').val(),
				exam: $('#exam').val(),
			},
			success: (data) => {
				$('.show').html(data);
			}
		});
	}

	$(document).ready(function (e) {
   $.ajaxSetup({
     headers: {
       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
     }
   });
  
   $('#image-upload').submit(function(e) {
			alert('Processing on');
     e.preventDefault();
     var formData = new FormData(this);
     $.ajax({
       type:'POST',
       url: "{{ url('studentexam_up')}}",
       data: formData,
       cache:false,
       contentType: false,   
       processData: false,
       success: (data) => {
         this.reset();
           alert('Student Mark Update Successfully');
			setTimeout(function() {  
			location.href='weekly_exam';
			}, 3000);
       }
     });
   });
  });
</script>
