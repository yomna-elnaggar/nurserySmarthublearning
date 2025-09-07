<?php

namespace App\Http\Controllers\superAdminDashboard;

use Carbon\Carbon;
use App\Models\Kid;
use App\Models\Admin;
use App\Models\Gallery;
use App\Models\Nursery;
use App\Models\Teacher;
use App\Models\Expenses;
use App\Models\Classroom;
use App\Models\KidInvoice;
use App\Models\SuperAdmin;
use App\Models\GalleryMedia;
use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\KidAttendance;
use App\Models\TeacherAttendance;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Flasher\Toastr\Prime\ToastrInterface;
use App\Models\SuperPayment;

class AuthLoginController extends Controller
{
    public function login_form()
    {
        return view('backend.login.login');
    }

    public function login_functionality(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        $credentials = $request->only('email', 'password');
    
        // Check if the user is a SuperAdmin
        $user = SuperAdmin::where('email', $credentials['email'])->first();
        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::guard('superAdmin')->login($user);
            toastr()->addSuccess('Login successful.');
            return redirect()->route('superAdmin.dashboard');
        }
    
        // Check if the user is an Admin
        $user = Admin::where('email', $credentials['email'])->first();
        if ($user && Hash::check($credentials['password'], $user->password)) {
            $nursery = Nursery::findOrFail($user->nursery_id);
            if ( $nursery &&  $nursery->status !== 'active') {
                toastr()->escapeHtml(false)->addError(trans('dashboard.NurseryInactive'));
                return back();
            }
    
            // Proceed with login if the Nursery is active
            Auth::guard('admin')->login($user);
            toastr()->addSuccess('Login successful.');
            return redirect()->route('admin.dashboard');
        }
    
        // Authentication failed
        toastr()->escapeHtml(false)->addError('<strong>We’re sorry</strong>, Authentication failed: Incorrect email or password.');
        return back();
    }
    
    public function superAdminDashboard()
    {
        $totalAmount = SuperPayment::sum('total_amount');
        $amountPaid = SuperPayment::sum('amount_paid');
        $profit = $totalAmount - $amountPaid;
        $nurserirs = Nursery::latest()->take(3)->get();
        return view('backend.dashboard',compact('nurserirs','totalAmount', 'amountPaid', 'profit'));
    }

    public function Admindashboard()
    {
       
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
    
        $classrooms = Classroom::where('nursery_id', $nursery_id)->count();
        $kids = Kid::where('nursery_id', $nursery_id)->count();
      	$chartClassrooms = Classroom::select('id','name')->where('nursery_id', $nursery_id)->get();
        $classroomActivityData = [];
        foreach ($chartClassrooms as $classroom) {
            $kids = Kid::where('classroom_id', $classroom->id)->get();
    
            $totalExtremelyActive = 0;
            $totalLightlyActive = 0;
            $totalModeratelyActive = 0;
            $totalReports = 0;
    
            foreach ($kids as $kid) {
                $extremelyActiveCount = Report::where('kid_id', $kid->id)
                    ->where('activity', 'Extremely Active')
                    ->count();
                $lightlyActiveCount = Report::where('kid_id', $kid->id)
                    ->where('activity', 'Lightly Active')
                    ->count();
                $moderatelyActiveCount = Report::where('kid_id', $kid->id)
                    ->where('activity', 'Moderately Active')
                    ->count();
    
                $kidTotalReports = $extremelyActiveCount + $lightlyActiveCount + $moderatelyActiveCount;
                $totalReports += $kidTotalReports;
                $totalExtremelyActive += $extremelyActiveCount;
                $totalLightlyActive += $lightlyActiveCount;
                $totalModeratelyActive += $moderatelyActiveCount;
            }
    
            $extremelyActivePercentage = $totalReports > 0 ? round(($totalExtremelyActive / $totalReports) * 100) : 0;
            $lightlyActivePercentage = $totalReports > 0 ? round(($totalLightlyActive / $totalReports) * 100) : 0;
            $moderatelyActivePercentage = $totalReports > 0 ? round(($totalModeratelyActive / $totalReports) * 100) : 0;
    
            $averageActivityPercentage = $totalReports > 0 ? round(($extremelyActivePercentage + $lightlyActivePercentage + $moderatelyActivePercentage) / 3) : 0;
    
            // Store classroom name and its average activity percentage
            $classroomActivityData[] = [
                'name' => $classroom->name,
                'averageActivity' => $averageActivityPercentage,
            ];
        }
      	$kids = Kid::where('nursery_id', $nursery_id)->count();
        $teachers = Teacher::where('nursery_id', $nursery_id)->count();

        $activekids = Kid::select('name','image')->where('nursery_id', $nursery_id)->where('status','active')->paginate(4);
        $activeteachers = Teacher::select('name','image')->where('nursery_id', $nursery_id)->where('status','active')->paginate(4);
    
        $currentMonth = now()->format('Y-m');
        $previousMonth = now()->subMonth()->format('Y-m');
        $currentMonthName = now()->format('F');
        // Calculate total revenue
        $totalRevenue = KidInvoice::whereHas('kid', function ($q) use ($nursery_id) {
            $q->where('nursery_id', $nursery_id);
        })
        ->whereHas('invoice_type', function ($q) {
            $q->where('name', 'Revenue');
        })->sum('amount') +
        Expenses::where('nursery_id', $nursery_id)
        ->whereHas('invoice_type', function ($q) {
            $q->where('name', 'Revenue');
        })->sum('amount');
    
        // Calculate current month revenue
        $currentMonthRevenue = KidInvoice::whereHas('kid', function ($q) use ($nursery_id) {
            $q->where('nursery_id', $nursery_id);
        })
        ->whereHas('invoice_type', function ($q) {
            $q->where('name', 'Revenue');
        })
        ->where('invoice_date', 'like', "$currentMonth%")
        ->sum('amount') +
        Expenses::where('nursery_id', $nursery_id)
        ->whereHas('invoice_type', function ($q) {
            $q->where('name', 'Revenue');
        })
        ->where('expense_date', 'like', "$currentMonth%")
        ->sum('amount');
    
        // Calculate previous month revenue
        $previousMonthRevenue = KidInvoice::whereHas('kid', function ($q) use ($nursery_id) {
            $q->where('nursery_id', $nursery_id);
        })
        ->whereHas('invoice_type', function ($q) {
            $q->where('name', 'Revenue');
        })
        ->where('invoice_date', 'like', "$previousMonth%")
        ->sum('amount') +
        Expenses::where('nursery_id', $nursery_id)
        ->whereHas('invoice_type', function ($q) {
            $q->where('name', 'Revenue');
        })
        ->where('expense_date', 'like', "$previousMonth%")
        ->sum('amount');
    
        // Calculate the percentage increase in revenue
        $revenueIncreasePercentage = $previousMonthRevenue > 0 
            ? round((($currentMonthRevenue - $previousMonthRevenue) / $previousMonthRevenue) * 100, 2)
            : ($currentMonthRevenue > 0 ? 100 : 0);
    
        // Calculate kids attendance percentage and increase
        $totalKidAttendance = KidAttendance::whereIn('kid_id', Kid::where('nursery_id', $nursery_id)->pluck('id'))->count();
        $presentKidAttendance = KidAttendance::where('type', 'Present')
            ->whereIn('kid_id', Kid::where('nursery_id', $nursery_id)->pluck('id'))->count();
        
        $kidsAttendancePercentage = $totalKidAttendance > 0 ? round(($presentKidAttendance / $totalKidAttendance) * 100, 2) : 0;
    
        // Calculate current month kid attendance percentage
        $currentMonthKidAttendance = KidAttendance::whereIn('kid_id', Kid::where('nursery_id', $nursery_id)->pluck('id'))
            ->where('date', 'like', "$currentMonth%")->count();
        $presentCurrentMonthKidAttendance = KidAttendance::where('type', 'Present')
            ->whereIn('kid_id', Kid::where('nursery_id', $nursery_id)->pluck('id'))
            ->where('date', 'like', "$currentMonth%")->count();
        
        $previousMonthKidAttendance = KidAttendance::whereIn('kid_id', Kid::where('nursery_id', $nursery_id)->pluck('id'))
            ->where('date', 'like', "$previousMonth%")->count();
        $presentPreviousMonthKidAttendance = KidAttendance::where('type', 'Present')
            ->whereIn('kid_id', Kid::where('nursery_id', $nursery_id)->pluck('id'))
            ->where('date', 'like', "$previousMonth%")->count();
        
        $kidAttendanceIncreasePercentage = $presentPreviousMonthKidAttendance > 0 
            ? round((($presentCurrentMonthKidAttendance - $presentPreviousMonthKidAttendance) / $presentPreviousMonthKidAttendance) * 100, 2)
            : ($presentCurrentMonthKidAttendance > 0 ? 100 : 0);
    
        // Calculate teachers attendance percentage and increase
        $totalTeacherAttendance = TeacherAttendance::whereIn('teacher_id', Teacher::where('nursery_id', $nursery_id)->pluck('id'))->count();
        $presentTeacherAttendance = TeacherAttendance::where('type', 'Present')
            ->whereIn('teacher_id', Teacher::where('nursery_id', $nursery_id)->pluck('id'))->count();
    
        $teachersAttendancePercentage = $totalTeacherAttendance > 0 ? round(($presentTeacherAttendance / $totalTeacherAttendance) * 100, 2) : 0;
    
        // Calculate current month teacher attendance percentage
        $currentMonthTeacherAttendance = TeacherAttendance::whereIn('teacher_id', Teacher::where('nursery_id', $nursery_id)->pluck('id'))
            ->where('date', 'like', "$currentMonth%")->count();
        $presentCurrentMonthTeacherAttendance = TeacherAttendance::where('type', 'Present')
            ->whereIn('teacher_id', Teacher::where('nursery_id', $nursery_id)->pluck('id'))
            ->where('date', 'like', "$currentMonth%")->count();
        
        $previousMonthTeacherAttendance = TeacherAttendance::whereIn('teacher_id', Teacher::where('nursery_id', $nursery_id)->pluck('id'))
            ->where('date', 'like', "$previousMonth%")->count();
        $presentPreviousMonthTeacherAttendance = TeacherAttendance::where('type', 'Present')
            ->whereIn('teacher_id', Teacher::where('nursery_id', $nursery_id)->pluck('id'))
            ->where('date', 'like', "$previousMonth%")->count();
        
        $teacherAttendanceIncreasePercentage = $presentPreviousMonthTeacherAttendance > 0 
            ? round((($presentCurrentMonthTeacherAttendance - $presentPreviousMonthTeacherAttendance) / $presentPreviousMonthTeacherAttendance) * 100, 2)
            : ($presentCurrentMonthTeacherAttendance > 0 ? 100 : 0);
    
            // Kids with birthdays in the current month
        $currentMonthKids = Kid::select('name', 'classroom_id', 'birth_date')->whereMonth('birth_date',  now()->month)
        ->where('nursery_id', $nursery_id)->with('classroom')
        ->paginate(3);

        $currentDate = now()->format('Y-m-d');

        // Query the gallery for media created today
   
            $todaymedia = GalleryMedia::whereHas('gallery', function ($q) use ($nursery_id) {
                $q->where('nursery_id', $nursery_id);
            })->whereDate('created_at', $currentDate)->paginate(3);
    
        // Return the view with the calculated data
        return view('backend.admin_dashboard', compact(
            'classrooms', 
            'kids', 
          	'classroomActivityData',
            'teachers', 
            'totalRevenue', 
            'revenueIncreasePercentage', 
            'kidsAttendancePercentage', 
            'kidAttendanceIncreasePercentage', 
            'teachersAttendancePercentage', 
            'teacherAttendanceIncreasePercentage',
            'currentMonthName',
            'currentMonthKids',
            'activekids',
            'activeteachers',
            'todaymedia'
        ));
    }
    
    public function search(Request $request)
    {
        $query = $request->input('sidebar-search');
        $results = [];
    
        if ($query) {
          
            if (stripos('teachers', $query) !== false || stripos('معلمين', $query) !== false) {
                $results[] = [
                    'name' => trans('dashboard.teachers'),
                    'url' => route('teacher'),
                ];
                $results[] = [
                    'name' => trans('dashboard.teachers attendance'),
                    'url' => route('attendTeacher.index'),
                ];
            }

            if (stripos('students', $query) !== false || stripos('طلاب', $query) !== false) {
                $results[] = [
                    'name' => trans('dashboard.kids') ,
                    'url' =>route('kids'),
                ];
                $results[] = [
                    'name' => trans('dashboard.Student attendance'),
                    'url' => route('attendKid.index'),
                ];
            }
            if (stripos('groups', $query) !== false || stripos('مجموعات', $query) !== false) {
                $results[] = [
                    'name' => trans('sidebar.Groups') ,
                    'url' =>route('group.home'),
                ];
            }

            if (stripos('classrooms', $query) !== false || stripos('المراحل التعليمية', $query) !== false) {
                $results[] = [
                    'name' => trans('sidebar.Classrooms') ,
                    'url' =>route('classrooms.home'),
                ];
            }

            if (stripos('subjects', $query) !== false || stripos('المواد', $query) !== false) {
                $results[] = [
                    'name' => trans('sidebar.Subjects') ,
                    'url' =>route('subjects.home'),
                ];
            }

            if (stripos('Leaves', $query) !== false || stripos('طلب اذن', $query) !== false) {
                $results[] = [
                    'name' => trans('sidebar.Permission requests') ,
                    'url' =>route('teachersLeave.index'),
                ];
            }
    
            if (stripos('reports', $query) !== false || stripos('تقارير', $query) !== false) {
                $results[] = [
                    'name' => trans('dashboard.Reports') ,
                    'url' =>route('report.index'),
                ];
            }

            if (stripos('gallery', $query) !== false || stripos('البوم', $query) !== false) {
                $results[] = [
                    'name' => trans('dashboard.Gallery') ,
                    'url' =>route('gallery.index'),
                ];
            }
            if (stripos('Food Menu', $query) !== false || stripos('قائمة الطعام', $query) !== false) {
                $results[] = [
                    'name' => trans('dashboard.food_menu') ,
                    'url' =>route('food-menu.index'),
                ];
            }

            if (stripos('Medication', $query) !== false || stripos('دواء', $query) !== false) {
                $results[] = [
                    'name' => trans('dashboard.Medication') ,
                    'url' =>route('medication.index'),
                ];
            }

            if (stripos('teacher schedual', $query) !== false || stripos('جدول المعلم', $query) !== false) {
                $results[] = [
                    'name' => trans('dashboard.teacher_schedual') ,
                    'url' =>route('shcdule.home'),
                ];
            }
            if (stripos('holidays', $query) !== false || stripos('عطل', $query) !== false) {
                $results[] = [
                    'name' => trans('dashboard.Holidays') ,
                    'url' =>route('holidays.home'),
                ];
            }
            if (stripos('invoice', $query) !== false || stripos('فواتير', $query) !== false) {
                $results[] = [
                    'name' => trans('financial.Invoices') ,
                    'url' =>route('financial-invoice.index'),
                ];
            }

            if (stripos('expense', $query) !== false || stripos('نفقات', $query) !== false) {
                $results[] = [
                    'name' => trans('financial.Expenses') ,
                    'url' =>route('financial-expense.index'),
                ];
            }

            if (stripos('chats', $query) !== false || stripos('دردشات', $query) !== false) {
                $results[] = [
                    'name' => trans('chat.Chats') ,
                    'url' =>route('chats.index'),
                ];
            }
    
            if (stripos('notifications', $query) !== false || stripos('اشعارات', $query) !== false) {
                $results[] = [
                    'name' => trans('chat.Notifications') ,
                    'url' =>route('notifications.index'),
                ];
            }

            
            if (stripos('settings', $query) !== false || stripos('اعدادات', $query) !== false) {
                $results[] = [
                    'name' => trans('sidebar.Settings') ,
                    'url' =>route('settings.home'),
                ];
            }

            
            if (stripos('leaves Type', $query) !== false || stripos('انواع الأجازات', $query) !== false) {
                $results[] = [
                    'name' => trans('sidebar.leavesType') ,
                    'url' =>route('leaveType.index'),
                ];
            }

            
            if (stripos('staff', $query) !== false || stripos('الموظفين', $query) !== false) {
                $results[] = [
                    'name' => trans('dashboard.Staff') ,
                    'url' =>route('staff.index'),
                ];
            }

            
            if (stripos('roles', $query) !== false || stripos('الادوار', $query) !== false) {
                $results[] = [
                    'name' => trans('columns.Roles') ,
                    'url' =>route('roles.index'),
                ];
            }
    
            
        }
    
        return response()->json($results);
    }
    


    public function logoutSuperAdmin(Request $request)
    {
        Auth::guard('superAdmin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken(); 
        toastr()->closeButton()->addSuccess('Logout successful.');
        return redirect('/');
    }

    public function logoutAdmin(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        toastr()->closeButton()->addSuccess('Logout successful.');
        return redirect('/');
    }
}
