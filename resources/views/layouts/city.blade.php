<select class="form-control" id="p_city">
	@foreach($city as $citys)
	<option>{{$citys->name}}</option>
	@endforeach
</select>