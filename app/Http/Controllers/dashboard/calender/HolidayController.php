<?php

namespace App\Http\Controllers\dashboard\calender;

use Carbon\Carbon;
use App\Models\Kid;
use App\Models\Holiday;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Nursery;
use App\Models\MarkHoliday;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class HolidayController extends Controller
{
    public function index()
    {

        if (Auth::guard('admin')->user()->can('access calendar')) {
            return view('backend.calender.holiday.holidays');
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }
    public function fetchEvents()
    {
      	$nuresery_id = Auth::user()->nursery_id;
        $currentYear = Carbon::now()->year;
        $holidays = Holiday::where('nursery_id', $nuresery_id)->get();
        $markedHolidays = MarkHoliday::where('nursery_id', $nuresery_id)->get();
        $events = [];

        //======= Single holidays =======
        foreach ($holidays as $holiday) {
            $events[] = [
                'id' => $holiday->id,
                'title' => $holiday->title,
                'start' => $holiday->start_date,
                'end' => $holiday->end_date,
                'color' => $holiday->color,
                'type' => 'edit'
            ];
        }

        //======= Recurring holidays =======
        foreach ($markedHolidays as $markedHoliday) {
            
          $events[] = [
            'id' => $markedHoliday->id,
            'title' => $markedHoliday->occassion,
            'start' => $markedHoliday->date,
            'end' => $markedHoliday->date,
            'color' => '#ddd',
            'type' => 'markHoliday'
          ];
        }

        return $events;
    }

    // public function fetchMarkHoliday() {
    //     $defaultHolidy = MarkHoliday::all();

    //     $defualtHoliday = array();
    //     foreach($defaultHolidy as $item) {
    //         $defualtHoliday[] =[
    //             'descr' => $item->descr,
    //             'repeat' => $item->map(function($get){
    //                 return [
    //                     'repeat' => $get->repeat,
    //                 ];
    //             })
    //         ];
    //     }
    //     return response()->json([
    //         'defualtHoliday' => $defualtHoliday
    //     ]);
    // }

    public function storeHoliday(Request $request)
    {
        $currentYear = Carbon::now()->year;

        $days = $request->input('days');
        $markedHolidays = [];

        foreach ($days as $day) {
            // Create a Carbon instance for the start of the current year
            $startDate = Carbon::createFromDate($currentYear, 1, 1);

            // Adjust the start date to the first occurrence of the given day (e.g., 'Friday', 'Sunday') in the current year
            $startDate->modify('next ' . $day);

            // Loop through the entire year to save all occurrences of the specified day
            while ($startDate->year == $currentYear) {
                // Store both the day and the next occurrence date in the database
                $markHoliday = MarkHoliday::create([
                    'occassion' => $request->occassion,
                    'day' => $day, // Store the day (e.g., 'Friday')
                    'date' => $startDate->format('Y-m-d'), // Store the calculated date
                    'nursery_id' => auth('admin')->user()->nursery_id,
                ]);

                // Add the holiday to the array
                $markedHolidays[] = $markHoliday;
              	$this->markAttendanceForHoliday($startDate->format('Y-m-d'), $startDate->format('Y-m-d'));

                // Move to the next week for the same day
                $startDate->modify('+1 week');
            }
        }

        return response()->json($markedHolidays);
    }



    public function updateHoliday(Request $request, $id) {
       // if (Auth::guard('admin')->user()->can('edit Holiday')) {
            $validatedData = $request->validate([
                'days' => 'required|array',
                'occassion' => 'required|string|max:255',
            ]);

            $holiday = MarkHoliday::findOrFail($id);

            MarkHoliday::where('occassion', $holiday->occassion)->delete();

            foreach ($validatedData['days'] as $day) {
                $holiday_up = MarkHoliday::create([
                    'occassion' => $validatedData['occassion'],
                    'day' => $day,
                    'nursery_id' =>auth('admin')->user()->nursery_id,
                ]);
            }

            return response()->json($holiday_up);
      //  } else {
      //      return abort(403, 'Unauthorized action.');
      //  }
    }


    public function store(Request $request)
    {
      //  if (Auth::guard('admin')->user()->can('add Holiday')) {

            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'start' => 'required|date',
                'end' => 'required|date',
            ]);

            // $events = [];
            // foreach ($request->events as $eventData) {
            //     $event = new Holiday();
            //     $event->title = $eventData['title'];
            //     $event->start_date = $eventData['start'];
            //     $event->end_date = $eventData['end'];
            //     $event->save();
            //     $events[] = $event;
            // }

            // return response()->json($events, 201);
            $event = new Holiday;
            $event->title = $validatedData['title'];
            $event->start_date = $validatedData['start'];
            $event->end_date = $validatedData['end'];
            $event->color = $request->color;
            $event->nursery_id = Auth::guard('admin')->user()->nursery_id;
            $event->save();
      
       		$this->markAttendanceForHoliday($event->start_date, $event->end_date);

     //       return response()->json($event);
     //   } else {
     //       return abort(403, 'Unauthorized action.');
     //   }
    }

    public function update(Request $request, $id)
    {
     //   if (Auth::guard('admin')->user()->can('edit Holiday')) {
            // dd($id);
            $event = Holiday::findOrFail($id);
            $event->title = $request->title;
            $event->start_date = $request->start;
            $event->end_date = $request->end;
            $event->color = $request->color;
            $event->save();

            return response()->json($event);
     //   } else {
     //       return abort(403, 'Unauthorized action.');
     //   }
    }

    // public function store(Request $request)
    // {
    //     // Validate the request data
    //     $validated = $request->validate([
    //         'title' => 'required|string|max:255',
    //         'note' => 'nullable|string',
    //         'start_date' => 'required|date',
    //         'end_date' => 'required|date|after_or_equal:start_date',
    //     ]);

    //     $start_date = Carbon::createFromFormat('m/d/Y', $validated['start_date'])->format('Y-m-d');
    //     $end_date = Carbon::createFromFormat('m/d/Y', $validated['end_date'])->format('Y-m-d');

    //     // Save the holiday record to the database
    //     $holiday = new Holiday();
    //     $holiday->title = $validated['title'];
    //     $holiday->note = $validated['note'];
    //     $holiday->start_date = $start_date;
    //     $holiday->end_date = $end_date;
    //     $holiday->nursery_id = Auth::guard('admin')->user()->id;
    //     $holiday->save();

    //     return redirect()->back()->with('success', 'Holiday saved successfully!');
    // }

    // public function getHolidays()
    // {
    //     $holidays = Holiday::all()->map(function($holiday) {
    //         return [
    //             'id'=>$holiday->id,
    //             'title' => $holiday->title,
    //             'start' => Carbon::createFromFormat('Y-m-d', $holiday->start_date)->format('Y-m-d'),
    //             'end' => Carbon::createFromFormat('Y-m-d', $holiday->end_date)->format('Y-m-d'),
    //             'allDay' => true, // Assuming all holidays are all-day events
    //         ];
    //     });
    //     return response()->json($holidays);
    // }

    public function destroy($id)
    {
        $event = Holiday::findOrFail($id);

        $startDate = $event->start_date;
        $endDate = $event->end_date;

        $nursery_id = auth('admin')->user()->nursery_id;

        $this->deleteAttendanceRecords($startDate, $endDate, $nursery_id);

        $event->delete();

        return response()->json(['message' => 'Holiday and associated attendance records deleted successfully']);
    }

    public function destroyMarkHolidays($id)
    {
        $holiday = MarkHoliday::findOrFail($id);

        $nursery_id = auth('admin')->user()->nursery_id;
      
        $currentYear = Carbon::now()->year;
        $startDate = Carbon::createFromDate($currentYear, 1, 1);
        $endDate = Carbon::createFromDate($currentYear, 12, 31);

        $this->deleteAttendanceRecords($startDate->format('Y-m-d'), $endDate->format('Y-m-d'), $nursery_id);
        MarkHoliday::where('occassion', $holiday->occassion)->delete();

        return response()->json(['message' => 'Marked holidays and associated attendance records deleted successfully']);
    }


    public function birthday()
    {
        return view('backend.holiday.birthday');
    }

    // public function getBirthdays(Request $request)
    // {
    //     $month = $request->input('month');
    //     $year = $request->input('year');

    //     $birthdays = Kid::whereMonth('birth_date', $month)
    //                     ->whereYear('birth_date', $year)
    //                     ->get();

    //     return response()->json([
    //         'birthdays' => $birthdays
    //     ]);
    // }

      protected function markAttendanceForHoliday($start_date, $end_date)
  {
      $start = Carbon::parse($start_date);
      $end = Carbon::parse($end_date);

      // Get the current nursery ID
      $nursery_id = auth('admin')->user()->nursery_id;

      // Fetch all active teachers and kids in this nursery
      $activeTeachers = DB::table('teachers')
                          ->where('nursery_id', $nursery_id)
                          ->where('status', 'active')
                          ->pluck('id');

      $activeKids = DB::table('kids')
                      ->where('nursery_id', $nursery_id)
                      ->where('status', 'active')
                      ->pluck('id');

      // Loop through each date in the range
      for ($date = $start; $date->lte($end); $date->addDay()) {
          // Loop through all active teachers
          foreach ($activeTeachers as $teacher_id) {
              DB::table('teacher_attendances')->updateOrInsert(
                  [
                      'date' => $date->format('Y-m-d'),
                      'teacher_id' => $teacher_id,
                  ],
                  [
                      'type' => 'holiday',
                      'date' => $date->format('Y-m-d'),
                  ]
              );
          }

          // Loop through all active kids
          foreach ($activeKids as $kid_id) {
              DB::table('kid_attendances')->updateOrInsert(
                  [
                      'date' => $date->format('Y-m-d'),
                      'kid_id' => $kid_id,
                  ],
                  [
                      'type' => 'holiday',
                      'date' => $date->format('Y-m-d'),
                  ]
              );
          }
      }
  }
  
  protected function deleteAttendanceRecords($startDate, $endDate, $nursery_id)
  {
      // Delete related attendance for teachers during the holiday period
      DB::table('teacher_attendances')
          ->where('type', 'holiday')
          ->whereBetween('date', [$startDate, $endDate])
          ->whereIn('teacher_id', function ($query) use ($nursery_id) {
              $query->select('id')
                    ->from('teachers')
                    ->where('nursery_id', $nursery_id);
          })
          ->delete();

      // Delete related attendance for kids during the holiday period
      DB::table('kid_attendances')
          ->where('type', 'holiday')
          ->whereBetween('date', [$startDate, $endDate])
          ->whereIn('kid_id', function ($query) use ($nursery_id) {
              $query->select('id')
                    ->from('kids')
                    ->where('nursery_id', $nursery_id);
          })
          ->delete();
  }





}
