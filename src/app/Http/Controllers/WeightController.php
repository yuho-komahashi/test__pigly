<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\WeightLog;
use App\Models\WeightTarget;

class WeightController extends Controller
{
    public function index()
    {
        $weight_logs = WeightLog::where('user_id',1)->orderBy('date','desc')->paginate(8);
        $weight_target = WeightTarget::where('user_id',1)->orderBy('created_at', 'desc')->first();
        $latest_weight = WeightLog::where('user_id', 1)->orderBy('date', 'desc')->first();

        return view('weight_logs.index', compact('weight_logs','weight_target','latest_weight'));
    }

    public function step1()
    {
        return view('auth.step1');
    }

    public function step2()
    {
        return view('auth.step2');
    }

    public function update()
    {
        return view('weight_logs.update');
    }

    public function setting()
    {
        return view('weight_logs.setting');
    }


    public function login()
    {
        return view('auth.login');
    }


}
