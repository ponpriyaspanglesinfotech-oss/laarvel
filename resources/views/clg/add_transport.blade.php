@include('layouts.header')
			<div class="main-content">
				<div class="content-wrapper">
					<div class="row">
						<div class="col-md-12">
							<div class="content-header">Transport</div>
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
											<div class="form-body" >
												<h4 class="form-section"><b>Add Transport</b></h4>
												<div class="form-group row" style="display:none;">
													<label class="col-md-3 label-control" for="projectinput6">Select Student: </label>
													<div class="col-md-7">
														 <select id="stu_id" class="form-control" name="stu_id" onchange="getyr()">
															<option value="none" selected="" disabled="">--Select Student--</option>
															@foreach($indiacn as $indiacns)
															<option value="{{$indiacns->stu_id}}">{{$indiacns->stu_id}}/{{$indiacns->stu_name}}</option>
															@endforeach
														</select>
													</div>
												</div>
												<div class="form-group row" style="display:none;">
													<label class="col-md-3 label-control" for="projectinput6">Year & Sem: </label>
													<div class="col-md-7">
														<div class="row ser" >
															<div class="col-6">
																<input name="stu_year" id="stu_year" class="form-control" readonly>
															</div>
															<div class="col-6">
																<input name="stu_sem" id="stu_sem" class="form-control" readonly>
															</div>
														</div>
													</div>
												</div>
											
												<div class="form-group row" >
													<label class="col-md-3 label-control" for="projectinput6">Bus No & Driver Name: </label>
													<div class="col-md-7">
														<div class="row">
															<div class="col-6">
																<input name="bus_no" type="text" class="form-control" placeholder="Bus No">
															</div>
															<div class="col-6">
																<select id="driver_id" class="form-control" name="driver_id">
																	<option value="none" selected="" disabled="">--Select driver--</option>
																	@foreach($stff_details as $stff_detailss)
																	<option value="{{ $stff_detailss->sta_id }}">{{ $stff_detailss->sta_name }}</option>
																	@endforeach
																</select>
															</div>
														</div>
													</div>
												</div>
												<div class="form-group row">
													<label class="col-md-3 label-control" for="projectinput6">Buss Root: </label>
													<div class="col-md-7">
														<div class="col-6">
															<input name="root_na" id="root_na" class="form-control" placeholder="nag to marthandam">
														</div>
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
														<th>Route</th>
														<th>Vehicle Number</th>
														<!-- <th>Option</th> -->
													</tr>
												</thead>
												<tbody>
													@foreach($clg_buss_as_stu as $index=>$clg)  
													<tr>
														<td>{{$index+1}}</td>
														<td>{{$clg->root_na}}</td>
														<td>{{$clg->bus_no}}</td>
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
	$(document).ready(function() {
		$('#stu_id').select2();
		$('#sta_id').select2();
	});
	function getyr() {
		$.ajax({
      type:'get',
      url:"{{ url('getyr')}}",
      type: 'get',
      data: {
          stu_id: $('#stu_id').val(),
      },
      success: (data) => {
      	$('.ser').html(data);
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
       url: "{{ url('buss_as_stu')}}",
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