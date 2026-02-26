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
					<td>{{$indiacns->sta_id}}</td>
					<td>{{$indiacns->sta_name}}</td>
					<td>
						@if($indiacns->atten=='Present') Present @else Absent @endif
						@if($indiacns->att_on=='onduty')  / Onduty @endif
					</td>
					<td>{{ \Carbon\Carbon::parse($indiacns->created_date)->format('M, d') }}</td>
				</tr>
			@endforeach 
		</tbody>
	</table>
</div>