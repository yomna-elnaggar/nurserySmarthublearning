<?php

namespace App\Http\Controllers\dashboard;

use Carbon\Carbon;
use App\Models\Kid;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class BirthdayController extends Controller
{
    public function index(Request $request)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $now = Carbon::now();

        
        $selectedMonth = $request->input('month', $now->format('m'));

        // Get kids with birthdays in the selected month
        $currentMonthKids = Kid::select('id', 'name', 'birth_date', 'image', 'classroom_id')
            ->with('classroom')
            ->whereMonth('birth_date', $selectedMonth)
            ->where('nursery_id', $nursery_id)->where('status','active')
            ->get();

       
        $monthName = Carbon::createFromFormat('m', $selectedMonth)->format('F');

        return view('backend.holiday.birthday', compact('currentMonthKids', 'now', 'monthName', 'selectedMonth'));
    }
}
