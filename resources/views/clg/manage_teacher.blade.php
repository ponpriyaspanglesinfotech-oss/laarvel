@include('layouts.header')
			<div class="main-content">
				<div class="content-wrapper">
					<div class="row">
						<div class="col-md-12">
							<div class="content-header">STAFF INFORMATION</div>
							<div class="form-actions" style="text-align: right;">
								<button type="button" class="btn btn-raised gradient-ibiza-sunset white sidebar-shadow">
									<a href="{{url('add_teacher')}}"><font color="white">Add New Staff</font></a>
								</button>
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
														<th>Designation</th>
														<th>Mobile</th>
														<th>Options</th>
													</tr>
												</thead>
												<tbody>
													@foreach($indiacn as $indiacns)
														<tr>
															<td>{{$indiacns->sta_id}}</td>
															<td>{{$indiacns->sta_name}}</td>
															<td>{{$indiacns->sta_email}}</td>
															<td>{{$indiacns->sta_mob}}</td>
															<td>
																<div class="col-sm-2 col-2">
																	<div class="btn-group mr-1 mb-1">
																		<button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																		Action
																		</button>
																		<div class="dropdown-menu arrow">
																			<button class="dropdown-item" onclick="viewid({{$indiacns->id}})"type="button">Profile</button>
																			<button class="dropdown-item" onclick="editid({{$indiacns->id}})" type="button">Edit</button>
																			<!-- <button class="dropdown-item" type="button">Delete</button> -->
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
	
		function editid(event){
			location.href='editstaffid?dataid='+event;
		}
		function viewid(event){
			location.href='viewstaffid?dataid='+event;
		}
	function getdetails() {
		$.ajax({
			type:'get',
			url:"{{ url('getstud')}}",
			type: 'get',
			data: {
				seyear: $('#seyear').val(),
				regnumb: $('#regnumb').val(),
			},
			success: (data) => {
				$('.show').html(data);
			}
		});
	}
</script>