<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class EmailVerificationController extends Controller
{
    public function verify(Request $request, $id, $hash)
    {
        $user = User::findOrFail($id);

        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            throw new AuthorizationException('Invalid verification link.');
        }

        if (!URL::hasValidSignature($request)) {
            return redirect()->route('login')
                ->with('warning', 'The verification link has expired. Please log in and request a new one.');
        }

        if ($user->hasVerifiedEmail()) {
            Auth::login($user);
            return redirect()->route('home')->with('info', 'Your email is already verified.');
        }

        $user->markEmailAsVerified();

        Auth::login($user);

        $redirectTo = $user->isAdmin() ? route('admin.dashboard') : route('home');

        return redirect()->to($redirectTo)->with('success', 'Email verified successfully! Welcome to GoShop.');
    }

    public function resend(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login')->with('warning', 'Please log in to resend the verification email.');
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('home')->with('info', 'Your email is already verified.');
        }

        $user->sendEmailVerificationNotification();

        return back()->with('success', 'A new verification link has been sent to your email.');
    }
}
