<?php

namespace App\Helpers;

use App\User;
use App\Message;
use App\Subscriber;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Imports\LeadsImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Helpers\Request as RequestHelper;
use App\Helpers\Uploader;

class UserHelper{
	
	public static function addUser($request)
	{
        $file = $request->file('image');
        if($request->subscribe == 1){
            $subscriber = Subscriber::create([
                'email' => $request['email']
            ]);
        }
        
        if($file != null){
            $path = public_path('/images/users');
            $image = Uploader::upload($file,$path);
            $user = User::create([
                'image' => $image,
                'name' => $request['name'],
                'role' => $request['role'],
                'email' => $request['email'],
                'mobile' => $request['mobile'],
                'phone' => $request['phone'],
                'address' => $request['address'],
                'password' => Hash::make($request['password']),
                'bio' => $request['bio'],
                'title' => $request['title'],
                'facebook' => $request['facebook'],
                'twitter' => $request['twitter'],
                'linkedin' => $request['linkedin'],
                'instagram' => $request['instagram'],
                'city' => $request['city'],
                'state' => $request['state'],
                'country_id' => $request['country'],
                'fax' => $request['fax'],
                'website' => $request['website'],
                'business' => $request['business'],
                'products' => $request['products'],
                'company' => $request['company'],
            ]);
        }else{
            $user = User::create([
                'name' => $request['name'],
                'role' => $request['role'],
                'email' => $request['email'],
                'mobile' => $request['mobile'],
                'phone' => $request['phone'],
                'address' => $request['address'],
                'password' => Hash::make($request['password']),
                'bio' => $request['bio'],
                'title' => $request['title'],
                'facebook' => $request['facebook'],
                'twitter' => $request['twitter'],
                'linkedin' => $request['linkedin'],
                'instagram' => $request['instagram'],
                'city' => $request['city'],
                'state' => $request['state'],
                'country_id' => $request['country'],
                'fax' => $request['fax'],
                'website' => $request['website'],
                'business' => $request['business'],
                'products' => $request['products'],
                'company' => $request['company'],
            ]);
        }
        
        
        if($user){
            $user->assignRole($request->role);
            return ['data' => $user];
        }       
    }
    
    public static function sendMessage($request)
	{
        $message = Message::create([
            'subject' => $request['subject'],
            'about' => $request['about'],
            'from' => $request['from'],
            'parent_id' => $request['parent_id'],
            'message' => $request['message'],
            'type' => 'inbox',
        ]);
        if($message){
            return ['data' => $message];
        }       
    }
    

    public static function editUser($request,$id)
	{		
		if($user = User::find($id)) {
		    $file = $request->file('image');
                $path = public_path('/images/users');
                if($file != null) {
                    $image = Uploader::upload($file,$path);
                    User::where('id',$user->id)->update([
                        'image' => $image,
                    ]);
                }
		    $password = $user->password;
            if($request->password == null)
            User::where('id',$id)->update([
                'name' => $request['name'],
                'role' => $request['role'],
                'email' => $request['email'],
                'mobile' => $request['mobile'],
                'phone' => $request['phone'],
                'address' => $request['address'],
                'password' => $password,
                'bio' => $request['bio'],
                'title' => $request['title'],
                'facebook' => $request['facebook'],
                'twitter' => $request['twitter'],
                'linkedin' => $request['linkedin'],
                'instagram' => $request['instagram'],
                'city' => $request['city'],
                'state' => $request['state'],
                'country_id' => $request['country'],
                'fax' => $request['fax'],
                'website' => $request['website'],
                'business' => $request['business'],
                'products' => $request['products'],
                'company' => $request['company'],
            ]);
            elseif($request->password != null)
            User::where('id',$id)->update([
                'name' => $request['name'],
                'role' => $request['role'],
                'email' => $request['email'],
                'mobile' => $request['mobile'],
                'phone' => $request['phone'],
                'address' => $request['address'],
                'password' => Hash::make($request['password']),
                'bio' => $request['bio'],
                'title' => $request['title'],
                'facebook' => $request['facebook'],
                'twitter' => $request['twitter'],
                'linkedin' => $request['linkedin'],
                'instagram' => $request['instagram'],
                'city' => $request['city'],
                'state' => $request['state'],
                'country_id' => $request['country'],
                'fax' => $request['fax'],
                'website' => $request['website'],
                'business' => $request['business'],
                'products' => $request['products'],
                'company' => $request['company'],
            ]);
            if($user){
                $user->assignRole($request->role);
                return ['data' => $user];
            }      
		}
    }

    public static function updateUser($request,$id)
	{		
		if($user = User::find($id)) {
		    $password = $user->password;
            $avatar = $request->file('image');
            if($request->password == null)
            User::where('id',$id)->update([
                'name' => $request['name'],
                'email' => $request['email'],
                'mobile' => $request['mobile'],
                'phone' => $request['phone'],
                'address' => $request['address'],
                'password' => $password,
                'bio' => $request['bio'],
                'title' => $request['title'],
                'facebook' => $request['facebook'],
                'twitter' => $request['twitter'],
                'linkedin' => $request['linkedin'],
                'instagram' => $request['instagram'],
                'city' => $request['city'],
                'state' => $request['state'],
                'country_id' => $request['country'],
                'fax' => $request['fax'],
                'website' => $request['website'],
                'business' => $request['business'],
                'products' => $request['products'],
            ]);
            elseif($request->password != null)
            User::where('id',$id)->update([
                'name' => $request['name'],
                'email' => $request['email'],
                'mobile' => $request['mobile'],
                'phone' => $request['phone'],
                'address' => $request['address'],
                'password' => Hash::make($request['password']),
                'bio' => $request['bio'],
                'title' => $request['title'],
                'facebook' => $request['facebook'],
                'twitter' => $request['twitter'],
                'linkedin' => $request['linkedin'],
                'instagram' => $request['instagram'],
                'city' => $request['city'],
                'state' => $request['state'],
                'country_id' => $request['country'],
                'fax' => $request['fax'],
                'website' => $request['website'],
                'business' => $request['business'],
                'products' => $request['products'],
            ]);
            if($user){
                $file = $request->file('image');
                $path = public_path('/images/users');
                $user->assignRole('guest');
                if($file != null) {
                    $image = Uploader::upload($file,$path);
                    User::where('id',$user->id)->update([
                        'image' => $image,
                    ]);
                }
                return ['data' => $user];
            }           
		}
    }

    public static function insertData($request)
	{
        $file = $request->file('file');

        // File Details 
        $filename = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $tempPath = $file->getRealPath();
        $fileSize = $file->getSize();
        $mimeType = $file->getMimeType();

        // Valid File Extensions
        $valid_extension = array("csv");

        // File upload location
        $location = public_path('uploads');

        // Upload file
        $file->move($location,$filename);

        // Import CSV to Database
        $filepath = $location."/".$filename;
        //dd($filepath);
        Excel::import(new LeadsImport, $filepath);
        
        return ['data' => $file];
    }
}