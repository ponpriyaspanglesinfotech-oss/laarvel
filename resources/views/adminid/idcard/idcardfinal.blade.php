	<div class="col-md-3 user-image mb-3 ">
		<h6>FInal Output</h6>
		<div class="imgPreview" id="imgPreview" style="position: relative; width: 100%; height: 370px;">
			<img src="{{$db_valout->profileimg}}/front.jpg"  style="width:100%; height:100%; object-fit:none; position:absolute; top:0; left:0; z-index:0;">
			<div style="position: relative; z-index:1; color:white; text-align:center; padding-top:100px;">
				<p id="photo">
					@foreach($db_valcn as $index=>$val)
					@if($val->id_content =='photo')
						<p id="prof{{$index}}"><img src="{{url('public/school/school_'.$db_valout->id.'/stud/stud_000'.$mbl_id.'/'.$val->img)}}" style="margin: {{$val->id_margin}};padding: {{$val->id_padding}};font-size: {{$val->id_font_size}};color: {{$val->id_font_family}};"></p>
					@else
						<p id="prof{{$index}}" style="margin: {{$val->id_margin}};padding: {{$val->id_padding}};font-size: {{$val->id_font_size}};color: {{$val->id_font_family}};">{{$val->id_content}}</p>
					@endif
					@endforeach
				</p>
			</div>
		</div>
	</div> 

	