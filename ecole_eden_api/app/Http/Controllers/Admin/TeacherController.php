<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = User::where('role', 'teacher')
            ->with('schoolClasses')
            ->orderBy('name')
            ->get();

        $classes = SchoolClass::where('is_active', true)
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        return view('admin.teachers.index', compact('teachers', 'classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'school_classes' => ['required', 'array', 'min:1'],
            'school_classes.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('school_classes', 'id')
                    ->where('is_active', true),
            ],
        ], [
            'school_classes.required' => 'Sélectionnez au moins une classe.',
            'school_classes.min' => 'Sélectionnez au moins une classe.',
            'school_classes.*.exists' => 'Une classe sélectionnée est invalide ou inactive.',
        ]);

        $code = str_pad(
            (string) random_int(0, 999999),
            6,
            '0',
            STR_PAD_LEFT
        );

        $teacher = DB::transaction(function () use ($validated, $code) {
            $teacher = User::create([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'password' => $code,
                'role' => 'teacher',
            ]);

            $teacher->schoolClasses()->attach($validated['school_classes']);

            return $teacher;
        });

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Compte enseignant créé avec succès.')
            ->with('created_teacher_name', $teacher->name)
            ->with('created_teacher_phone', $teacher->phone)
            ->with('created_teacher_code', $code);
    }
}
