<div class="card-block card-dashboard">
	<table class="table table-striped table-bordered zero-configuration language-file">
		<thead>
			<tr>
				<th>REG ID</th>
				<th>Name</th>
				<th>Year</th>
				<th>Photo</th>
				<th>Mobile</th>
				<th>Email</th>
				<th>Options</th>
			</tr>
		</thead>
		<tbody>
			@foreach($indiacn as $indiacns)
				<tr>
					<td>{{$indiacns->stu_reg_numb}}</td>
					<td>{{$indiacns->stu_name}}</td>
					<td>{{$indiacns->stu_year}}</td>
					<td>
						<div class="fileinput-new thumbnail">
							<img src="{{url('public/student/student_'.$indiacns->stu_reg_numb.'/photo/'.$indiacns->stu_photo)}}" width="80" height="80">
						</div>
						<div class="fileinput-preview fileinput-exists thumbnail img-no-padding" >
						</div>
					</td>
					<td>{{$indiacns->stu_mob}}</td>
					<td>{{$indiacns->stu_email}}</td>
					<td>
						<div class="col-sm-2 col-2">
							<div class="btn-group mr-1 mb-1">
								<button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								Action
								</button>
								<div class="dropdown-menu arrow">
									<!-- <button class="dropdown-item" type="button">Marksheet</button> -->
									<button class="dropdown-item" onclick="viewid({{$indiacns->id}})"type="button">Profile</button>
									<button class="dropdown-item" onclick="editid({{$indiacns->id}})" type="button">Edit</button>
									<!-- <button class="dropdown-item" type="button">Generate Id</button> -->
									<!-- <button class="dropdown-item" type="button">Delete</button> -->
								</div>
							</div>
						</div>
					</td>
				</tr>
			@endforeach
		</tbody>                          
	</table>
</div>