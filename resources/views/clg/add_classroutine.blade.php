@include('layouts.header')
				<div class="main-content">
					<div class="content-wrapper">
						<!--Statistics cards Starts-->
						<div class="row">
							<div class="col-md-12">
								<div class="content-header">ROUTINE(MANAGE CLASS ROUTINE)</div>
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
											<form class="form form-horizontal" action="" id="image-upload">
             								@csrf
												<div class="form-body">
													<h4 class="form-section"><b>Add Class Routine</b></h4>
														<div class="form-group row">
														<label class="col-md-3 label-control" for="projectinput6">Year: </label>
														<div class="col-md-7">
															<select id="year" name="year" class="form-control">
																<option value="none" selected="" disabled="">Select</option>
																	@foreach(range(4, 1) as $year)
																	<option value="{{ $year }}">{{ $year }}  year</option>
																	@endforeach
															</select>
														</div>
													</div>
													<div class="form-group row">
													
														<label class="col-md-3 label-control" for="projectinput6">Sem: </label>
														<div class="col-md-7">
															<select id="sem" name="sem" class="form-control" onchange="getsub()">
																<option value="none" selected="" disabled="">Select</option>
																	@foreach(range(8, 1) as $sem)
																	<option value="{{ $sem }}">{{ $sem }} sem</option>
																	@endforeach
															</select>
														</div>
													</div>

													<div class="form-group row">
														<label class="col-md-3 label-control" for="projectinput6">Subject: </label>
														<div class="col-md-7">
															<select id="subject" name="subject" class="form-control">
																<option value="none" selected="" disabled="">Select</option>
															</select>
														</div>
													</div>
													<div class="form-group row">
														<label class="col-md-3 label-control" for="projectinput6">Day: </label>
														<div class="col-md-7">
															<select id="day" name="day" class="form-control">
																<option value="none" selected="" disabled="">Select</option>
																<option value="Monday">Monday</option>
																<option value="Tuesday">Tuesday</option>
																<option value="Wednesday">Wednesday</option>
																<option value="Thursday">Thursday</option>
																<option value="Friday">Friday</option>
																<option value="Saturday">Saturday</option>
															</select>
														</div>
													</div>
													<div class="form-group row">
														<label class="col-md-3 label-control" for="projectinput6">Time DURATION: </label>
														<div class="col-md-7">
															<select id="time_dur" name="time_dur" class="form-control">
																<option value="none" selected="" disabled="">Select</option>
																<option value="Monday">8:30-9:30</option>
																<option value="Tuesday">9:30-10:30</option>
																<option value="Wednesday">10:30-11:30</option>
																<option value="Thursday">11:30-12:30</option>
																<option value="Friday">12:30-2:00</option>
																<option value="Saturday">2:00-3:00</option>
																<option value="Saturday1">3:00-4:00</option>
																<option value="Saturday2">4:00-5:00</option>
															</select>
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
		function getsub(event){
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
       url: "{{ url('uploadclassroutine')}}",
       data: formData,
       cache:false,
       contentType: false,   
       processData: false,
       success: (data) => {
         this.reset();
           alert('Syallabus Information Add Successfully');
         // setTimeout(function() {  
         //     location.href='profile';
         // }, 3000);
       }
     });
   });
  });
</script>