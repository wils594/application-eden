<?php
use Illuminate\Support\Facades\Route;
use App\Models\Student;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Grade;

use App\Http\Controllers\StudentController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\ParentStudentController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\BulletinController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ChatController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\TeacherController;

use App\Http\Controllers\Teacher\AuthController as TeacherAuthController;
use App\Http\Controllers\Teacher\GradeController as TeacherGradeController;


// ==========================================
// CONNEXION ADMINISTRATION
// ==========================================

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.submit');


// ==========================================
// PAGE D'ACCUEIL PUBLIQUE
// ==========================================

Route::get('/', function () {
    return view('welcome');
});


// ==========================================
// ROUTES RÉSERVÉES À L'ADMINISTRATION
// ==========================================

Route::middleware(['auth', 'admin'])->group(function () {

    // DÉCONNEXION ADMINISTRATION
    Route::post('/admin/logout', [AuthController::class, 'logout'])
        ->name('admin.logout');


    // TABLEAU DE BORD
    Route::get('/admin', function () {

        $totalEleves = Student::count();
        $totalParents = User::where('role', 'parent')->count();

        $classes = SchoolClass::orderBy('level')
            ->orderBy('name')
            ->get();

        $totalClasses = $classes->count();
        $totalNotes = Grade::count();

        return view('admin.dashboard', compact(
            'totalEleves',
            'totalParents',
            'classes',
            'totalClasses',
            'totalNotes'
        ));

    })->name('admin.dashboard');


    // GESTION DES ÉLÈVES
    Route::get('/admin/eleves', function () {
        $eleves = Student::orderBy('last_name')->get();
        return view('eleves', compact('eleves'));
    })->name('admin.eleves.index');

    Route::get('/admin/eleves/ajouter', function () {
        return view('ajouter-eleve');
    })->name('admin.eleves.create');

    Route::post('/admin/eleves', [StudentController::class, 'store'])
        ->name('admin.eleves.store');


    // GESTION DES CLASSES
    Route::get('/admin/classes', [
        SchoolClassController::class,
        'index'
    ])->name('admin.classes.index');

    Route::get('/admin/classes/{schoolClass}', [
        SchoolClassController::class,
        'show'
    ])->name('admin.classes.show');

    Route::post('/admin/classes', [
        SchoolClassController::class,
        'store'
    ])->name('admin.classes.store');

    Route::put('/admin/classes/{schoolClass}', [
        SchoolClassController::class,
        'update'
    ])->name('admin.classes.update');

    Route::patch('/admin/classes/{schoolClass}/statut', [
        SchoolClassController::class,
        'toggle'
    ])->name('admin.classes.toggle');

    Route::post('/admin/classes/{schoolClass}/eleves', [
        SchoolClassController::class,
        'assignStudent'
    ])->name('admin.classes.assign');

    Route::delete('/admin/classes/{schoolClass}', [
        SchoolClassController::class,
        'destroy'
    ])->name('admin.classes.destroy');


    // GESTION DES ENSEIGNANTS
    Route::get('/admin/enseignants', [TeacherController::class, 'index'])
        ->name('admin.teachers.index');

    Route::post('/admin/enseignants', [TeacherController::class, 'store'])
        ->name('admin.teachers.store');


    // GESTION DES PARENTS
    Route::get('/admin/parents', [ParentController::class, 'index'])
        ->name('admin.parents.index');

    Route::post('/admin/parents', [ParentController::class, 'store'])
        ->name('admin.parents.store');

    Route::get('/admin/parents/associer', [
        ParentStudentController::class,
        'index'
    ])->name('admin.parents.associer');

    Route::post('/admin/parents/associer', [
        ParentStudentController::class,
        'store'
    ])->name('admin.parents.associer.store');


    // GESTION DES NOTES ADMINISTRATION
    Route::get('/admin/notes', [GradeController::class, 'index'])
        ->name('admin.notes.index');

    Route::post('/admin/notes', [GradeController::class, 'store'])
        ->name('admin.notes.store');


    // GESTION DES BULLETINS
    Route::get('/admin/bulletins', [BulletinController::class, 'index'])
        ->name('admin.bulletins.index');

    Route::post('/admin/bulletins/generer', [
        BulletinController::class,
        'generate'
    ])->name('admin.bulletins.generate');

    Route::post('/admin/bulletins/importer', [
        BulletinController::class,
        'upload'
    ])->name('admin.bulletins.upload');

    Route::post('/admin/bulletins/{bulletin}/valider', [
        BulletinController::class,
        'validateBulletin'
    ])->name('admin.bulletins.validate');

    Route::get('/admin/bulletins/{bulletin}/telecharger', [
        BulletinController::class,
        'download'
    ])->name('admin.bulletins.download');

    Route::post('/admin/bulletins/preview', [
        BulletinController::class,
        'preview'
    ])->name('admin.bulletins.preview');


    // GESTION DES ANNONCES
    Route::prefix('admin/annonces')
        ->name('admin.annonces.')
        ->group(function () {

            Route::get('/', [AnnouncementController::class, 'index'])
                ->name('index');

            Route::get('/create', [AnnouncementController::class, 'create'])
                ->name('create');

            Route::post('/', [AnnouncementController::class, 'store'])
                ->name('store');

            Route::delete('/{announcement}', [
                AnnouncementController::class,
                'destroy'
            ])->name('destroy');
        });


    // MESSAGERIE ADMINISTRATION
    Route::get('/admin/messages', [ChatController::class, 'index'])
        ->name('admin.messages.index');

    Route::get('/admin/messages/{conversation}', [
        ChatController::class,
        'show'
    ])->name('admin.messages.show');

    Route::post('/admin/messages/{conversation}/reply', [
        ChatController::class,
        'reply'
    ])->name('admin.messages.reply');

    Route::get('/admin/messages/{conversation}/fetch', [
        ChatController::class,
        'fetchMessages'
    ])->name('admin.messages.fetch');

    Route::get('/admin/messages/{conversation}/audio/{message}', [
    ChatController::class,
    'audio'
    ])->name('admin.messages.audio');

});


// ==========================================
// ESPACE ENSEIGNANT INDÉPENDANT
// ==========================================

Route::prefix('enseignant')
    ->name('teacher.')
    ->group(function () {

        // CONNEXION ENSEIGNANT
        Route::get('/connexion', [
            TeacherAuthController::class,
            'showLogin'
        ])->name('login');

        Route::post('/connexion', [
            TeacherAuthController::class,
            'login'
        ])->middleware('throttle:5,1')
          ->name('login.submit');


        // ROUTES PROTÉGÉES DE L'ENSEIGNANT
        Route::middleware(['auth:teacher', 'teacher'])->group(function () {

            // TABLEAU DE BORD
            Route::get('/', [
                TeacherAuthController::class,
                'dashboard'
            ])->name('dashboard');


            // CONSULTATION ET SAISIE DES NOTES
            Route::get('/notes', [
                TeacherGradeController::class,
                'index'
            ])->name('notes.index');

            Route::post('/notes', [
                TeacherGradeController::class,
                'store'
            ])->name('notes.store');


            // DÉCONNEXION
            Route::post('/deconnexion', [
                TeacherAuthController::class,
                'logout'
            ])->name('logout');

        });

    });
