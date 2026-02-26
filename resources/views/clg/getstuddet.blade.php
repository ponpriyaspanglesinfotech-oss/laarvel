<div class="card-block card-dashboard">
	<table class="table table-striped table-bordered zero-configuration language-file">
		<thead>
			<tr>
				<th>REG ID</th>
				<th>Name</th>
				<th>ATTENDANCE</th>
				<th>{{ now()->format('F j, Y') }}</th>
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
					<td>{{ now()->toDateString() }}</td>
				</tr>
				<input type="hidden" name="stu_id{{$index+1}}" value="{{$indiacns->stu_id}}">
				<input type="hidden" name="stu_name{{$index+1}}" value="{{$indiacns->stu_name}}">
				<input type="hidden" name="year{{$index+1}}" value="{{$indiacns->year}}">
				<input type="hidden" name="sem{{$index+1}}" value="{{$indiacns->pro_sem_id}}">
			@endforeach 
		</tbody>                          
	</table>
		<input type="hidden" name="hidden" value="{{$count}}">
		<div class="col-md-4">
			<div class="form-group text-center"  style="margin-top: 30px;">
				<button type="submit" class="btn btn-raised gradient-ibiza-sunset white sidebar-shadow">
				<font color="white">Update</font>
				</button>
			</div>
		</div> 
</div>