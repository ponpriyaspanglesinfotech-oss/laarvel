<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\User;
use DB;
use Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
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

       public function index()
    {
        print_r('gg');exit();
        return view('adminid.index');
    }


       public function admincategory()
    {
        $db_val = DB::table('catgory')->get();
        return view('adminid.category')->with(compact('db_val'));
    }
        public function categorycreate(Request $request)
    {
        $values = [
                    'cat_name' =>$request->category,
                    'delflag' =>'0',
                ];
        $db_val = DB::table('catgory')->insert($values);
        return $db_val;
    }

       public function adminvarient()
    {
        return view('adminid.varient');
    }

        public function admincustomerlist()
    {
        $db_val = User::where('userrole','cus')->get();
        return view('adminid.customerlist')->with(compact('db_val'));
    }

        public function adminregisterlist()
    {
        $db_val = User::where('userrole','cus')->get();
        return view('adminid.registerlist')->with(compact('db_val'));
    }
         public function adminproductlist()
    {
        $db_val = nan_sellarpost::get();
        return view('adminid.productlist')->with(compact('db_val'));
    }

       public function admincustomerlistview(Request $request)
    {
        $db_val = User::where('id',$request->dataid)->first();
        $db=DB::table('log_details')->where('userid',$request->dataid)->get();
        $cus_reg = 'Shop';
        // print_r($cus_reg);exit();
        $cus_pack = Db::table('cus_pack_active')->where('user_id',$request->dataid)
                        ->where('delfag','1')->first();
        $post = DB::table('companyprojects')->where('id',$request->dataid)->count();
        $post_det = DB::table('companyprojects')->where('id',$request->dataid)->get();
        $post_act = DB::table('companyprojects')->where('id',$request->dataid)->where('delflag','1')->count();
        $post_inact = DB::table('companyprojects')->where('id',$request->dataid)->where('delflag','0')->count();
        // print_r($post);exit();
        return view('adminid.customerlistview')->with(compact('db_val','db','cus_reg','cus_pack','post','post_act','post_inact','post_det'));
    }
            public function adminpackage()
    {
        $db_val = DB::table('offerpack')->get();
        return view('adminid.adminpackage')->with(compact('db_val'));
    }

         public function postpack(Request $request)
    {
        $values = [
                    'package' =>$request->package,
                    'slide' =>$request->slide,
                    'days' =>$request->days,
                    'amount' =>$request->amount,
                    'userrole' =>auth()->user()->id,
                    'username' =>auth()->user()->username,
                ];
        $db_val = DB::table('offerpack')->insert($values);
        return $db_val;
    }

  }