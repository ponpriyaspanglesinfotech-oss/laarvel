<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Image;
class ResizeController extends Controller
{
    
    public function index()
    {
        return view('welcome');
    }
    public function resizeImage(Request $request)
    {
        $this->validate($request, [
            'file' => 'required|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
        ]);
        $image = $request->file('file');
        $input['file'] = time().'.'.$image->getClientOriginalExtension();
        
        $destinationPath = public_path('/thumbnail');
        $imgpath ='/product/';
        $png = 'jpg';
            
        // if ($request->file !='') {
        //     $imageName1 = 'img1.'.$png;
        //     $img=   $request->file;
        //     $realpath =$imgpath.''.$imageName1;
        //     $img->move(public_path($imgpath), $imageName1);
        //     $imgFile = Image::make($realpath->getRealPath());
        //     $imgFile->resize(150, 150, function ($constraint) {
        //         $constraint->aspectRatio();
        //     })->save($destinationPath.'/'.$img);
        // }
        $imgFile = Image::make($image->getRealPath());
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 666, true);
        }
        $imgFile->resize(150, 150, function ($constraint) {
            $constraint->aspectRatio();
        })->save($destinationPath.'/'.$input['file']);
        $destinationPath = public_path('/uploads');
        $image->move($destinationPath, $input['file']);
        return back()
            ->with('success','Image has successfully uploaded.')
            ->with('fileName',$input['file']);
    }
}