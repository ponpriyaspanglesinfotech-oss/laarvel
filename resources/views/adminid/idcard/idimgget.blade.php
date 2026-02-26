<div class="row">
	<div class="col-md-3 user-image mb-3 ">
		<h6>Front Design
			<input type="checkbox" class="form-control" id="frnt" checked>
		</h6>
		<div class="imgPreview" id="imgPreview" style="position: relative; width: 100%; height: 370px;">
			<img src="{{$db_valout->profileimg}}/front.jpg"  style="width:100%; height:100%; object-fit:none; position:absolute; top:0; left:0; z-index:0;">
			<div style="position: relative; z-index:1; color:white; text-align:center; padding-top:100px;">
				<p id="photo">
					@foreach($db_valcn as $index=>$val)
						<p id="prof{{$index}}"></p>
					@endforeach
				</p>
			</div>
		</div>
	</div>
	<div class="col-md-9 user-image mb-3 ">
		<table class="table table-striped table-bordered">
     <thead>
        <tr>
           <th style="width: 360px">Content </th>
           <th style="width: 380px">Margin (px)<br>T R B L</th>
           <th style="width: 315px">Padding (px)<br>T R B L</th>
           <th style="width: 250px">Font-size(px)</th>
           <th style="width: 250px">Color</th>
        </tr>
     </thead>
     <tbody>
     	@foreach($db_valcn as $index=>$val)
        <input type="hidden" name="fields[{{$index}}]" value="{{$val->content_val}}" >
        @if($val->content_val =='image')
        <input type="hidden" id="imgid" value="{{$index}}" >
        <td>
			<div class="col-lg-12">
				<div class="form-group d-flex align-items-center justify-content-between ">
					<label for="">{{$val->content_val}}</label>
					<button class="btn-success" type="button" onclick="getimgfun({{$index}})"> Click photo</button>
					<input type="hidden" id="id_pl{{$index}}" name="id_pl[{{$index}}]" value="photo"  readonly="">
				</div>
			</div>
        </td>
        <td>
			<div class="row col-lg-12">
				<input onkeyup="shlogo({{$index}},1)" class="col-lg-3 form-control" name="id_margint[{{$index}}]" id="shlogo_mt{{$index}}" value="0">
				<input onkeyup="shlogo({{$index}},1)" class="col-lg-3 form-control" name="id_marginr[{{$index}}]" id="shlogo_mr{{$index}}" value="0">
				<input onkeyup="shlogo({{$index}},1)" class="col-lg-3 form-control" name="id_marginb[{{$index}}]" id="shlogo_mb{{$index}}" value="0">
				<input onkeyup="shlogo({{$index}},1)" class="col-lg-3 form-control" name="id_marginl[{{$index}}]" id="shlogo_ml{{$index}}" value="0">
			</div>
        </td>
        <td>
          <div class="row col-lg-12{{$index}}">
            <input onkeyup="shlogo({{$index}},1)" class="col-lg-3 form-control" name="id_paddingt[{{$index}}]" id="shlogo_pt{{$index}}" value="0">
            <input onkeyup="shlogo({{$index}},1)" class="col-lg-3 form-control" name="id_paddingr[{{$index}}]" id="shlogo_pr{{$index}}" value="0">
            <input onkeyup="shlogo({{$index}},1)" class="col-lg-3 form-control" name="id_paddingb[{{$index}}]" id="shlogo_pb{{$index}}" value="0">
            <input onkeyup="shlogo({{$index}},1)" class="col-lg-3 form-control" name="id_paddingl[{{$index}}]" id="shlogo_pl{{$index}}" value="0">
          </div>
        </td>
        <td><input style="margin: 30px" class="col-lg-10 form-control" onkeyup="shlogo({{$index}})" name="prof_fonsize[{{$index}}]" id="shlogo_fonsize{{$index}}" value="13"></td>
        <td><input type="hidden" class="col-lg-10 form-control" onkeyup="shlogo({{$index}},1)" name="prof_fonfmly[{{$index}}]" id="shlogo_fonfmly{{$index}}" >
         
        </td>
        @else
        <td>
        	<div class="col-lg-12">
				<div class="form-group d-flex align-items-center justify-content-between ">
					<label for="">{{$val->content_val}}</label>
          			<textarea  id="id_pl{{$index}}" onkeyup="contentchnge({{$index}})" class="form-control form-control-sm w-75"  name="id_pl[{{$index}}]"></textarea>
				</div>
			</div>
        	
        </td>
        <td>
          <div class="row col-lg-12">
            <input onkeyup="shlogo({{$index}},0)" class="col-lg-3 form-control" name="id_margint[{{$index}}]" id="shlogo_mt{{$index}}" value="0">

            <input onkeyup="shlogo({{$index}},0)" class="col-lg-3 form-control" name="id_marginr[{{$index}}]" id="shlogo_mr{{$index}}" value="0">

            <input onkeyup="shlogo({{$index}},0)" class="col-lg-3 form-control" name="id_marginb[{{$index}}]" id="shlogo_mb{{$index}}" value="0">

            <input onkeyup="shlogo({{$index}},0)" class="col-lg-3 form-control" name="id_marginl[{{$index}}]" id="shlogo_ml{{$index}}" value="0">
          </div>
        </td>
        <td>
          <div class="row col-lg-12{{$index}}">
            <input onkeyup="shlogo({{$index}},0)" class="col-lg-3 form-control" name="id_paddingt[{{$index}}]" id="shlogo_pt{{$index}}" value="0">
            <input onkeyup="shlogo({{$index}},0)" class="col-lg-3 form-control" name="id_paddingr[{{$index}}]" id="shlogo_pr{{$index}}" value="0">
            <input onkeyup="shlogo({{$index}},0)" class="col-lg-3 form-control" name="id_paddingb[{{$index}}]" id="shlogo_pb{{$index}}" value="0">
            <input onkeyup="shlogo({{$index}},0)" class="col-lg-3 form-control" name="id_paddingl[{{$index}}]" id="shlogo_pl{{$index}}" value="0">
          </div>
        </td>
        <td><input style="margin: 30px" onkeyup="shlogo({{$index}})" class="col-lg-10 form-control" name="prof_fonsize[{{$index}}]" id="shlogo_fonsize{{$index}}" value="13"></td>
        <td><input onkeyup="shlogo({{$index}},0)" class="col-lg-10 form-control" name="prof_fonfmly[{{$index}}]" id="shlogo_fonfmly{{$index}}" value="white">
          
        </td>
          @endif
        
      </tr>
         @endforeach
     </tbody>
  </table>
	</div>
	<div class="col-md-4 user-image mb-3 ">
		<h6>Back Design
			<!-- <input type="checkbox" class="form-control" id="bck"> -->
		</h6>
		<div class="imgPreview" id="imgPreview" style="position: relative; width: 100%; height: 370px;">
			<img src="{{$db_valout->profileimg}}/back.jpg"  style="width:100%; height:100%; object-fit:none; position:absolute; top:0; left:0; z-index:0;">
			<div style="position: relative; z-index:1; color:white; text-align:center; padding-top:100px;">
				<p id="photo">
					@foreach($db_valcn as $val)
						<p id="photo_back{{$index}}"></p>
					@endforeach
				</p>
			</div>
		</div>
			
	</div>
	 
</div>
