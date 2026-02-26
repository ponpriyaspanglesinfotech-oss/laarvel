@include('layouts.header')
<div class="main-content">
	<div class="content-wrapper">
		<div class="row">
			<div class="col-md-12">
				<div class="content-header">STUDENT PROMOTION</div>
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
							<form class="form form-horizontal" method="POST" action="" id="image-upload">
								@csrf
								<div class="form-body">
									<h4 class="form-section"><b>PROMOTION</b></h4>
									<div class="form-group row">
										<div class="col-md-4">
											<div class="form-group">
												<label for="lastName2"> Select Sem </label>
												<select id="crnt_sem" name="crnt_sem" class="form-control" onchange="getstud()">
													<option value="" selected="selected">
																--Select sem--
													</option>
													@foreach(range(1, 8) as $sem)
													<option value="{{ $sem }}" >{{ $sem }} sem</option>
													@endforeach
												</select>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<label for="lastName2"> Select Sem to Sem </label>
												<select id="sem" name="sem" class="form-control" required>
													<option value="" selected="selected">
																-- Select Sem --
													</option>
													@foreach(range(1, 8) as $sem)
													<option value="{{ $sem }}" >{{ $sem }} sem</option>
													@endforeach
												</select>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<label for="lastName2"> Year of Promotion </label>
												<select id="year" name="year" class="form-control" required>
													<option value="" selected="selected">
																-- Select year --
													</option>
													@foreach(range(1, 4) as $year)
													<option value="{{ $year }}" >{{ $year }} year</option>
													@endforeach
												</select>
											</div>
										</div>
									</div>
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
																<th>Tick <input type="checkbox" class="form-control"></th>
																<th>REG ID</th>
																<th>Name</th>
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
<script>
	function toggleAll(master) {
		const checkboxes = document.querySelectorAll('.user-checkbox');
		checkboxes.forEach(box => {box.checked = master.checked;});
	}
	function getstud(){
		$.ajax({
			type:'get',url:"{{ url('getstud_pro')}}",type: 'get',
			data: { sem: $('#crnt_sem').val(),},
			success: (data) => {$('.show').html(data);}
		});
	}
	$(document).ready(function (e) {
		$.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
		$('#image-upload').submit(function(e) {
			e.preventDefault();var formData = new FormData(this);
			$.ajax({
				type:'POST',
				url: "{{ url('update_stu_pr')}}",data: formData,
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

