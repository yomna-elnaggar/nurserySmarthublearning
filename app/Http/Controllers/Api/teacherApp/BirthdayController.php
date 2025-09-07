<?php
namespace App\Http\Controllers\Api\teacherApp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kid;
use Carbon\Carbon;

class BirthdayController extends Controller
{
    public function getUpcomingBirthdays(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id = $teacher->nursery_id;
        $now = Carbon::now();
        $firstDayNextMonth = $now->copy()->addMonth()->startOfMonth();
        $lastDayNextMonth = $now->copy()->addMonth()->endOfMonth();

        // Kids with birthdays in the current month
        $currentMonthKids = Kid::whereMonth('birth_date', $now->month)
            ->where('nursery_id', $nursery_id)->where('status', 'active')
            ->get(['name', 'birth_date', 'image'])
            ->map(function ($kid) {
                return [
                    'name' => $kid->name,
                    'birth_date' => $kid->birth_date,
                    'image' => url($kid->image),
                ];
            });

        // Kids with birthdays in the next month
        $nextMonthKids = Kid::where('nursery_id', $nursery_id)
            ->whereMonth('birth_date', $firstDayNextMonth->month)->where('status', 'active')
            ->get(['name', 'birth_date', 'image'])
            ->map(function ($kid) {
                return [
                    'name' => $kid->name,
                    'birth_date' => $kid->birth_date ,
                    'image' => url($kid->image),
                ];
            });

        $success = [
            'code' => 200,
            'status' => true,
            'message' => 'Success',
            'data' => [
                [
                    'month_name' => $now->format('F'),
                    'birthdate_kid' => $currentMonthKids,
                ],
                [
                    'month_name' => $firstDayNextMonth->format('F'),
                    'birthdate_kid' => $nextMonthKids,
                ]
            ],
        ];

        return response()->json($success, 200);
    }
}
