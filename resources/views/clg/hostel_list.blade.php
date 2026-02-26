@include('layouts.header')
				<div class="main-content">
					<div class="content-wrapper">
						<!--Statistics cards Starts-->
						<div class="row">
							<div class="col-md-12">
								<div class="content-header">HOSTEL</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title" id="horz-layout-basic"></h4>
									</div>
									<div class="card-body">
										<div class="px-5">
											<form class="form form-horizontal" method="POST" action="" id="image-upload">
												@csrf
												<div class="form-body">
													<h4 class="form-section"><b>Add Hostel</b></h4>
													<div class="form-group row">
														<label class="col-md-3 label-control" for="projectinput1">Room Name: </label>
														<div class="col-md-7">
															<input type="text" class="form-control" id="rmname" name="rmname" required>
														</div>
													</div>
												</div>  
												<div class="form-group row">
													<label class="col-md-3 label-control" for="projectinput9">Description: </label>
													<div class="col-md-7">
														<textarea id="disc" name="disc" rows="5" class="form-control" required></textarea>
													</div>
												</div>
											</div>
										<div class="form-actions">
                      <div class="col-md-12 text-center">
                        <button type="submit" class="btn btn-raised btn-primary">
                        <i class="fa fa-check-square-o"></i> Add
                        </button>
                        <button type="button" class="btn btn-raised btn-danger">
                        <i class="ft-x"></i> Cancel
                        </button>
                      </div>
                    </div>
										</form>
									</div>
								</div>
							</div>
						</div>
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
														<th>Room Name</th>
														<th>Disc</th>
													</tr>
												</thead>
												<tbody>
													@foreach($indiacn as $index=>$clg)  
													<tr>
														<td>{{$index+1}}</td>
														<td>{{$clg->rmname}}</td>
														<td>{{$clg->disc}}</td>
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
       url: "{{ url('hos_stu')}}",
       data: formData,
       cache:false,
       contentType: false,   
       processData: false,
       success: (data) => {
				this.reset();
				alert('Student Transport Added Successfully');
				setTimeout(function() {  
					location.href='add_transport';
				}, 3000);
       }
     });
   });
  });
</script>