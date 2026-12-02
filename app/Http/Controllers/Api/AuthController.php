<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /** B3a: POST /api/v1/login */
    public function login(Request $request): JsonResponse
    {
        $lastname = $request->input('lastname');
        $code = $request->input('registration_code');

        if (! is_string($lastname) || ! is_string($code) || $lastname === '' || $code === '') {
            return response()->json(['message' => 'Invalid login'], 401);
        }

        $attendee = Attendee::where('lastname', $lastname)
            ->where('registration_code', $code)
            ->first();

        if (! $attendee) {
            return response()->json(['message' => 'Invalid login'], 401);
        }

        // token = md5(username), active until logout
        $attendee->login_token = md5($attendee->username);
        $attendee->save();

        return response()->json([
            'firstname' => $attendee->firstname,
            'lastname' => $attendee->lastname,
            'username' => $attendee->username,
            'email' => $attendee->email,
            'token' => $attendee->login_token,
        ]);
    }

    /** B3b: POST /api/v1/logout?token=... */
    public function logout(Request $request): JsonResponse
    {
        $attendee = Attendee::findByToken($request->query('token'));

        if (! $attendee) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        $attendee->login_token = null; // invalidate
        $attendee->save();

        return response()->json(['message' => 'Logout success']);
    }
}
