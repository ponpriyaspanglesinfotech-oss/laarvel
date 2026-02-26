@include('layouts.header')
				<div class="main-content">
					<div class="content-wrapper">
						<!--Hoverable Rows Starts-->
						<section id="hoverable-rows">
							<div class="row">
								<div class="col-sm-12">                  
									<div class="content-header">CLASS ROUTINE</div>
									<div class="form-actions" style="text-align: right;">                   
										<button type="button" class="btn btn-raised gradient-ibiza-sunset white sidebar-shadow"><a href="{{url('add_classroutine')}}"><font color="white">Add Class Routine</font>                    
										</a></button>
									</div>
									<div class="card">
										<div class="card-header">
											<h4 class="card-title"><b>Class Routine List</b></h4>
										</div>                                      
										<div class="card-body collpase show">
											<div class="card-block card-dashboard">
												<table class="table table-striped table-bordered">
													<thead>
														<tr>
															<th>DAYS</th>
															<th>8:30-9:30</th>
															<th>9:30-10:30</th>
															<th>10:30-11:30</th>
															<th>11:30-12:30</th>
															<th>12:30-2:00</th>
															<th>2:00-3:00</th>
															<th>3:00-4:00</th>
															<th>4:00-5:00</th>
														</tr>                            
													</thead>
													<tbody>
														<tr>
															<td align="center"><b>MONDAY</td>
															<td align="center">---</td>
															<td align="center"><font color="blue">SUB1<br></font></td>
															<td align="center"><font color="violet">SUB2<br></font></td>
															<td align="center"><font color="orange">SUB3<br></font></td>
															<td rowspan="1" align="center">L</td>
															<td align="center"><font color="red">SUB4<br></font></td>
															<td align="center"><font color="green">SUB5<br></font></td>
															<td align="center">counselling</td>
														</tr>
														<tr>
															<td align="center"><b>TUESDAY</td>
															<td align="center">---</td>
															<td align="center"><font color="blue">SUB1<br></font></td>
															<td align="center"><font color="violet">SUB2<br></font></td>
															<td align="center"><font color="orange">SUB3<br></font></td>
															<td rowspan="1" align="center">U</td>
															<td align="center"><font color="red">SUB4<br></font></td>
															<td align="center"><font color="green">SUB5<br></font></td>
															<td align="center">counselling</td>
														</tr>
														<tr>
															<td align="center"><b>WEDNESDAY</td>
															<td align="center">SUB</td>
															<td align="center"><font color="blue">SUB1<br></font></td>
															<td align="center"><font color="violet">SUB2<br></font></td>
															<td align="center"><font color="orange">SUB3<br></font></td>
															<td rowspan="1" align="center">N</td>
															<td align="center"><font color="red">SUB4<br></font></td>
															<td align="center"><font color="green">SUB5<br></font></td>
															<td align="center">Lab</td>
														</tr>                                            
													</tbody>
												</table>
											</div>
										</div>
									</div>                  
								</div>
							</div>
						</section>
					</div>
				</div>
				<br/>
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