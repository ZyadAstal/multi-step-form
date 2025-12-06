<?php

namespace App\Http\Controllers;

use App\Models\UserForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userForm = UserForm::where('user_id', Auth::id())->first();

        return view('dashboard', compact('userForm'));
    }
}
