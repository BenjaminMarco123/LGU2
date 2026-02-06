<?php



use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TwoFactorController;
use App\Http\Middleware\Verify2FAMiddleware;
use Illuminate\Support\Facades\Mail;




/*
|--------------------------------------------------------------------------
| Dashboard & Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth',Verify2FAMiddleware::class])->group(function(){
    Route::get('/two-factor', [TwoFactorController::class, 'index'])->name('two-factor.index');
    Route::post('/two-factor', [TwoFactorController::class, 'verify'])->name('two-factor.verify');
});
Route::middleware(['auth'])->group(function () {
   
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');


    Route::get('/CommitteeMembers', [MemberController::class, 'member'])->name('committee.members');
    Route::get('/committee-members/filter', [MemberController::class, 'filter']);
    Route::get('/api/council-members', [MemberController::class, 'index']);
    Route::post('/api/council-members', [MemberController::class, 'store']);
    Route::get('/api/council-members/{id}', [MemberController::class, 'show']);
    Route::put('/api/council-members/{id}', [MemberController::class, 'update']);
    Route::delete('/api/council-members/{id}', [MemberController::class, 'destroy']);
    Route::post('/api/council-members/{id}/restore', [MemberController::class, 'restore']);
    Route::delete('/api/council-members/{id}/force', [MemberController::class, 'forceDelete']);
    Route::post('/api/upload-photo', [MemberController::class, 'uploadPhoto']);


    Route::get('/schedules', [ScheduleController::class, 'schedules'])->name('schedules');
    Route::post('/meetings', [ScheduleController::class, 'store'])->name('meetings.store');
    Route::get('/members/district/{district}', [ScheduleController::class, 'getMembersByDistrict']);
    Route::get('/meetings/date/{date}', [ScheduleController::class, 'getMeetingsByDate']);
    Route::put('/meetings/{meeting}/attendance', [ScheduleController::class, 'updateMemberAttendance']);
    Route::get('/meetings/{id}/view', [ScheduleController::class, 'view'])->name('meetings.view');



    Route::get('/reports', [ReportController::class, 'reports'])->name('reports');
    Route::get('/test/connection', [ReportController::class, 'testGeminiConnection']);

});

// Authentication
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Welcome Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('welcome');
