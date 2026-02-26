<div class="card-block card-dashboard">
	<table class="table table-striped table-bordered zero-configuration language-file">
		<thead>
			<tr>
				<th>ID NUMBER</th>
				<th>Teacher Name</th>
				<th>Present</th>
				<th>Absent</th>
				<th>Total ATTENDANCE</th>
			</tr>
		</thead>
		<tbody>
			@foreach($total_stu as $index=>$student)
            <tr>
                <td>{{ $student['sta_id'] }}</td>
                <td>{{ $student['sta_name'] }}</td>
                <td>{{ $student['present'] }}</td>
                <td>{{ $student['Absent'] }}</td>
                <td>{{ $student['tot_at'] }}</td>
            </tr>
			@endforeach 
		</tbody>                          
	</table>
</div>