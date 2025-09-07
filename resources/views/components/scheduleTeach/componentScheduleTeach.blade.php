<table class="table">
    <tbody>

        @php
            $eventsByHour = [];
      		$nursery_id = auth('admin')->user()->nursery_id;
            foreach ($schedules as $row) {
      			if($row->nursery_id === $nursery_id) {
      				
                	//==== Get the start time of the event =====
                	$startTime = \Carbon\Carbon::parse($row->start_time);
	
                	//===== Loop through the available hours with 30-minute slots =====
                	foreach ($hoursArr as $hrs) {
                	    $slotStart = \Carbon\Carbon::parse($hrs);
                	    $slotEnd = $slotStart->copy()->addMinutes(30);
	
                	    //======= Check if the event's start time is within the slotStart and before the next slot starts ======
                	    if ($startTime->greaterThanOrEqualTo($slotStart) && $startTime->lessThan($slotEnd)) {
                	        // Initialize array if it doesn't exist for this hour
                	        if (!isset($eventsByHour[$hrs])) {
                	            $eventsByHour[$hrs] = [];
                	        }
	
                	        //==== Add event to the time slot array =====
                	        $eventsByHour[$hrs][] = $row;
                	        break;
                	    }
                	}
      			}
            }
        @endphp

        @foreach ($hoursArr as $hrs)
            <tr>
                <th scope="row" class="col-1 p-1">
                    <span style="display: block; margin-bottom:1rem">{{ $hrs }}</span>
                </th>
                <td class="sched {{ isset($eventsByHour[$hrs]) && count($eventsByHour[$hrs]) > 1 ? 'multiple-events' : '' }}" colspan="3">
                    @if (isset($eventsByHour[$hrs]) && count($eventsByHour[$hrs]) > 0)
                        @foreach ($eventsByHour[$hrs] as $row)
                            <div class="div-slot d-flex justify-content-between align-items-center p-2"
                                style="background-color: #00b4d317; border-radius: 12px;">
                                <div class="contain-left-slot d-flex">
                                    <div class="event-icon mr-2">
                                        <img src="{{ asset('asset/assets/images/bok.png') }}" alt="Icon">
                                    </div>
                                    <div class="event-details">
                                        <div class="event-name">
                                            <strong>{{ $row->subject->name }}</strong>
                                        </div>
                                        <div class="event-time">{{ $row->start_time }} - {{ $row->end_time }}</div>
                                    </div>
                                </div>
                                <div class="contain-right-slot d-flex align-items-center">
                                    <div class="event-teacher">
                                        <img src="{{ asset('asset/assets/images/default_student_lg.png') }}"
                                            width="30px" height="30px" alt="Teacher">
                                        <span>{{ $row->teacher->name }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="file-action">
                                            <button type="button"
                                                class="btn btn-link dropdown-toggle more-vertical p-0 text-muted mx-auto"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <span class="text-muted sr-only">Action</span>
                                            </button>
                                            <div class="dropdown-menu m-2" style="">
                                                <a class="dropdown-item" href="javascript:void(0);" data-toggle="modal"
                                                    data-target="#editschedualCModal{{ $row->id }}"
                                                    data-whatever="@mdo">
                                                    <i class="fe fe-edit fe-12 mr-4"></i>Edit
                                                </a>
                                                <a class="dropdown-item" href="javascript:void(0);" data-toggle="modal"
                                                    data-target="#deleteschedualCModal{{ $row->id }}"
                                                    data-whatever="@mdo">
                                                    <i class="fe fe-delete fe-12 mr-4"></i>Delete
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Include your modal and additional functionality here -->

                            </div>
                            <!--====== Modal Delete Schedule ======-->
                        <!--delete modal table -->
                        <div class="modal fade" id="deleteschedualCModal{{ $row->id }}" tabindex="-1"
                            role="dialog" aria-labelledby="deleteschedualModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="varyModalLabel">
                                            {{ trans('home_dashboard.Delete') }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p>{{ trans('dashboard.sure_delete') }}</p>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('shcdule.destroy', $row->id) }}" method="GET">
                                            @csrf

                                            <div class="modal-footer">
                                                <button type="button" class="btn mb-2 btn-secondary"
                                                    data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                <button type="submit"
                                                    class="btn mb-2 btn-danger">{{ trans('home_dashboard.Delete') }}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--====== Modal Edit Schedule ======-->
                        <div class="modal fade" id="editschedualCModal{{ $row->id }}" tabindex="-1"
                            role="dialog" aria-labelledby="editschedualModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editschedualModalLabel">
                                            Edit Schedual</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('shcdule.update', $row->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="form-group">
                                                <label
                                                    for="teacherName">{{ trans('home_dashboard.Teacher Name') }}</label>
                                                <select class="form-control" name="teacher_id" id="teacherName">
                                                    @foreach ($teachers as $item)
                                                        <option value="{{ $item->id }}"
                                                            {{ $item->id == $row->teacher->id ? 'selected' : '' }}>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="classRoom">{{ trans('dashboard.Classroom_name') }}</label>
                                                <select class="form-control" name="classroom_id" id="classRoom">
                                                    @foreach ($classrooms as $item)
                                                        <option value="{{ $item->id }}"
                                                            {{ $item->id == $row->classroom->id ? 'selected' : '' }}>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="multi">{{ trans('columns.Subjects') }}</label>
                                                <select class="form-control" name="subject_id" id="multi"
                                                    required>
                                                    <!-- Correct name here -->
                                                    @foreach ($subjects as $item)
                                                        <option value="{{ $item->id }}"
                                                            {{ $item->id == $row->subject->id ? 'selected' : '' }}>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="date-input1">Date</label>
                                                <div class="input-group">
                                                    <input type="date" name="dateSchedule" class="form-control"
                                                        id="date-input1" value="{{ $row->set_date }}"
                                                        aria-describedby="button-addon2">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="time-input2">Start Time</label>
                                                <div class="input-group">
                                                    <input type="time" name="s_time" class="form-control"
                                                        id="time-input2"
                                                        value="{{ \Carbon\Carbon::parse($row->start_time)->format('H:i') }}"
                                                        aria-describedby="button-addon2">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="time-input23">End Time</label>
                                                <div class="input-group">
                                                    <input type="time" name="e_time" class="form-control"
                                                        id="time-input23"
                                                        value="{{ \Carbon\Carbon::parse($row->end_time)->format('H:i') }}"
                                                        aria-describedby="button-addon2">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn mb-2 btn-secondary"
                                                    data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                <button type="submit"
                                                    class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                            </div>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                        @endforeach

                        <!--====== Modal Delete Schedule ======-->
                        <!--delete modal table -->
                        <div class="modal fade" id="deleteschedualCModal{{ $row->id }}" tabindex="-1"
                            role="dialog" aria-labelledby="deleteschedualModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="varyModalLabel">
                                            {{ trans('home_dashboard.Delete') }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p>{{ trans('dashboard.sure_delete') }}</p>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('shcdule.destroy', $row->id) }}" method="GET">
                                            @csrf

                                            <div class="modal-footer">
                                                <button type="button" class="btn mb-2 btn-secondary"
                                                    data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                <button type="submit"
                                                    class="btn mb-2 btn-danger">{{ trans('home_dashboard.Delete') }}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--====== Modal Edit Schedule ======-->
                        <div class="modal fade" id="editschedualCModal{{ $row->id }}" tabindex="-1"
                            role="dialog" aria-labelledby="editschedualModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editschedualModalLabel">
                                            Edit Schedual</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('shcdule.update', $row->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="form-group">
                                                <label
                                                    for="teacherName">{{ trans('home_dashboard.Teacher Name') }}</label>
                                                <select class="form-control" name="teacher_id" id="teacherName">
                                                    @foreach ($teachers as $item)
                                                        <option value="{{ $item->id }}"
                                                            {{ $item->id == $row->teacher->id ? 'selected' : '' }}>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="classRoom">{{ trans('dashboard.Classroom_name') }}</label>
                                                <select class="form-control" name="classroom_id" id="classRoom">
                                                    @foreach ($classrooms as $item)
                                                        <option value="{{ $item->id }}"
                                                            {{ $item->id == $row->classroom->id ? 'selected' : '' }}>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="multi">{{ trans('columns.Subjects') }}</label>
                                                <select class="form-control" name="subject_id" id="multi"
                                                    required>
                                                    <!-- Correct name here -->
                                                    @foreach ($subjects as $item)
                                                        <option value="{{ $item->id }}"
                                                            {{ $item->id == $row->subject->id ? 'selected' : '' }}>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="date-input1">Date</label>
                                                <div class="input-group">
                                                    <input type="date" name="dateSchedule" class="form-control"
                                                        id="date-input1" value="{{ $row->set_date }}"
                                                        aria-describedby="button-addon2">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="time-input2">Start Time</label>
                                                <div class="input-group">
                                                    <input type="time" name="s_time" class="form-control"
                                                        id="time-input2"
                                                        value="{{ \Carbon\Carbon::parse($row->start_time)->format('H:i') }}"
                                                        aria-describedby="button-addon2">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="time-input23">End Time</label>
                                                <div class="input-group">
                                                    <input type="time" name="e_time" class="form-control"
                                                        id="time-input23"
                                                        value="{{ \Carbon\Carbon::parse($row->end_time)->format('H:i') }}"
                                                        aria-describedby="button-addon2">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn mb-2 btn-secondary"
                                                    data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                <button type="submit"
                                                    class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                            </div>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @else
                        {{-- No event for this hour --}}
                    @endif
                </td>
            </tr>
        @endforeach


    </tbody>
</table>
<style>
    .form-group {
        text-align: justify;
    }
    .table tbody tr .sched {
    color: #2A2A2A !important;
    font-size: 14px;
}

.table tbody tr .sched.multiple-events {
    display: flex;
  justify-content: space-around;
    flex-wrap: wrap;
    gap: 10px 10px;
}
</style>
