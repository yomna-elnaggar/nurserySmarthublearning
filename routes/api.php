<?php

use App\Http\Controllers\Api\AssessmentController;
use App\Http\Controllers\Api\auth\ParentLoginController;
use App\Http\Controllers\Api\auth\TeacherLoginController;
use App\Http\Controllers\Api\parentApp\AttendanceController;
use App\Http\Controllers\Api\parentApp\FoodMenuController as parentFoodMenu;
use App\Http\Controllers\Api\parentApp\GalleryController as parentGallery;
use App\Http\Controllers\Api\parentApp\HomeController;
use App\Http\Controllers\Api\parentApp\PChatController;
use App\Http\Controllers\Api\parentApp\ReportController as parentReport;
use App\Http\Controllers\Api\parentApp\SidBarController;
use App\Http\Controllers\Api\teacherApp\AttendancesController;
use App\Http\Controllers\Api\teacherApp\BirthdayController;
use App\Http\Controllers\Api\teacherApp\ChatController;
use App\Http\Controllers\Api\teacherApp\FoodMenuController;
use App\Http\Controllers\Api\teacherApp\GalleryController;
use App\Http\Controllers\Api\teacherApp\GeneralInfoController;
use App\Http\Controllers\Api\teacherApp\KidAttendanceController;
use App\Http\Controllers\Api\teacherApp\KidController;
use App\Http\Controllers\Api\teacherApp\LeaveController;
use App\Http\Controllers\Api\teacherApp\ReportController;
use App\Http\Controllers\Api\teacherApp\ShceduleController;
use App\Http\Controllers\Api\teacherApp\SubjectController;
use App\Http\Controllers\Api\WelcomeController;
use App\Models\FoodMenu;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NotificationController;




/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('teacherLogin', [TeacherLoginController::class,'login']);
Route::post('teacherVerificationCode', [TeacherLoginController::class,'verificationCode']);
Route::post('ParentLogin', [ParentLoginController::class,'login']);
Route::post('verificationCode', [ParentLoginController::class,'verificationCode']);


Route::middleware(['auth:sanctum','teacher.guard'])->group(function () {
    Route::get('/index', [TeacherLoginController::class, 'index']);
    // ================== Check ===================
    Route::post('/check-in', [AttendancesController::class, 'checkIn']);
    Route::post('/check-out', [AttendancesController::class, 'checkOut']);
    // ================== Gallery ===================
    Route::get('/gallery', [GalleryController::class, 'index']);
    Route::get('/gallery/classroom', [GalleryController::class, 'classroom']);
    Route::post('/gallery/store', [GalleryController::class, 'store']);
    Route::get('/gallery/media', [GalleryController::class, 'show']);
    Route::post('/gallery/storeMedia', [GalleryController::class, 'storeMedia']);
    // ================== Kid Attendance ===================
    Route::get('/attendance', [KidAttendanceController::class, 'index']);
    Route::get('/attendance/KidAttendance', [KidAttendanceController::class, 'KidAttendance']);
    Route::post('/attendance/store', [KidAttendanceController::class, 'store']);
    // ================== Food Menu ===================
    Route::get('/foodMenu', [FoodMenuController::class, 'index']);
    Route::get('/foodMenu/medication', [FoodMenuController::class, 'medication']);
    // ================== Birthday ===================
    Route::get('/birthdays', [BirthdayController::class, 'getUpcomingBirthdays']);
    // ================== Subject ===================
    Route::get('/Subjects', [SubjectController::class, 'Subjects']);
    Route::get('/schedule', [SubjectController::class, 'schedule']);
    // ================== Kids ===================
    Route::get('/classrooms', [KidController::class, 'index']);
    Route::get('/classrooms/classroomKid', [KidController::class, 'classroomKid']);
    Route::get('/classrooms/kidProfile', [KidController::class, 'kidProfile']);
    // ================== Reports ===================
    Route::get('/reports', [ReportController::class, 'index']);
    Route::post('/reports/store', [ReportController::class, 'store']);
    Route::get('/reports/show', [ReportController::class, 'show']);
    // ================== Leaves ===================
    Route::get('/leaves', [LeaveController::class, 'index']);
    Route::post('/leaves/store', [LeaveController::class, 'store']);
    Route::post('/leaves/update', [LeaveController::class, 'update']);
    Route::post('/leaves/cancel', [LeaveController::class, 'cancel']);
    // ================== General Information ===================
    Route::get('/GeneralInfo', [GeneralInfoController::class, 'GeneralInfo']);
    Route::get('/Policy', [GeneralInfoController::class, 'Policy']);
    Route::post('/ContactUs', [GeneralInfoController::class, 'ContactUs']);
    // ================== Chats===================
    Route::get('/chats', [ChatController::class, 'index']);
    Route::post('/chats/store', [ChatController::class, 'store']);
    Route::get('/chats/getMessages', [ChatController::class, 'getMessages']);
    Route::post('/chats/sendMessage', [ChatController::class, 'sendMessage']);
    Route::post('/chats/deleteMessage', [ChatController::class, 'deleteMessage']);

    // ================== Assessment ===================
    Route::get('/assessment/details', [AssessmentController::class, 'assessmentDetails']);
    Route::post('/assessment/store', [AssessmentController::class, 'store']);
    Route::get('/assessment/show', [AssessmentController::class, 'show']);
  	Route::get('/assessment/kid-assessment', [AssessmentController::class, 'kidAssessment']);
  	Route::post('/assessment/delete-image', [AssessmentController::class, 'deleteAssessmentImage']);
  
  	// ================== app notifications ===================
    Route::get('/teacher-app/notifications', [NotificationController::class, 'teacherNotification']);



    // ================== Logout===================
    Route::post('teacherLogout',[TeacherLoginController::class,'logout']);

});
Route::middleware(['auth:sanctum','parent.guard'])->group(function () {
    // ================== home===================
    Route::get('home',[HomeController::class,'kid']);
    Route::get('parent/schedule', [HomeController::class, 'schedule']);
    // ================== Food Menu ===================
    Route::get('parent/foodMenu', [parentFoodMenu::class, 'index']);
    // ================== Attendance ===================
    Route::get('parent/attendance', [AttendanceController::class, 'getAttendance']);
    // ================== Gallery ===================
    Route::get('parent/gallery', [parentGallery::class, 'index']);
    // ================== Report ===================
    Route::get('parent/reports', [parentReport::class, 'index']);
    // ================== General Information ===================
    Route::get('parent/GeneralInfo', [GeneralInfoController::class, 'GeneralInfo']);
    Route::get('parent/Policy', [GeneralInfoController::class, 'Policy']);
    Route::post('parent/ContactUs', [GeneralInfoController::class, 'ContactUs']);
    // ================== SidBar ===================
    Route::get('parent/switch-user', [SidBarController::class, 'switch']);
    Route::get('parent/Subjects', [SidBarController::class, 'Subjects']);
    // ================== Chats===================
    Route::get('parent/chats', [PChatController::class, 'index']);
    Route::post('parent/chats/store', [PChatController::class, 'store']);
    Route::get('parent/chats/getMessages', [PChatController::class, 'getMessages']);
    Route::post('parent/chats/sendMessage', [PChatController::class, 'sendMessage']);
    Route::post('parent/chats/deleteMessage', [PChatController::class, 'deleteMessage']);
  
   // ================== Assessment ===================
    Route::get('/assessment/par-show', [AssessmentController::class, 'show']);
  	Route::get('/assessment/parKid-assessment', [AssessmentController::class, 'parKidAssessment']);
  
   // ================== app notifications ===================
    Route::get('/parent-app/notifications', [NotificationController::class, 'parentNotification']);

  
    // ================== Logout===================
    Route::post('parentLogout',[ParentLoginController::class,'logout']);
});

Route::post('/store', [TeacherLoginController::class, 'store']);



// test
