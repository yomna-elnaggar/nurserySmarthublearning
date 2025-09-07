<?php

namespace App\Http\Controllers\dashboard\groups;

use App\Models\Kid;
use App\Models\Group;
use App\Models\Classroom;
use App\Traits\FilterTrait;
use Illuminate\Http\Request;
use App\Exports\KidsGroupExport;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\GroupRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class GroupsController extends Controller
{
    use FilterTrait;

    public function index()
    {
        if (Auth::guard('admin')->user()->can('access group')) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $group = Group::where('nursery_id',$nursery_id)->with('kids')->paginate(9);
            $classrooms = Classroom::select('id','name')->where('nursery_id',$nursery_id)->active()->get();
            $Kids = Kid::select('id', 'name')->where('nursery_id',$nursery_id)->get();

            return view('backend.center-management.groups.index', compact('group','Kids','classrooms'));
        }else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(GroupRequest $request)
    {
        if (Auth::guard('admin')->user()->can('add group')) {
            $validated = $request->validated();
            // $nursery_id = auth('admin')->user()->nursery_id;
            if ($validated) {
                Group::create([
                    'name' => $request->name,
                    'status' => $request->status,
                    'nursery_id' => Auth::guard('admin')->user()->nursery_id
                ]);

                toastr()->closeButton()->addSuccess(trans('message.success'));

                return redirect()->back();
            }
            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        }else {
            return abort(403, 'Unauthorized action.');
        }
    }
    public function update(GroupRequest $request, $id)
    {
        if (Auth::guard('admin')->user()->can('edit group')) {
            $group = Group::findOrFail($id);
            $validated = $request->validated();
            // $nursery_id = auth('admin')->user()->nursery_id;
            if ($validated) {

                $group->name = $request->name;
                $group->status = $request->status;
                $group->nursery_id = Auth::guard('admin')->user()->nursery_id;
                $group->update();

                toastr()->closeButton()->addSuccess(trans('message.success'));

                return redirect()->back();
            }
            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        }else {
            return abort(403, 'Unauthorized action.');
        }
    }
    // === Live Search with Status Ajax
    public function filterStatus(Request $request)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;

        $req = $request->status;
        $group = Group::select('id', 'name', 'status')
        ->where('nursery_id',$nursery_id)->with('kids')
        ->when($req, function ($query, $req) {
            return $query->where('status', $req);
        })
        ->get();
        $Kids = Kid::select('id', 'name')->where('nursery_id',$nursery_id)->get();

        return view('components.groups.cardGroups', compact('group','Kids'))->render();
    }

    // === Live Search with Ajax
    public function filterSearch(Request $request)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;

        $req = $request->q;
        $group = Group::select('id', 'name', 'status')->where
        ('name', 'LIKE', '%' . $req . '%')->
        where('nursery_id',$nursery_id)->with('kids')
            ->get();
        $Kids = Kid::select('id', 'name')->where('nursery_id',$nursery_id)->get();

        return view('components.groups.cardGroups', compact('group','Kids'))->render();
    }

    public function destroy($id)
    {
        if (Auth::guard('admin')->user()->can('delete group')) {
            $group = Group::findOrFail($id);
            $group->delete();
            toastr()->closeButton()->addSuccess(trans('message.delete'));
            return redirect()->back();
        }else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function showKid($group_id)
    {
        if (Auth::guard('admin')->user()->can('access kid')) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $group = Group::findOrFail($group_id);
            $kids = $group->kids;

            $kids = $kids->map(function ($kid) {
                $kid->group_name = optional($kid->group)->name ?? trans('dashboard.nothing');
                $kid->classroom_name = optional($kid->classroom)->name ??trans('dashboard.nothing');
                $kid->father = optional($kid->parent)->father_name ?? trans('dashboard.nothing');
                $kid->mother = optional($kid->parent)->mother_name ?? trans('dashboard.nothing');
                return $kid;
            });

            $classrooms = Classroom::select('id','name')->where('nursery_id',$nursery_id)->get();
            $groups = Group::select('id','name')->where('nursery_id',$nursery_id)->get();

            return view('backend.center-management.groups.showStudentsByGroup',compact('kids','classrooms','group','groups'));
        }else {

            return abort(403, 'Unauthorized action.');
        }

    }
    public function stfilterSearch(Request $request)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $req = $request->q;
        $group_id = $request->group_id;

        $kids = Kid::whereHas('groups', function ($req) use ($group_id) {
                          $req->where('group_id', $group_id);
                      })
      		->where('name', 'LIKE', '%'. $req . '%')
            ->where('nursery_id', $nursery_id)
            ->get();




        return view('components.groups.cardGroupsKid', compact('kids'))->render();
    }

    public function stfilterRoom(Request $request)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $req = $request->q;
        $group_id = $request->group_id;


        $query = Kid::whereHas('groups', function ($req) use ($group_id) {
                          $req->where('group_id', $group_id);
                      })
    	 ->where('nursery_id', $nursery_id);


        if (!empty($req)) {
            $query->where('classroom_id', $req);
        }
        $kids = $query->get();
        return view('components.groups.cardGroupsKid', compact('kids'))->render();
    }


    public function getKidsForGroup(Request $request, $groupId)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $group = Group::findOrFail($groupId);
        $Kids = Kid::where('nursery_id',$nursery_id)->where('status','active')->get();

        if ($request->ajax()) {
            return view('backend.center-management.groups.partials', compact('Kids', 'group'))->render();
        }

        return view('backend.center-management.groups.index', compact('Kids', 'group'));
    }



    public function groupKidStore(Request $request,$group_id)
    {
      //dd($request->all());

        $group = Group::findOrFail($group_id);

        $group->kids()->sync($request->input('kids', []));
        toastr()->closeButton()->addSuccess(trans('message.success'));

        return redirect()->back();

    }
    public function filterStudents(Request $request)
    {
      	$nursery_id = Auth::guard('admin')->user()->nursery_id;
        $query = Kid::query();
        $group = Group::with('kids')->findOrFail($request->id);

        if ($request->has('classroom_id') && !empty($request->classroom_id)) {
            $query->where('classroom_id', $request->classroom_id);
        }

        if ($request->has('search_term') && !empty($request->search_term)) {
            $query->where('name', 'LIKE', '%' . $request->search_term . '%');
        }

        $kids = $query->where('nursery_id',$nursery_id)->get();

        return view('backend.center-management.groups.partials', compact('kids','group'));
    }


    public function export($group_id)
    {
        return Excel::download(new KidsGroupExport($group_id), 'Kids.xlsx');
    }

    public function destroyKidGroup(Request $request)
    {
        $request->validate([
            'kid_id' => 'required|exists:kids,id',
            'id' => 'required|exists:groups,id',
        ]);

        $group = Group::findOrFail($request->input('id'));
        $group->kids()->detach($request->input('kid_id'));

        toastr()->closeButton()->addSuccess(trans('message.delete'));
        return redirect()->back();
    }

}
