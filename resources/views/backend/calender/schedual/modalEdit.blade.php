<div class="modal fade" id="editschedualModal{{$row->id}}" tabindex="-1" role="dialog" aria-labelledby="editschedualModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editschedualModalLabel">
                    {{trans('dashboard.Edit Schedual')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('shcdule.update', $row->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="teacherName">{{ trans('home_dashboard.Teacher Name') }}</label>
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
                        <select class="form-control" name="subject_id" id="multi" required>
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
                            <input type="date" name="dateSchedule" class="form-control" id="date-input1"
                                value="{{ $row->set_date }}" aria-describedby="button-addon2">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="time-input2">Start Time</label>
                        <div class="input-group">
                            <input type="time" name="s_time" class="form-control" id="time-input2"
                                value="{{ \Carbon\Carbon::parse($row->start_time)->format('H:i') }}"
                                aria-describedby="button-addon2">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="time-input23">End Time</label>
                        <div class="input-group">
                            <input type="time" name="e_time" class="form-control" id="time-input23"
                                value="{{ \Carbon\Carbon::parse($row->end_time)->format('H:i') }}"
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
<style>
    .form-group {
        text-align: justify;
    }
</style>
