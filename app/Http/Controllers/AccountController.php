<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AccountController extends BaseController
{
    // ## Sign In
    /* After submitting the sign-in form */
    public function postSignIn(Request $request)
    {
        $validator = Validator::make($request->all(),
            [
                'username' => 'required',
                'password' => 'required',
            ]
        );
        if ($validator->fails()) {
            // Redirect to the sign in page
            return redirect()->route('account-sign-in')
                ->withErrors($validator)
                ->withInput();   // redirect the input

        } else {

            $remember = ($request->filled('remember')) ? true : false;
            $auth = Auth::attempt([
                'username' => $request->input('username'),
                'password' => $request->input('password'),
            ], $remember);
        }

        if ($auth) {

            return redirect()->intended('/');

        } else {

            return redirect()->route('account-sign-in')
                ->with('global', 'Wrong Email or Wrong Password.');
        }

        return redirect()->route('account-sign-in')
            ->with('global', 'There is a problem. Have you activated your account?');
    }

    /* Submitting the Create User form (POST) */
    public function postCreate(Request $request)
    {
        $validator = Validator::make($request->all(),
            [
                'username' => 'required|max:20|min:3|unique:users',
                'password' => 'required',
                'password_again' => 'required|same:password',
            ]
        );

        if ($validator->fails()) {
            return redirect()->route('account-create')
                ->withErrors($validator)
                ->withInput();   // fills the field with the old inputs what were correct

        } else {
            // create an account
            $username = $request->input('username');
            $password = $request->input('password');

            $userdata = User::create([
                'username' => $username,
                'password' => Hash::make($password),	// Changed the default column for Password
            ]);

            if ($userdata) {

                return redirect()->route('account-sign-in')
                    ->with('global', 'Your account has been created. We have sent you an email to activate your account');
            }
        }
    }

    public function getSignIn()
    {
        return view('account.signin');
    }

    /* Viewing the form (GET) */
    public function getCreate()
    {
        return view('account.create');
    }

    // ## Sign Out
    public function getSignOut()
    {
        Auth::logout();

        return redirect()->route('home');
    }
}
