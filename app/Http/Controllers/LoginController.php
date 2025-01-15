<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create(): RedirectResponse
    {
        Auth::login(User::first());

        return redirect()
            ->back();
    }
}
