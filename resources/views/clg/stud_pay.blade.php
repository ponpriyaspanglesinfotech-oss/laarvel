@include('layouts.header')
				<div class="main-content">
					<div class="content-wrapper">
						<div class="row">
							<div class="col-md-12">
								<div class="content-header">STUDENT FEES</div>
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
												<div class="form-body">
													<h4 class="form-section"><b>Fees</b></h4>
													<div class="form-group row">
														<div class="col-md-3">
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
														<div class="col-md-3">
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
																<select id="stu_id" name="stu_id" class="form-control" required 
																onchange="getfees()">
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
																<div class="card-body collpase show">
																	<div class="card-block card-dashboard">                  
																		<table id="example" class="table table-striped table-bordered">
																			<thead>
																				<tr>
																					<th>Fees</th>
																					<th>Amount</th>
																					<th>Pay Amount</th>
																					<th>Total Amount</th>
																					<th>balance Amount</th>
																				</tr>
																			</thead>
																			<tbody></tbody>
																		</table>
																	</div>                      
																</div>
															</div>
														</div>
													</div>   
														<div class="col-md-4">
															<div class="form-group text-center"  style="margin-top: 30px;">
																<button type="submit" id="saveCart" class="btn btn-raised gradient-ibiza-sunset white sidebar-shadow">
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
				</div>
				<br/>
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
	});

	function getstud(){
		$.ajax({
			type:'get',
			url:"{{ url('getstudinfo')}}",
			type: 'get',
			data: {
				year: $('#year').val(),
				sem: $('#sem').val(),
			},
			success: (data) => {
				$('#stu_id').html(data);
			}
		});
	}

	function getfees(event){
		$.ajax({
			type:'get',
			url:"{{ url('getfees')}}",
			type: 'get',
			data: {
				year: $('#year').val(),
				sem: $('#sem').val(),
				stu_id: $('#stu_id').val(),
			},
			success: (data) => {
				$('.show').html(data);
			}
		});
	}
	function getval() {
    let grandTotal = 0;
    $('#cart .item').each(function () {
			const fes_amt   = parseFloat($(this).find('.fes_amt').html())   || 0;
			const pay_amt = parseFloat($(this).find('.pay_amt').val()) || 0;
			const pay_fees_amount = parseFloat($(this).find('.pay_fees_amount').val()) || 0;
			const subtotal_pay = pay_fees_amount + pay_amt;
			const subtotal = fes_amt - subtotal_pay;
			const subtotalval = $(this).find('.bal_amt').html(subtotal);
			const bal_a = $(this).find('.bal_a').val(subtotal);

			grandTotal += subtotal;
    });
    $('#getbal').text(grandTotal.toFixed(2));
    $('.getbal').val(grandTotal.toFixed(2));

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
       url: "{{ url('stu_pay_fes')}}",
       data: formData,
       cache:false,
       contentType: false,   
       processData: false,
       success: (data) => {
				this.reset();
				alert('Fees Information Add Successfully');
				// setTimeout(function() {  
				// 	location.href='assign_fees';
				// }, 3000);
       }
     });
   });
  });
</script>