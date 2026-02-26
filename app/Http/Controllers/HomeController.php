<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File; 
use Carbon\carbon;
use Image;

class HomeController extends Controller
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
	public function logoutuser(Request $request) {
		Auth::logout();
		return redirect('/login');
	}
	public function index(Request $request)
	{
		// print_r( Auth::user()->stu_class);exit();
		if (Auth::user()->userrole =='staff' ) {
			$stu_class = Auth::user()->stu_class;
			$countfirst =DB::table('users')->count();
			$countverf =DB::table('users')
										->where('delflag','2')
										->count();
			return view('adminid.idcard.index')->with(compact('countfirst','stu_class','countverf'));
		}elseif (Auth::user()->userrole =='scl') {
			$stu_class = Auth::user()->name;
			$countfirst =DB::table('users')
										->where('web_count',Auth::user()->name)
										->where('userrole','stu')
										->count();
										// print_r($countfirst);exit();
			return view('adminid.idcard.index')->with(compact('countfirst','stu_class'));
		}elseif (Auth::user()->userrole =='stu') {
			$countfirst =DB::table('users')->count();
			return view('adminid.idcard.index')->with(compact('countfirst'));
		}else{
			$student_aten =DB::table('clg_stu_sttendance')->where('atten','Present')
										->whereDate('created_at',Carbon::today())->count();
			$student_abten =DB::table('clg_stu_sttendance')->where('atten','Absent')
										->whereDate('created_at',Carbon::today())->count();
			$nonstaff =DB::table('stff_details')->where('sta_non','Non-staff')->count();
			$stff_details =DB::table('stff_details')->where('sta_non','Staff')->count();
			$clg_admit_student =DB::table('clg_admit_student')->count();

			return view('clg.index')->with(compact('clg_admit_student','stff_details','nonstaff','student_aten','student_abten'));
		}
	}
	public function admit_student()
	{
		$indiacn =DB::table('clg_admit_student')->count()+1;
		return view('clg.admit_student')->with(compact('indiacn'));
	}
		public function uploadidcardmodel(Request $request)
		{
			$count =DB::table('clg_admit_student')->count();
			if ($count =='0') {
				$dataid = '1';
			}else{
				$count =DB::table('clg_admit_student')->orderby('id','desc')->first();
				$dataid = $count->id+1;
			}
			// photo
			$imgpath ='student/student_'.$request->stu_reg_numb.'/photo/';
			$png = 'jpg';
			$destinationPath = public_path($imgpath);
			if (!file_exists($destinationPath)) {
				mkdir($destinationPath, 0755, true);
			}
			if($request->hasfile('imageFile')) {
				$set='stu';
				$va=time();
				$val =$va.''.'1';
				$imageName1 =$set.''.$val. '.' . $png; 
				$image = $request->file('imageFile');
				$imgFile = Image::make($image->getRealPath());
				$imgFile->resize(350, 380, function ($constraint) {
				$constraint->aspectRatio();
				})->save($destinationPath.'/'.$imageName1);
			}
			// sign
			$imgpath1 ='student/student_'.$request->stu_reg_numb.'/sign/';
			$destinationPath1 = public_path($imgpath1);
			if (!file_exists($destinationPath1)) {
				mkdir($destinationPath1, 0755, true);
			}
			if($request->hasfile('images_sign')) {
				$set='stu';
				$va=time();
				$val =$va.''.'1';
				$imageName2 =$set.''.$val. '.' . $png; 
				$image2 = $request->file('images_sign');
				$imgFile2 = Image::make($image2->getRealPath());
				$imgFile2->resize(350, 380, function ($constraint) {
				$constraint->aspectRatio();
				})->save($destinationPath1.'/'.$imageName2);
			}
			// print_r($va);exit();
			$val = [
					"stu_reg_numb"=>$request->stu_reg_numb,
					"stu_name"=>$request->stu_name,
					"stu_fa_name"=>$request->stu_fa_name,
					"stu_fa_occu"=>$request->stu_fa_occu,
					"stu_mt_name"=>$request->stu_mt_name,
					"stu_gender"=>$request->stu_gender,
					"stu_dob"=>$request->stu_dob,
					"stu_mob"=>$request->stu_mob,
					"stu_quota"=>$request->stu_quota,
					"stu_year"=>$request->stu_year,
					"stu_joing_year"=>$request->stu_joing_year,
					"stu_sem"=>$request->stu_sem,
					"stu_email"=>$request->stu_email,
					"stu_adhar"=>$request->stu_adhar,
					"stu_tran_hos"=>$request->stu_tran_hos,
					"hos_trans"=>$request->hos_trans,
					"stu_extra"=>$request->stu_extra,
					"stu_address"=>$request->stu_address,
					"stu_pre_address"=>$request->stu_pre_address,
					"stu_pin"=>$request->stu_pin,
					"stu_country"=>$request->stu_country,
					"stu_state"=>$request->stu_state,
					"stu_city"=>$request->stu_city,
					"stu_photo"=>$imageName1,
					"stu_sign"=>$imageName2,
					"created_by"=>Auth::user()->name,
					"created_byid"=>Auth::user()->id,
					"userrole"=>Auth::user()->userrole,
					"delflag"=>'1',
					];
			$indiacn =DB::table('clg_admit_student')->insert($val);
			$val1=[
					"stu_dataid" =>$dataid,
					"stu_id"=>$request->stu_reg_numb,
					"stu_name"=>$request->stu_name,
					"sem_id"=>$request->stu_sem,
					"pro_sem_id"=>$request->stu_sem,
					"year"=>$request->stu_year,
					"created_by"=>Auth::user()->name,
					"created_byid"=>Auth::user()->id,
					"userrole"=>Auth::user()->userrole,
					"delflag"=>'1',
				];
			$indiacn =DB::table('clg_stu_promotion')->insert($val1);
			return $indiacn;
		}
		public function student_info()
		{
			$indiacn =DB::table('clg_admit_student')->orderby('id','desc')->get();
			$stu_reg_numb =DB::table('clg_admit_student')->select('stu_reg_numb','stu_name')->orderby('id','desc')->get();
			return view('clg.student_info')->with(compact('indiacn','stu_reg_numb'));
		}
		public function getstud(Request $request)
		{
			$indiacn =DB::table('clg_admit_student')->where('stu_reg_numb',$request->regnumb)->where('stu_year',$request->seyear)->orderby('id','desc')->get();
			$view= view('clg.student_infotable')->with(compact('indiacn'));
			return $view;
		}
		public function editstudentid(Request $request)
		{
			$states = [
            "Andhra Pradesh", "Arunachal Pradesh", "Assam", "Bihar", "Chhattisgarh", "Goa", "Gujarat",
            "Haryana", "Himachal Pradesh", "Jharkhand", "Karnataka", "Kerala", "Madhya Pradesh",
            "Maharashtra", "Manipur", "Meghalaya", "Mizoram", "Nagaland", "Odisha", "Punjab",
            "Rajasthan", "Sikkim", "Tamil Nadu", "Telangana", "Tripura", "Uttar Pradesh",
            "Uttarakhand", "West Bengal", "Andaman and Nicobar Islands", "Chandigarh",
            "Dadra and Nagar Haveli and Daman and Diu", "Delhi", "Jammu and Kashmir",
            "Ladakh", "Lakshadweep", "Puducherry"
        	];
			$indiacn =DB::table('clg_admit_student')->where('id',$request->dataid)->first();
			return view('clg.editstudentid')->with(compact('indiacn','states'));
		}
		public function updateidcard(Request $request)
		{
			// photo
			$imgpath ='student/student_'.$request->stu_reg_numb.'/photo/';
			$png = 'jpg';
			$destinationPath = public_path($imgpath);
			if (!file_exists($destinationPath)) {
				mkdir($destinationPath, 0755, true);
			}
			if($request->hasfile('imageFile')) {
				$set='stu';
				$va=time();
				$val =$va.''.'1';
				$imageName1 =$set.''.$val. '.' . $png; 
				$image = $request->file('imageFile');
				$imgFile = Image::make($image->getRealPath());
				$imgFile->resize(350, 380, function ($constraint) {
				$constraint->aspectRatio();
				})->save($destinationPath.'/'.$imageName1);
				$val = ["stu_photo"=>$imageName1];
				$indiacn =DB::table('clg_admit_student')->where('id',$request->dataid)->update($val);
			}
			// sign
			$imgpath1 ='student/student_'.$request->stu_reg_numb.'/sign/';
			$destinationPath1 = public_path($imgpath1);
			if (!file_exists($destinationPath1)) {
				mkdir($destinationPath1, 0755, true);
			}
			if($request->hasfile('images_sign')) {
				$set='stu';
				$va=time();
				$val =$va.''.'1';
				$imageName2 =$set.''.$val. '.' . $png; 
				$image2 = $request->file('images_sign');
				$imgFile2 = Image::make($image2->getRealPath());
				$imgFile2->resize(350, 380, function ($constraint) {
				$constraint->aspectRatio();
				})->save($destinationPath1.'/'.$imageName2);
				$val = ["stu_sign"=>$imageName2];
				$indiacn =DB::table('clg_admit_student')->where('id',$request->dataid)->update($val);
			}
			// print_r($va);exit();
			$val = [
					"stu_reg_numb"=>$request->stu_reg_numb,
					"stu_name"=>$request->stu_name,
					"stu_fa_name"=>$request->stu_fa_name,
					"stu_fa_occu"=>$request->stu_fa_occu,
					"stu_mt_name"=>$request->stu_mt_name,
					"stu_gender"=>$request->stu_gender,
					"stu_dob"=>$request->stu_dob,
					"stu_mob"=>$request->stu_mob,
					"stu_quota"=>$request->stu_quota,
					"stu_year"=>$request->stu_year,
					"stu_joing_year"=>$request->stu_joing_year,
					"stu_sem"=>$request->stu_sem,
					"stu_email"=>$request->stu_email,
					"stu_adhar"=>$request->stu_adhar,
					"stu_tran_hos"=>$request->stu_tran_hos,
					"hos_trans"=>$request->hos_trans,
					"stu_extra"=>$request->stu_extra,
					"stu_address"=>$request->stu_address,
					"stu_pre_address"=>$request->stu_pre_address,
					"stu_pin"=>$request->stu_pin,
					"stu_country"=>$request->stu_country,
					"stu_state"=>$request->stu_state,
					"stu_city"=>$request->stu_city,
					"created_by"=>Auth::user()->name,
					"created_byid"=>Auth::user()->id,
					"userrole"=>Auth::user()->userrole,
					"delflag"=>'1',
					];
			$indiacn =DB::table('clg_admit_student')->where('id',$request->dataid)->update($val);
			$val1=[
					"stu_id"=>$request->stu_reg_numb,
					"stu_name"=>$request->stu_name,
					"sem_id"=>$request->stu_sem,
					"pro_sem_id"=>$request->stu_sem,
					"year"=>$request->stu_year,
					"created_by"=>Auth::user()->name,
					"created_byid"=>Auth::user()->id,
					"userrole"=>Auth::user()->userrole,
					"delflag"=>'1',
				];
			$indiacn =DB::table('clg_stu_promotion')->where('id',$request->dataid)->update($val1);
		}
		public function student_promotion(Request $request)
		{
			$indiacn =DB::table('clg_admit_student')->get();
			return view('clg.student_promotion')->with(compact('indiacn'));
		}
		public function getstud_pro(Request $request)
		{
			$indiacn =DB::table('clg_stu_promotion')->where('pro_sem_id',$request->sem)->get();
			$cnt =$indiacn->count();
			return view('clg.getstud_pro')->with(compact('indiacn','cnt'));
		}
		public function update_stu_pr(Request $request)
		{
			for ($i = 1; $i <= $request->hidden; $i++) {
					$val = [
						'sem_id' =>$request->crnt_sem,
						'pro_sem_id' =>$request->sem,
						'year' =>$request->year,
									];
					if ($request->input("stud_cnt{$i}") =='on') {
						$user = DB::table('clg_stu_promotion')->where('id',$request->input("stu_id{$i}"))
									->update($val);
					}
				}
			return $request->hidden;
		}
		// staff
		public function manage_teacher()
		{
			$indiacn =DB::table('stff_details')->orderby('id','desc')->get();
			return view('clg.manage_teacher')->with(compact('indiacn'));
		}
		public function add_teacher()
		{
			$indiacn =DB::table('stff_details')->count()+1;
			return view('clg.add_teacher')->with(compact('indiacn'));
		}
		public function addstaff(Request $request)
		{
			// photo
			$imgpath ='staff/staff_'.$request->sta_id.'/photo/';
			$png = 'jpg';
			$destinationPath = public_path($imgpath);
			if (!file_exists($destinationPath)) {
				mkdir($destinationPath, 0755, true);
			}
			// print_r($request->all());exit();
			if($request->hasfile('imageFile')) {
				$set='stu';
				$va=time();
				$val =$va.''.'1';
				$imageName1 =$set.''.$val. '.' . $png; 
				$image = $request->file('imageFile');
				$imgFile = Image::make($image->getRealPath());
				$imgFile->resize(350, 380, function ($constraint) {
				$constraint->aspectRatio();
				})->save($destinationPath.'/'.$imageName1);
			}
			// sign
			$imgpath1 ='staff/staff_'.$request->sta_id.'/sign/';
			$destinationPath1 = public_path($imgpath1);
			if (!file_exists($destinationPath1)) {
				mkdir($destinationPath1, 0755, true);
			}
			if($request->hasfile('images_sign')) {
				$set='stu';
				$va=time();
				$val =$va.''.'1';
				$imageName2 =$set.''.$val. '.' . $png; 
				$image2 = $request->file('images_sign');
				$imgFile2 = Image::make($image2->getRealPath());
				$imgFile2->resize(350, 380, function ($constraint) {
				$constraint->aspectRatio();
				})->save($destinationPath1.'/'.$imageName2);
			}
			// print_r($va);exit();
			$val = [
						"sta_id"=>$request->sta_id,
						"sta_name"=>$request->sta_name,
						"sta_exp"=>$request->sta_exp,
						"sta_epx_bsc_ci"=>$request->sta_epx_bsc_ci,
						"sta_epx_msc_ci"=>$request->sta_epx_msc_ci,
						"sta_epx_phd_ci"=>$request->sta_epx_phd_ci,
						"sta_epx_bsc"=>$request->sta_epx_bsc,
						"sta_epx_msc"=>$request->sta_epx_msc,
						"sta_epx_phd"=>$request->sta_epx_phd,
						"sta_gender"=>$request->sta_gender,
						"sta_dob"=>$request->sta_dob,
						"sta_mob"=>$request->sta_mob,
						"sta_email"=>$request->sta_email,
						"sta_adhar"=>$request->sta_adhar,
						"sta_joing_year"=>$request->sta_joing_year,
						"sta_non"=>$request->sta_non,
						"sta_bnk"=>$request->sta_bnk,
						"sta_brn"=>$request->sta_brn,
						"sta_ifsc"=>$request->sta_ifsc,
						"sta_acc"=>$request->sta_acc,
						"sta_photo"=>$imageName1,
						"sta_sign"=>$imageName2,
						"created_by"=>Auth::user()->name,
						"created_byid"=>Auth::user()->id,
						"userrole"=>Auth::user()->userrole,
						"delflag"=>'1',
						];
						
			$indiacn =DB::table('stff_details')->insert($val);
		}
		public function editstaffid(Request $request)
		{
			$indiacn =DB::table('stff_details')->where('id',$request->dataid)->first();
			return view('clg.editstaffid')->with(compact('indiacn'));
		}
		public function viewstaffid(Request $request)
		{
			$indiacn =DB::table('stff_details')->where('id',$request->dataid)->first();
			return view('clg.viewstaffid')->with(compact('indiacn'));
		}
		public function updatestaff(Request $request)
		{
			// photo
			$imgpath ='staff/staff_'.$request->sta_id.'/photo/';
			$png = 'jpg';
			$destinationPath = public_path($imgpath);
			if (!file_exists($destinationPath)) {
				mkdir($destinationPath, 0755, true);
			}
			if($request->hasfile('imageFile')) {
				$set='stu';
				$va=time();
				$val =$va.''.'1';
				$imageName1 =$set.''.$val. '.' . $png; 
				$image = $request->file('imageFile');
				$imgFile = Image::make($image->getRealPath());
				$imgFile->resize(350, 380, function ($constraint) {
				$constraint->aspectRatio();
				})->save($destinationPath.'/'.$imageName1);
				$val = ["sta_photo"=>$imageName1];
				$indiacn =DB::table('stff_details')->where('id',$request->dataid)->update($val);
			}
			// sign
			$imgpath1 ='staff/staff_'.$request->sta_id.'/sign/';
			$destinationPath1 = public_path($imgpath1);
			if (!file_exists($destinationPath1)) {
				mkdir($destinationPath1, 0755, true);
			}
			if($request->hasfile('images_sign')) {
				$set='stu';
				$va=time();
				$val =$va.''.'1';
				$imageName2 =$set.''.$val. '.' . $png; 
				$image2 = $request->file('images_sign');
				$imgFile2 = Image::make($image2->getRealPath());
				$imgFile2->resize(350, 380, function ($constraint) {
				$constraint->aspectRatio();
				})->save($destinationPath1.'/'.$imageName2);
				$val = ["sta_sign"=>$imageName2,];
				$indiacn =DB::table('stff_details')->where('id',$request->dataid)->update($val);
			}
			// print_r($va);exit();
			$val = [
						"sta_id"=>$request->sta_id,
						"sta_name"=>$request->sta_name,
						"sta_exp"=>$request->sta_exp,
						"sta_epx_bsc_ci"=>$request->sta_epx_bsc_ci,
						"sta_epx_msc_ci"=>$request->sta_epx_msc_ci,
						"sta_epx_phd_ci"=>$request->sta_epx_phd_ci,
						"sta_epx_bsc"=>$request->sta_epx_bsc,
						"sta_epx_msc"=>$request->sta_epx_msc,
						"sta_epx_phd"=>$request->sta_epx_phd,
						"sta_gender"=>$request->sta_gender,
						"sta_dob"=>$request->sta_dob,
						"sta_mob"=>$request->sta_mob,
						"sta_email"=>$request->sta_email,
						"sta_adhar"=>$request->sta_adhar,
						"sta_joing_year"=>$request->sta_joing_year,
						"sta_non"=>$request->sta_non,
						"sta_bnk"=>$request->sta_bnk,
						"sta_brn"=>$request->sta_brn,
						"sta_ifsc"=>$request->sta_ifsc,
						"sta_acc"=>$request->sta_acc,
						"created_by"=>Auth::user()->name,
						"created_byid"=>Auth::user()->id,
						"userrole"=>Auth::user()->userrole,
						"delflag"=>'1',
						];
			$indiacn =DB::table('stff_details')->where('id',$request->dataid)->update($val);
		}
		public function class_details()
		{
			$indiacn =DB::table('class_details')->orderby('id','desc')->get();
			$getstaff =DB::table('stff_details')->select('sta_id','sta_name')->orderby('id','desc')->get();
			return view('clg.class_details')->with(compact('indiacn','getstaff'));
		}
		public function add_class()
		{
			$indiacn =DB::table('class_details')->orderby('id','desc')->get();
			$getstaff =DB::table('stff_details')->select('sta_id','sta_name')->orderby('id','desc')->get();
			// print_r($getstaff);exit();
			return view('clg.add_class')->with(compact('indiacn','getstaff'));
		}
		public function uploadclass(Request $request)
		{
			$indiacn =DB::table('stff_details')->where('sta_id',$request->staff_id)->first();
			$val = [
				"class_year"=>$request->class_year,
				"sem"=>$request->sem,
				"subject"=>$request->subject,
				"staff_id"=>$request->staff_id,
				"staff_name"=>$indiacn->sta_name,
				"created_by"=>Auth::user()->name,
				"created_byid"=>Auth::user()->id,
				"userrole"=>Auth::user()->userrole,
				"delflag"=>'1',
				];
			$indiacn =DB::table('class_details')->insert($val);
		}
		public function editclass(Request $request)
		{
			$indiacn =DB::table('class_details')->where('id',$request->dataid)->orderby('id','desc')->first();
			$getstaff =DB::table('stff_details')->select('sta_id','sta_name')->orderby('id','desc')->get();
			return view('clg.editclass')->with(compact('indiacn','getstaff'));
		}
		public function updateclass(Request $request)
		{
			$indiacn =DB::table('stff_details')->where('sta_id',$request->staff_id)->first();
			$val = [
				"class_year"=>$request->class_year,
				"sem"=>$request->sem,
				"subject"=>$request->subject,
				"staff_id"=>$request->staff_id,
				"staff_name"=>$indiacn->sta_name,
				"created_by"=>Auth::user()->name,
				"created_byid"=>Auth::user()->id,
				"userrole"=>Auth::user()->userrole,
				"delflag"=>'1',
				];
			$indiacn =DB::table('class_details')->where('id',$request->dataid)->update($val);
		}
		public function deleteclassid(Request $request)
		{
			$indiacn =DB::table('class_details')->where('id',$request->seyear)->delete();
		}
		// view_syllabus
		public function view_syllabus(Request $request)
		{
			$indiacn =DB::table('class_syllabus')->orderby('id','desc')->get();
			return view('clg.view_syllabus')->with(compact('indiacn'));
		}
		public function upload_syllabus(Request $request)
		{
			$indiacn =DB::table('class_syllabus')->count()+1;
			return view('clg.upload_syllabus')->with(compact('indiacn'));
		}
		public function getsubject(Request $request)
		{
			$indiacn =DB::table('class_details')
						->where('class_year',$request->year)
						->where('sem',$request->sem)->get();
			$val= view('clg.getsubject')->with(compact('indiacn'));
			return $val;
		}
		public function uploadsyl(Request $request)
		{
			$imgpath ='class/syllabus_'.$request->dataid.'';
			$destinationPath = public_path($imgpath);
			if (!file_exists($destinationPath)) {
				mkdir($destinationPath, 0755, true);
			}
			if($request->hasfile('file')) {
				$png = $request->file('file')->getClientOriginalExtension();
				$set='syb';
				$va=time();
				$val =$va.''.'1';
				$imageName2 =$set.''.$val. '.' . $png; 
				$request->file('file')->move($destinationPath, $imageName2);
			}
			$val = [
				"regid"=>$request->dataid,
				"tittle"=>$request->tittle,
				"des"=>$request->des,
				"year"=>$request->year,
				"sem"=>$request->sem,
				"subject"=>$request->subject,
				"file_loc"=>$imageName2,
				"created_by"=>Auth::user()->name,
				"created_byid"=>Auth::user()->id,
				"userrole"=>Auth::user()->userrole,
				"delflag"=>'1',
			];
			$indiacn =DB::table('class_syllabus')->insert($val);
		}
		public function class_routinelist(Request $request)
		{
			$indiacn =DB::table('class_syllabus')->orderby('id','desc')->get();
			return view('clg.class_routinelist')->with(compact('indiacn'));
		}
		public function add_classroutine(Request $request)
		{
			$indiacn =DB::table('class_syllabus')->orderby('id','desc')->get();
			return view('clg.add_classroutine')->with(compact('indiacn'));
		}
		public function uploadclassroutine(Request $request)
		{
			$val = [
				"year"=>$request->year,
				"sem"=>$request->sem,
				"subject"=>$request->subject,
				"day"=>$request->day,
				"time_dur"=>$request->time_dur,
				"created_by"=>Auth::user()->name,
				"created_byid"=>Auth::user()->id,
				"userrole"=>Auth::user()->userrole,
				"delflag"=>'1',
			];
			// print_r($val);exit();
			$indiacn =DB::table('class_routine')->insert($val);
		}
		public function student_attendance(Request $request)
		{
			$indiacn =DB::table('clg_stu_promotion')->orderby('id','desc')->get();
			return view('clg.student_attendance')->with(compact('indiacn'));
		}
		public function viewstud_attendance(Request $request)
		{
			$indiacn =DB::table('clg_stu_promotion')->orderby('id','desc')->get();
			return view('clg.viewstud_attendance')->with(compact('indiacn'));
		}
		public function getstuddet(Request $request)
		{
			$indiacn =DB::table('clg_stu_promotion')->where('year',$request->seyear)
						->where('pro_sem_id',$request->sem)->get();
			$count = $indiacn->count();
			return view('clg.getstuddet')->with(compact('indiacn','count'));
		}
		public function updateaten(Request $request)
		{
			// print_r($request);exit();
			for ($i = 1; $i <= $request->hidden; $i++) {
       			$val = [
				"stu_id"=>$request->input("stu_id{$i}"),
				"stu_name"=>$request->input("stu_name{$i}"),
				"atten"=>$request->input("stu_quota{$i}"),
				"year"=>$request->input("year{$i}"),
				"sem"=>$request->input("sem{$i}"),
				"created_by"=>Auth::user()->name,
				"created_byid"=>Auth::user()->id,
				"userrole"=>Auth::user()->userrole,
				"delflag"=>'1',
				];
				$today = Carbon::today();   // midnight today
				$count =DB::table('clg_stu_sttendance')->where('stu_id',$request->input("stu_id{$i}"))
						->whereDate('created_at',$today)->count();
				if ($count =='0') {
					$indiacn =DB::table('clg_stu_sttendance')->insert($val);
				}else{
					$indiacn =DB::table('clg_stu_sttendance')->where('stu_id',$request->input("stu_id{$i}"))
						->whereDate('created_at',$today)->update($val);
				}
    		}
    	}
    	public function getregnumb(Request $request)
		{
			$indiacn =DB::table('clg_stu_promotion')->select('stu_id','stu_name')->where('year',$request->seyear)->get();
			return view('clg.getregnumb')->with(compact('indiacn'));
		}
		public function getviewatt(Request $request)
		{
			$from = Carbon::parse($request->input('fromdate'))->startOfDay();
			$to   = Carbon::parse($request->input('todate'))->endOfDay();
			$indiacn = DB::table('clg_stu_sttendance')->where('stu_id',$request->regnumb)
			->whereBetween('created_at', [$from, $to])->get();
			// print_r($indiacn);exit();
			return view('clg.getviewatt')->with(compact('indiacn'));
		}
		public function getviewoveratt(Request $request)
		{
			$from = Carbon::parse($request->input('fromdate'))->startOfDay();
			$to   = Carbon::parse($request->input('todate'))->endOfDay();
			$indiacn = DB::table('clg_stu_sttendance')->where('stu_id',$request->regnumb)
			->whereBetween('created_at', [$from, $to])->get();
			// print_r($indiacn);exit();
			return view('clg.getviewoveratt')->with(compact('indiacn'));
		}
		public function getviewattall(Request $request)
		{
			$get_stud= DB::table('clg_stu_promotion')
							->where('year',$request->year)
							->where('pro_sem_id',$request->sem)
							->get();
			$total_stu=[];
			foreach($get_stud as $get_studs){
				$atten = DB::table('clg_stu_sttendance')
						->where('sem',$get_studs->pro_sem_id)
						->where('year', $get_studs->year)
						->where('stu_id', $get_studs->stu_id)
						->where('atten', 'Present')
						->count();
				$Absent = DB::table('clg_stu_sttendance')
						->where('sem',$get_studs->pro_sem_id)
						->where('year', $get_studs->year)
						->where('stu_id', $get_studs->stu_id)
						->where('atten', 'Absent')
						->count();
				$tot_at = DB::table('clg_stu_sttendance')
						->where('sem',$get_studs->pro_sem_id)
						->where('year', $get_studs->year)
						->where('stu_id', $get_studs->stu_id)
						->count();

				$total_stu[] = [
								'stu_id' =>$get_studs->stu_id,
								'stu_name' =>$get_studs->stu_name,
								'present' =>$atten,
								'Absent' =>$Absent,
								'tot_at'=>$tot_at
							];
			}
			// print_r($total_stu);exit();
			
			return view('clg.getviewattall')->with(compact('total_stu'));
		}
		public function teacher_attendance(Request $request)
		{
			$indiacn = DB::table('stff_details')->get();
			$count = DB::table('stff_details')->count();
			// print_r($indiacn);exit();
			return view('clg.teacher_attendance')->with(compact('indiacn','count'));
		}
		public function updatestaffaten(Request $request)
		{
			// print_r($request);exit();
			for ($i = 1; $i <= $request->hidden; $i++) {
				$val = [
				"sta_id"=>$request->input("sta_id{$i}"),
				"sta_name"=>$request->input("sta_name{$i}"),
				"atten"=>$request->input("stu_quota{$i}"),
				"att_on"=>$request->input("stu_onduty{$i}"),
				"created_by"=>Auth::user()->name,
				"created_byid"=>Auth::user()->id,
				"userrole"=>Auth::user()->userrole,
				"delflag"=>'1',
				];
				$today = Carbon::today();   // midnight today
				$count =DB::table('clg_staf_sttendance')->where('sta_id',$request->input("sta_id{$i}"))
						->whereDate('created_date',$today)->count();
				if ($count =='0') {
					$indiacn =DB::table('clg_staf_sttendance')->insert($val);
				}else{
					$indiacn =DB::table('clg_staf_sttendance')->where('sta_id',$request->input("sta_id{$i}"))
						->whereDate('created_date',$today)->update($val);
				}
    		}
    	}
    	public function manage_attendance_teacher(Request $request)
		{
			$indiacn = DB::table('stff_details')->get();
			// print_r($indiacn);exit();
			return view('clg.manage_attendance_teacher')->with(compact('indiacn'));
		}
		public function getviewstafff(Request $request)
		{
			$get_stud= DB::table('stff_details')->select('sta_id','sta_name')->get();
			$total_stu=[];
			foreach($get_stud as $get_studs){
				$atten = DB::table('clg_staf_sttendance')
						->whereYear('created_date',$request->year)
						->whereMonth('created_date', $request->month)
						->where('sta_id', $get_studs->sta_id)
						->where('atten', 'Present')
						->count();
				$Absent = DB::table('clg_staf_sttendance')
						->whereYear('created_date',$request->year)
						->whereMonth('created_date', $request->month)
						->where('sta_id', $get_studs->sta_id)
						->where('atten', 'Absent')
						->count();
				$tot_at = DB::table('clg_staf_sttendance')
						->whereYear('created_date',$request->year)
						->whereMonth('created_date', $request->month)
						->where('sta_id', $get_studs->sta_id)
						->count();

				$total_stu[] = [
								'sta_id' =>$get_studs->sta_id,
								'sta_name' =>$get_studs->sta_name,
								'present' =>$atten,
								'Absent' =>$Absent,
								'tot_at'=>$tot_at
							];
			}
			// print_r($total_stu);exit();
			return view('clg.getviewstafff')->with(compact('total_stu'));
		}
		public function manage_attendance(Request $request)
		{
			$indiacn = DB::table('stff_details')->select('sta_id','sta_name')->get();
			// print_r($indiacn);exit();
			return view('clg.manage_attendance')->with(compact('indiacn'));
		}
		public function getviewst_att(Request $request)
		{
			$indiacn = DB::table('stff_details')->select('sta_id','sta_name')->get();
			// print_r($indiacn);exit();
			$from = Carbon::parse($request->input('fromdate'))->startOfDay();
			$to   = Carbon::parse($request->input('todate'))->endOfDay();
			$indiacn = DB::table('clg_staf_sttendance')->where('sta_id',$request->regid)
			->whereBetween('created_date', [$from, $to])->get();
			return view('clg.getviewst_att')->with(compact('indiacn'));
		}
		public function weekly_exam(Request $request)
		{
			$indiacn = DB::table('stff_details')->select('sta_id','sta_name')->get();
			// print_r($indiacn);exit();
			return view('clg.weekly_exam')->with(compact('indiacn'));
		}
		public function getstudent(Request $request)
		{
			$indiacn =DB::table('clg_stu_promotion')->where('year',$request->year)
						->where('pro_sem_id',$request->sem)->get();
			$exam=$request->exam;
			$subject=$request->subject;
			$month=$request->month;
			$count = $indiacn->count();
			return view('clg.getstudent')->with(compact('indiacn','count','exam','subject','month'));
		}
		public function studentexam_up(Request $request)
		{
			// print_r($request);exit();
			for ($i = 1; $i <= $request->hidden; $i++) {
				if ($request->stu_exam =='Sem') {
					$val = [
					"stu_id"=>$request->input("stu_id{$i}"),
					"stu_name"=>$request->input("stu_name{$i}"),
					"year"=>$request->input("year{$i}"),
					"sem"=>$request->input("sem{$i}"),
					"stu_exam"=>$request->stu_exam,
					"stu_subject"=>$request->stu_subject,
					"stu_month"=>$request->stu_month,
					"stu_mark"=>$request->input("stu_mark{$i}"),
					"int_mark"=>$request->input("stu_inmark{$i}"),
					"ext_mark"=>$request->input("stu_exmark{$i}"),
					"created_by"=>Auth::user()->name,
					"created_byid"=>Auth::user()->id,
					"userrole"=>Auth::user()->userrole,
					"delflag"=>'1',
					];
				}else{
					$val = [
					"stu_id"=>$request->input("stu_id{$i}"),
					"stu_name"=>$request->input("stu_name{$i}"),
					"year"=>$request->input("year{$i}"),
					"sem"=>$request->input("sem{$i}"),
					"stu_exam"=>$request->stu_exam,
					"stu_subject"=>$request->stu_subject,
					"stu_month"=>$request->stu_month,
					"stu_mark"=>$request->input("stu_mark{$i}"),
					"created_by"=>Auth::user()->name,
					"created_byid"=>Auth::user()->id,
					"userrole"=>Auth::user()->userrole,
					"delflag"=>'1',
					];
				}
				$today = Carbon::today();   // midnight today
				$count =DB::table('clg_stu_exam_mark')
						->where('stu_id',$request->input("stu_id{$i}"))
						->where('stu_subject',$request->stu_subject)
						->where('stu_month',$request->stu_month)
						->where('stu_exam',$request->stu_exam)
						->count();
				if ($count =='0') {
					$indiacn =DB::table('clg_stu_exam_mark')->insert($val);
				}else{
					$indiacn =DB::table('clg_stu_exam_mark')->where('stu_id',$request->input("stu_id{$i}"))
						->where('stu_subject',$request->stu_subject)
						->where('stu_month',$request->stu_month)
						->where('stu_exam',$request->stu_exam)
						->update($val);
				}
    		}
    	}
    	public function view_exam(Request $request)
		{
			$indiacn = DB::table('clg_stu_promotion')->select('stu_id','stu_name')->get();
			// print_r($indiacn);exit();
			return view('clg.view_exam')->with(compact('indiacn'));
		}
		public function getstudentmark(Request $request)
		{
			$indiacn = DB::table('clg_stu_exam_mark')
						->where('stu_id',$request->stu_id)
						->where('stu_exam',$request->exam)
						->where('stu_month',$request->month)
						->where('sem',$request->sem)
						->where('year',$request->year)
						->get();
			$exam= $request->exam;
			// print_r($indiacn);exit();
			return view('clg.getstudentmark')->with(compact('indiacn','exam'));
		}
		public function type_fees(Request $request)
		{
			$indiacn = DB::table('clg_type_fees')->get();
			// print_r($indiacn);exit();
			return view('clg.type_fees')->with(compact('indiacn'));
		}
		public function uploadfees(Request $request)
		{
			$val = [
				"fees"=>$request->fees,
				"amount"=>$request->amount,
				"created_by"=>Auth::user()->name,
				"created_byid"=>Auth::user()->id,
				"userrole"=>Auth::user()->userrole,
				"delflag"=>'1',
			];
			// print_r($val);exit();
			if ($request->dataid =='0') {
				$indiacn =DB::table('clg_type_fees')->insert($val);
			}else{
				$indiacn =DB::table('clg_type_fees')->where('id',$request->dataid)->update($val);
			}
		}
		public function del_fees(Request $request)
		{
			$indiacn =DB::table('clg_type_fees')->where('id',$request->seyear)->delete();
		}
		public function assign_fees(Request $request)
		{
			$indiacn = DB::table('clg_type_fees')->get();
			$count = DB::table('clg_type_fees')->count();
			// print_r($count);exit();
			return view('clg.assign_fees')->with(compact('indiacn','count'));
		}
		public function getstudinfo(Request $request)
		{
			$indiacn = DB::table('clg_stu_promotion')->where('year',$request->year)
								->where('pro_sem_id',$request->sem)->get();
			// print_r($indiacn);exit();
			return view('clg.getstudinfo')->with(compact('indiacn'));
		}
		public function ass_fes_stud(Request $request)
		{
			$indiacn = DB::table('clg_admit_student')->select('stu_name')
							->where('stu_reg_numb',$request->stu_id)->first();
			$stu_name =$indiacn->stu_name;
			// print_r($stu_name);exit();
			for ($i = 1; $i <= $request->dataid; $i++) {
				if ($request->input("dataval{$i}") =='on') {
					$val = [
						"stu_year"=>$request->year,
						"stu_sem"=>$request->sem,
						"stu_id"=>$request->stu_id,
						"stu_name"=>$stu_name,
						"fees_type"=>$request->input("fees{$i}"),
						"fees_amount"=>$request->input("amount{$i}"),
						"bal_amt"=>$request->input("amount{$i}"),
						"created_by"=>Auth::user()->name,
						"created_byid"=>Auth::user()->id,
						"userrole"=>Auth::user()->userrole,
						"delflag"=>'1',
					];
					$indiacn =DB::table('clg_assign_fees')->insert($val);
				}
			}
			return $stu_name;
		}
		public function stud_pay(Request $request)
		{
			return view('clg.stud_pay');
		}
		public function getfees(Request $request)
		{
			$indiacn = DB::table('clg_assign_fees')
								->where('stu_year',$request->year)
								->where('stu_sem',$request->sem)
								->where('stu_id',$request->stu_id)
								->where('bal_amt','!=','0')
								->get();
			$count_tot =DB::table('clg_stu_totpay')
							->where('stu_year',$request->year)
							->where('stu_sem',$request->sem)
							->where('stu_id',$request->stu_id)
							->orderBy('id','Desc')
							->count();
			if ($count_tot =='0') {
				$sum = $indiacn->sum('fees_amount');
			}else{
				$tot =DB::table('clg_stu_totpay')
							->where('stu_year',$request->year)
							->where('stu_sem',$request->sem)
							->where('stu_id',$request->stu_id)
							->orderBy('id','Desc')
							->first();
				$sum=$tot->bal_amt;
			}

			$count = $indiacn->count();
			// print_r($indiacn);exit();
			return view('clg.getfees')->with(compact('indiacn','sum','count'));
		}
		public function stu_pay_fes(Request $request)
		{
			for ($i = 1; $i <= $request->hidden; $i++) {
					$val = [
						"pay_fees_amount"=>$request->input("pay_amt{$i}"),
						"bal_amt"=>$request->input("bal_amt{$i}"),
						"created_by"=>Auth::user()->name,
						"created_byid"=>Auth::user()->id,
						"userrole"=>Auth::user()->userrole,
						"delflag"=>'1',
					];
					$indiacn =DB::table('clg_assign_fees')->where('id',$request->input("fees_type{$i}"))->update($val);
			}
			$indiacn = DB::table('clg_admit_student')->select('stu_name')
							->where('stu_reg_numb',$request->stu_id)->first();
			$stu_name =$indiacn->stu_name;
			$total=[
						"stu_year"=>$request->year,
						"stu_sem"=>$request->sem,
						"stu_id"=>$request->stu_id,
						"stu_name"=>$stu_name,
						"tot_amt"=>$request->total,
						"bal_amt"=>$request->getbal,
						"created_by"=>Auth::user()->name,
						"created_byid"=>Auth::user()->id,
						"userrole"=>Auth::user()->userrole,
						"delflag"=>'1',
			];
			$indiacn =DB::table('clg_stu_totpay')->insert($total);
			return $stu_name;
		}
		public function stud_pay_dets(Request $request)
		{
			$indiacn = DB::table('clg_stu_totpay')->get();
			// print_r($indiacn);exit();
			return view('clg.stud_pay_dets')->with(compact('indiacn'));
		}
		public function add_transport(Request $request)
		{
			$clg_buss_as_stu = DB::table('clg_buss_as_stu')->get();
			$indiacn = DB::table('clg_stu_promotion')->get();
			$stff_details = DB::table('stff_details')->select('sta_id','sta_name')->where('sta_non','Non-staff')->get();
			return view('clg.add_transport')->with(compact('clg_buss_as_stu','indiacn','stff_details'));
		}
		public function getyr(Request $request)
		{
			$indiacn = DB::table('clg_stu_promotion')->where('stu_id',$request->stu_id)->first();
			// print_r($indiacn);exit();
			return view('clg.getyr')->with(compact('indiacn'));
		}
		public function buss_as_stu(Request $request)
		{
			// $indiacn = DB::table('clg_admit_student')->select('stu_name')
			// 				->where('stu_reg_numb',$request->stu_id)->first();
			// $stu_name =$indiacn->stu_name;
			$stff_details = DB::table('stff_details')->select('sta_name')
							->where('sta_id',$request->driver_id)->first();
			$sta_name =$stff_details->sta_name;
			$total=[
						// "stu_id"=>$request->stu_id,
						// "stu_name"=>$stu_name,
						// "stu_year"=>$request->stu_year,
						// "stu_sem"=>$request->stu_sem,
						"driver_id"=>$request->driver_id,
						"driver_na"=>$sta_name,
						"bus_no"=>$request->bus_no,
						"root_na"=>$request->root_na,
						"created_by"=>Auth::user()->name,
						"created_byid"=>Auth::user()->id,
						"userrole"=>Auth::user()->userrole,
						"delflag"=>'1',
			];
			$indiacn =DB::table('clg_buss_as_stu')->insert($total);
			return $indiacn;
		}
		public function hostel_list(Request $request)
		{
			$indiacn = DB::table('clg_hos_stu')->get();
			// print_r($indiacn);exit();
			return view('clg.hostel_list')->with(compact('indiacn'));
		}
		public function hos_stu(Request $request)
		{
			$total=[
						"rmname"=>$request->rmname,
						"disc"=>$request->disc,
						"created_by"=>Auth::user()->name,
						"created_byid"=>Auth::user()->id,
						"userrole"=>Auth::user()->userrole,
						"delflag"=>'1',
			];
			$indiacn =DB::table('clg_hos_stu')->insert($total);
			return $indiacn;
		}
		public function student_hostel(Request $request)
		{
			$indiacn = DB::table('clg_admit_student')->where('stu_tran_hos','Hostel')->get();
			// print_r($indiacn);exit();
			return view('clg.student_hostel')->with(compact('indiacn'));
		}
		public function getstud_be(Request $request)
		{
			$event = $request->stu_id;
			if ($event =='Hostel') {
				$indiacn = DB::table('clg_hos_stu')->get();
			}elseif ($event =='Transport'){
				$indiacn = DB::table('clg_buss_as_stu')->get();
			}else{
				$indiacn = [];
			}
			// print_r($indiacn);exit();
			return view('clg.getstud_be')->with(compact('indiacn','event'));
		}
		// updates
		public function getstud_year(Request $request)
		{
			$indiacn =DB::table('clg_stu_promotion')->where('year',$request->seyear)->orderby('id','desc')->get();
			$view= view('clg.getstudinfo')->with(compact('indiacn'));
			return $view;
		}
		public function invoiceid(Request $request)
		{
			$view= view('clg.invoiceset');
			return $view;
		}
		public function expense(Request $request)
		{
			$indiacn = DB::table('stff_details')->get();
			$expense = DB::table('clg_expense')->get();
			// print_r($expense);exit();
			return view('clg.expense')->with(compact('indiacn','expense'));
		}
		public function uploadexpense(Request $request)
		{
			$random = rand(1000, 9999);
			$val =$request->exp;
			$person_id =$request->person_id;
			$per_name =$request->per_name;
			$totval =$request->totval;
			foreach ($request->exp as $row) {
				$total=[
						"inv_id"=>$random,
						"per_id"=>$request->person_id,
						"per_name"=>$request->per_name,
						"exp_name"=>$row['reason_id'],
						"exp_amt"=>$row['amt_val'],
						"created_by"=>Auth::user()->name,
						"created_byid"=>Auth::user()->id,
						"userrole"=>Auth::user()->userrole,
						"delflag"=>'1',
				];
			$indiacn =DB::table('clg_expense')->insert($total);
			}
			$v= view('clg.getinvoice')->with(compact('val','person_id','per_name','totval','random'));
			return $v;
		}
}
