<div class="card-block card-dashboard">
	<table class="table table-striped table-bordered zero-configuration language-file">
		@if($exam =='Sem')
		<thead>
			<tr>
				<th>REG ID</th>
				<th>Name</th>
				<th>Subject</th>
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
					<td>{{$indiacns->stu_subject}}</td>
					<td>{{$indiacns->int_mark}}</td>
					<td>{{$indiacns->ext_mark}}</td>
					<td>{{$indiacns->stu_mark}}</td>
				</tr>
			@endforeach 
		</tbody>  
		@else
		<thead>
			<tr>
				<th>REG ID</th>
				<th>Name</th>
				<th>Subject</th>
				<th>Mark</th>
			</tr>
		</thead>
		<tbody>
			@foreach($indiacn as $index=>$indiacns)
				<tr>
					<td>{{$indiacns->stu_id}}</td>
					<td>{{$indiacns->stu_name}}</td>
					<td>{{$indiacns->stu_subject}}</td>
					<td>{{$indiacns->stu_mark}}</td>
				</tr>
			@endforeach 
		</tbody>  
		@endif
	</table>
</div>