@include('layouts.header')
			<div class="main-content">
				<div class="content-wrapper">
					<div class="row">
						<div class="col-md-12">
							<div class="content-header">Fees</div>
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
											<input type="hidden" name="dataid" id="dataid" value="0">
											<div class="form-body">
												<h4 class="form-section"><b>Fees Name</b></h4>
												<div class="form-group row">
													<label class="col-md-3 label-control" for="projectinput1">Fees: </label>
													<div class="col-md-7">
														<input id="fees" name="fees" type="text" class="form-control" placeholder="Fee name">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-md-3 label-control" for="projectinput1">Amount: </label>
													<div class="col-md-7">
														<input id="amount" name="amount" type="text" class="form-control" placeholder="Amount">
													</div>
												</div>
											</div>
											<div class="form-actions">
												<div class="col-md-12 text-center" id="update">
													<button type="submit" class="btn btn-raised btn-primary">
														<i class="fa fa-check-square-o"></i> <span >Add</span>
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
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Fess List</h4>
									</div>                 
									<div class="card-body collpase show">
										<div class="card-block card-dashboard">
											<table id="example" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>#</th>                                
														<th>Fees</th>
														<th>Amount</th>
														<th>Options</th>
													</tr>
												</thead>
												<tbody>
													@foreach($indiacn as $index=>$indiacns)
													<tr>
														<td>{{$index+1}}</td>
														<td id="fees{{$indiacns->id}}">{{$indiacns->fees}}</td>
														<td id="amount{{$indiacns->id}}">{{$indiacns->amount}}</td>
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
		var feeid = $('#fees'+event).html(); var amountid = $('#amount'+event).html();
		var fees=$('#fees').val(feeid); var amount=$('#amount').val(amountid); 
		var dataid=$('#dataid').val(event); var dataid=$('#update').html('Update');
	}
	function deleteid(event){
		$.ajax({
			type:'get',url:"{{ url('del_fees')}}",
			type: 'get',data: {seyear: event,},
			success: (data) => {location.href='type_fees';}
		});
	}
	$(document).ready(function (e) {
		$.ajaxSetup({
			headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
		});
		$('#image-upload').submit(function(e) {
			e.preventDefault();
			$('#update').hide();
			var formData = new FormData(this);
			$.ajax({
				type:'POST',url: "{{ url('uploadfees')}}",data: formData,
				cache:false,contentType: false,processData: false,
				success: (data) => {location.href='type_fees';}
			});
		});
	});
</script>