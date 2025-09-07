<?php

namespace App\Http\Controllers\dashboard;

use Carbon\Carbon;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class EventController extends Controller
{
    public function index()
    {
        return view('backend.event.event');
    }

    public function store(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'note' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:h:i A',
            'end_time' => 'nullable|date_format:h:i A',
            'all_day' => 'nullable|boolean',
        ]);

        // Format dates
        $startDate = Carbon::createFromFormat('m/d/Y', $validated['start_date'])->format('Y-m-d');
        $endDate = Carbon::createFromFormat('m/d/Y', $validated['end_date'])->format('Y-m-d');

        // Format times
        $startTime = isset($validated['start_time']) ? Carbon::createFromFormat('h:i A', $validated['start_time'])->format('H:i:s') : null;
        $endTime = isset($validated['end_time']) ? Carbon::createFromFormat('h:i A', $validated['end_time'])->format('H:i:s') : null;

        // Save the Event record to the database
        $event = new Event();
        $event->title = $validated['title'];
        $event->note = $validated['note'];
        $event->start_date = $startDate;
        $event->end_date = $endDate;
        $event->start_time = $startTime;
        $event->end_time = $endTime;
        $event->all_day = isset($validated['all_day']) ? true : false;
        $event->nursery_id = Auth::guard('admin')->user()->id;
        $event->save();

        return redirect()->back()->with('success', 'Event saved successfully!');
    }

    

    public function getEvents()
    {
        $Events = Event::all()->map(function($Event) {
            return [
                'id'=>$Event->id,
                'title' => $Event->title,
                'start' => Carbon::createFromFormat('Y-m-d', $Event->start_date)->format('Y-m-d'),
                'end' => Carbon::createFromFormat('Y-m-d', $Event->end_date)->format('Y-m-d'),
                'startTime' =>  Carbon::createFromFormat('H:i:s', $validated['start_time'])->format('h:i A') ,
                'endTime' =>  Carbon::createFromFormat('H:i:s', $validated['end_time'])->format('h:i A') ,
                'allDay' => true, // Assuming all Events are all-day events
            ];
        });
        return response()->json($Events);
    }

    public function destroy($id)
    {
       // dd($id);
        $Event = Event::findOrFail($id);
        $Event->delete();

        return response()->json(['success' => 'Event deleted successfully']);
    }
}
