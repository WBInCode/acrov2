<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\DashboardController;

Route::view('/login', 'auth')->middleware('guest')->name('login');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/public/schedule', [HomeController::class, 'publicSchedule'])->name('public.schedule');

// Public legal pages (dynamiczne z fallback do statycznych)
Route::get('/regulamin', [LegalController::class, 'terms'])->name('terms');
Route::get('/polityka-prywatnosci', [LegalController::class, 'privacy'])->name('privacy');

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:3,1');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::post('/password/forgot', [App\Http\Controllers\ForgotPasswordController::class, 'sendResetLinkEmail']);
Route::post('/password/validate', [App\Http\Controllers\ForgotPasswordController::class, 'validateToken']);
Route::post('/password/complete', [App\Http\Controllers\ForgotPasswordController::class, 'reset']);

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::view('/attendance', 'attendance')->name('attendance');
    Route::view('/my-attendance', 'my-attendance')->name('my-attendance');
    Route::get('/schedule', [App\Http\Controllers\ScheduleController::class, 'index'])->name('schedule');
    Route::view('/payments', 'payments')->name('payments');
    Route::view('/messages', 'messages')->name('messages');
    Route::get('/documents', [App\Http\Controllers\DocumentsController::class, 'index'])->name('documents');
    Route::get('/profile/{id}', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
    Route::get('/children', [App\Http\Controllers\ChildrenController::class, 'index'])->name('children');
    Route::get('/admin/children', [App\Http\Controllers\ChildrenController::class, 'adminIndex'])->name('admin.children');
    Route::get('/admin/children/{id}', [App\Http\Controllers\ChildrenController::class, 'adminShow'])->name('admin.children.show');
    Route::get('/admin/parents', [App\Http\Controllers\ParentsController::class, 'index'])->name('admin.parents');
    // Approvals & API
    Route::get('/approvals', [App\Http\Controllers\ApprovalsController::class, 'index'])->name('approvals');
    Route::prefix('api')->group(function () {
        // Approvals
        Route::get('/approvals', [App\Http\Controllers\ApprovalsController::class, 'getPending']);
        Route::get('/approvals/active', [App\Http\Controllers\ApprovalsController::class, 'getActive']);
        Route::post('/approvals/{id}/approve', [App\Http\Controllers\ApprovalsController::class, 'approve']);
        Route::post('/approvals/{id}/reject', [App\Http\Controllers\ApprovalsController::class, 'reject']);
        Route::post('/approvals/{id}/role', [App\Http\Controllers\ApprovalsController::class, 'updateRole']);
        Route::post('/approvals/create', [App\Http\Controllers\ApprovalsController::class, 'createUser']);

        // Parents
        Route::get('/parents', [App\Http\Controllers\ParentsController::class, 'list']);
        
        // Schedule / Sessions
        Route::get('/sessions', [App\Http\Controllers\ScheduleController::class, 'getSessions']);
        Route::get('/mysessions', [App\Http\Controllers\ScheduleController::class, 'getMySessions']);
        Route::post('/sessions', [App\Http\Controllers\ScheduleController::class, 'store']);
        Route::delete('/sessions/{id}', [App\Http\Controllers\ScheduleController::class, 'destroy']);
        
        // Class Types (activity types like "Akrobatyka", "Balet")
        Route::get('/class-types', [App\Http\Controllers\ClassTypesController::class, 'index']);
        Route::post('/class-types', [App\Http\Controllers\ClassTypesController::class, 'store']);
        Route::put('/class-types/{id}', [App\Http\Controllers\ClassTypesController::class, 'update']);
        Route::delete('/class-types/{id}', [App\Http\Controllers\ClassTypesController::class, 'destroy']);
        
        // Groups (specific training groups within a class type)
        Route::get('/groups', [App\Http\Controllers\GroupsController::class, 'index']);
        Route::post('/groups', [App\Http\Controllers\GroupsController::class, 'store']);
        Route::put('/groups/{id}', [App\Http\Controllers\GroupsController::class, 'update']);
        Route::delete('/groups/{id}', [App\Http\Controllers\GroupsController::class, 'destroy']);
        
        // Group Coaches
        Route::get('/groups/{id}/coaches', [App\Http\Controllers\GroupsController::class, 'getCoaches']);
        Route::post('/groups/{id}/coaches', [App\Http\Controllers\GroupsController::class, 'addCoach']);
        Route::delete('/groups/{id}/coaches/{uid}', [App\Http\Controllers\GroupsController::class, 'removeCoach']);
        
        // Group Members (Enrollments)
        Route::get('/groups/{id}/members', [App\Http\Controllers\GroupsController::class, 'getMembers']);
        Route::post('/groups/{id}/members', [App\Http\Controllers\GroupsController::class, 'addMember']);
        Route::delete('/groups/{id}/members/{aid}', [App\Http\Controllers\GroupsController::class, 'removeMember']);
        
        // Users listing
        Route::get('/users', [App\Http\Controllers\UsersController::class, 'index']);
        
        // Settings
        Route::get('/settings', [App\Http\Controllers\SettingsController::class, 'get']);
        Route::post('/settings', [App\Http\Controllers\SettingsController::class, 'save']);
        Route::post('/settings/profile', [App\Http\Controllers\SettingsController::class, 'save']);
        Route::post('/settings/password', [App\Http\Controllers\SettingsController::class, 'changePassword']);
        
        // Attendance
        Route::get('/attendance/sessions', [App\Http\Controllers\AttendanceController::class, 'getSessions']);
        Route::get('/attendance/sessions/{id}/participants', [App\Http\Controllers\AttendanceController::class, 'getParticipants']);
        Route::post('/attendance/sessions/{id}', [App\Http\Controllers\AttendanceController::class, 'saveAttendance']);
        Route::post('/attendance/checkins/set', [App\Http\Controllers\AttendanceController::class, 'setAttendance']);
        Route::get('/attendance/my-stats', [App\Http\Controllers\AttendanceController::class, 'getMyStats']);
        Route::get('/attendance/my-history/{groupId}', [App\Http\Controllers\AttendanceController::class, 'getMyHistory']);
        
        // Messages
        Route::get('/messages', [App\Http\Controllers\MessagesController::class, 'index']);
        Route::post('/messages', [App\Http\Controllers\MessagesController::class, 'send']);
        Route::post('/messages/broadcast', [App\Http\Controllers\MessagesController::class, 'broadcast']);
        Route::get('/messages/recipients', [App\Http\Controllers\MessagesController::class, 'getRecipients']);
        Route::get('/messages/groups', [App\Http\Controllers\MessagesController::class, 'getGroups']);
        Route::get('/messages/{id}', [App\Http\Controllers\MessagesController::class, 'show'])->where('id', '[0-9]+');
        Route::patch('/messages/{id}/read', [App\Http\Controllers\MessagesController::class, 'markAsRead']);
        Route::delete('/messages/{id}', [App\Http\Controllers\MessagesController::class, 'destroy']);
        
        // Payments
        Route::get('/payments/confirmations', [App\Http\Controllers\PaymentsController::class, 'getConfirmations']);
        Route::post('/payments/confirmations', [App\Http\Controllers\PaymentsController::class, 'uploadConfirmation']);
        Route::post('/payments/confirmations/{id}/approve', [App\Http\Controllers\PaymentsController::class, 'approveConfirmation']);
        Route::post('/payments/confirmations/{id}/reject', [App\Http\Controllers\PaymentsController::class, 'rejectConfirmation']);
        Route::get('/payments/balance', [App\Http\Controllers\PaymentsController::class, 'getBalance']);
        Route::get('/payments/history', [App\Http\Controllers\PaymentsController::class, 'getHistory']);
        Route::get('/payments/all-history', [App\Http\Controllers\PaymentsController::class, 'getAllHistory']);
        Route::post('/payments/topup', [App\Http\Controllers\PaymentsController::class, 'topUp']);

        // Generated payments (admin per-user)
        Route::get('/payments/generated', [App\Http\Controllers\PaymentsController::class, 'getGenerated']);
        Route::post('/payments/generate', [App\Http\Controllers\PaymentsController::class, 'generate']);
        Route::post('/payments/generate-bulk', [App\Http\Controllers\PaymentsController::class, 'generateBulk']);
        Route::post('/payments/generated/{id}/paid', [App\Http\Controllers\PaymentsController::class, 'markPaid']);
        Route::delete('/payments/generated/{id}', [App\Http\Controllers\PaymentsController::class, 'deleteGenerated']);
        Route::get('/payments/users-with-groups', [App\Http\Controllers\PaymentsController::class, 'getUsersWithGroups']);

        // Documents / Formalności
        Route::get('/documents', [App\Http\Controllers\DocumentsController::class, 'list']);
        Route::get('/documents/{id}/download', [App\Http\Controllers\DocumentsController::class, 'download']);
        Route::post('/documents/{id}/submit', [App\Http\Controllers\DocumentsController::class, 'submit']);
        Route::delete('/documents/{id}/withdraw', [App\Http\Controllers\DocumentsController::class, 'withdraw']);
        Route::get('/documents/admin', [App\Http\Controllers\DocumentsController::class, 'adminList']);
        Route::post('/documents/admin', [App\Http\Controllers\DocumentsController::class, 'store']);
        Route::put('/documents/admin/{id}', [App\Http\Controllers\DocumentsController::class, 'update']);
        Route::delete('/documents/admin/{id}', [App\Http\Controllers\DocumentsController::class, 'destroy']);
        Route::get('/documents/{id}/submissions', [App\Http\Controllers\DocumentsController::class, 'submissions']);
        Route::post('/documents/submissions/{id}/review', [App\Http\Controllers\DocumentsController::class, 'reviewSubmission']);
        Route::get('/documents/submissions/{id}/download', [App\Http\Controllers\DocumentsController::class, 'downloadSubmission']);

        // Profile
        Route::get('/profile/{id}', [App\Http\Controllers\ProfileController::class, 'getData']);

        // Children
        Route::get('/children', [App\Http\Controllers\ChildrenController::class, 'list']);
        Route::post('/children', [App\Http\Controllers\ChildrenController::class, 'store']);
        Route::put('/children/{id}', [App\Http\Controllers\ChildrenController::class, 'update']);
        Route::delete('/children/{id}', [App\Http\Controllers\ChildrenController::class, 'destroy']);
        Route::get('/children/admin', [App\Http\Controllers\ChildrenController::class, 'adminList']);
        Route::get('/children/admin/{id}', [App\Http\Controllers\ChildrenController::class, 'adminGetChild']);
        Route::post('/children/admin', [App\Http\Controllers\ChildrenController::class, 'adminStore']);
        Route::put('/children/admin/{id}', [App\Http\Controllers\ChildrenController::class, 'adminUpdate']);
        Route::post('/children/admin/{id}/deactivate', [App\Http\Controllers\ChildrenController::class, 'deactivate']);
        Route::delete('/children/admin/{id}', [App\Http\Controllers\ChildrenController::class, 'adminDestroy']);
        Route::post('/children/{id}/enroll', [App\Http\Controllers\ChildrenController::class, 'enroll']);
        Route::delete('/children/{id}/enrollments/{eid}', [App\Http\Controllers\ChildrenController::class, 'unenroll']);
    });

    Route::view('/class-types', 'class-types-management')->name('class-types');
    Route::view('/groups', 'groups')->name('groups');
    Route::view('/settings', 'settings')->name('settings');
    
    // Legal pages editing (admin only)
    Route::get('/legal-edit', [LegalController::class, 'editIndex'])->name('legal-edit');
    Route::prefix('api')->group(function () {
        Route::get('/legal/{slug}', [LegalController::class, 'getPage']);
        Route::put('/legal/{slug}', [LegalController::class, 'savePage']);
    });
});

