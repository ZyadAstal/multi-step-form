<?php

namespace App\Http\Controllers;

use App\Models\UserForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MultiStepFormController extends Controller
{
    public function show($step)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/login');
        }

        $userForm = UserForm::where('user_id', $user->id)->first();

        $data = [
            'step1' => [
                'name' => $userForm->name ?? '',
                'email' => $userForm->email ?? '',
            ],
            'step2' => [
                'favorite_color' => $userForm->favorite_color ?? '',
                'hobby' => $userForm->hobby ?? '',
            ],
            'step3' => [
                'notes' => $userForm->notes ?? '',
            ],
        ];

        return view("form.step{$step}", compact('data', 'step', 'userForm'));
    }

    public function store(Request $request, $step)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/login');
        }

        $userForm = UserForm::firstOrCreate(['user_id' => $user->id]);

        if ($step == 1) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
            ]);
            $userForm->update($validated);
        } elseif ($step == 2) {
            $validated = $request->validate([
                'favorite_color' => 'required|string|max:255',
                'hobby' => 'required|string|max:255',
            ]);
            $userForm->update($validated);
        } elseif ($step == 3) {
            $validated = $request->validate([
                'notes' => 'nullable|string',
            ]);
            $userForm->update($validated);

            return redirect()->route('form.completed');
        }

        return redirect()->route('form.show', $step + 1);
    }

    public function completed()
    {
        $userForm = UserForm::where('user_id', Auth::id())->first();

        return view('form.completed', compact('userForm'));
    }
}
