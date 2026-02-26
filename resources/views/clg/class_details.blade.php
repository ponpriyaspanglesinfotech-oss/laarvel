@include('layouts.header')
				<div class="main-content">
				<div class="content-wrapper">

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
												<div class="form-body">
													<h4 class="form-section"><b>Add Class</b></h4>
													<div class="form-group row">
														<label class="col-md-3 label-control" for="projectinput1">Year: </label>
														<div class="col-md-7">
															<select id="class_year" class="form-control" name="class_year">
																@foreach(range(4, 1) as $year)
																<option value="{{ $year }}">{{ $year }} year</option>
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
																				<option value="{{ $sem }}">{{ $sem }} sem</option>
																				@endforeach
																			</select>
																		</div>
																		<div class="col-6">
																			<input name="subject" type="text" class="form-control" placeholder="SUBJECT">
																		</div>
															</div>
														</div>
													</div>
													<div class="form-group row">
														<label class="col-md-3 label-control" for="projectinput6">Teacher: </label>
														<div class="col-md-7">
															 <select id="projectinput6" class="form-control" name="staff_id">
																<option value="none" selected="" disabled="">--Select Teacher--</option>
																@foreach($getstaff as $getstaffs)
																<option value="{{$getstaffs->sta_id}}">{{$getstaffs->sta_name}}</option>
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
					<!--Hoverable Rows Starts-->
					<section id="hoverable-rows">
						<div class="row">
							<div class="col-sm-12">
								<!-- <div class="content-header">CLASS(MANAGE CLASSES)</div> -->
								<!-- <div class="form-actions" style="text-align: right;">
									<button type="button" class="btn btn-raised gradient-ibiza-sunset white sidebar-shadow">
										<a href="{{url('add_class')}}">
									<font color="white"> Add New Class</font>
									</a></button>
								</div> -->
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Class List</h4>
									</div>                 
									<div class="card-body collpase show">
										<div class="card-block card-dashboard"> 
											<table id="example" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>#</th>                                
														<th>Year</th>
														<th>Sem</th>
														<th>SUB</th>
														<th>Teacher</th>                                
														<th>Options</th>
													</tr>
												</thead>
												<tbody>
													@foreach($indiacn as $index=>$indiacns)
													<tr>
														<td>{{$index+1}}</td>
														<td>{{$indiacns->class_year}} </td>
														<td>{{$indiacns->sem}}</td>
														<td>{{$indiacns->subject}}</td>                                
														<td>{{$indiacns->staff_name}}</td>                                
														<td>
															<div class="col-sm-2 col-2">
																<div class="btn-group mr-1 mb-1">
																	<button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
																	Action
																	</button>
																	<div class="dropdown-menu arrow">                                       
																		<button type="button" onclick="editid({{$indiacns->id}})" class="dropdown-item" type="button">Edit</button>
																		<button type="button" onclick="deleteid({{$indiacns->id}})" class="dropdown-item" type="button">Delete</button>
																		<!-- <button class="dropdown-item" type="button">View</button> -->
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
<script type="text/javascript">
	
		function editid(event){
			location.href='editclass?dataid='+event;
		}
		function deleteid(event){
			$.ajax({
      type:'get',
      url:"{{ url('deleteclassid')}}",
      type: 'get',
      data: {
          seyear: event,
      },
      success: (data) => {
          $('.show').html(data);
        }
    });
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
				location.href='class_details';
			}
    });
	}
</script>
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
       url: "{{ url('uploadclass')}}",
       data: formData,
       cache:false,
       contentType: false,   
       processData: false,
       success: (data) => {
				this.reset();
				alert('Class Information Add Successfully');
				setTimeout(function() {  
					location.href='class_details';
				}, 3000);
       }
     });
   });
  });
</script>