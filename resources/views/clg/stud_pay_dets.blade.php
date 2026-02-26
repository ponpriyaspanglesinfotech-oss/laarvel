@include('layouts.header')
			<div class="main-content">
				<div class="content-wrapper">
					<div class="row">
						<div class="col-md-12">
							<div class="content-header">Invoice / Payment</div>
						</div>
					</div>
					<!--Hoverable Rows Starts-->
					<section id="hoverable-rows">
						<div class="row">
							<div class="col-sm-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Payment List</h4>
									</div>                 
									<div class="card-body collpase show">
										<div class="card-block card-dashboard">
											<table id="example" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>#</th>                                
														<th>Year</th>
														<th>Sem</th>
														<th>Reg ID</th>
														<th>Name</th>                                
														<th>Total Amount</th>                                
														<th>Pay Amount</th>                                
														<th>Balance Amount</th>                                
														<th>Pay Date</th>                                
														<!-- <th>Invoice</th> -->
													</tr>
												</thead>
												<tbody>
													@foreach($indiacn as $index=>$indiacns)
													<tr>
														<td>{{$index+1}}</td>
														<td>{{$indiacns->stu_year}} year</td>
														<td>{{$indiacns->stu_sem}} sem</td>
														<td>{{$indiacns->stu_id}}</td>                                
														<td>{{$indiacns->stu_name}}</td>                                
														<td>{{$indiacns->tot_amt}}</td>                                
														<td>{{$indiacns->tot_amt-$indiacns->bal_amt}}</td>
														<td>{{$indiacns->bal_amt}}</td>                                
														<td>{{$indiacns->bal_amt}}</td>                                
														<!-- <td><button class="btn-success btn-group mr-1 mb-1" onclick="invoiceid({{$indiacns->id}})"type="button">Invoice</button></td> -->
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
<!-- <script type="text/javascript">
	function invoiceid(event){
		location.href='invoiceid?dataid='+event;
	}
</script> -->