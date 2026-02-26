@include('layouts.header')
				<div class="main-content">
					<div class="content-wrapper">
						<!--Statistics cards Starts-->
						<div class="row">
							<div class="col-md-12">
								<div class="content-header">CLASS</div>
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
             								<input type="hidden" name="dataid" value="{{$indiacn->id}}">
												<div class="form-body">
													<h4 class="form-section"><b>Add Class</b></h4>
													<div class="form-group row">
														<label class="col-md-3 label-control" for="projectinput1">Year: </label>
														<div class="col-md-7">
															<select id="class_year" class="form-control" name="class_year">
																@foreach(range(4, 1) as $year)
																<option value="{{ $year }} year" >{{ $year }} year</option>
																@endforeach
															</select>
														</div>
													</div>
													<div class="form-group row">
														<label class="col-md-3 label-control" for="projectinput6">SEM & SUBJECT: </label>
														<div class="col-md-7">
															<div class="row">
																		<div class="col-6">
																			<select id="sem" class="form-control" name="sem">
																				@foreach(range(8, 1) as $sem)
																				<option value="{{ $sem }} sem" >{{ $sem }} sem</option>
																				@endforeach
																			</select>
																		</div>
																		<div class="col-6">
																			<input name="subject" type="text" class="form-control" value="{{$indiacn->subject}}">
																		</div>
															</div>
														</div>
													</div>
													<div class="form-group row">
														<label class="col-md-3 label-control" for="projectinput6">Teacher: </label>
														<div class="col-md-7">
															 <select id="projectinput6" class="form-control" name="staff_id">
																@foreach($getstaff as $getstaffs)
																<option value="{{$getstaffs->sta_id}}" @if($indiacn->staff_id == $getstaffs->sta_id ) selected @endif >{{$getstaffs->sta_name}}</option>
																@endforeach
															</select>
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
       url: "{{ url('updateclass')}}",
       data: formData,
       cache:false,
       contentType: false,   
       processData: false,
       success: (data) => {
         this.reset();
          alert('Class Information Updated Successfully');
         	setTimeout(function() {  
             location.href='class_details';
         }, 3000);
       }
     });
   });
  });
</script>