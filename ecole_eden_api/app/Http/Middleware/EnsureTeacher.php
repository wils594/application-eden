<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTeacher
{
    public function handle(Request $request, Closure $next): Response
    {
        $teacher = Auth::guard('teacher');

        if (!$teacher->check()) {
            return redirect()->route('teacher.login');
        }

        if ($teacher->user()->role !== 'teacher') {
            abort(403, 'Accès réservé aux enseignants.');
        }

        return $next($request);
    }
}
