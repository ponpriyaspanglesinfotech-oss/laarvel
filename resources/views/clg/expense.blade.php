@include('layouts.header')
			<div class="main-content">
				<div class="content-wrapper">
					<div class="row">
						<div class="col-md-12">
							<div class="content-header">Expense</div>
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
												<h4 class="form-section"><b>Add Expense</b></h4>
												<!-- <div class="form-group row">
													<label class="col-md-3 label-control" for="projectinput1">Expense Name: </label>
													<div class="col-md-7">
														<input type="text" class="form-control" name="exp_name">
													</div>
												</div> -->
												<div class="form-group row">
													<label class="col-md-3 label-control" for="projectinput6">Person Name: </label>
													<div class="col-md-4">
														<select id="person_id" class="form-control" name="person_id" 
															onchange="getaname()" required>
															<option value=""> -- Select Person -- </option>
															@foreach($indiacn as $sem)
															<option value="{{ $sem->id }}">{{ $sem->sta_name }}</option>
															@endforeach
															<option value="others">Others</option>
														</select>
													</div>
													<div class="col-md-3" id="showname">
														<input name="per_name" id="per_name" type="text" class="form-control" placeholder="enter person name">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-md-3 label-control" for="projectinput6">Expense Name & Amount: </label>
													<button type="button" id="addInput" class="col-md-3 btn btn-raised btn-primary">Add</button>
												</div>
												<div id="inputWrapper">
													<div class="form-group row">
														<label class="col-md-3 label-control" for="projectinput6">Expense Name & Amount: </label>
														<div class="col-md-4">
															<input type="text" class="form-control" name="exp[0][reason_id]" required>
														</div>
														<div class="col-md-3">
															<input type="text" class="form-control amount" name="exp[0][amt_val]" required>
														</div>
														
													</div>
												</div>
												<div class="form-group row">
													<label class="col-md-3 label-control" for="projectinput6">Total Amount: </label>
													<div class="col-md-7">
														<input type="text" class="form-control" name="totval" id="totalValue" readonly>
													</div>
												</div>
												
											</div>
											<div id="responseMsg"></div>
											<div class="form-actions" id="update">
												<div class="col-md-12 text-center">
													<button type="submit" class="btn btn-raised btn-primary">
													<i class="fa fa-check-square-o"></i> Add
													</button>
													<button type="button" class="btn btn-raised btn-danger">
													<i class="ft-x"></i> Cancel
													</button>
												</div>
											</div>
											<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-hidden="true">
												<div class="modal-dialog" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">Expense</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
															<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body" id="invoiceContent"></div>
														<div class="modal-footer">
															<button type="button" onclick="clst()" class="btn btn-secondary" data-dismiss="modal">Close</button>
														</div>
													</div>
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
										<h4 class="card-title">Expense List</h4>
									</div>                 
									<div class="card-body collpase show">
										<div class="card-block card-dashboard"> 
											<table id="example" class="table table-striped table-bordered">
												<thead>
													<tr>
														<th>#</th>                                
														<th>Person</th>
														<th>Expense Name</th>
														<th>Amount</th>
														<th>Date</th>                                
														<!-- <th>Options</th> -->
													</tr>
												</thead>
												<tbody>
													@foreach($expense as $index=>$expenses)
													<tr>
														<td>{{$index+1}}</td>
														<td>{{$expenses->per_name}}</td>
														<td>{{$expenses->exp_name}}</td>
														<td>{{$expenses->exp_amt}}</td>
														<td>{{ \Carbon\Carbon::parse($expenses->created_at)->format('d M Y') }}</td>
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

<!-- Bootstrap Bundle JS (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style type="text/css">#showname{display: none;}</style>
<script type="text/javascript">
	$(document).ready(function() {
		$('#person_id').select2();
	});
	function calculateTotal() {
    let total = 0;
    $(".amount").each(function () {
      let val = parseFloat($(this).val()) || 0;
      total += val;
    });
    $("#totalValue").val(total);
  }
	let index = 1;
	 $("#addInput").on("click", function () {
    $("#inputWrapper").append(`
      <div class="form-group row input-id">
      	<label class="col-md-3 label-control" for="projectinput6">Expense Name & Amount: </label>
				<div class="col-md-4">
					<input type="text" class="form-control" name="exp[${index}][reason_id]">
				</div>
				<div class="col-md-3">
					<input type="text" class="form-control amount" name="exp[${index}][amt_val]">
				</div>
				<div class="col-md-2">
					<button type="button" id="addInput" class="btn btn-raised btn-danger removeBtn">Remove</button>
				</div>
			</div>
    `);
    index++;
    calculateTotal();
  });

  // Remove input (use delegation since elements are dynamic)
  $("#inputWrapper").on("click", ".removeBtn", function () {
    $(this).closest(".input-id").remove();
    calculateTotal();
  });
   $("#inputWrapper").on("input", ".amount", function () {
    calculateTotal();
  });
	$(document).ready(function() {$('#person_id').select2();});
	function getaname() {
		var	person_id = $("#person_id option:selected").text();
		if (person_id =='Others') {
			$("#showname").show();
			$("#per_name").val();
		}else{
			$("#showname").hide();
			$("#per_name").val(person_id);
		}
	}
	$(document).ready(function (e) {
		$.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}	});
		$('#image-upload').submit(function(e) {
			e.preventDefault();var formData = new FormData(this);
			$.ajax({
				type:'POST',url: "{{ url('uploadexpense')}}",data: formData,
				cache:false,contentType: false,processData: false,
				beforeSend: function () {
					$('#update').hide();
					$("#responseMsg").html(
					'<div class="alert alert-info">Processing...</div>'
					);
				},
				success: (data) => {
					$('#invoiceContent').html(data);
	 				$('#exampleModal').modal('show');
					
				// setTimeout(function() {
				// 	$("#responseMsg").html(
				// 	'<div class="alert alert-success">Expense Updated successfully!</div>'
				// 	);
				// 	location.href='teacher_attendance';}, 2000);
				},
				error: function () {
					$("#responseMsg").html(
					'<div class="alert alert-danger">Something went wrong. Try again.</div>'
					);
				}
			});
		});
	});

function printInvoice() {
window.print();
}

// Optional: simple HTML -> PDF download using print (for browsers)
document.getElementById('downloadPdf').addEventListener('click', () => {
window.print();
});
	function clst(){
		$('#exampleModal').modal('hide');
		location.href='expense';
	}
</script>
