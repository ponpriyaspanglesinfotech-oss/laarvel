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
							<div class="bootstrap-data-table-panel">
								<div class="table-responsive">
									<table id="bootstrap-data-table-export" class="table table-striped table-bordered">
										<thead>
											<tr>
												<th>sl </th>
												<th>School Name</th>
												<th>Class</th>
												<th>Name</th>
												<th>Mobile</th>
												<th>Photo</th>
												<th>IDCard</th>
											</tr>
										</thead>
										<tbody>
											@foreach($user as $index=>$users)
											@php
												$files = File::files(public_path('school/school_'.$users->stu_school.'/stud/stud_000'.$users->stu_mble));
												$firstImage = count($files) > 0 ? asset('public/school/school_'.$users->stu_school.'/stud/stud_000'.$users->stu_mble.'/' .$files[0]->getFilename()) : null;
											@endphp

											<tr>
												<td>{{$index+1}} </td>
												<td>{{$users->name}} </td>
												<td>{{$users->stu_class}} </td>
												<td>{{$users->stu_name}} </td>
												<td>{{$users->stu_mble}} </td>
												<td><img src="{{$firstImage}}" width="80" height="80"></td>
												<td><button type="button" class="btn btn-danger" onclick="getid({{$users->stu_mble}})">View</button></td>
											</tr>
											@endforeach

										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
					<div id="modalDialog" class="modal">
						<div class="modal-content animate-top">
							<div class="modal-header">
							<h5>Card View</h5>
							<button class="close">×</button>
							</div>
							<div class="modal-body">
								<div id="viewout">
									
								</div>
							</div>
							<div class="modal-footer">
							<button  class="close "  id="closeModal">Close</button>
							</div>
						</div>
					</div>
					
					<!-- /# card -->
				</div>
				<!-- /# column -->
			</section>
		</div>
		<!-- /# row -->
	</div>
</div>
<style type="text/css">
	.modal {
    position: fixed;
    top: 82px !important;
    right: 300px !important;
    bottom: 0;
    left: 300px !important;
    z-index: 1050;
    display: none;
    overflow: hidden;
    outline: 0;
}
</style>
@include('adminid.layouts.footer')                   
<script type="text/javascript">
	function getid(event){
		$.ajax({
			type:'get',
			url:"{{ url('getidcardsingle')}}",
			type: 'get',
			data: {
			img: event,
			},
			success: (data) => {
				$("#viewout").html(data);
				$("#modalDialog").show();
			}
		});
	}
		$('#closeModal').click(function(){
		$("#modalDialog").hide();
		$('#modalDialog').fadeOut();
	});
</script>