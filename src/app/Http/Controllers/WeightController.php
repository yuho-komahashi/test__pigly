<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\WeightLog;
use App\Models\WeightTarget;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Requests\UpdateWeightRequest;

class WeightController extends Controller
{
    public function index()
    {
        if(!Auth::check()){
            return redirect('/register_step1');
        }

        $user_id = Auth::id();
        $weight_logs = WeightLog::where('user_id',$user_id)->orderBy('date','desc')->paginate(8);
        $weight_target = WeightTarget::where('user_id',$user_id)->orderBy('created_at', 'desc')->first();
        $latest_weight = WeightLog::where('user_id', $user_id)->orderBy('date', 'desc')->first();

        return view('weight_logs.index', compact('weight_logs','weight_target','latest_weight'));
    }

    public function create()
    {
        return view('weight_logs.create');
    }

    public function store(UpdateWeightRequest $request)
    {
        WeightLog::Create([
            'user_id' => Auth::id(),
            'date' => $request->date,
            'weight' => $request -> weight,
            'exercise_time' => $request -> exercise_time,
            'exercise_content' => $request -> exercise_content,
        ]);

        return redirect('weight_logs');
    }


    public function show($user_id)
    {
        $weight_log = WeightLog::find($user_id);

        return view('weight_logs.update', compact('weight_log'));
    }

    public function update(UpdateWeightRequest $request,$weightLogId)
    {
        $updateLog = $request->only([
            'date',
            'weight',
            'calories',
            'exercise_time',
            'exercise_content',
        ]);

        $log=WeightLog::find($weightLogId);
        $log->update($updateLog);

        return redirect('weight_logs');
    }

    public function edit()
    {
        $target = WeightTarget::where('user_id', Auth::id())->first();

        return view('weight_logs.goal_setting', compact('target'));

    }

}
