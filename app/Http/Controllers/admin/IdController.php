<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use DB;
use Auth;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File; 
use Carbon\carbon;
use Image;

class IdController extends Controller
{
	
	/**
		 * Create a new controller instance.
		 *
		 * @return void
		 */
		public function __construct()
		{
				$this->middleware('auth');
		}

		/**
		 * Show the application dashboard.
		 *
		 * @return \Illuminate\Contracts\Support\Renderable
		 */

			 public function newidcard()
		{
				$dir = public_path().'/idcard/';
				$dirList = scandir($dir);
				// print_r(count($dirList));exit();
				return view('adminid.idcard.newidcard');
		}

			 public function idcardmodel()
		{
				// print_r('gg');exit();
				return view('adminid.idcard.idcardmodel');
		}
			 public function getupde(Request $request)
		{
				$val =$request->cntid;
				$event =$request->event;
				$dataid =$request->dataid;
				if ($event =='file') {
				 $valco=1;
				}else{
				 $valco=0;
				}
				
				$view= view('adminid.idcard.getupde')->with(compact('val','event','valco','dataid'));
				return $view;
		}
				 public function uploadidcardmodel(Request $request)
		{

				$adsid ='/idcard';
				$dir = public_path().'/idcard/';
				$dirList = scandir($dir);
				$countfl=count($dirList)+1;
				// print_r(count($dirList));exit();
				$imgpath ='/idcard/idcard_000'.$countfl;
				$png = 'jpg';
				$destinationPath = public_path($imgpath);
				if (!file_exists($destinationPath)) {
						mkdir($destinationPath, 0755, true);
				}

				 if($request->hasfile('imageFile')) {
					 
					 foreach($request->file('imageFile') as $index => $file)
						{
							// print_r($index);
							$set='front';
							$back='back';
							$va=time();
							$val =$va.''.$index;
							$imageName1 =$set.'.' . $png; 
							$image = $file;
							$imgFile = Image::make($image->getRealPath());
							$imgFile->resize(350, 380, function ($constraint) {
							$constraint->aspectRatio();
							})->save($destinationPath.'/'.$imageName1);
						}
						foreach($request->file('back_imageFile') as $index => $file)
						{
							// print_r($index);
							$set='front';
							$back='back';
							$va=time();
							$val =$va.''.$index;
							$imageName1 =$back.'.' . $png; 
							$image = $file;
							$imgFile = Image::make($image->getRealPath());
							$imgFile->resize(350, 380, function ($constraint) {
							$constraint->aspectRatio();
							})->save($destinationPath.'/'.$imageName1);
						}
						
				// print_r($values);
				// exit();
				}
			return $adsid;
		}
		// student id card details

				public function uploadidcard(Request $request)
		{
			$adsid ='/stud';
			$imgpath ='school/school_'.$request->school.'/stud/stud_000'.$request->id_pl[2];
			$png = 'jpg';
			$destinationPath = public_path($imgpath);
			if (!file_exists($destinationPath)) {
				mkdir($destinationPath, 0755, true);
			}

			if($request->hasfile('imageFile')) {
				$set='stu';
				$back='back';
				$va=time();
				$val =$va.''.'1';
				$imageName1 =$set.''.$va.''.$val. '.' . $png; 
				$image = $request->file('imageFile');
				$imgFile = Image::make($image->getRealPath());
				$imgFile->resize(350, 380, function ($constraint) {
				$constraint->aspectRatio();
				})->save($destinationPath.'/'.$imageName1);
				// print_r($destinationPath);exit();

				$size = count(collect($request->id_pl));
					
					for ($i=0; $i < $size; $i++) { 
						$margin= $request->id_margint[$i].'px '.$request->id_marginr[$i].'px '.$request->id_marginb[$i].'px '.$request->id_marginl[$i].'px';
						$padding= $request->id_paddingt[$i].'px '.$request->id_paddingr[$i].'px '.$request->id_paddingb[$i].'px '.$request->id_paddingl[$i].'px';

						
							$values = [
								'img'=>$imageName1,
								'school_id' =>$request->school,
								'stu_id' =>$request->id_pl[2],
								'stu_class' =>$request->class_name,
								'id_cls_mobile' =>$request->class_mobile,
								'id_value' =>$request->id_pl[$i],
								'id_content' =>$request->id_pl[$i],
								'id_margin' =>$margin,
								'id_padding' =>$padding,
								'id_font_size' =>$request->prof_fonsize[$i],
								'id_font_family' =>$request->prof_fonfmly[$i],
							];
						$idcarddesign = DB::table('idcarddesign')->insert($values);
						if ($request->id_pl[$i]=='name') {
							$stu_name=$request->id_pl[$i];
						}
					}
				}
				$val = [  
						'del_flag'  =>'1', 
						'stu_name'=>$request->id_pl[1],
						'stu_class'=>$request->class_name,
						'stu_mble'=>$request->id_pl[2],
						'stu_school'=>$request->school,
						];
				$users = DB::table('id_student_det')->insert($val);

				$db_valout = DB::table('users')->where('id',$request->school)->first();
				$db_valcn = DB::table('idcarddesign')->where('stu_id',$request->id_pl[2])->get();
				$mbl_id= $request->id_pl[2];
				$output = view('adminid.idcard.idcardfinal', compact('db_valout', 'db_valcn','mbl_id'))->render();
				return response()->json(['output'  => $output]);
		}
		public function removeid(Request $request)
		{
			File::delete($request->img);
			$val=1;
			return $val;
		}
			 public function schoolreg(Request $request)
		{
			$dataval = $request->dataid;
				// print_r('gg');exit();
				return view('adminid.idcard.schoolreg')->with(compact('dataval'));
		}

			public function schoolregupl(Request $request)
		{
				$size = count($request->choose);
				if ($size=='2') {
					$choose_front=$request->choose[0];
					$choose_back=$request->choose[1];
				}else{
					$choose_front=$request->idselet;
					$choose_back='';
				}
				$values=[
					'name' => $request->name,
					'email' => $request->email,
					'mobile' => $request->contact_no,
					'profileimg' => $choose_front,
					'backimg'=>$choose_back,
					'refferalcode' => rand(100000,999999),
					'userrole' => 'scl',
					'password' => Hash::make($request->password),
				];
				$db_val = DB::table('users')->insert($values);
				foreach ($request->values as $value) {
					$values=['content_val' => $value,'school_id' => $request->contact_no,'del_flag' => '1',];
					$idcardfields = DB::table('idcardfields')->insert($values);
				}
			return $db_val;
		}

			 public function schoolreglist(Request $request)
		{
				$db_val = DB::table('users')->where('userrole','scl')->get();
				// print_r('gg');exit();
				return view('adminid.idcard.schoolreglist')->with(compact('db_val'));
		}
		 public function removeschool(Request $request)
		{
				$db_val = DB::table('users')->where('id',$request->img)->delete();
			return $db_val;
		}
			public function upschool(Request $request)
		{
			$dat= $request->dataid;
				$db_val = DB::table('users')->where('id',$request->dataid)->first();
				// print_r($dat);exit();
				return view('adminid.idcard.upschool')->with(compact('db_val','dat'));
		}

		 public function schoolregupdate(Request $request)
		{
			$values=[
				'name' => $request->name,
				'email' => $request->email,
				'mobile' => $request->contact_no,
				'profileimg' => $request->idselet,
			];
			$db_val = DB::table('users')->where('id',$request->dataid)->update($values);
			return $db_val;
		}

		 public function idcardgenerate(Request $request)
		{
				$db_val = DB::table('users')->where('userrole','scl')->get();
				// print_r('gg');exit();
				return view('adminid.idcard.idcardgenerate')->with(compact('db_val'));
		}
		 public function getimgid(Request $request)
		{
				$db_val =$request->img;
				$type = last(explode('/', $db_val));
				$db_valout = DB::table('users')->where('id',$db_val)->first();
				$db_valcn = DB::table('idcardfields')->where('school_id',$db_valout->mobile)->get();
				$out_img= $db_valout->profileimg;
				// print_r($db_valcn);exit();
				$output = view('adminid.idcard.idimgget', compact('db_val', 'db_valout', 'db_valcn'))->render();

				// $output = view('adminid.idcard.idimgget')->with(compact('db_val','db_valout','db_valcn'))->render();
				// print_r($db_valout);exit();

				return response()->json([
        'out_img' => $out_img,
        'output'  => $output,]);
		}

			public function studentdetailsentry(Request $request)
		{
			$db_cnt = DB::table('idcardstudent')->count();
			if ($db_cnt=='0') {
				$db_cntid='1';
			}else{
				$db_cntid=$db_cnt+1;
			}
				$adsid ='/stud';
				$imgpath ='/stud/stud_000'.$db_cntid;
				$png = 'jpg';
		
				$destinationPath = public_path($imgpath);
				if (!file_exists($destinationPath)) {
						mkdir($destinationPath, 0755, true);
				}
				if($request->hasfile('school_logo')) {
							$va=time();
							$imageName1 = $va.'.' . $png; 
							$sch_logo = $request->school_logo;
							$imgFile = Image::make($sch_logo->getRealPath());
							$imgFile->resize(350, 380, function ($constraint) {
							$constraint->aspectRatio();
							})->save($destinationPath.'/'.$imageName1);
				}
				if($request->hasfile('stud_photo')) {
						 // print_r($index);
							$val=$request->stu_name;
							$imageName2 = $val.'.' . $png; 
							$stud_photo = $request->stud_photo;
							$imgFile = Image::make($stud_photo->getRealPath());
							$imgFile->resize(350, 380, function ($constraint) {
							$constraint->aspectRatio();
							})->save($destinationPath.'/'.$imageName2);
				}
				$values=[
					'stu_name' => $request->stu_name,
					'school' => $request->school,
					'stu_dob' => $request->stu_dob,
					'contact_no' => $request->contact_no,
					'email' => $request->email,
					'password' => $request->password,
					'stud_class' => $request->stud_class,
					'stu_add' => $request->stu_add,
				];
				$db_val = DB::table('idcardstudent')->insert($values);
				// exit();
			return $db_val;
		}
			public function idcardview(Request $request)
		{
				$user = DB::table('id_student_det')->leftJoin('users', 'id_student_det.stu_school', '=', 'users.id')
												->select('id_student_det.*', 'users.name')
												->get();
				$db_valst = DB::table('idcarddesign')->where('stu_id','8901237654')->get();
				// print_r($db_valst);exit();
				return view('adminid.idcard.idcardview')->with(compact('user','db_valst'));
		}
		public function getidcardsingle(Request $request)
		{
			$db_valst = DB::table('idcarddesign')->where('stu_id',$request->img)->get();
			// print_r($db_valst);exit();
			return view('adminid.idcard.idcardviewsingle')->with(compact('db_valst'));
		}
		
			public function studentiddetails(Request $request)
		{
			$dat= $request->dataid;
				$db_val = DB::table('idcardstudent')->where('id',$request->dataid)->first();
				// print_r($dat);exit();
				return view('adminid.idcard.studentiddetails')->with(compact('db_val','dat'));
		}
// staff permission
			public function staffreg(Request $request)
		{
			$db_val = DB::table('users')->where('userrole','scl')->get();
			$st_val = DB::table('users')->where('userrole','staff')->get();
			// print_r($dat);exit();
			return view('adminid.idcard.staffreg')->with(compact('db_val','st_val'));
		}

		 public function staffregupl(Request $request)
		{
				$values=[
					'name' => $request->staff_name,
					'web_count' => $request->school,
					'stu_class' => $request->class_name,
					'mobile' => $request->contact_no,
					'refferalcode' => rand(100000,999999),
					'userrole' => 'staff',
					'password' => Hash::make($request->password),
				];
				$db_val = DB::table('users')->insert($values);
			return $db_val;
		}
			public function studentidcarddetails(Request $request)
		{
			if (Auth::user()->userrole =='scl' ) {
				$user = DB::table('users')->where('userrole','stu')
								->where('web_count',$request->dataid)->get();
			}else{
				$user = DB::table('users')->where('userrole','stu')
								->where('stu_class',$request->dataid)->get();
			}
			$totalusers =[];
			foreach ($user as $key => $users) {
				$db_val =DB::table('idcarddesign')->where('img',$users->profileimg)->get();
				$totalusers[] =[
												'id'=>$users->id,
												'delflag'=>$users->delflag,
												'name'=>$users->name,
												'stu_class'=>$users->stu_class,
												'imgphoto'=>$users->profileimg,
												'detail'=>$db_val,
											];
			}
			$st_val = DB::table('users')->where('userrole','staff')->get();
			// print_r(Auth::user()->userrole);exit();
			return view('adminid.idcard.studentidcarddetails')->with(compact('totalusers','st_val'));
		}
		 public function verifyidcard(Request $request)
		{

			$val=[
						'delflag'=>'1',
						'update_id'=>Auth::user()->id,
						'update_name'=>Auth::user()->name,
						];
			$db_val = DB::table('users')->where('id',$request->img)->update($val);
			// print_r($dat);exit();
			return $db_val;
		}
			public function sclidcardview(Request $request)
		{
			if (Auth::user()->userrole =='scl' ) {
				$user = DB::table('users')->where('userrole','stu')
								->where('web_count',Auth::user()->name)
								->get();
				$userimg=[];        
				$profileimg =Auth::user()->profileimg;

			}elseif (Auth::user()->userrole =='stu' ) {
				$user = DB::table('users')->where('userrole','stu')
								->where('id',Auth::user()->id)
								->get();
				$userimg=[];        
				$profileimg_user =DB::table('users')->where('id',Auth::user()->web_count)
								->first();
				$profileimg=$profileimg_user->profileimg;
			}else{
				
				$userimg= DB::table('users')->where('id',Auth::user()->web_count)->first();
				// print_r($userimg);exit();
				// print_r($userimg);exit();

				$user = DB::table('users')->where('stu_class', Auth::user()->stu_class)->where('web_count',Auth::user()->web_count)->where('userrole','stu')->get();
				$profileimg =$userimg->profileimg;
			}

			$totalusers =[];
			foreach ($user as $key => $users) {
				$db_val =DB::table('idcarddesign')->where('img',$users->profileimg)->get();
				$totalusers[] =[
												'id'=>$users->id,
												'delflag'=>$users->delflag,
												'name'=>$users->name,
												'scldes'=>$profileimg,
												'stu_class'=>$users->stu_class,
												'imgphoto'=>$users->profileimg,
												'detail'=>$db_val,
											];
			}
			$st_val = DB::table('users')->where('userrole','staff')->get();
			return view('adminid.idcard.sclidcardview')->with(compact('totalusers','st_val'));
		}
	public function updatestud(Request $request)
		{
			foreach ($request->contentid as $key => $users) {
			 $values= array(
										'school_id' => '1',
										'class'=>Auth::user()->stu_class,
										'stu_id'=>Auth::user()->id,
										'contentid' => $users,
										'contentval' => $request->content[$key],
										'created_by'=>Auth::user()->id
										 );
			$val=['contentid'=>$users];
			$val1=['created_by'=>Auth::user()->id];

			$data = DB::table('idcardchange')->where($val)->where($val1)->count();
			 if ($data =='0') {
				$data = DB::table('idcardchange')->insert($values);
			 }else{
				$data = DB::table('idcardchange')->where($val)->where($val1)->update($values);
			 }
			}
			$valus=['delflag'=>'2'];
				$data = DB::table('users')->where('id',Auth::user()->id)->update($valus);
		}

				public function studentidcardverfydetails(Request $request)
		{
				$user = DB::table('users')->where('delflag','2')
								->where('stu_class',$request->dataid)->get();
				$profileimg =Auth::user()->profileimg;
				$totalusers =[];
				foreach ($user as $key => $users) {
					$db_val =DB::table('idcarddesign')->where('img',$users->profileimg)->get();
					$db_valupda =DB::table('idcardchange')->where('stu_id',$users->id)->get();
					$totalusers[] =[
												'id'=>$users->id,
												'delflag'=>$users->delflag,
												'name'=>$users->name,
												'scldes'=>$profileimg,
												'stu_class'=>$users->stu_class,
												'imgphoto'=>$users->profileimg,
												'detail'=>$db_val,
												'detailup'=>$db_valupda,
											];
				}       
				// print_r($totalusers);exit();
								
				$st_val = DB::table('users')->where('userrole','staff')->get();
			return view('adminid.idcard.sclidcardupview')->with(compact('totalusers','st_val'));
		}
			public function getupstaff(Request $request)
		{
			$qry = $request->event;
			$st_val = DB::table('users')->where('id',$qry)->get();
			$val =['delflag'=>'3'];
			foreach ($st_val as $key => $users) {
				$st_val = DB::table('idcardchange')->where('stu_id',$qry)->update($val);
			}
			$st_val = DB::table('users')->where('id',$qry)->update($val);
		}
		// admin
				public function adminmstuenable(Request $request)
		{
				$user = DB::table('users')->where('delflag','3')->get();
				// print_r($user);exit();

				$profileimg =Auth::user()->profileimg;
				$totalusers =[];
				foreach ($user as $key => $users) {
					$db_val =DB::table('idcarddesign')->where('img',$users->profileimg)->get();
					$db_valupda =DB::table('idcardchange')->where('stu_id',$users->id)->get();
					$totalusers[] =[
												'id'=>$users->id,
												'delflag'=>$users->delflag,
												'name'=>$users->name,
												'scldes'=>$profileimg,
												'stu_class'=>$users->stu_class,
												'imgphoto'=>$users->profileimg,
												'detail'=>$db_val,
												'detailup'=>$db_valupda,
											];
				}       
								
				$st_val = DB::table('users')->where('userrole','staff')->get();
			return view('adminid.idcard.adminstuview')->with(compact('totalusers','st_val'));
		}
			public function getadminup(Request $request)
		{
			$qry = $request->event;
			$st_val = DB::table('idcardchange')->where('stu_id',$qry)->get();
			$val =['delflag'=>'4'];
			foreach ($st_val as $key => $users) {
				$st_valfst = DB::table('idcardchange')->where('stu_id',$qry)->first();
				$val_data = [
										'id_value'=>$users->contentval
										];
				$st_valupdate = DB::table('idcarddesign')
												->where('id_content',$users->contentid)
												->where('id',$users->stu_id)
												->update($val_data);
			}
			$st_val = DB::table('users')->where('id',$qry)->update($val);
		}
	}