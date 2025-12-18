<?php

namespace App\Http\Controllers;

use App\Models\RfidLog;
use App\Models\User;
use Illuminate\Http\Request;

class RFIDController extends Controller
{
    public function checkUser(Request $request)
    {
        $uid = $request->uid;
        RfidLog::create(['tag_uid' => $uid]);

        $user = User::where('rfid_tag', $uid)->first();

        if ($user) {
            return response()->json(['status' => 'ok', 'user' => $user->name]);
        } else {
            return response()->json(['status' => 'fail']);
        }
    }

    public function getLatestUser()
    {
        $latest = RfidLog::latest()->first();

        if (!$latest) {
            return response()->json([
                'status' => 'idle',
                'user' => null,
                'tag' => null
            ]);
        }

        $user = User::select('name', 'rfid_tag')
            ->where('rfid_tag', $latest->tag_uid)
            ->first();

        if ($user) {
            return response()->json([
                'status' => 'recognized',
                'user' => $user,
                'tag' => $latest->tag_uid
            ]);
        }

        return response()->json([
            'status' => 'unrecognized',
            'user' => null,
            'tag' => $latest->tag_uid
        ]);
    }


    public function index()
    {
        return view('rfid.index');
    }
}
