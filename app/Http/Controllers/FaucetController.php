<?php

namespace App\Http\Controllers;

use App\Events\FaucetToggled;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FaucetController extends Controller
{
    public function index()
    {
        // Load saved state from DB
        $status = DB::table('settings')->where('key', 'faucet_status')->value('value');
        return view('faucet', ['status' => $status ?? 'closed']);
    }

    public function toggle(Request $request)
    {
        $status = $request->input('status');

        // Save to DB so refresh keeps the state
        DB::table('settings')
            ->where('key', 'faucet_status')
            ->update(['value' => $status]);

        // Broadcast to all browsers
        broadcast(new FaucetToggled($status))->toOthers();

        return response()->json(['status' => $status]);
    }
}