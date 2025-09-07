<!-- modal Add Medication-->
<div class="modal fade" id="EditMedModal{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="MedModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="MedModalLabel">
                    {{trans('medication.Add Medication')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{route('medication.update',$item->id)}}" id="addnurseryForm" enctype="multipart/form-data">
                @csrf
                    <div class="form-group mb-3">
                        <label for="class_room_id">{{trans('columns.class_room') }}</label>
                        <select class="form-control" name="class_room_id" id="class_room_id">
                            <option value="{{$item->kid->classroom->id}}">{{ $item->kid->classroom->name }}</option>
                            @foreach ($classrooms as $row)
                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="kid_id">{{trans('columns.name') }}</label>
                        <select class="form-control" name="kid_id" id="kid_id">
                            <option value="{{$item->kid->id}}">{{ $item->kid->name }}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name_med" class="col-form-label name_med">{{trans('medication.Medication name')}}</label>
                        <input type="text" name="name" class="form-control" id="name"
                            placeholder="" value="{{$item->name}}">
                    </div>
                    <div class="form-group">
                        <label for="Dosage" class="col-form-label name_med">{{trans('medication.Dosage')}}</label>
                        <input type="text" name="dosage" class="form-control" id="Dosage"
                            placeholder=""  value="{{$item->dosage}}">
                    </div>
                    <div class="form-group">
                        <label for="name_med" class="col-form-label name_med">{{trans('medication.Comments')}}</label>
                        <input type="text" name="comment" class="form-control" id="comments"
                            placeholder=""  value="{{$item->comment}}">
                    </div>
                    <span>{{ trans('menu.Repeat') }}</span>
                    @php
                        $repeatDays = json_decode($item->Repeat, true) ?? [];
                    @endphp
                    <div id="kidsList" class="row p-4">
                        @php
                            $daysOfWeek = [
                                'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'
                            ];
                        @endphp
                        @foreach($daysOfWeek as $index => $day)
                            <div class="col-md-3 mb-3 custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" name="Repeat[]" value="{{ $day }}" id="customCheck{{ $item->id }}_{{ $index + 1 }}" 
                                @if(in_array($day, $repeatDays)) checked @endif>
                                <label class="custom-control-label" for="customCheck{{ $item->id }}_{{ $index + 1 }}">{{ trans('menu.'.$day) }}</label>
                            </div>
                        @endforeach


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
