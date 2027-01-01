<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Kirim ulang email verifikasi.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard')
                ->with('toast', Toast::info('Email Anda sudah terverifikasi.'));
        }

        $user->sendEmailVerificationNotification();

        return back()->with('toast', Toast::success('Tautan verifikasi baru telah dikirim ke email Anda.'));
    }
}
