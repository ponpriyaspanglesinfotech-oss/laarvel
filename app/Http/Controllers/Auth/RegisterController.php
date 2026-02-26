<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use DB;
use Illuminate\Support\Facades\File; 
use Carbon\carbon;
use Image;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            // 'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            // 'mobile' => ['required', 'string',  'unique:users'],
            // 'password' => ['required', 'string', 'min:5', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        if ($data['sell'] =='sell') {
            $userrole ='sell';
        }else if ($data['sell'] =='cus') {
            $userrole ='cus';
        }else{
            $userrole ='ul';
        }
        $values=[
            'p_name' => $data['name'],
            'p_email' => $data['email'],
            'p_number' => $data['contact_no'],
            // 'cus_location' => $data['cus_location'],
            // 'p_address' => $data['cus_add'],
            'username'=>$data['name'],
        ];
        if ($data['imgInp1'] !='') {
            $items = $data['imgInp1'];
            $valcat = '1';
            $dbcount = DB::table('companyprojects')->count();
            if($dbcount =='0' || $dbcount ==''){
                $db_countval = 1;
            }else{
                $db = DB::table('companyprojects')->orderby('id','desc')->first();
                $db_countval =$db->id+1;    
            }
            $adsid ='projects'.$db_countval;
            $imgpath ='/projects/projects_000'.$db_countval;
            $png = 'png';
            $imageName1 = 'srjs'.$valcat.'.'.$png;  
            $image = $data['imgInp1'];
            
            $destinationPath = public_path($imgpath);

            $imgFile = Image::make($image->getRealPath());
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $imgFile->resize(150, 150, function ($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPath.'/'.$imageName1);
        }
       
        $db_val = DB::table('companyprojects')->insert($values);

        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'mobile' => $data['contact_no'],
            // 'cus_location' => $data['cus_location'],
            'refferalcode' => rand(100000,999999),
            'userrole' => $userrole,
            'password' => Hash::make($data['password']),
        ]);
    }
}
