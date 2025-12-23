<?php


use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\TeacherApprovalController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\ProcessStudentController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\UpdateAllUsers;
use App\Http\Controllers\Course\ActivityCourse\AnswerActivityController;
use App\Http\Controllers\Course\ActivityCourse\CreateActivityController;
use App\Http\Controllers\Course\ActivityCourse\ProcessActivityController;
use App\Http\Controllers\Course\ClassCourse\CreateClassController;
use App\Http\Controllers\Course\ClassCourse\ProcessClassController;
use App\Http\Controllers\Course\CreateCourseController;
use App\Http\Controllers\Course\ProcessCourseController;
use App\Http\Controllers\Matter\MatterController;
use App\Http\Controllers\TeacherAuth\ProcessTeacherController;
use App\Http\Controllers\TeacherAuth\RegisteredTeacherUser;
use App\Http\Controllers\TeacherAuth\TeacherApproved;
use App\Http\Controllers\TeacherAuth\TeacherAuthController;
use App\Http\Controllers\TeacherAuth\TeacherVacancyController;
use App\Http\Controllers\Vacancy\VacancyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
    =============================================
    ÁREA DE ACESSO PARA QUALQUER AUTENTICAÇÃO
    =============================================
 */
Route::prefix('student')->group(function () {
    Route::post('/register', [RegisteredUserController::class, 'store']); // FOI
    Route::post('/login', [AuthenticatedSessionController::class, 'store']); // FOI
});

Route::prefix('teacher')->group(function () {
    Route::post('/createUser', [RegisteredTeacherUser::class, 'store']); // FOI
    Route::post('/login', [TeacherAuthController::class, 'login']); // FOI
    Route::post('/teacherConfidential/login', [TeacherApproved::class, 'login']); // FOI
});

Route::prefix('admin')->group(function () {
    Route::post('/', [AdminAuthController::class, 'store']); // FOI
    Route::post('/login', [AdminAuthController::class, 'login']); // FOI
});



Route::middleware(['auth:sanctum'])->group(function () {

    /*
        =============================================
        QUALQUER USUÁRIO LOGADO PODE TER ACESSO A ESSAS REQUISIÇÕES
        =============================================
    */

    Route::get('/user', fn(Request $r) => $r->user());  // FOI

    Route::patch('/user/password', [UpdateAllUsers::class, 'password']);

    Route::prefix('course')->group(function () {
        Route::get('/allVisible', [ProcessCourseController::class, 'showAllTrue']); // FOI
        Route::get('/{public_id_course}', [ProcessCourseController::class, 'getClassesAndActivity']); // FOI
        Route::get('/{id_course}/class/{public_id_class}', [ProcessClassController::class, 'showId']); // FOI
        Route::get('/{id_course}/activity/{public_id_activity}', [ProcessActivityController::class, 'showId']); // FOI
        Route::get('/search', [ProcessCourseController::class, 'search']);
        Route::post('/courseByTeacher', [ProcessCourseController::class, 'courseByTeacher']);
    });

        Route::post('/logout', [LogoutController::class, 'destroy']);

        Route::prefix('student')->group(function () {
            Route::post('/{public_id_course}/enrollCourse', [ProcessStudentController::class, 'relStudentCourse']);
            Route::post('/answerActivity', [AnswerActivityController::class, 'store']);
            Route::get('/{public_id_student}', [AnswerActivityController::class, 'dashboard']);
        });

        /*
        =============================================
        APENAS PARA ADMIN E PROFESSORES UTILIZAREM
        =============================================
        */

    Route::middleware(['auth:sanctum', 'role:ROLE_TEACHER,ROLE_ADMIN'])
        ->prefix('course')->group(function () {

            Route::post('/', [CreateCourseController::class, 'store']);
            Route::patch('/{public_id_course}', [ProcessCourseController::class, 'update']);
            Route::delete('/{public_id_course}', [ProcessCourseController::class, 'destroy']);

            Route::post('/class', [CreateClassController::class, 'store']);
            Route::patch('/{id_course}/class/{public_id_class}', [ProcessClassController::class, 'update']);
            Route::delete('/{id_course}/class/{public_id_class}', [ProcessClassController::class, 'destroy']);

            Route::post('/activity', [CreateActivityController::class, 'store']);
            Route::patch('/{id_course}/activity/{public_id_activity}', [ProcessActivityController::class, 'update']);
            Route::delete('/{id_course}/activity/{public_id_activity}', [ProcessActivityController::class, 'destroy']);

            Route::get('/', [ProcessCourseController::class, 'showAll']);
        });


        /*
        =============================================
        APENAS PARA ADMINS E PROFESSORES NÃO APROVADOS UTILIZAREM
        =============================================
        */


    Route::middleware(['auth:sanctum', 'role:ROLE_TEACHER,ROLE_ADMIN'])

        ->prefix('vacancies')->group(function () {
            Route::get('/{public_id_vac}', [VacancyController::class, 'showId']);

        })

        ->prefix('teacher')->group(function () {

            Route::post('/vacancies', [TeacherVacancyController::class, 'store']);
            Route::get('/vacancies', [VacancyController::class, 'showAll']);
        });


        /*
        =============================================
        APENAS PARA ADMINS UTILIZAREM
        =============================================
        */

    Route::middleware(['auth:admin', 'role:ROLE_ADMIN'])
        ->group(function () {

            Route::prefix('matter')->group(function () {
                Route::post('/', [MatterController::class, 'store']);
            });

            Route::prefix('vacancies')->group(function () {
                Route::post('/', [VacancyController::class, 'store']);
                Route::get('/teacher/{public_id_teacher}', [TeacherVacancyController::class, 'showId']);
                Route::patch('/{public_id_vac}', [VacancyController::class, 'update']);

            });

            Route::prefix('student')->group(function () {
                Route::get('/all', [ProcessStudentController::class, 'countStudent']);
            });

            Route::prefix('teacher')->group(function () {
                Route::patch('/{public_id_teacher}/approve', [TeacherApprovalController::class, 'approve']);
                Route::patch('/{public_id_teacher}/reject', [TeacherApprovalController::class, 'reject']);
                Route::get('/all', [ProcessTeacherController::class, 'countTeachersApproved']);
            });
        });



});

require __DIR__.'/auth.php';





