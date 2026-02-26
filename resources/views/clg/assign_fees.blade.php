@include('layouts.header')
				<div class="main-content">
					<div class="content-wrapper">
						<div class="row">
							<div class="col-md-12">
								<div class="content-header">STUDENT Fees</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title" id="horz-layout-basic"></h4>
									</div>
									<div class="card-body">
										<div class="px-3">
											<form class="form form-horizontal" id="image-upload" action="">
												@csrf
												<input type="hidden" name="dataid" value="{{$count}}">
												<div class="form-body">
													<h4 class="form-section"><b>Fees</b></h4>
													<div class="form-group row">
														<div class="col-md-4">
															<div class="form-group">
																<label for="lastName2"> Select Year </label>
																<select id="year" name="year" class="form-control" required>
																	<option value="" selected="selected">
																				--Select Year--
																	</option>
																	@foreach(range(1, 4) as $year)
																	<option value="{{ $year }}" >{{ $year }} year</option>
																	@endforeach
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="lastName2"> Select Sem </label>
																<select id="sem" name="sem" class="form-control" onchange="getstud()" required>
																	<option value="" selected="selected">
																				-- Select Sem --
																	</option>
																	@foreach(range(1, 8) as $sem)
																	<option value="{{ $sem }}" >{{ $sem }} sem</option>
																	@endforeach
																</select>
															</div>
														</div>
														<div class="col-md-4">
															<div class="form-group">
																<label for="lastName2">Student Name/ Reg Id </label>
																<select id="stu_id" name="stu_id" class="form-control" required>
																	<option value="" selected="selected">
																				-- Select Student --
																	</option>
																</select>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-sm-12">
															<div class="card">
																<div class="card-header">
																	<h4 class="card-title">Fess List</h4>
																</div>                 
																<div class="card-body collpase show">
																	<div class="card-block card-dashboard">                  
																		<table id="example" class="table table-striped table-bordered">
																			<thead>
																				<tr>
																					<th># Select</th>                                
																					<th>Fees</th>
																					<th>Amount</th>
																				</tr>
																			</thead>
																			<tbody>
																				@foreach($indiacn as $index=>$indiacns)
																					<tr>
																						<td><input name="dataval{{$index+1}}" type="checkbox" class="form-control"></td>
																						<td>{{$indiacns->fees}}</td>
																						<td>{{$indiacns->amount}}</td>
																						<input type="hidden" name="fees{{$index+1}}" 
																						value="{{$indiacns->fees}}">
																						<input type="hidden" name="amount{{$index+1}}" 
																						value="{{$indiacns->amount}}">
																					</tr>
																					@endforeach
																			</tbody>
																		</table>
																	</div>                      
																</div>
															</div>
														</div>
													</div>   
														<div class="col-md-4" id="update">
															<div class="form-group text-center"  style="margin-top: 30px;">
																<button type="submit" class="btn btn-raised gradient-ibiza-sunset white sidebar-shadow">
																<font color="white">Update</font>
																</button>
															</div>
														</div>                                             
												</div>
											</form>
										</div>
									</div>
								</div>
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
	$(document).ready(function() {$('#stu_id').select2();});
	function getstud(event){
		$.ajax({
			type:'get',url:"{{ url('getstudinfo')}}",type: 'get',
			data: {year: $('#year').val(),sem: $('#sem').val(),},
			success: (data) => {$('#stu_id').html(data);}
		});
	}
  $(document).ready(function (e) {
		$.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});
		$('#image-upload').submit(function(e) {
			$('#update').hide();e.preventDefault();
			var formData = new FormData(this);
			$.ajax({
				type:'POST',url: "{{ url('ass_fes_stud')}}",data: formData,
				cache:false,contentType: false, processData: false,
				success: (data) => {location.href='assign_fees';}
			});
		});
	});
</script>