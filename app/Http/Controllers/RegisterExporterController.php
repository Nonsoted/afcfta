<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterExporterRequest;
use App\Models\Code;
use App\Models\User;
use App\Notifications\ExporterPasswordNotification;
use App\Notifications\ExporterVerificationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RegisterExporterController extends Controller
{
    public function getRegistrationForm()
    {
        return view('register-exporter');
    }
    public function sendVerificationEmail(Request $request)
    {

        $email = $request->input('email');

        if(User::where('email', $email)->exists()){
            return redirect()->back()->withErrors(['email' => 'Email already exists']);
        }

        $user = User::create([
            'name' => 'Registering Exporter',
            'email' => $email,
            'password' => bcrypt(Str::random(16)),
            'role' => 'exporter',
        ]);
        // send exporter verification notification
        $user->notify(new ExporterVerificationNotification($user));
        return redirect('registration-code' . '?email=' . $email)->with(['email' => $email]);
    }

    public function getRegistrationCodePage()
    {
        return view('registration-code');
    }

    public function validateRegistrationCode(Request $request)
    {
        $code = $request->input('code');
        $email = $request->input('email');

        $user = User::where('email', $email)->first();
        $code = Code::where('code', $code)->where('email', $email);

        if(!$code->exists()){
            return redirect()->back()->withErrors(['code' => 'Invalid code']);
        }

        $password = Str::random(8);
        $user->addMeta('verified', true);
        $user->addMeta('verified_at', now());
        $user->email_verified_at = now();
        $user->password = bcrypt($password);
        $user->save();
        $code->delete();

        $user->notify(new ExporterPasswordNotification($user,$password));

        Auth::login($user);

        return redirect('/manage/resources/users/' . $user->id);
    }

    public function getCompleteRegistrationPage()
    {
        $user = User::where('email', request()->input('email'))->first();

        return view('/manage/resources/users/' . $user->id);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/register');
    }
}
