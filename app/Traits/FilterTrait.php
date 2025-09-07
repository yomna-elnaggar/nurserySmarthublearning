<?php
namespace App\Traits;

use App\Models\Admin;
use App\Models\Kid;
use App\Models\PermanentSubscription;
use App\Models\Plan;
use App\Models\Salary;
use App\Models\Teacher;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

trait FilterTrait {
    // ======== Center managment

    // Section Groups
    public function filterGroupsByStatus($tableName, $status,$nursery_id) {
        $output = '';
        $data = DB::table($tableName)
            ->select('id', 'name', 'status')->where('nursery_id',$nursery_id)
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->get();

            if ($data->count() > 0) {
                foreach ($data as $item) {
                    $output .= View::make('components.groups.cardGroups', compact('item'))->render();
                }
            }

            return $output;
    }

    public function filterGroupsBySearch($tableName, $search ,$nursery_id) {
        $output = '';
        $data = DB::table($tableName)->select('id', 'name', 'status')->where('name', 'LIKE', '%' . $search . '%')->where('nursery_id',$nursery_id)
                ->get();

                if ($data->count() > 0) {
                    foreach ($data as $item) {
                        $output .= View::make('components.groups.cardGroups', compact('item'))->render();
                    }
                }

                return $output;
    }

    // Section Subjects

    public function filterSubjectsByStatus($tableName, $status ,$nursery_id) {
        $output = '';
        $data = DB::table($tableName)
            ->select('id', 'name', 'status')->where('nursery_id',$nursery_id)
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->get();

            if ($data->count() > 0) {
                foreach ($data as $item) {
                    $output .= View::make('components.subjects.cardSubjects', compact('item'))->render();
                }
            }

            return $output;
    }

    public function filterSubjectsBySearch($tableName, $search ,$nursery_id) {
        $output = '';
        $data = DB::table($tableName)->select('id', 'name', 'status')->where('nursery_id',$nursery_id)->where('name', 'LIKE', '%' . $search . '%')
                ->get();

                if ($data->count() > 0) {
                    foreach ($data as $item) {
                        $output .= View::make('components.subjects.cardSubjects', compact('item'))->render();
                    }
                }

                return $output;
    }

    // Section ClassRooms

    public function filterClassRoomsByStatus($tableName, $status) {
        $output = '';
        $data = DB::table($tableName)
            ->select('id', 'name', 'status')
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->get();

            if ($data->count() > 0) {
                foreach ($data as $item) {
                    $output .= View::make('components.classrooms.cardClassrooms', compact('item'))->render();
                }
            }

            return $output;
    }

    public function filterClassRoomsBySearch($tableName, $search) {
        $output = '';
        $data = DB::table($tableName)->select('id', 'name', 'status')->where('name', 'LIKE', '%' . $search . '%')
                ->get();

                if ($data->count() > 0) {
                    foreach ($data as $item) {
                        $output .= View::make('components.classrooms.cardClassrooms', compact('item'))->render();
                    }
                }

                return $output;
    }

    // Section Students

    public function filterStudentsByStatus($tableName, $status ,$nursery_id) {
        $output = '';

        $data = Kid::where('status', $status)->where('nursery_id',$nursery_id)->get();
        $data = $data->map(function ($kid) {
            $kid->group_name = optional($kid->group)->name ?? trans('dashboard.nothing');
            $kid->classroom_name = optional($kid->classroom)->name ??trans('dashboard.nothing');
            $kid->father = optional($kid->parent)->father_name ?? trans('dashboard.nothing');
            $kid->mother = optional($kid->parent)->mother_name ?? trans('dashboard.nothing');
            return $kid;
        });
        // $data = DB::table($tableName)
        //     ->leftJoin('classrooms', 'kids.classroom_id', '=', 'classrooms.id')
        //     ->leftJoin('parents', 'kids.parent_id', '=', 'parents.id')
        //     ->select('kids.*', 'classrooms.name as classroom_name', 'parents.father_name as father', 'parents.mother_name as mother')
        //     ->when($status, function ($query, $status) {
        //         return $query->where('kids.status', $status);
        //     })
        //     ->get();

            if ($data->count() > 0) {
                return $output .= View::make('components.students.cardStudents', compact('data'))->render();
            }

            return $output;
    }

    public function filterStudentsBySearch($tableName, $search ,$nursery_id) {
        $output = '';
        $data = Kid::where('name', 'LIKE', '%'. $search . '%')->where('nursery_id',$nursery_id)->get();
        $data = $data->map(function ($kid) {
            $kid->group_name = optional($kid->group)->name ?? trans('dashboard.nothing');
            $kid->classroom_name = optional($kid->classroom)->name ??trans('dashboard.nothing');
            $kid->father = optional($kid->parent)->father_name ?? trans('dashboard.nothing');
            $kid->mother = optional($kid->parent)->mother_name ?? trans('dashboard.nothing');
            return $kid;
        });
        // $data = DB::table($tableName)
        //     ->leftJoin('classrooms', 'kids.classroom_id', '=', 'classrooms.id')
        //     ->leftJoin('parents', 'kids.parent_id', '=', 'parents.id')
        //     ->select('kids.*', 'classrooms.name as classroom_name', 'parents.father_name as father', 'parents.mother_name as mother')
        //     ->where('kids.name', 'LIKE', '%' . $search . '%')
        //     ->get();
            if ($data->count() > 0) {
                return $output .= View::make('components.students.cardStudents', compact('data'))->render();
            }

        return $output;
    }
    public function filterStudentsByRooms($tableName, $rooms ,$nursery_id) {
        $output = '';
        $data = Kid::where('classroom_id', $rooms)->where('nursery_id',$nursery_id)->get();
        $data = $data->map(function ($kid) {
            $kid->group_name = optional($kid->group)->name ?? trans('dashboard.nothing');
            $kid->classroom_name = optional($kid->classroom)->name ??trans('dashboard.nothing');
            $kid->father = optional($kid->parent)->father_name ?? trans('dashboard.nothing');
            $kid->mother = optional($kid->parent)->mother_name ?? trans('dashboard.nothing');
            return $kid;
        });

        if ($data->count() > 0) {
            return $output .= View::make('components.students.cardStudents', compact('data'))->render();
        }

        return $output;
    }

    // Section Teachers

    public function filterTeachersByStatus($tableName, $status,$nursery_id) {
        $output = '';
        $data = Teacher::where('status', $status)->where('nursery_id',$nursery_id)->get();
        $data = $data->map(function ($Teacher) {
            $Teacher->group_name = optional($Teacher->group)->name ?? trans('dashboard.nothing');
            $Teacher->classroom_name = optional($Teacher->classroom)->name ??trans('dashboard.nothing');
            return $Teacher;
          });


            if ($data->count() > 0) {
                return $output .= View::make('components.teachers.cardTeachers', compact('data'))->render();
            }

            return $output;
    }

    public function filterTeachersBySearch($tableName, $search ,$nursery_id) {
        $output = '';
        $data = Teacher::where('name', 'LIKE', '%' . $search . '%')->where('nursery_id',$nursery_id)->get();
        $data = $data->map(function ($Teacher) {
            $Teacher->group_name = optional($Teacher->group)->name ?? trans('dashboard.nothing');
            $Teacher->classroom_name = optional($Teacher->classroom)->name ??trans('dashboard.nothing');
            return $Teacher;
          });
        // $data = DB::table($tableName)
        //     ->select('teachers.*')
        //     ->where('teachers.name', 'LIKE', '%' . $search . '%')
        //     ->get();
            if ($data->count() > 0) {
                return $output .= View::make('components.teachers.cardTeachers', compact('data'))->render();
            }

        return $output;
    }

    public function filterTeacherByRooms($tableName, $rooms ,$nursery_id) {
        $output = '';
        $teacherIds = DB::table('classroom_teacher')->where('classroom_id', $rooms)->pluck('teacher_id');
        if (empty($teacherIds)) {
            return $output;
        }
        $data = Teacher::whereIn('id', $teacherIds)->where('nursery_id',$nursery_id)->get();

        $data = $data->map(function ($Teacher) {
            $Teacher->group_name = optional($Teacher->group)->name ?? trans('dashboard.nothing');
            $Teacher->classroom_name = optional($Teacher->classroom)->name ??trans('dashboard.nothing');
            return $Teacher;
          });

        if ($data->count() > 0) {
            return $output .= View::make('components.teachers.cardTeachers', compact('data'))->render();
        }

        return $output;
    }
    // ======== end Center managment

    // Section Leave for searching with ajax
   public function filterLeaveBySearch($tableName, $search,$nursery_id) {
        $output = '';
        $data= DB::table($tableName)
            ->join('teachers', 'teacher_leaves.teacher_id', '=', 'teachers.id')
            ->join('leaves', 'teacher_leaves.leave_id', '=', 'leaves.id')
            ->select(
                'teachers.id as teacher_id',
                'teachers.image as teacher_image',
                'teachers.name as teacher_name',
                'leaves.id as leave_id',
                'leaves.name as leave_name',
                'teacher_leaves.*'
            )
            ->where('teachers.name', 'LIKE', '%' . $search . '%')
            ->where('teachers.nursery_id',$nursery_id)
            ->get();

        if ($data->count() > 0) {
            return $output .= View::make('components.leaves.cardLeaves', compact('data'))->render();
        }


        return $output;

    }
  
  // Section Transaction for searching with ajax

    public function filterTransactionBySearch($search, $nursery_id)
    {
        $output = '';

        $admins = Admin::where('nursery_id', $nursery_id)->where('is_owner', 0)->get();
        $teachers = Teacher::where('nursery_id', $nursery_id)->get();

        $transactions  = Transaction::where('nursery_id', $nursery_id)
        ->whereHasMorph('model', ['App\Models\Teacher', 'App\Models\Admin'], function ($query) use ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        })
        ->with('model')
        ->get();
        
        // dd($transactions );


        if ($transactions->isEmpty()) {
            return '<tr class= "d-block p-3"><td colspan="7" class="text-center">No transactions found</td></tr>';
        }
    
        
        $output = View::make('components.transaction.compoTransaction', compact('transactions', 'admins', 'teachers'))->render();
    
        return $output;
    }

    public function filterTransactionByType($status, $nursery_id)
    {
        $output = '';

        $admins = Admin::where('nursery_id', $nursery_id)->where('is_owner', 0)->get();
        $teachers = Teacher::where('nursery_id', $nursery_id)->get();

        $transactions  = Transaction::where([
            ['nursery_id', $nursery_id],
            ['type', $status]
        ])->get();
        
        // dd($status);


        if ($transactions->isEmpty()) {
            return '<tr class= "d-block p-3"><td colspan="7" class="text-center">No transactions found</td></tr>';
        }
    
        
        $output = View::make('components.transaction.compoTransaction', compact('transactions', 'admins', 'teachers'))->render();
    
        return $output;
    }

    // Section Salary 
    public function filterSalaryBySearch($month, $nursery_id)
    {
        $output = '';

        $salaries = Salary::with('model')->where('nursery_id', $nursery_id)
            ->whereHasMorph('model', ['App\Models\Teacher', 'App\Models\Admin'], function ($query) use ($month) {
                $query->whereYear('month', Carbon::parse($month)->year);
                $query->whereMonth('month', Carbon::parse($month)->month);
    
            })
            ->get();

            // dd($salaries);

        
        if ($salaries->isEmpty()) {
            return '<tr class= "d-block p-3"><td colspan="7" class="text-center">No salaries found</td></tr>';
        }
        
        $output = View::make('components.salaries.compoSalaries', compact('salaries'))->render();

        return $output;
    }
  
  	
  	public function filterSubscriptionByType($status, $nursery_id)
    {
        $output = '';
        

        $subscriptions  = PermanentSubscription::with(['kid', 'plan'])
        ->where([
            ['nursery_id', $nursery_id],
            ['status', $status]
        ])->get();
        
        $kids = Kid::where('nursery_id', auth()->user()->nursery_id)->get();

        $paymentTypes = [
            'cash' => 'Cash',
            'card' => 'Card',
            'bank_transfer' => 'Bank Transfer',
        ];

        $status = [
            'active' => 'Active',
            'expired' => 'Expired',
            'canceled' => 'Canceled',
        ];

        $plans = Plan::where('nursery_id', auth()->user()->nursery_id)->get();
        // dd($subscriptions);


        if ($subscriptions->isEmpty()) {
            return '<tr class= "d-block p-3"><td colspan="7" class="text-center">No subscriptions found</td></tr>';
        }
    
        
        $output = View::make('components.subscripe.SubsSearched', compact('subscriptions', 'plans','kids', 'status', 'paymentTypes'))->render();
    
        return $output;
    }
  
  
  	
  
}
