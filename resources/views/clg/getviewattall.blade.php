<div class="card-block card-dashboard">
	<table class="table table-striped table-bordered zero-configuration language-file">
		<thead>
			<tr>
				<th>REG ID</th>
				<th>Student Name</th>
				<th>Present</th>
				<th>Absent</th>
				<th>Total ATTENDANCE</th>
			</tr>
		</thead>
		<tbody>
			@foreach($total_stu as $index=>$student)
            <tr>
                <td>{{ $student['stu_id'] }}</td>
                <td>{{ $student['stu_name'] }}</td>
                <td>{{ $student['present'] }}</td>
                <td>{{ $student['Absent'] }}</td>
                <td>{{ $student['tot_at'] }}</td>
            </tr>
			@endforeach 
		</tbody>                          
	</table>
</div>