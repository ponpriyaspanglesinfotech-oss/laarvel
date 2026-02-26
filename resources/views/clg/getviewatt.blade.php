<div class="card-block card-dashboard">
	<table class="table table-striped table-bordered zero-configuration language-file">
		<thead>
			<tr>
				<th>REG ID</th>
				<th>Name</th>
				<th>ATTENDANCE</th>
				<th>Date</th>
			</tr>
		</thead>
		<tbody>
			@foreach($indiacn as $index=>$indiacns)
				<tr>
					<td>{{$indiacns->stu_id}}</td>
					<td>{{$indiacns->stu_name}}</td>
					<td>
						<div class="col-md-7">
							<label class="display-inline-block custom-control custom-radio ml-1">
							<input type="radio" value="Present" name="stu_quota{{$index+1}}" checked class="custom-control-input">
							<span class="custom-control-indicator"></span>
							<span class="custom-control-description ml-0">Present</span>
							</label>
							<label class="display-inline-block custom-control custom-radio">
							<input type="radio"  value="Absent" name="stu_quota{{$index+1}}" class="custom-control-input">
							<span class="custom-control-indicator"></span>
							<span class="custom-control-description ml-0">Absent</span>
							</label>
						</div>
					</td>
					<td>{{ \Carbon\Carbon::parse($indiacns->created_at)->format('M, d') }}</td>
				</tr>
			@endforeach 
		</tbody>                          
	</table>
</div>