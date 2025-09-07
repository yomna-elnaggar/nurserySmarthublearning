<?php

use App\Http\Controllers\dashboard\AccademicController;

use App\Http\Controllers\dashboard\BirthdayController;
use App\Http\Controllers\dashboard\calender\HolidayController;
use App\Http\Controllers\dashboard\calender\ShceduleController;
use App\Http\Controllers\dashboard\ClassesController;

use App\Http\Controllers\dashboard\assessment\AssessmentController;

use App\Http\Controllers\dashboard\ClassRoomController;
use App\Http\Controllers\dashboard\classrooms\ClassRoomsController;
use App\Http\Controllers\dashboard\EventController;
use App\Http\Controllers\dashboard\financials\ExpensesController;
// use App\Http\Controllers\dashboard\calender\HolidayController;
use App\Http\Controllers\dashboard\financials\InvoiceController;
use App\Http\Controllers\dashboard\financials\OverviewController;
use App\Http\Controllers\dashboard\foodMenu\FoodMenuController;
use App\Http\Controllers\dashboard\foodMenu\MedicationController;
use App\Http\Controllers\dashboard\ForgotPasswordController;
use App\Http\Controllers\dashboard\GalleryController;
use App\Http\Controllers\dashboard\groups\GroupsController;
use App\Http\Controllers\dashboard\kid\FolderController;
use App\Http\Controllers\dashboard\kid\KidAttendanceController;
use App\Http\Controllers\dashboard\kid\KidController;
use App\Http\Controllers\dashboard\kid\KidFilesController;
use App\Http\Controllers\dashboard\kid\KidInvoiceController;
use App\Http\Controllers\dashboard\kid\KidNoteController;
use App\Http\Controllers\dashboard\LeaveTypeController;
use App\Http\Controllers\dashboard\messages\ChatController;
use App\Http\Controllers\dashboard\messages\NotificationController;
use App\Http\Controllers\dashboard\ParentController;
use App\Http\Controllers\dashboard\ProfileController;
use App\Http\Controllers\dashboard\report\ReportController;
use App\Http\Controllers\dashboard\ResetPasswordController;
use App\Http\Controllers\dashboard\settings\SettingsController;
use App\Http\Controllers\dashboard\staf\RoleController;
use App\Http\Controllers\dashboard\staf\StaffController;
use App\Http\Controllers\dashboard\staf\StafPermissionController;
use App\Http\Controllers\dashboard\SubjectController;
use App\Http\Controllers\dashboard\subjects\SubjectsController;
use App\Http\Controllers\dashboard\teacher\TeacherAttendanceController;
use App\Http\Controllers\dashboard\teacher\TeacherController;
use App\Http\Controllers\dashboard\teacher\TeacherFileController;
use App\Http\Controllers\dashboard\teacher\TeacherFolderController;
use App\Http\Controllers\dashboard\teacher\TeacherInfoController;
use App\Http\Controllers\dashboard\teacher\TeacherLeaveController;
use App\Http\Controllers\dashboard\teacher\TeacherNoteController;
use App\Http\Controllers\dashboard\tools\CardController;
use App\Http\Controllers\superAdminDashboard\AuthLoginController;
use App\Http\Controllers\superAdminDashboard\NurseryController;
use App\Http\Controllers\superAdminDashboard\PackageController;
use App\Http\Controllers\superAdminDashboard\PaymentController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\dashboard\tools\CertificateController;
use App\Http\Controllers\dashboard\AssessmentCategoryController;
use App\Http\Controllers\dashboard\CronJobController;
use App\Http\Controllers\dashboard\salaries\SalariesController;
use App\Http\Controllers\dashboard\transactions\TransactionsController;
use App\Http\Controllers\dashboard\SupplierController;
use App\Http\Controllers\dashboard\StockController;
use App\Http\Controllers\dashboard\ExchangeController;
use App\Models\Stock;
use App\Http\Controllers\dashboard\subscriptions\PermanentsSubscriptionsController;
use App\Http\Controllers\dashboard\subscriptions\PlansController;
use App\Http\Controllers\dashboard\subscriptions\TemporarySubscriptionController;
use App\Http\Controllers\dashboard\NurserySubscriptionHistoryController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

use App\Events\TestPusher;

Route::get('/pusher-test', function () {
    broadcast(new TestPusher());
    return 'Event sent!';
});


Route::get('/', [AuthLoginController::class, 'login_form'])->name('login');
Route::post('login-functionality', [AuthLoginController::class, 'login_functionality'])->name('login.functionality');

Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('forgotPassword');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Reset Password Route
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
Route::get('nursery/{id}/downloadContractPdf', [NurseryController::class, 'downloadContractPdf'])->name('nursery.downloadContractPdf');


//cron job
Route::get('nursery-update-status', [CronJobController::class, 'nurseryUpdateStatus']);
Route::get('mark-absent', [CronJobController::class, 'markAbsent']);


// Super Admin Routes
Route::group(['middleware' => [ 'auth:superAdmin']], function () {
    Route::prefix('superadmin')->group(function () {
        Route::get('/logout', [AuthLoginController::class, 'logoutSuperAdmin'])->name('super.logout');
        Route::get('/superadminDashboard', [AuthLoginController::class, 'superadminDashboard'])->name('superAdmin.dashboard');
    });

    // ================== nursery ===================
    Route::controller(NurseryController::class)->group(function () {
        Route::get('nursery', 'index')->name('nursery');
        Route::post('nurserySeveRecorde', 'saveRecord')->name('nurserySeveRecorde');
        Route::post('nurseryDeleteRecorde', 'deleteRecord')->name('nurseryDeleteRecorde');
        Route::post('nurseryupdateRecorde', 'updateRecord')->name('nurseryupdateRecorde');
        Route::get('updateStatus/{id}', 'updateStatus')->name('updateStatus');
        Route::get('updatepayment_status/{id}', 'updatepayment_status')->name('updatepayment_status');
        Route::post('searchAction', 'searchAction')->name('searchAction');
        Route::post('/nursery/delete-selected', 'deleteSelected')->name('nursery.deleteSelected');
        Route::get('nursery/search', 'search')->name('nursery.filterSearch');
        Route::get('nursery/status', 'filterStatus')->name('nursery.filterStatus');

        Route::get('nursery/subscription/{id}', 'subscription')->name('nursery.subscription');
        Route::post('nursery/subFinish', 'subFinish')->name('nursery.subFinish');
        Route::post('nursery/addSubscription/', 'addSubscription')->name('nursery.addSubscription');
      	Route::get('nursery/sub/{id}/contract/',  'contract')->name('nursery.sub.contract');
        Route::post('nursery/contracts/store/', 'contractStore')->name('nursery.contracts.store');


    });
    // ================== package ===================
    Route::resource('package', PackageController::class);
    Route::post('/package/delete-selected', [PackageController::class, 'deleteSelected'])->name('package.deleteSelected');
    Route::get('/package/permissions/{id}', [PackageController::class, 'getPermissions'])->name('package.permissions');

    // ================== police ===================
    Route::get('police', [NurseryController::class, 'police'])->name('police.index');
    Route::post('police/update/{id}', [NurseryController::class, 'updatePolicy'])->name('police.update');
  
  	
    // ================== package ===================
        Route::resource('payments', PaymentController::class);
  		Route::post('nursery-payments/update/{id}', [PaymentController::class, 'updatePayment'])->name('nursery-payments.update');

});



// Admin


    Route::group(
        [
            'prefix' => LaravelLocalization::setLocale(),
            'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath','auth:admin']
        ],
        function () {
            Route::prefix('admin')->group(function () {
                Route::get('/cl', function() {
                    return view('backend.settings.index');
                });

                // ================== kid ===================
                Route::get('kids', [KidController::class, 'index'])->name('kids');
                Route::post('kidSaveRecord', [KidController::class, 'saveRecord'])->name('kidSaveRecord');
                Route::post('kidUpdateRecord', [KidController::class, 'updateRecord'])->name('kidUpdateRecord');
                Route::post('/kids/{id}/update-image', [KidController::class, 'updateImage'])->name('kids.updateImage');
                Route::post('updateBasicInformation', [KidController::class, 'updateBasicInformation'])->name('updateBasicInformation');
                Route::post('updateMedication', [KidController::class, 'updateMedication'])->name('updateMedication');
                Route::post('updateParentinfo', [KidController::class, 'updateParentinfo'])->name('updateParentinfo');
                Route::post('kidDeleteRecord', [KidController::class, 'deleteRecord'])->name('kidDeleteRecord');
                Route::get('kidUpdateStatus/{id}', [KidController::class, 'updateStatus'])->name('kidUpdateStatus');
                Route::get('/kidProfile/{id}', [KidController::class, 'kidProfile'])->name('kidProfile');
                Route::get('search/students', [KidController::class, 'filterSearch'])->name('students.filterSearch');
                Route::get('status/students', [KidController::class, 'filterStatus'])->name('students.filterStatus');
                Route::get('rooms/students', [KidController::class, 'filterRooms'])->name('students.filterRooms');
                Route::get('/attendance/show', [KidAttendanceController::class, 'showAttendance'])->name('attendance.show');
                Route::resource('invoice', KidInvoiceController::class);


                Route::resource('notes', KidNoteController::class);
                Route::post('/notes/filter', [KidNoteController::class, 'filterNotes'])->name('notes.filter');

                Route::resource('folder', FolderController::class);
                Route::resource('file', KidFilesController::class);
                Route::post('file/storeBlade', [KidFilesController::class ,'storeBlade'])->name('file.storeBlade');

                Route::get('file/download/{id}', [KidFilesController::class, 'download'])->name('file.download');
                Route::get('folder/download/{id}', [FolderController::class, 'download'])->name('folder.download');

                Route::get('kids/export-excel', [KidController::class, 'export'])->name('kids.export');
                Route::get('/export-invoices/{kid_id}', [KidInvoiceController::class, 'export'])->name('invoice-excel');

                Route::post('/kids/delete-selected', [KidController::class, 'deleteSelected'])->name('kids.deleteSelected');

                // ================== teacher ===================

                Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher');
                Route::get('/teacherProfile/{id}', [TeacherController::class, 'teacherProfile'])->name('teacherProfile');
                Route::post('/teacherSaveRecord', [TeacherController::class, 'saveRecord'])->name('teacherSaveRecord');
                Route::post('/teacherDeleteRecord', [TeacherController::class, 'deleteRecord'])->name('teacherDeleteRecord');
                Route::post('/teacherUpdateRecord', [TeacherController::class, 'updateRecord'])->name('teacherUpdateRecord');
                Route::post('/teachers/{id}/update-image', [TeacherInfoController::class, 'updateImage'])->name('teachers.updateImage');
                Route::get('search/teacher', [TeacherController::class, 'filterSearch'])->name('teacher.filterSearch');
                Route::get('status/teacher', [TeacherController::class, 'filterStatus'])->name('teacher.filterStatus');
                Route::get('rooms/teacher', [TeacherController::class, 'filterRooms'])->name('teacher.filterRooms');
                Route::resource('teacherInfo', TeacherInfoController::class);
                Route::resource('teacherNote', TeacherNoteController::class);
                Route::resource('teacherFolder', TeacherFolderController::class);
                Route::resource('teacherFile', TeacherFileController::class);
                Route::post('teacherFile/storeBlade', [TeacherFileController::class ,'storeBlade'])->name('teacherFile.storeBlade');
                Route::get('teacherFile/download/{id}', [TeacherFileController::class, 'download'])->name('teacherFile.download');
                Route::get('teacherFolder/download/{id}', [TeacherFolderController::class, 'download'])->name('teacherFolder.download');

                Route::get('teachers/export-excel', [TeacherController::class, 'export'])->name('teachers.export');
                Route::post('/teachers/delete-selected', [TeacherController::class, 'deleteSelected'])->name('teachers.deleteSelected');

                // ================== Attendance&leave ===================
                Route::get('teachers-attendance/', [TeacherAttendanceController::class, 'index'])->name('attendTeacher.index');
                Route::post('teachers-attendance/store/', [TeacherAttendanceController::class, 'store'])->name('attendTeacher.store');
                Route::get('teachers-attendance/export', [TeacherAttendanceController::class, 'export'])->name('attendTeacher.export');
               	Route::get('/teachers-attendance/search', [TeacherAttendanceController::class, 'search'])->name('teachers-attendance.search');
              	Route::post('teacher-attendance/update-type', [TeacherAttendanceController::class, 'updateType'])->name('attendTeacher.updateType');


                Route::get('kids-attendance/', [KidAttendanceController::class, 'index'])->name('attendKid.index');
                Route::post('kids-attendance/store/', [KidAttendanceController::class, 'store'])->name('attendKid.store');
                Route::get('kids-attendance/export', [KidAttendanceController::class, 'export'])->name('attendKid.export');
               	Route::get('/kids-attendance/search', [KidAttendanceController::class, 'search'])->name('kids-attendance.search');
              	Route::post('kid-attendance/update-type', [KidAttendanceController::class, 'updateType'])->name('attendKid.updateType');
              	

                Route::get('teachers-leave/', [TeacherLeaveController::class, 'index'])->name('teachersLeave.index');
                Route::get('teachers-leave/export', [TeacherLeaveController::class, 'export'])->name('teachersLeave.export');
                Route::post('/approve-leave', [TeacherLeaveController::class, 'approveLeave'])->name('approveLeave');
                Route::post('/reject-leave', [TeacherLeaveController::class, 'rejectLeave'])->name('rejectLeave');
                Route::get('/search-leave', [TeacherLeaveController::class, 'filterSearch'])->name('search.leave');

                // ================== Group ===================
                Route::get('group/', [GroupsController::class, 'index'])->name('group.home');
                Route::post('group/store', [GroupsController::class, 'store'])->name('group.store');
                Route::put('group/update/{id}', [GroupsController::class, 'update'])->name('group.update');
                Route::post('group/destroy/{id}', [GroupsController::class, 'destroy'])->name('group.destroy');
                Route::get('group/search/', [GroupsController::class, 'filterSearch'])->name('group.filterSearch');
                Route::get('search-status/', [GroupsController::class, 'filterStatus'])->name('group.filterStatus');
                Route::get('group-kid/{group_id}', [GroupsController::class, 'showKid'])->name('group.showKid');
                Route::post('group-kid/store/{group_id}', [GroupsController::class, 'groupKidStore'])->name('group-kid.store');
                Route::post('group-kid/destroy', [GroupsController::class, 'destroyKidGroup'])->name('group-kid.destroy');
                Route::get('group-kid/export-excel/{group_id}', [GroupsController::class, 'export'])->name('group-kid.export');
                Route::get('stfilterSearch/', [GroupsController::class, 'stfilterSearch'])->name('group.stfilterSearch');
                Route::get('stfilterRoom/', [GroupsController::class, 'stfilterRoom'])->name('group.stfilterRoom');
                Route::get('/group/filter-students', [GroupsController::class ,'filterStudents'])->name('group.filterStudents');

                // ================== Subjects ===================
                Route::get('subjects/', [SubjectsController::class, 'index'])->name('subjects.home');
                Route::post('subjects/store', [SubjectsController::class, 'store'])->name('subjects.store');
                Route::put('subjects/update/{id}', [SubjectsController::class, 'update'])->name('subjects.update');
                Route::post('subjects/destroy/{id}', [SubjectsController::class, 'destroy'])->name('subjects.destroy');
                Route::get('search/subjects', [SubjectsController::class, 'filterSearch'])->name('subjects.filterSearch');
                Route::get('status/subjects', [SubjectsController::class, 'filterStatus'])->name('subjects.filterStatus');

                // ================== ClassRooms ===================
                Route::get('classrooms/', [ClassRoomsController::class, 'index'])->name('classrooms.home');
                Route::post('classrooms/store', [ClassRoomsController::class, 'store'])->name('classrooms.store');
                Route::put('classrooms/update/{id}', [ClassRoomsController::class, 'update'])->name('classrooms.update');
                Route::post('classrooms/destroy/{id}', [ClassRoomsController::class, 'destroy'])->name('classrooms.destroy');
                Route::get('search/classrooms', [ClassRoomsController::class, 'filterSearch'])->name('classrooms.filterSearch');
                Route::get('status/classrooms', [ClassRoomsController::class, 'filterStatus'])->name('classrooms.filterStatus');
                Route::get('classroom-teacher/{classroom_id}', [ClassRoomsController::class, 'showTeacher'])->name('classrooms.showTeacher');
                Route::get('classroom-kid/{classroom_id}', [ClassRoomsController::class, 'showKid'])->name('classrooms.showKid');
               	Route::get('classroom/students/search/', [ClassRoomsController::class, 'filterStudentsSearch'])->name('classroom.students.filterSearch');
                Route::get('classroom/students/status/', [ClassRoomsController::class, 'filterStudentsStatus'])->name('classroom.students.filterStatus');
              	Route::get('classroom/teachers/search/', [ClassRoomsController::class, 'filterTeachersSearch'])->name('classroom.teachers.filterSearch');
                Route::get('classroom/teachers/status/', [ClassRoomsController::class, 'filterTeachersStatus'])->name('classroom.teachers.filterStatus');


                // ================== Gallery ===================
                Route::get('galleries/', [GalleryController::class, 'index'])->name('gallery.index');
                Route::post('gallery/store', [GalleryController::class, 'store'])->name('gallery.store');
                Route::put('gallery/update/{id}', [GalleryController::class, 'update'])->name('gallery.update');
                Route::post('gallery/destroy/{id}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
                Route::get('gallery/{id}', [GalleryController::class, 'show'])->name('gallery.show');
                Route::post('gallery/media', [GalleryController::class, 'storeMedia'])->name('gallery.storeMedia');
                Route::get('gallery/download/{id}', [GalleryController::class, 'download'])->name('gallery.download');
              	Route::delete('/gallery/media/{id}', [GalleryController::class, 'deleteMedia'])->name('gallery.media.delete');


                // ================== Report ===================
                Route::get('report/', [ReportController::class, 'index'])->name('report.index');
                Route::get('/report/search', [ReportController::class, 'search'])->name('report.search');
                Route::get('/report/filterRooms', [ReportController::class, 'filterRooms'])->name('report.filterRooms');
                Route::get('report/export-excel', [ReportController::class, 'export'])->name('report.export');
              	Route::post('/report/delete-selected', [ReportController::class, 'deleteSelected'])->name('report.deleteSelected');

              // ================== FoodMenu ===================
                Route::get('food-menu/', [FoodMenuController::class, 'index'])->name('food-menu.index');
                Route::post('food-menu/store/', [FoodMenuController::class, 'store'])->name('food-menu.store');
                Route::post('food-menu/update/{id}', [FoodMenuController::class, 'update'])->name('food-menu.update');
                Route::post('food-menu/destroy/{id}', [FoodMenuController::class, 'destroy'])->name('food-menu.destroy');
                Route::post('/food-menu/update-status', [FoodMenuController::class, 'updateStatus'])->name('food-menu.update-status');
                Route::post('food-menu/meal', [FoodMenuController::class, 'addMeal'])->name('food-menu.addMeal');
                Route::get('/food-menu/search', [FoodMenuController::class, 'search'])->name('food-menu.search');
                Route::get('/food-menu/filterStatus', [FoodMenuController::class, 'filterStatus'])->name('food-menu.filterStatus');
                Route::post('food-menu/destroyMeal', [FoodMenuController::class, 'destroyMeal'])->name('food-menu.destroyMeal');
                // ================== Medication ===================
                Route::get('medication/', [MedicationController::class, 'index'])->name('medication.index');
                Route::post('medication/store/', [MedicationController::class, 'store'])->name('medication.store');
                Route::post('medication/update/{id}', [MedicationController::class, 'update'])->name('medication.update');
                Route::post('medication/destroy/{id}', [MedicationController::class, 'destroy'])->name('medication.destroy');
                Route::get('/medication/search', [MedicationController::class, 'search'])->name('medication.search');
                Route::get('/medication/filterRooms', [MedicationController::class, 'filterRooms'])->name('medication.filterRooms');
                Route::get('medication/export-excel', [MedicationController::class, 'export'])->name('medication.export');
              	Route::post('/medication/delete-selected', [MedicationController::class, 'deleteSelected'])->name('medication.deleteSelected');


                // ================== financial-invoice ===================
                Route::get('financial-invoice/', [InvoiceController::class, 'index'])->name('financial-invoice.index');
                Route::post('financial-invoice/store/', [InvoiceController::class, 'store'])->name('financial-invoice.store');
                Route::post('financial-invoice/update/{id}', [InvoiceController::class, 'update'])->name('financial-invoice.update');
                Route::post('financial-invoice/destroy/{id}', [InvoiceController::class, 'destroy'])->name('financial-invoice.destroy');
                Route::get('/financial-invoice/search', [InvoiceController::class, 'search'])->name('financial-invoice.search');
                Route::get('/financial-invoice/filterInvoices', [InvoiceController::class, 'filterInvoices'])->name('financial-invoice.filterInvoices');
                Route::get('financial-invoice/export-excel', [InvoiceController::class, 'export'])->name('financial-invoice.export');
                Route::post('/financial-invoice/delete-selected', [InvoiceController::class, 'deleteSelected'])->name('financial-invoice.deleteSelected');

                // ================== financial-expense ===================
                Route::get('financial-expense/', [ExpensesController::class, 'index'])->name('financial-expense.index');
                Route::post('financial-expense/store/', [ExpensesController::class, 'store'])->name('financial-expense.store');
                Route::post('financial-expense/update/{id}', [ExpensesController::class, 'update'])->name('financial-expense.update');
                Route::post('financial-expense/destroy/{id}', [ExpensesController::class, 'destroy'])->name('financial-expense.destroy');
                Route::get('/financial-expense/search', [ExpensesController::class, 'search'])->name('financial-expense.search');
                Route::get('/financial-expense/filterExpenses', [ExpensesController::class, 'filterExpenses'])->name('financial-expense.filterExpenses');
                Route::get('financial-expense/export-excel', [ExpensesController::class, 'export'])->name('financial-expense.export');
                Route::get('/fetch-teachers-admins', [ExpensesController::class, 'getTeachersAndAdmins'])->name('fetch.teachers.admins');
                Route::get('/search/financialteacher', [ExpensesController::class, 'searchTeacher'])->name('search.teacher');
                Route::get('/search/employee', [ExpensesController::class, 'searchEmployee'])->name('search.employee');

                Route::post('/financial-expense/delete-selected', [ExpensesController::class, 'deleteSelected'])->name('financial-expense.deleteSelected');
              
                Route::get('financial-expense/{id}/files', [ExpensesController::class, 'files'])->name('financial-expense.files');
              	Route::delete('financial-expense/files/delete/{id}', [ExpensesController::class, 'deleteFile'])->name('financial-expense.files.delete');
                // ================== financial-Overview ===================
                Route::get('financial-Overview/', [OverviewController::class, 'index'])->name('financial-Overview.index');
                Route::get('/financial-Overview/filterOverview', [OverviewController::class, 'filterOverview'])->name('financial-Overview.filterOverview');
                Route::get('financial-Overview/export-excel', [OverviewController::class, 'export'])->name('financial-Overview.export');
              

                // ================== tools-card ===================
                Route::get('tool-cards/students', [CardController::class, 'studentCards'])->name('cards.students.index');
                Route::get('tool-cards/make-cards/{card}', [CardController::class, 'makeCardsStudent'])->name('makeCards.show');
                Route::post('tools-cards/generate', [CardController::class, 'createCardsStudent'])->name('createCards');
                Route::get('tool-cards/Certificate/', [CardController::class, 'certificates'])->name('certificate.index');
                Route::get('tool-cards/make-certificates/{card}', [CardController::class, 'makeCertificates'])->name('makeCertificates.show');
                Route::post('tools-certificate/generate', [CardController::class, 'createCertificatesStudent'])->name('createCertificates');



                // ================== assessment ===================
                Route::get('/assessments/export', [AssessmentController::class, 'exportAssessments'])->name('assessments.export');
                Route::resource('assessments', AssessmentController::class);
                Route::get('/assessments/student-assessments/{id}', [AssessmentController::class, 'studentAssessment'])->name('assessments.student-assessments');
                Route::get('/assessments/{id}/details', [AssessmentController::class, 'details'])->name('assessments.details');
                Route::resource('assessments-categories', controller: AssessmentCategoryController::class);
                Route::post('/assessments/delete', [AssessmentController::class, 'bulkDelete'])->name('assessments.bulkDelete');
                Route::post('/assessments/bulk-cancel', [AssessmentController::class, 'bulkCancel'])->name('assessments.bulkCancel');
              	Route::post('/assessments/bulkSendToParent', [AssessmentController::class, 'bulkSendToParent'])->name('assessments.bulkSendToParent');



                // ================== Chat ===================
                Route::get('chats/', [ChatController::class, 'index'])->name('chats.index');
                Route::post('chats/store', [ChatController::class, 'store'])->name('chats.store');
                Route::get('/chats/get_messages', [ChatController::class, 'getMessages'])->name('chats.get_messages');
                Route::post('chats/send_message', [ChatController::class, 'sendMessage'])->name('chats.send_message');
                Route::Delete('chats/delete_message', [ChatController::class, 'deleteMessage'])->name('chats.delete_message');

                Route::get('/chats/search', [ChatController::class, 'search'])->name('chats.search');
                // ================== Notification ===================
                Route::get('notifications/', [NotificationController::class, 'index'])->name('notifications.index');
                Route::post('tNotifications/store/', [NotificationController::class, 'store'])->name('tNotifications.store');
                Route::post('/teacherNotifications/store', [NotificationController::class, 'Tstore'])->name('teacherNotifications.store');
                Route::post('/parentNotifications/store', [NotificationController::class, 'Pstore'])->name('parentNotifications.store');

                // ================== Calender ===> teacher schedule ===================
                Route::get('shcdule/', [ShceduleController::class, 'index'])->name('shcdule.home');
                Route::post('shcdule/store', [ShceduleController::class, 'store'])->name('shcdule.store');
                Route::put('shcdule/update/{id}', [ShceduleController::class, 'update'])->name('shcdule.update');
                Route::get('shcdule/destroy/{id}', [ShceduleController::class, 'destroy'])->name('shcdule.destroy');
                Route::get('search/shcdule', [ShceduleController::class, 'filterSearch'])->name('shcdule.filterSearch');
                Route::get('status/shcdule', [ShceduleController::class, 'filterStatus'])->name('shcdule.filterStatus');
                Route::get('classroom/teacher', [ShceduleController::class, 'getClassroomByTeacher'])->name('classroomOfteacher');
                Route::get('subject/', [ShceduleController::class, 'getSubjectOfClassroom'])->name('subjectsOfclassroom');
                Route::get('/schedule/search', [ShceduleController::class, 'getSchedules'])->name('getShedules');
                Route::get('/search/year', [ShceduleController::class, 'filterYear'])->name('searchYears');
                Route::get('/search/rooms', [ShceduleController::class, 'filterClassRoom'])->name('searchRooms');

                // ================== Calender ===> Holiday  ===================
                Route::get('/events', [HolidayController::class, 'index'])->name('holidays.home');
                Route::post('/events', [HolidayController::class, 'store'])->name('holidays.store');
                Route::get('/fetch/events', [HolidayController::class, 'fetchEvents'])->name('fetchData');
                Route::get('/fetch/holidays', [HolidayController::class, 'fetchMarkHoliday'])->name('fetchDataHoliday');
                Route::put('/events/{id}', [HolidayController::class, 'update'])->name('holidays.update');
                Route::delete('/events/{id}', [HolidayController::class, 'destroy'])->name('holidays.destroy');

                // ================== Calender ===> Mark Holiday  ===================
                Route::post('/add-holiday', [HolidayController::class, 'storeHoliday'])->name('markHolidays.store');
                Route::get('/get-holidays', [HolidayController::class, 'index'])->name('getMarkHolidays');
                Route::put('/holidays/{id}', [HolidayController::class, 'updateHoliday'])->name('holidays.update');
                Route::delete('/holidays/{id}', [HolidayController::class, 'destroyMarkHolidays'])->name('markHolidays.destroy');


                // ================== Settings  ===================
                Route::get('/settings', [SettingsController::class, 'index'])->name('settings.home');
                Route::post('/settings/store', [SettingsController::class, 'StoreUpdate'])->name('settings.store');
                Route::put('/settings/security', [SettingsController::class, 'updatePassword'])->name('settings.secureity');
                // Route::post('/upload-image', [SettingsController::class, 'uploadLogo'])->name('upload.image');
                Route::post('/update-avatar', [SettingsController::class, 'updateAvatar'])->name('update.avatar');

                // ================== Leaves type === ===================
                Route::resource('leaveType', LeaveTypeController::class);
                Route::post('leaveType/delete-selected', [LeaveTypeController::class, 'deleteSelected'])->name('leaveType.deleteSelected');
                // ================== birthdays  === ===================
                Route::get('birthdays', [BirthdayController::class ,'index'])->name('birthdays.index');


                // ================== Staff  === ===================
                Route::resource('staff', StaffController::class);
                Route::resource('roles', RoleController::class);

                Route::post('roles/delete-selected', [RoleController::class, 'deleteSelected'])->name('roles.deleteSelected');
                Route::post('staff/delete-selected', [StaffController::class, 'deleteSelected'])->name('staff.deleteSelected');
               // ================== Profile  === ===================
                Route::get('Profile', [ProfileController::class, 'Profile'])->name('admin.Profile');
                Route::post('Profile/update', [ProfileController::class, 'update'])->name('admin.Profile.update');
                Route::post('Profile/updateImage/{id}', [ProfileController::class, 'updateImage'])->name('profile.update.image');
                Route::post('/notifications/mark-as-read', [ProfileController::class, 'markAsRead'])->name('notifications.markAsRead');
                Route::post('/notifications/clear-all', [ProfileController::class, 'clearAll'])->name('notifications.clearAll');
				
              	// ================== Salaries  ====================
      			Route::get('salaries', [SalariesController::class, 'index'])->name('salaries.index');
      			Route::get('salaries/delete/{id}', [SalariesController::class, 'destroy'])->name('salaries.destroy');
      			Route::get('salaries/month/', [SalariesController::class, 'filterMonth'])->name('salaries.filterSearch');
      			Route::get('salaries/export-excel', [SalariesController::class, 'export'])->name('salaries.export');
      			// ================== Transactions  ====================
      			Route::get('transactions', [TransactionsController::class, 'index'])->name('transactions.index');
      			Route::post('transactions/store', [TransactionsController::class, 'store'])->name('transactions.store');
      			Route::put('transactions/update/{id}', [TransactionsController::class, 'update'])->name('transactions.update');
      			Route::post('transactions/delete/{id}', [TransactionsController::class, 'destroy'])->name('transactions.destroy');
      			Route::get('transactions/search/', [TransactionsController::class, 'filterName'])->name('transactions.filterSearch');
      			Route::get('transactions/type/', [TransactionsController::class, 'filterType'])->name('transactions.filterType');
      			Route::get('transactions/export-excel', [TransactionsController::class, 'export'])->name('transactions.export');
              
               	// ================== supplier  === ===================
                Route::resource('supplier', SupplierController::class);

                Route::post('supplier/delete-selected', [SupplierController::class, 'deleteSelected'])->name('supplier.deleteSelected');
              
               	// ================== stock  === ===================
                Route::post('stock/delete-selected', [StockController::class, 'deleteSelected'])->name('stock.deleteSelected');
              	Route::get('stock/search', [StockController::class, 'filterSearch'])->name('stock.filterSearch');
              	Route::get('stock/export-excel', [StockController::class, 'export'])->name('stock.export');
                Route::get('stock/{id}/files', [StockController::class, 'files'])->name('stock.files');
              	Route::delete('stock/files/delete/{id}', [StockController::class, 'deleteFile'])->name('stock.files.delete');
                Route::resource('stock', StockController::class);
              	// ================== exchange  === ===================
                Route::post('exchange/delete-selected', [ExchangeController::class, 'deleteSelected'])->name('exchange.deleteSelected');
                Route::get('exchange/search', [ExchangeController::class, 'filterSearch'])->name('exchange.filterSearch');
              	Route::get('exchange/export-excel', [ExchangeController::class, 'export'])->name('exchange.export');
                Route::resource('exchange', ExchangeController::class);
              
              
              	// ================== Subscriptions Section  ====================
      			// ==== Plans ====
      			Route::controller(PlansController::class)->group(function () {
      			  Route::get('plans', 'index')->name('plans.index');
      			  Route::post('plans/store', 'store')->name('plans.store');
      			  Route::put('plans/update/{plan}', 'update')->name('plans.update');
      			  Route::delete('plans/delete/{plan}', 'destroy')->name('plans.destroy');
      			});
			
      			// ==== Subscriptions ====
      			Route::controller(PermanentsSubscriptionsController::class)->group(function () {
      			  Route::get('subscriptions', 'index')->name('subscription.index');
      			  Route::post('subscriptions/store', 'store')->name('subscription.store');
      			  Route::put('subscriptions/update/{subscription}', 'update')->name('subscription.update');
      			  Route::delete('subscriptions/delete/{subscription}', 'destroy')->name('subscription.destroy');
                  
                  // === Ajax filter ===
        		  Route::get('subscriptions-ajax/stat/', 'filterType')->name('subscription.filterStatus');
      			});
      			
      			// ==== Tempurary Subscriptions ====
      			Route::controller(TemporarySubscriptionController::class)->group(function () {
      			  Route::get('temp-subscriptions', 'index')->name('tempsubscription.index');
      			  Route::post('temp-subscriptions/store', 'store')->name('tempsubscription.store');
      			  Route::put('temp-subscriptions/update/{temp_subscription}', 'update')->name('tempsubscription.update');
      			  Route::delete('temp-subscriptions/delete/{temp_subscription}', 'destroy')->name('tempsubscription.destroy');
      			});
             
               //==================== nursery subscriptions history ====================
                Route::get('subscription-history', [NurserySubscriptionHistoryController::class, 'index'])->name('subscription.history');
                Route::get('subscription-history/{id}/contract', [NurserySubscriptionHistoryController::class, 'contract'])->name('subscription.contract');
                Route::post('contracts/signature/{id}', [NurserySubscriptionHistoryController::class, 'signature'])->name('contracts.signature');



                Route::get('/search', [AuthLoginController::class, 'search'])->name('search');
                Route::get('logout', [AuthLoginController::class, 'logoutAdmin'])->name('admin.logout');
                Route::get('/dashboard', [AuthLoginController::class, 'Admindashboard'])->name('admin.dashboard');



            });
        }
    );



///ajx
    Route::get('/teacher/{id}/attendance', [TeacherAttendanceController::class, 'getAttendance']);
    Route::get('/kid/{id}/attendance', [KidAttendanceController::class, 'getAttendance']);
    Route::get('invoice/filter', [KidInvoiceController::class, 'filterInvoices'])->name('invoice.filter');
    Route::get('/group/{groupId}/kids', [GroupsController::class, 'getKidsForGroup'])->name('group.kids');
    Route::get('/gallery/search', [GalleryController::class, 'search'])->name('gallery.search');
    Route::get('classesKid/{id}', [MedicationController::class,'classesKid']);
    Route::get('folder/fetch-updated-data', [FolderController::class, 'fetchUpdatedData'])->name('folder.fetch.updated.data');
    Route::get('teacherFolder/fetch-updated-data', [TeacherFolderController::class, 'fetchUpdatedData'])->name('teacherFolder.fetch.updated.data');
    Route::post('kidInvoices/update', [KidInvoiceController::class, 'updateInvoice'])->name('kid-updateInvoice');

    Route::get('/assessments/search', [AssessmentController::class, 'search'])->name('assessments.search');
    Route::get('/assessments/filterRooms', [AssessmentController::class, 'filterRooms'])->name('assessments.filterRooms');
    Route::get('/assessments/filterByTimeRange', [AssessmentController::class, 'filterByTimeRange'])->name('assessments.filterByTimeRange');


require __DIR__ . '/auth.php';

