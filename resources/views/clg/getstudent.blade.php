<div class="card-block card-dashboard">
	<table class="table table-striped table-bordered zero-configuration language-file">
		@if($exam =='Sem')
		<thead>
			<tr>
				<th>REG ID</th>
				<th>Name</th>
				<!-- <th>Subject</th> -->
				<th>Internal Mark</th>
				<th>External Mark</th>
				<th>Total Mark</th>
			</tr>
		</thead>
		<tbody>
			@foreach($indiacn as $index=>$indiacns)
				<tr>
					<td>{{$indiacns->stu_id}}</td>
					<td>{{$indiacns->stu_name}}</td>
					<td><input type="text" class="form-control" name="stu_inmark{{$index+1}}"></td>
					<td><input type="text" class="form-control" name="stu_exmark{{$index+1}}"></td>
					<td><input type="text" class="form-control" name="stu_mark{{$index+1}}"></td>
					<!-- <td>{{ now()->toDateString() }}</td> -->
				</tr>
				<input type="hidden" name="stu_id{{$index+1}}" value="{{$indiacns->stu_id}}">
				<input type="hidden" name="stu_name{{$index+1}}" value="{{$indiacns->stu_name}}">
				<input type="hidden" name="year{{$index+1}}" value="{{$indiacns->year}}">
				<input type="hidden" name="sem{{$index+1}}" value="{{$indiacns->pro_sem_id}}">
			@endforeach 
		</tbody>  
		@else
		<thead>
			<tr>
				<th>REG ID</th>
				<th>Name</th>
				<!-- <th>Subject</th> -->
				<th>Mark</th>
			</tr>
		</thead>
		<tbody>
			@foreach($indiacn as $index=>$indiacns)
				<tr>
					<td>{{$indiacns->stu_id}}</td>
					<td>{{$indiacns->stu_name}}</td>
					<td><input type="text" class="form-control" name="stu_mark{{$index+1}}"></td>
					<!-- <td>{{ now()->toDateString() }}</td> -->
				</tr>
				<input type="hidden" name="stu_id{{$index+1}}" value="{{$indiacns->stu_id}}">
				<input type="hidden" name="stu_name{{$index+1}}" value="{{$indiacns->stu_name}}">
				<input type="hidden" name="year{{$index+1}}" value="{{$indiacns->year}}">
				<input type="hidden" name="sem{{$index+1}}" value="{{$indiacns->pro_sem_id}}">
			@endforeach 
		</tbody>  
		@endif
	</table>
		<input type="hidden" name="hidden" value="{{$count}}">
		<input type="hidden" name="stu_exam" value="{{$exam}}">
		<input type="hidden" name="stu_subject" value="{{$subject}}">
		<input type="hidden" name="stu_month" value="{{$month}}">
		<div class="col-md-4">
			<div class="form-group text-center"  style="margin-top: 30px;">
				<button type="submit" class="btn btn-raised gradient-ibiza-sunset white sidebar-shadow">
				<font color="white">Update</font>
				</button>
			</div>
		</div> 
</div>