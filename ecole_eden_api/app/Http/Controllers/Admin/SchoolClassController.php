<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::withCount('students')
            ->orderByDesc('school_year')
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        $totalClasses = SchoolClass::count();
        $classesActives = SchoolClass::where('is_active', true)->count();
        $totalEleves = Student::count();
        $elevesSansClasse = Student::whereNull('class_id')->count();

        $students = Student::whereNull('class_id')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('admin.classes.index', compact(
            'classes',
            'totalClasses',
            'classesActives',
            'totalEleves',
            'elevesSansClasse',
            'students'
        ));
    }

    public function show(SchoolClass $schoolClass)
{
    $schoolClass->load([
        'students' => function ($query) {
            $query->orderBy('last_name')
                  ->orderBy('first_name');
        }
    ]);

    $schoolClass->loadCount('students');

    $placesDisponibles = max(
        0,
        $schoolClass->capacity - $schoolClass->students_count
    );

    return view('admin.classes.show', compact(
        'schoolClass',
        'placesDisponibles'
    ));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'level' => ['required', Rule::in(['6e', '5e', '4e', '3e'])],
            'school_year' => ['required', 'regex:/^\d{4}-\d{4}$/'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $exists = SchoolClass::where('name', $validated['name'])
            ->where('school_year', $validated['school_year'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'Cette classe existe déjà pour cette année scolaire.'
                ]);
        }

        SchoolClass::create($validated + ['is_active' => true]);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'La classe a été créée avec succès.');
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'level' => ['required', Rule::in(['6e', '5e', '4e', '3e'])],
            'school_year' => ['required', 'regex:/^\d{4}-\d{4}$/'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $exists = SchoolClass::where('name', $validated['name'])
            ->where('school_year', $validated['school_year'])
            ->where('id', '!=', $schoolClass->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'Une autre classe porte déjà ce nom pour cette année.'
                ]);
        }

        if ($validated['capacity'] < $schoolClass->students()->count()) {
            return back()->withErrors([
                'capacity' => 'La capacité ne peut pas être inférieure au nombre actuel d’élèves.'
            ]);
        }

        $schoolClass->update($validated);

        // Garder les anciennes colonnes synchronisées
        $schoolClass->students()->update([
            'class_name' => $validated['name'],
            'school_year' => $validated['school_year'],
        ]);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'La classe a été mise à jour.');
    }

    public function toggle(SchoolClass $schoolClass)
    {
        $schoolClass->update([
            'is_active' => !$schoolClass->is_active,
        ]);

        return back()->with(
            'success',
            'Le statut de la classe a été modifié.'
        );
    }

    public function assignStudent(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
        ]);

        if (!$schoolClass->is_active) {
            return back()->withErrors([
                'student_id' => 'Impossible d’inscrire un élève dans une classe inactive.'
            ]);
        }

        $student = Student::findOrFail($validated['student_id']);

        if ($student->class_id !== null) {
            return back()->withErrors([
                'student_id' => 'Cet élève appartient déjà à une classe.'
            ]);
        }

        if ($schoolClass->students()->count() >= $schoolClass->capacity) {
            return back()->withErrors([
                'student_id' => 'La capacité maximale de cette classe est atteinte.'
            ]);
        }

        $student->update([
            'class_id' => $schoolClass->id,
            'class_name' => $schoolClass->name,
            'school_year' => $schoolClass->school_year,
        ]);

        return back()->with('success', 'L’élève a été affecté à cette classe.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        if ($schoolClass->students()->exists()) {
            return back()->withErrors([
                'class' => 'Cette classe contient encore des élèves. Réaffectez-les avant de la supprimer.'
            ]);
        }

        $schoolClass->delete();

        return back()->with('success', 'La classe a été supprimée.');
    }
}
