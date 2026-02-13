<?php

namespace App\Http\Controllers\Admin;

use Auth;
use Session;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\PartnerListing;
use App\Models\PropertyListing;
use App\Models\BookingInformation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;

class DashboardController extends Controller
{
    public function index () {
        $totalProperties = PropertyListing::count();
        $featureListing = PropertyListing::where('feature','1')->count();
        $partnerListing = PartnerListing::count();
        $totalBooking = BookingInformation::where('status','confirmed')->count();
        $users = User::whereHas('roles',function($q){
            $q->whereNot('name','super-admin');
        })->latest()->take(10)->get();
        return view('admin.dashboard',compact('totalProperties','featureListing','partnerListing','totalBooking','users'));
    }

    public function editProfile(){
    return view('admin.edit-profile');
    }

    public function chat(){
        return view('admin.chat');
    }
    
    public function updateProfile(Request $request){
        if(($request->has('oldPassword')) && $request->input('oldPassword') !=null):
            if (!Hash::check($request->input('oldPassword'), auth()->user()->password)) { 
                $request->session()->flash('error', 'Your Old Password does not match');
                return redirect()->back();
            }
        endif;
        if($request->hasfile('file')):
            ini_set('memory_limit', '512M');
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
             $path = storage_path('public/storage/profile_image/');
              $image = $request->file('file');
              $ext = "webp";
             $originalImageName = uniqid().'.'.$ext;
             $imagePath = $image->move(public_path('storage/profile_image/'), $originalImageName);
            $thumbnailName = $originalImageName;
            $thumbnailPath = public_path('storage/profile_image/');
             if (!file_exists($thumbnailPath)) {
              mkdir($thumbnailPath, 0777, true);
            }

            $basePath = base_path('storage/profile_image/');
             if (!file_exists($basePath)) {
              mkdir($basePath, 0777, true);
            }

           ini_set('memory_limit', '512M');
           $thumbnail = Image::make($imagePath)->fit(100, 100);
           $thumbnail->save($thumbnailPath . "" . $thumbnailName);
           $thumbnail->save($basePath . "" . $thumbnailName);
           $thumbnail->destroy();
         endif;
        $user = User::find(Auth()->user()->id)->update([
            'name'=>$request->input('firstName'),
            'email'=>$request->input('email'),
            'phone'=>$request->input('phone'),
            'image'=> $originalImageName??auth()->user()->image,
            'type'=>'super-admin',
            'password'=>($request->input('newPassword')!==Null)?Hash::make($request->input('newPassword')):auth()->user()->password,
            'show_password'=>($request->input('newPassword')!==Null)?$request->input('newPassword'):auth()->user()->show_password,
        ]);
        if($user):
            return redirect()->back()->with('success','Your Profile Updated Successfully');
        else:
            return redirect()->back()->with('error','Your Profile Not Updated. Please try again');
        endif;
    }
    // Logout Method
    public function logout() {
        Session::flush();
        Auth::logout();
        return to_route('admin.login');
    }
}