<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\RegisterUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected RegisterUser $registerUser
    ) {}

    /**
     * Show the registration form.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->registerUser->execute(
            name: (string) $data['name'],
            email: (string) $data['email'],
            password: (string) $data['password'],
        );

        return redirect()->route('login')
            ->with('toast', Toast::success('Registrasi berhasil. Silakan cek email untuk verifikasi.'));
    }
}
