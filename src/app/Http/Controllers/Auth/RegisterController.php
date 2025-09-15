<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\WeightLog;
use App\Models\WeightTarget;
use App\Http\Requests\Register1Request;
use App\Http\Requests\Register2Request;


class RegisterController extends Controller
{
    public function showStep1()
    {
        return view('auth.register_step1');
    }

    public function handleStep1(Register1Request $request)
    {
        session([
            'register.name' => $request->name,
            'register.email' => $request->email,
            'register.password'=> Hash::make($request->password),
        ]);

        return redirect()->route('register.step2');
    }

    public function showStep2()
    {
        return view('auth.register_step2');
    }
    
    public function handleStep2(Register2Request $request)
    {
        $name = session('register.name');
        $email = session('register.email');
        $password = session('register.password');

        $user = User::create([
            'name'=> $name,
            'email' => $email,
            'password' => $password,
        ]);

        WeightLog::create([
            'user_id' => $user->id,
            'weight' => $request->weight,
            'date' => now(),
        ]);

        WeightTarget::create([
            'user_id' => $user->id,
            'target_weight' => $request->target_weight,
        ]);

        Auth::login($user);
        
        session()->forget([
            'register.name',
            'register.email',
            'register.password'
        ]);

        return redirect()->route('weight_logs.index');
    }
}
