@include('layouts.header')
			<div class="main-content">
				<div class="content-wrapper">
					<div class="row">
						<div class="col-md-12">
							<div class="content-header">Transport</div>
						</div>
					</div>
					<!--Hoverable Rows Starts-->
					<section id="configuration">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Transport Details</h4>
									</div>
									<div class="card-body collapse show">
										<div class="card-block card-dashboard">
											<table id="example" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>#</th>
														<th>Reg ID</th>
														<th>Student Name</th>
														<th>Room</th>
														<!-- <th>Option</th> -->
													</tr>
												</thead>
												<tbody>
													@foreach($indiacn as $index=>$clg)  
													<tr>
														<td>{{$index+1}}</td>
														<td>{{$clg->stu_reg_numb}}</td>
														<td>{{$clg->stu_name}}</td>
														<td>{{$clg->hos_trans}}</td>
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
				</div>
			</div><br/>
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