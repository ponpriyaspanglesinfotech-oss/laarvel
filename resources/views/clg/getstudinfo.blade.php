<option value="" selected="selected">
	-- Select Student --
</option>
@foreach($indiacn as $indiacns)
	<option value="{{$indiacns->stu_id}}">{{$indiacns->stu_id}} / {{$indiacns->stu_name}}</option>
@endforeach