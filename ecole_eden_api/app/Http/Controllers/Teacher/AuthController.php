<?php
namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('teacher.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'phone' => ['required', 'string'],
            'code' => ['required', 'digits:6'],
        ], [
            'phone.required' => 'Veuillez saisir votre numéro de téléphone.',
            'code.required' => 'Veuillez saisir votre code personnel.',
            'code.digits' => 'Le code doit contenir exactement 6 chiffres.',
        ]);

        if (Auth::guard('teacher')->attempt([
            'phone' => $credentials['phone'],
            'password' => $credentials['code'],
            'role' => 'teacher',
        ])) {
            $request->session()->regenerate();

            return redirect()->route('teacher.dashboard');
        }

        return back()
            ->withErrors([
                'phone' => 'Numéro de téléphone ou code personnel incorrect.',
            ])
            ->onlyInput('phone');
    }

    public function dashboard(): View
    {
        $teacher = Auth::guard('teacher')->user();

        $classes = $teacher->schoolClasses()
            ->withCount('students')
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        return view('teacher.dashboard', compact('teacher', 'classes'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('teacher')->logout();

        // On conserve la session de l'administrateur.
        $request->session()->regenerateToken();

        return redirect()->route('teacher.login');
    }
}
