<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Models\shopy_slide;
use App\Models\Servicecenter;
Use Auth;
use App\Models\User;
use Carbon\Carbon;
use AshAllenDesign\ShortURL\Facades\ShortURL;


class WelcomeController extends Controller
{
     public function welcome(Request $request)
    {
     
      return view('auth.login');
    }
        public function getmservice_query(Request $request){

      $search = $request->search;
      $val =Servicecenter::all();
      // print_r($val);exit();
      if($search == ''){
         $employees = Servicecenter::orderby('centerplace','asc')
                      ->select('id','centerplace')
                      ->limit(5)
                      ->get();
      }else{
        $employees = Servicecenter::orderby('centerplace','asc')
                      ->select('id','centerplace')
                      ->where('centerplace', 'like', '%' .$search . '%')
                      ->limit(15)->get();
      }

      $response = array();
      foreach($employees as $employee){
         $response[] = array("value"=>$employee->id,"label"=>$employee->centerplace );
      }
      return response()->json($response);
   }
        public function getlinkshare(Request $request)
    {
        $ve_id= $request->ve_id;
        $ve_name= $request->ve_name;
        $url= 'http://localhost/enkasite/Kanyakumari?'.$ve_name.'&&dataid='.$ve_id.'&&dataval='.$ve_name;
        https://localhost/enkasite/Kanyakumari?Er Vijin Vijayakumar&&dataid=52&&dataval=Er Vijin Vijayakumar

       $shortURLObject = ShortURL::destinationUrl($url)->make();
      $shortURL = $shortURLObject->default_short_url;
      return $shortURL;
    }

    public function getoneproduct(Request $request)
    {
        $count =DB::table('cus_view')->where('shop_id',$request->dataid)->count();
        if ($count =='0') {
            $view='0';
            $count =DB::table('cus_view')->where('shop_id',$request->dataid)->count();
            $val=['count'=>1,'shop_id'=>$request->dataid];
            $count =DB::table('cus_view')->insert($val);
        }else{
            $countfirst =DB::table('cus_view')->where('shop_id',$request->dataid)->first();
            $val=['count'=>$countfirst->count+1];
            $count =DB::table('cus_view')->where('shop_id',$request->dataid)->update($val);
            $view= $countfirst->count;
        }
        
        $use_productone = DB::table('companyprojects')->where('id',$request->dataid)
                            ->orderBy('id','Desc')->first();
        $users = DB::table('users')->where('id',$request->dataid)
                            ->orderBy('id','Desc')->first();

        $projectwebsite = DB::table('projectwebsite')->where('p_id',$users->id)
                            ->orderBy('id','Desc')->first();

        $review_page = DB::table('review_page')->where('page_id',$users->id)
                            ->orderBy('id','Desc')->get();
        // $userIp = $request->ip();
        // $locationData = \Location::get($userIp);
        // if ($locationData->ip !='103.182.68.57') {
        // $val = [
        //   'social' =>$request->dataid,
        //   'jt_ip' => $locationData->ip,
        //   'jt_countryName' => $locationData->countryName,
        //   'jt_regionName' => $locationData->regionName,
        //   'jt_cityName' => $locationData->cityName,
        //   'jt_zipCode' => $locationData->zipCode,
        // ];
        // $datval = DB::table('digital_user')->insert($val);
        // }
       // print_r($request->fullUrl());exit();
        return view('product.oneproduct')->with(compact('use_productone','projectwebsite','review_page','view'));
    }
        public function allproduct(Request $request)
    {

        $use_allproduct = DB::table('companyprojects')
                          ->orderBy('id','Desc')
                          ->get();
      return view('product.allproduct')->with(compact('use_allproduct'));
        // dd($request->all());
        $use_cat = DB::table('categories')->get();
        $use_brands = DB::table('brands')->get();
        $use_varients = DB::table('varients')->get();
        $use_product = DB::table('products')->orderBy('id','Desc')->get();
        $use_productphone = DB::table('products')->orderBy('id','Desc')->get();
        $use_productasc = DB::table('products')->orderBy('id','ASC')->get();
        
        if ($request->dataid =='') {
            $use_allproduct = DB::table('products')->orderBy('id','Desc')->get();
        }else{
        $use_allproduct = DB::table('products')->where('category',$request->dataid)->orderBy('id','Desc')->get();
        }
       
        $use_catone = DB::table('categories')->where('id',$request->dataid)->first();
        // print_r($use_product);exit();

        return view('product.allproduct')->with(compact('use_cat','use_brands','use_varients','use_product','use_productphone','use_productasc','use_allproduct','use_catone'));
    }

            public function add_comt(Request $request)
    {
        $values=[ 
                'rating'=>$request->rating,
                'cmt'=>$request->cmt,
                'cmt_name'=>$request->cmt_name,
                'page_name'=>$request->p_name,
                'page_id'=>$request->dataid,
                ];
        $account_count =DB::table('review_page')->insert($values);

        return $account_count;
    }
        public function getcity(Request $request)
    {
        $state =DB::table('tbl_states')->where('name',$request->p_state)->first();
        $city =DB::table('tbl_cities')->where('state_id',$state->id)->get();
        $datas =  view('layouts.city', compact('city'));
        return $datas;
    }


     // add
       public function aboutus()
    {
        $getservice = DB::table('catgory')->get();
        return view('aboutus')->with(compact('getservice'));
    }
    
        public function contactus()
    {
        $getservice = DB::table('catgory')->get();
        return view('contactus')->with(compact('getservice'));
    }
          public function terms()
    {
        $getservice = DB::table('catgory')->get();
        return view('terms')->with(compact('getservice'));
    }
          public function privacy_policy()
    {
        $getservice = DB::table('catgory')->get();
        return view('privacy_policy')->with(compact('getservice'));
    }
        public function getloaddata(Request $request)
    {
        $page = $request->page+1;
        $use_productphone = DB::table('companyprojects')->orderBy('id','Desc')->paginate(6);
        $total = view('getloaddata')->with(compact('use_productphone'));
      return $total;
    }
    // 
        public function loc(Request $request)
    {
            $userIp = $request->ip();
            $locationData = \Location::get($userIp);
            if ($locationData->ip !='103.182.68.57') {
              $val = [
                'social' =>'welcome',
                'jt_ip' => $locationData->ip,
                'jt_countryName' => $locationData->countryName,
                'jt_regionName' => $locationData->regionName,
                'jt_cityName' => $locationData->cityName,
                'jt_zipCode' => $locationData->zipCode,
              ];
              $datval = DB::table('digital_user')->insert($val);
            }
                        dd($locationData);

    }

}