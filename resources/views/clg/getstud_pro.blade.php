<div class="card-block card-dashboard">
	<table id="example" class="table table-striped table-bordered">
		<thead>
			<tr>
				<th>Tick <input type="checkbox" id="select-all" onclick="toggleAll(this)" class="form-control"></th>
				<th>REG ID</th>
				<th>Name</th>
			</tr>
		</thead>
		<tbody>
			@foreach($indiacn as $index=>$indiacns)
			<tr>
				<td><input type="checkbox" class="user-checkbox" name="stud_cnt{{$index+1}}"></td>
				<td>{{$indiacns->stu_id}}</td>
				<td>{{$indiacns->stu_name}}</td>
			</tr>
			<input type="hidden" name="stu_id{{$index+1}}" value="{{$indiacns->id}}">
			@endforeach
		</tbody>
		<input type="hidden" name="hidden" value="{{$cnt}}">
	</table>
	<div id="responseMsg" class="mt-3"></div>
	<div class="col-md-4" id="update">
		<div class="form-group text-center"  style="margin-top: 30px;">
			<button type="submit" class="btn btn-raised gradient-ibiza-sunset white sidebar-shadow">
			<font color="white">Update</font>
			</button>
		</div>
	</div>
</div>