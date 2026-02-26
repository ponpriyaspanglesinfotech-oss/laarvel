<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResizeController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Auth::routes();

Route::get('/', function () {
	return redirect()->route('login');
});
Route::get('/logoutuser',[App\Http\Controllers\HomeController::class,'logoutuser'])->name('logoutuser');
Route::get('/welcome', [App\Http\Controllers\WelcomeController::class, 'welcome'])->name('welcome');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index']);

Route::get('/admit_student', [App\Http\Controllers\HomeController::class, 'admit_student']);
Route::post('/uploadidcardmodel', [App\Http\Controllers\HomeController::class, 'uploadidcardmodel']);
Route::get('/student_info', [App\Http\Controllers\HomeController::class, 'student_info']);
Route::get('/getstud', [App\Http\Controllers\HomeController::class, 'getstud']);
Route::get('/editstudentid', [App\Http\Controllers\HomeController::class, 'editstudentid']);
Route::post('/updateidcard', [App\Http\Controllers\HomeController::class, 'updateidcard']);
Route::get('/student_promotion', [App\Http\Controllers\HomeController::class, 'student_promotion']);
Route::get('/getstud_pro',[App\Http\Controllers\HomeController::class,'getstud_pro']);
Route::post('/update_stu_pr',[App\Http\Controllers\HomeController::class,'update_stu_pr']);
// teacher
Route::get('/manage_teacher', [App\Http\Controllers\HomeController::class, 'manage_teacher']);
Route::get('/add_teacher', [App\Http\Controllers\HomeController::class, 'add_teacher']);
Route::post('/addstaff', [App\Http\Controllers\HomeController::class, 'addstaff']);
Route::get('/editstaffid', [App\Http\Controllers\HomeController::class, 'editstaffid']);
Route::post('/updatestaff', [App\Http\Controllers\HomeController::class, 'updatestaff']);
Route::get('/viewstaffid', [App\Http\Controllers\HomeController::class, 'viewstaffid']);
// class
Route::get('/class_details', [App\Http\Controllers\HomeController::class, 'class_details']);
Route::get('/add_class', [App\Http\Controllers\HomeController::class, 'add_class']);
Route::post('/uploadclass', [App\Http\Controllers\HomeController::class, 'uploadclass']);
Route::get('/editclass', [App\Http\Controllers\HomeController::class, 'editclass']);
Route::post('/updateclass', [App\Http\Controllers\HomeController::class, 'updateclass']);
Route::get('/deleteclassid', [App\Http\Controllers\HomeController::class, 'deleteclassid']);
// upload_syllabus
Route::get('/view_syllabus', [App\Http\Controllers\HomeController::class, 'view_syllabus']);
Route::get('/upload_syllabus', [App\Http\Controllers\HomeController::class, 'upload_syllabus']);
Route::get('/getsubject', [App\Http\Controllers\HomeController::class, 'getsubject']);
Route::post('/uploadsyl', [App\Http\Controllers\HomeController::class, 'uploadsyl']);
// class_routinelist
Route::get('/class_routinelist', [App\Http\Controllers\HomeController::class, 'class_routinelist']);
Route::get('/add_classroutine', [App\Http\Controllers\HomeController::class, 'add_classroutine']);
Route::post('/uploadclassroutine', [App\Http\Controllers\HomeController::class, 'uploadclassroutine']);
// attendance
Route::get('/student_attendance', [App\Http\Controllers\HomeController::class, 'student_attendance']);
Route::get('/viewstud_attendance', [App\Http\Controllers\HomeController::class, 'viewstud_attendance']);
Route::get('/getstuddet', [App\Http\Controllers\HomeController::class, 'getstuddet']);
Route::post('/updateaten', [App\Http\Controllers\HomeController::class, 'updateaten']);
Route::get('/getregnumb', [App\Http\Controllers\HomeController::class, 'getregnumb']);
Route::get('/getviewatt', [App\Http\Controllers\HomeController::class, 'getviewatt']);
Route::get('/getviewoveratt', [App\Http\Controllers\HomeController::class, 'getviewoveratt']);
Route::get('/getviewattall', [App\Http\Controllers\HomeController::class, 'getviewattall']);
// teacher_attendance
Route::get('/teacher_attendance', [App\Http\Controllers\HomeController::class, 'teacher_attendance']);
Route::post('/updatestaffaten', [App\Http\Controllers\HomeController::class, 'updatestaffaten']);
Route::get('/manage_attendance_teacher',[App\Http\Controllers\HomeController::class,'manage_attendance_teacher']);
Route::get('/getviewstafff',[App\Http\Controllers\HomeController::class,'getviewstafff']);
Route::get('/manage_attendance',[App\Http\Controllers\HomeController::class,'manage_attendance']);
Route::get('/getviewst_att',[App\Http\Controllers\HomeController::class,'getviewst_att']);
// weekly_exam
Route::get('/weekly_exam',[App\Http\Controllers\HomeController::class,'weekly_exam']);
Route::get('/getstudent',[App\Http\Controllers\HomeController::class,'getstudent']);
Route::post('/studentexam_up',[App\Http\Controllers\HomeController::class,'studentexam_up']);
Route::get('/view_exam',[App\Http\Controllers\HomeController::class,'view_exam']);
Route::get('/getstudentmark',[App\Http\Controllers\HomeController::class,'getstudentmark']);
// payment
Route::get('/type_fees',[App\Http\Controllers\HomeController::class,'type_fees']);
Route::post('/uploadfees',[App\Http\Controllers\HomeController::class,'uploadfees']);
Route::get('/del_fees',[App\Http\Controllers\HomeController::class,'del_fees']);
Route::get('/assign_fees',[App\Http\Controllers\HomeController::class,'assign_fees']);
Route::get('/getstudinfo',[App\Http\Controllers\HomeController::class,'getstudinfo']);
Route::post('/ass_fes_stud',[App\Http\Controllers\HomeController::class,'ass_fes_stud']);
Route::get('/stud_pay',[App\Http\Controllers\HomeController::class,'stud_pay']);
Route::get('/getfees',[App\Http\Controllers\HomeController::class,'getfees']);
Route::post('/stu_pay_fes',[App\Http\Controllers\HomeController::class,'stu_pay_fes']);
Route::get('/stud_pay_dets',[App\Http\Controllers\HomeController::class,'stud_pay_dets']);
// add_transport
Route::get('/add_transport',[App\Http\Controllers\HomeController::class,'add_transport']);
Route::get('/getyr',[App\Http\Controllers\HomeController::class,'getyr']);
Route::post('/buss_as_stu',[App\Http\Controllers\HomeController::class,'buss_as_stu']);
// hostel_list
Route::get('/hostel_list',[App\Http\Controllers\HomeController::class,'hostel_list']);
Route::post('/hos_stu',[App\Http\Controllers\HomeController::class,'hos_stu']);
Route::get('/student_hostel',[App\Http\Controllers\HomeController::class,'student_hostel']);
// common
Route::get('/getstud_be',[App\Http\Controllers\HomeController::class,'getstud_be']);
Route::get('/getstud_year', [App\Http\Controllers\HomeController::class, 'getstud_year']);
Route::get('/invoiceid', [App\Http\Controllers\HomeController::class, 'invoiceid']);
Route::get('/expense', [App\Http\Controllers\HomeController::class, 'expense']);
Route::post('/uploadexpense', [App\Http\Controllers\HomeController::class, 'uploadexpense']);