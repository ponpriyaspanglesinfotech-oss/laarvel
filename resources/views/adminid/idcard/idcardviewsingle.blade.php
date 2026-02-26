					<div class="col-md-12 user-image mb-3 ">
						<div class="imgPreview" id="imgPreview" style="position: relative; width: 100%; height: 370px;">
							<img src="public/idcard/idcard_0006/front.jpg"  style="width:100%; height:100%; object-fit:none; position:absolute; top:0; left:0; z-index:0;">
							<div style="position: relative; z-index:1; color:white; text-align:center; padding-top:100px;">
								<p id="photo">
									@foreach($db_valst as $indexv=>$val)

									@if($val->id_content =='photo')
											@php
												$files = File::files(public_path('school/school_'.$val->school_id.'/stud/stud_000'.$val->stu_id));
												$firstImage1 = count($files) > 0 ? asset('public/school/school_'.$val->school_id.'/stud/stud_000'.$val->stu_id.'/' .$files[0]->getFilename()) : null;
											@endphp
										<p id="prof{{$indexv}}">
											<img src="{{$firstImage1}}" width="80" height="80" style="margin: {{$val->id_margin}};padding: {{$val->id_padding}};font-size: {{$val->id_font_size}};color: {{$val->id_font_family}};">
										</p>
									@else
										<p id="prof{{$indexv}}" style="margin: {{$val->id_margin}};padding: {{$val->id_padding}};font-size: {{$val->id_font_size}};color: {{$val->id_font_family}};">{{$val->id_content}}</p>
									@endif
									@endforeach
								</p>
							</div>
						</div>
					</div> 