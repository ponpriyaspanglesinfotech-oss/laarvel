@include('layouts.header')
			<div class="main-content">
				<div class="content-wrapper">
					<!--Hoverable Rows Starts-->
					<section id="hoverable-rows">
						<div class="row">
							<div class="col-sm-12">
								<div class="content-header">ACADEMIC SYLLABUS</div>
								<div class="form-actions" style="text-align: right;">
									<button type="button" class="btn btn-raised gradient-ibiza-sunset white sidebar-shadow">
										<a href="{{url('upload_syllabus')}}">
										<font color="white"> Upload Academic Syllabus</font>
										</a>
									</button>
								</div>
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Syllabus</h4>
									</div>                  
									<div class="card-body collpase show">
										<div class="card-block card-dashboard"> 
											<table id="example" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>#</th>                                
														<th>Title</th>
														<th>Description</th>
														<th>Year</th>                                
														<th>Sem</th>                                
														<th>Subject</th>                                    
														<th>File</th>
														<!-- <th>Action</th> -->
													</tr>
												</thead>
												<tbody>
													@foreach($indiacn as $index=>$indiacns)
													<tr>
														<td>{{ $index+1}}</td>
														<td>{{$indiacns->tittle}}  </td>
														<td>{{$indiacns->des}}</td>
														<td>{{$indiacns->year}}</td>                            
														<td>{{$indiacns->sem}}</td>
														<td>{{$indiacns->subject}}</td>
														<td>{{$indiacns->file_loc}}</td>
														<!-- <td>
															<div class="col-sm-2 col-2">
																<div class="btn-group mr-1 mb-1">
																	<button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																	Action
																	</button>
																	<div class="dropdown-menu arrow">
																		<button class="dropdown-item" onclick="editid({{$indiacns->id}})" type="button">Edit</button>
																		<button  class="dropdown-item" onclick="detid({{$indiacns->id}})" type="button">Delete</button>
																	</div>
																</div>
															</div>
														</td> -->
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