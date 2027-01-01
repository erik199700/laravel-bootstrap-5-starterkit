<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ConfirmPasswordRPequest;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConfirmablePasswordController extends Controller
{
    /**
     * Tampilkan form konfirmasi kata sandi.
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * Konfirmasi kata sandi user untuk area aman.
     *
     * @throws ValidationException
     */
    public function store(ConfirmPasswordRequest $request): RedirectResponse
    {
        if (! Hash::check($request->validated('password'), $request->user()->password)) {
            throw ValidationException::withMessages([
                'password' => 'Kata sandi yang Anda masukkan salah.',
            ]);
        }

        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->intended(route('dashboard'))
            ->with('toast', Toast::success('Kata sandi terkonfirmasi.'));
    }
}
