<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Contractor;
use App\Models\Subcontractor;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Jenssegers\Agent\Agent;


class UserController extends Controller
{

    public function Home()
    {
        return view('auth.login');
    }

    public function Login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ]);

        try {
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'isActive' => 1])) {


                $id = Auth::user()->id;
                $userId = Auth::user()->userId;
                $role = Auth::user()->role;
                $image = Auth::user()->image;


                session()->put('id', $id);
                session()->put('userId', $userId);
                session()->put('role', $role);
                session()->put('image', $image);

                return redirect('/productManagement');
            }

            return redirect()->back()->withInput($request->only('email'))->with('error', 'Invalid login credentials');
        } catch (Exception $e) {

            return redirect()->back()->withInput($request->only('email'))->with('error', 'Invalid login credentials');
        }
    }

    public function Dashboard()
    {


        try {


            return view('admin.dashboard');
        } catch (Exception $e) {

            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    public function Logout()
    {

        try {
            session()->forget('role');
            session()->forget('id');
            session()->forget('userId');
            session()->forget('image');
            session()->flush();

            return redirect('/');
        } catch (Exception $e) {

            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    public function UserManagement()
    {
        // try {

            $data = User::get();
            
            return view('user.userManagement')->with('data', $data);
            
        // } catch (Exception $e) {

        //     return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        // }
    }

    public function AddUser(Request $request)
    {

        try {

            //    return $request->designation;
            if (DB::table('users')->where('email', $request->email)
                ->exists()
            ) {

                return redirect()->back()->withErrors(['User email Already Exists']);
            } else {

                $request->validate([
                    'password' => 'required|min:6',
                ], [
                    'password.min' => 'The new password field must be at least 6 characters.',
                ]);
                if (!empty($request->profileImage)) {
                    $image = $request->profileImage->getClientOriginalName();
                    $productImagePath = $request->profileImage->move(public_path('users'), $image);

                    $this->validate($request, [
                        'email' => 'unique:users'
                    ]);


                    $userId = Str::random(7);

                    $user = new User;

                    $user->userId = $userId;
                    $user->name = $request->name;
                    $user->email = $request->email;
                    $user->contact = $request->contact;
                    $user->image = $image;
                    $user->password = Hash::make($request->password);
                    $user->role = $request->role;
                    $user->designation = $request->designation;
                    $user->isActive = 1;

                    $user->save();
                } else {
                    $this->validate($request, [
                        'email' => 'unique:users'
                    ]);


                    $userId = Str::random(7);

                    $user = new User;

                    $user->userId = $userId;
                    $user->name = $request->name;
                    $user->email = $request->email;
                    $user->contact = $request->contact;
                    $user->image = 'default.jpg';
                    $user->password = Hash::make($request->password);
                    $user->designation = $request->designation;
                    $user->role = $request->role;
                    $user->isActive = 1;

                    $user->save();
                }
            }

            return redirect()->back()->with('message', 'User Added Successfully !');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['Something Went Wrong']);
        }
    }

    public function EditUser(Request $request)
    {

        try {
            $id = $request->id;
            if (DB::table('users')->where('email', $request->email)->whereNotIn('id', [$request->id])
                ->exists()
            ) {

                return redirect()->back()->withErrors(['User email Already Exists']);
            } else {

                User::where(['id' => $id])->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'role' => $request->role,
                    'contact' => $request->contact,
                    'designation' => $request->designation,

                ]);
            }
            return redirect()->back()->with('message', 'User Details Edited Successfully');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['Something Went Wrong']);
        }
    }

    public function DisableUser($id)
    {
        try {
            User::where(['id' => $id])->update([
                'isActive' => 0
            ]);

            $user = User::find($id);

            $role = $user->role;



            return redirect()->back()->with('message', 'User Disabled Successfully');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['Something Went Wrong']);
        }
    }

    public function ReactiveUser($id)
    {
        try {
            User::where('id', $id)->update([
                'isActive' => 1
            ]);

            $user = User::find($id);

            $role = $user->role;



            // return  $role;
            return redirect()->back()->with('message', 'User Reactivated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['Something Went Wrong']);
        }
    }

    public function ResetPassword(Request $request)
    {

        try {
            $id = $request->id;

            User::where(['id' => $id])->update([
                'password' => Hash::make($request->pwd)
            ]);
            return redirect()->back()->with('message', 'Password Reset Successfully');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['Something Went Wrong']);
        }
    }

    public function userProfile()
    {
        try {
            $id = session('id');
            $data = User::find($id);

            return view('userProfile.userProfile', compact('data'));
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['Something Went Wrong']);
        }
    }

    public function EditProfile(Request $request)
    {

        try {
            $id = session('id');

            User::where(['id' => $id])->update([
                'name' => $request->name,
                'contact' => $request->contact,
            ]);
            return redirect()->back()->with('message', 'User Details Edited Successfully');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['Something Went Wrong']);
        }
    }

    public function ChangePasswordView()
    {
        try {
            return view('userProfile.changePassword');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['Something Went Wrong']);
        }
    }

    public function ChangePassword(Request $request)
    {
        try {
            $userId = session('id');
            $currentPassword = $request->cPwd;

            $request->validate([
                'newPwd' => 'required|min:6',
            ], [
                'newPwd.min' => 'The new password field must be at least 6 characters.',
            ]);

            $newPassword = $request->newPwd;

            $user = User::find($userId);

            if (!$user) {
                return redirect()->back()->withErrors(['User not found.']);
            }

            if (Hash::check($currentPassword, $user->password)) {
                $user->password = Hash::make($newPassword);
                $user->save();

                return redirect()->back()->with('message', 'Password changed successfully!');
            } else {
                return redirect()->back()->withErrors(['Your current password does not match the password you provided. Please try again.']);
            }
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['Something Went Wrong']);
        }
    }
}