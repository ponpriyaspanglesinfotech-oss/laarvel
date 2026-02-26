@include('layouts.header')
			<div class="main-content">
				<div class="content-wrapper">
					<div class="row">
						<div class="col-md-12">
							<div class="content-header">STUDENT ATTENDANCE</div>
						</div>
					</div>
					<div class="card">
						<div class="card-body">
							<div class="px-3">
								<form class="form form-horizontal">
									<div class="form-body">
										<!-- <h4 class="form-section">
											<b>Manage Student Attendance</b>
										</h4> -->
										<div class="form-group row">
											<div class="col-md-2"></div>
											<div class="col-md-4">
												<div class="form-group">
													<label></label>
													<select id="year" name="year" class="form-control">
														<option value="none" selected="" disabled="">-- Select year --</option>
														@foreach(range(1, 4) as $year)
														<option value="{{ $year }}" >{{ $year }} year</option>
														@endforeach
													</select>
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label></label>
													<select id="sem" name="sem" class="form-control select2">
														<option value="none" selected="" disabled="">-- Select Sem --</option>
															@foreach(range(1, 8) as $sem)
														<option value="{{ $sem }}" >{{ $sem }} sem</option>
														@endforeach
													</select>
												</div>
											</div>
											<div class="col-md-2 text-center" style="padding-top: 25px;">
											<button type="button" onclick="getviewatt();"  class="btn btn-raised gradient-ibiza-sunset white sidebar-shadow">
												<font color="white">Go</font>
											</button>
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
										<h4 class="card-title">View Student</h4>
									</div>
									<div class="card-body collapse show">
										<div class="card-block card-dashboard">
											<table id="example" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>REG ID</th>
														<th>Name</th>
														<th>Present</th>
														<th>Absent</th>
														<th>Total ATTENDANCE</th>
													</tr>
												</thead>
												<tbody></tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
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
			$('#regnumb').select2();
		});
	function getregnumb(){
		$.ajax({
      type:'get',
      url:"{{ url('getregnumb')}}",
      type: 'get',
      data: {
          seyear: $('#year').val(),
      },
      success: (data) => {
          $('#regnumb').html(data);
        }
    });
	}
	function getviewatt(){
		$.ajax({
      type:'get',
      url:"{{ url('getviewattall')}}",
      type: 'get',
      data: {
          year: $('#year').val(),
          sem: $('#sem').val(),
      },
      success: (data) => {
          $('.show').html(data);
        }
    });
	}
</script>