<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\WeightLog;
use App\Models\WeightTarget;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Requests\WeightLogRequest;
use App\Http\Requests\TargetWeightRequest;

class WeightController extends Controller
{
    public function index(Request $request)
    {
        if(!Auth::check()){
            return redirect()->route('register.step1');
        }

        $user_id = Auth::id(); // ← ログイン中のユーザーのIDを取得
        $query = WeightLog::where('user_id', $user_id); // ← その人のデータだけを取得するための絞り込み

        if ($request->filled('start_date') && $request->filled('end_date')) { //両方日付を選択した場合
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) { //filled:値が空じゃないかチェックするLaravelのメソッド　片方だけ選択した場合
            $query->where('date', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) { //片方だけ選択した場合
            $query->where('date', '<=', $request->end_date);
        }

        $weight_logs = $query->orderBy('date','desc')->paginate(8);
        $weight_target = WeightTarget::where('user_id',$user_id)->orderBy('created_at', 'desc')->first();
        $latest_weight = WeightLog::where('user_id', $user_id)->orderBy('date', 'desc')->first();

        return view('weight_logs.index', compact(
            'weight_logs',
            'weight_target',
            'latest_weight'
            ) + [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);
    }

    public function store(WeightLogRequest $request)
    {
        WeightLog::create([
            'user_id' => Auth::id(),
            'date' => $request->date,
            'weight' => $request -> weight,
            'calories'=> $request->calories,
            'exercise_time' => $request -> exercise_time,
            'exercise_content' => $request -> exercise_content,
        ]);

        return redirect()->route('weight_logs.index');
    }

    public function show($userId)
    {
        $weight_log = WeightLog::find($userId);

        return view('weight_logs.update', compact('weight_log'));
    }

    public function update(WeightLogRequest $request,$weightLogId)
    {
        $updateLog = $request->only([  //必要なデータだけを取得
            'date',
            'weight',
            'calories',
            'exercise_time',
            'exercise_content',
        ]);

        $log=WeightLog::find($weightLogId); //updateアクションの引数として渡されたIDのデータをデータベースから取得
        $log->update($updateLog);

        return redirect()->route('weight_logs.index');
    }

    public function destroy($weightLogId)
    {
        $log = WeightLog::find($weightLogId);
        $log->delete();
        return redirect()->route('weight_logs.index');
    }

    public function edit()
    {
        $target = WeightTarget::where('user_id', Auth::id())->first();

        return view('weight_logs.goal_setting', compact('target'));

    }

    public function targetUpdate(TargetWeightRequest $request)
    {
        $newTarget = $request->only(['target_weight']);
        WeightTarget::find($request->id)->update($newTarget);

        return redirect()->route('weight_logs.index');
    }


}
