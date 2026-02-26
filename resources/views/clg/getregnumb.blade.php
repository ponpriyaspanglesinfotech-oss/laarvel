@foreach($indiacn as $indiacns)
	<option value="{{$indiacns->stu_id}}">{{$indiacns->stu_id}} / {{$indiacns->stu_name}}</option>
@endforeach