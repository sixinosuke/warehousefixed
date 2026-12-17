<?php

namespace App\Http\Controllers;

use App\Models\DeviceToken;
use Illuminate\Http\Request;

class DeviceTokenController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string|max:512',
            'platform'  => 'nullable|string|max:30',
        ]);

        DeviceToken::updateOrCreate(
            ['fcm_token' => $request->fcm_token],
            [
                'user_id'  => $request->user()->id,
                'platform' => $request->platform ?? 'android',
            ]
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Token perangkat berhasil disimpan.',
        ]);
    }
}