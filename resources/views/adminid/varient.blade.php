@include('adminid.layouts.header')

 <div class="content-wrap">
		<div class="main">
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-8 p-r-0 title-margin-right">
						<div class="page-header">
							<div class="page-title">
								<h1>Hello, <span>Welcome Here</span></h1>
							</div>
						</div>
					</div>
					<!-- /# column -->
					<div class="col-lg-4 p-l-0 title-margin-left">
						<div class="page-header">
							<div class="page-title">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="#">Dashboard</a></li>
									<li class="breadcrumb-item active">Table-Row-Select</li>
								</ol>
							</div>
						</div>
					</div>
					<!-- /# column -->
				</div>
				<!-- /# row -->
				<section id="main-content">
					<div class="row">
						<div class="col-lg-12">
							<div class="card">
								<div class="card-title">
									<h3>Variant</h3>
									
								</div>
								
								<div class="container mn-cnt" >
									
									<div class="d-flex justify-content-center">
										
										<div class="d-80p p-20">
											
												<div class="">
													<div class="d-flex justify-content-between align-items-center">
														<label for="">Select category</label>
													<select class="form-control form-control w-75" name="" id="">
														<option>select category</option>
														<option>1</option>
														<option>2</option>
													</select>
													</div>
													<div class="form-group d-flex  align-items-center">
														
														<label for="">Varient</label>
													   
														<div id="row" >
															
															<div class="input-group m-3">
																<div class="input-group-prepend ">
																	<input type="text"
																	class="form-control  m-input">
																	<button class="btn btn-danger"
																		id="DeleteRow" type="button">
																		<i class="fa-solid fa-trash"></i>
																		
																	</button>
																</div>
															   
															</div>
															<div id="newinput"></div>
														</div>
									 
													   
													</div>
													 <div class="d-flex justify-content-center">
														<div>
															<div id="newinput"></div>
															<button id="rowAdder" type="button"
																class="btn btn-dark btn-sm">
																<span class="bi bi-plus-square-dotted">
																</span> ADD
															</button>
															<button class="btn btn-success btn-sm">save</button>
															<button class="btn btn-danger btn-sm">cancel</button>
														</div>
													 </div>
												</div>
										
											 
											</div>
										
				
									</div>
								</div>
								<div class="card">
									<div class="bootstrap-data-table-panel">
										<div class="table-responsive">
											<table id="bootstrap-data-table-export" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>sl </th>
														<th>Category</th>
														<th>Variant</th>
													   
													</tr>
												</thead>
												<tbody>
													<tr>
														<td>1</td>
														<td>System Architect</td>
														<td>ab</td>
													   
													</tr>
													<tr>
														<td>2</td>
														<td>Accountant</td>
														<td>AccountantAccountant</td>
													   
													</tr>
													<tr>
														<td>3</td>
														<td>Junior Technical Author</td>
														<td>ef</td>
													   
													</tr>
												   
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
							<!-- /# card -->
						</div>
						<!-- /# column -->
					</div>
					<!-- /# row -->
@include('adminid.layouts.footer')
				   