<?php
namespace App\Http\Controllers\dashboard;

use Carbon\Carbon;
use App\Models\Kid;
use App\Models\Holiday;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HolidayController extends Controller
{
    public function index()
    {
        return view('Backend.holiday.holiday');
    }

    public function store(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'note' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $start_date = Carbon::createFromFormat('m/d/Y', $validated['start_date'])->format('Y-m-d');
        $end_date = Carbon::createFromFormat('m/d/Y', $validated['end_date'])->format('Y-m-d');

        // Save the holiday record to the database
        $holiday = new Holiday();
        $holiday->title = $validated['title'];
        $holiday->note = $validated['note'];
        $holiday->start_date = $start_date;
        $holiday->end_date = $end_date;
        $holiday->nursery_id = Auth::guard('admin')->user()->id;
        $holiday->save();

        return redirect()->back()->with('success', 'Holiday saved successfully!');
    }

    public function getHolidays()
    {
        $holidays = Holiday::all()->map(function($holiday) {
            return [
                'id'=>$holiday->id,
                'title' => $holiday->title,
                'start' => Carbon::createFromFormat('Y-m-d', $holiday->start_date)->format('Y-m-d'),
                'end' => Carbon::createFromFormat('Y-m-d', $holiday->end_date)->format('Y-m-d'),
                'allDay' => true, // Assuming all holidays are all-day events
            ];
        });
        return response()->json($holidays);
    }

    public function destroy($id)
    {
       // dd($id);
        $holiday = Holiday::findOrFail($id);
        $holiday->delete();

        return response()->json(['success' => 'Holiday deleted successfully']);
    }

    public function birthday()
    {
        return view('backend.holiday.birthday');
    }

    public function getBirthdays(Request $request)
    {
        $month = $request->input('month');
        $year = $request->input('year');

        $birthdays = Kid::whereMonth('birth_date', $month)
                        ->whereYear('birth_date', $year) 
                        ->get();

        return response()->json([
            'birthdays' => $birthdays
        ]);
    }


    

}
