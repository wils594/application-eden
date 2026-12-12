<?php
namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class GradeController extends Controller
{
    /**
     * Afficher la page commune de saisie et de consultation des notes.
     */
    
public function index()
{
    // L'administration voit toutes les notes, quel que soit leur auteur.
    $grades = Grade::with(['student', 'enteredBy'])
        ->latest()
        ->paginate(15);

    $students = Student::orderBy('last_name')
        ->orderBy('first_name')
        ->get();

    return view('admin.notes.index', [
        'grades' => $grades,
        'students' => $students,
        'formAction' => route('admin.notes.store'),
        'backUrl' => url('/admin'),
        'pageSubtitle' => 'École Eden — Administration',
    ]);
}


    /**
     * Enregistrer une note saisie par un enseignant.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'subject' => ['required', 'string', 'max:100'],
            'grade' => ['required', 'numeric', 'min:0', 'max:20'],
            'coefficient' => ['required', 'numeric', 'gt:0', 'max:20'],
            'term' => ['required', 'string', 'max:50'],
            'school_year' => ['required', 'string', 'max:20'],
            'scan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $teacher = Auth::guard('teacher')->user();

        // Vérification de sécurité : l'élève doit appartenir
        // à une classe attribuée à cet enseignant.
        $hasAccess = $teacher->schoolClasses()
            ->whereHas('students', function ($query) use ($validated) {
                $query->where('students.id', $validated['student_id']);
            })
            ->exists();

        if (!$hasAccess) {
            throw ValidationException::withMessages([
                'student_id' => 'Vous ne pouvez saisir une note que pour un élève de vos classes.',
            ]);
        }

        $scanPath = $request->file('scan')
            ?->store('scans-notes', 'local');

        Grade::create([
            'student_id' => $validated['student_id'],
            'subject' => $validated['subject'],
            'grade' => $validated['grade'],
            'coefficient' => $validated['coefficient'],
            'term' => $validated['term'],
            'school_year' => $validated['school_year'],
            'scan_path' => $scanPath,
            'entered_by' => $teacher->id,
            'status' => 'draft',
        ]);

        return redirect()
            ->route('teacher.notes.index')
            ->with('success', 'Note enregistrée avec succès.');
    }
}
