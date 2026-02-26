                  <tr>
                    <td>
                      @if($event =='file')
                      <button type="button" onclick="getimgfun()"> Click photo</button>
                      <input type="hidden" id="id_pl{{$val}}" name="id_pl[{{$val}}]" value="photo : stu"  readonly="">
                      @else
                      <textarea type="{{$event}}" id="id_pl{{$val}}"
                      onkeyup="contentchnge({{$val}})" class="uppercase-text"  name="id_pl[{{$val}}]"></textarea>
                      @endif
                    </td>
                    <td>
                      <div class="row col-lg-12">
                        <input onkeyup="shlogo({{$val}},{{$valco}})" class="col-lg-3" name="id_margint[{{$val}}]" id="shlogo_mt{{$val}}" value="0">

                        <input onkeyup="shlogo({{$val}},{{$valco}})" class="col-lg-3" name="id_marginr[{{$val}}]" id="shlogo_mr{{$val}}" value="0">

                        <input onkeyup="shlogo({{$val}},{{$valco}})" class="col-lg-3" name="id_marginb[{{$val}}]" id="shlogo_mb{{$val}}" value="0">

                        <input onkeyup="shlogo({{$val}},{{$valco}})" class="col-lg-3" name="id_marginl[{{$val}}]" id="shlogo_ml{{$val}}" value="0">
                      </div>
                    </td>
                    <td>
                      <div class="row col-lg-12{{$val}}">
                        <input onkeyup="shlogo({{$val}},{{$valco}})" class="col-lg-3" name="id_paddingt[{{$val}}]" id="shlogo_pt{{$val}}" value="0">
                        <input onkeyup="shlogo({{$val}},{{$valco}})" class="col-lg-3" name="id_paddingr[{{$val}}]" id="shlogo_pr{{$val}}" value="0">
                        <input onkeyup="shlogo({{$val}},{{$valco}})" class="col-lg-3" name="id_paddingb[{{$val}}]" id="shlogo_pb{{$val}}" value="0">
                        <input onkeyup="shlogo({{$val}},{{$valco}})" class="col-lg-3" name="id_paddingl[{{$val}}]" id="shlogo_pl{{$val}}" value="0">
                      </div>
                    </td>
                    <td><input style="margin: 30px" onkeyup="shlogo({{$val}})" name="prof_fonsize[{{$val}}]" id="shlogo_fonsize{{$val}}" value="13"></td>
                    <td><input onkeyup="shlogo({{$val}},{{$valco}})" name="prof_fonfmly[{{$val}}]" id="shlogo_fonfmly{{$val}}" value="white">
                      <input type="hidden" name="dataid[{{$val}}]" value="{{$dataid}}">
                    </td>
                  </tr>