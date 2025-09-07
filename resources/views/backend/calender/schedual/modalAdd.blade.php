
<div class="modal fade" id="schedualModal" tabindex="-1" role="dialog" aria-labelledby="schedualModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="schedualModalLabel">
                    {{trans('dashboard.New Schedual')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{route('shcdule.store')}}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="teacherName">Teacher Name</label>
                        <select class="form-control" name="teacher_id" id="teacherName">
                            <option value="">Select Teacher</option>
                            @foreach ($teachers as $item)
                                <option value="{{$item->id}}">{{ $item->name }}</option>
                            @endforeach

                        </select>
                    </div>
                    <div class="form-group">
                        <label for="classRoom">{{ trans('dashboard.Classroom_name') }}</label>
                        <select class="form-control" name="classroom_id" id="classRoom">
                            {{-- @foreach ($classrooms as $item)
                                <option value="{{$item->id}}">{{$item->name}}</option>
                            @endforeach --}}
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="multi">{{ trans('columns.Subjects') }}</label>
                        <select class="form-control" name="subject_ids" id="multi">
                            {{-- @foreach ($subjects as $item)
                                <option value="{{$item->id}}">{{$item->name}}</option>
                            @endforeach --}}
                        </select>
                    </div>
                  
                    
                    <div class="form-group">
                        <label for="date-input1">Date</label>
                        <div class="input-group">
                            <input type="date" name="dateSchedule" class="form-control" id="date-input1"
                                value="04/24/2020" aria-describedby="button-addon2">

                        </div>
                    </div>
                  	<div class="form-group">
                        <label>Apply to:</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="schedule_type" id="specificDate" value="specific" checked>
                            <label class="form-check-label" for="specificDate">
                                Specific Date
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="schedule_type" id="allWeekdays" value="all_weekdays">
                            <label class="form-check-label" for="allWeekdays">
                                All occurrences of this weekday in the month
                            </label>
                        </div>
                    </div>
                  	<input type="hidden" name="weekday" id="weekdayInput">
                    <div class="form-group">
                        <label for="time-input2">Start Time</label>
                        <div class="input-group">
                            <input type="time" name="s_time" class="form-control" id="time-input2"
                                aria-describedby="button-addon2">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="time-input23">End Time</label>
                        <div class="input-group">
                            <input type="time" name="e_time" class="form-control" id="time-input23"
                                aria-describedby="button-addon2">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn mb-2 btn-secondary"
                            data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>



