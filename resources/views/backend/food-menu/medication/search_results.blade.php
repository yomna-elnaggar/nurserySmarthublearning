<div class="card-bodyy">
    <table class="table table-borderless table-hover">
        <thead style="background: #00b4d31a;">
            <tr>
                <th>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="all2">
                        <label class="custom-control-label" for="all2"></label>
                    </div>
                </th>
                <th class="col-auto">{{trans('columns.name') }}</th>
                <th class="col-auto">{{trans('columns.class_room') }}</th>
                <th class="col-auto">{{trans('medication.Medication name')}}</th>
                <th class="col-auto">{{trans('medication.Dosage')}}</th>
                <th class="col-auto">{{trans('medication.Comments')}}</th>
                <th>{{trans('columns.action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($KidMedications as $item)
                <tr>
                    <td>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input checkbox" id="checkbox_{{$item->id}}">
                            <label class="custom-control-label" for="checkbox_{{$item->id}}"></label>
                        </div>
                    </td>
                    <td>
                        <div class="row d-flex align-items-baseline">
                            <div class="avatar avatar-sm mx-2">
                                <img src="{{ url($item->kid->image) }}" alt="image" class="avatar-img rounded-circle">
                            </div>
                            <p class="mb-0">
                                <a href="{{ route('kidProfile', $item->kid->id) }}"><strong>{{$item->kid->name}}</strong></a>
                            </p>
                        </div>
                    </td>
                    <td><p class="mb-0">{{$item->kid->classroom->name}}</p></td>
                    <td><p class="mb-0">{{$item->name}}</p></td>
                    <td><p class="mb-0">{{$item->dosage}}</p></td>
                    <td><p class="mb-0">{{$item->comment}}</p></td>
                    <td>
                        <div class="actions">
                            <a href="#" data-toggle="modal" data-target="#EditMedModalsearch{{$item->id}}"><img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                            <a href="javascript:void(0);" data-toggle="modal" data-target="#deleteModalsearch{{$item->id}}"><img src="{{ asset('asset/assets/images/delete.png') }}" alt=""></a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@foreach ($KidMedications as $item)
<!-- Edit Medication Modal -->
<div class="modal fade" id="EditMedModalsearch{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="MedModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="MedModalLabel">{{trans('medication.Add Medication')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="POST" action="{{route('medication.update',$item->id)}}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="class_room_id">{{trans('columns.class_room') }}</label>
                        <select class="form-control" name="class_room_id" id="class_room_id_{{$item->id}}">
                            <option value="{{$item->kid->classroom->id}}">{{ $item->kid->classroom->name }}</option>
                            @foreach ($classrooms as $row)
                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="kid_id">{{trans('columns.name') }}</label>
                        <select class="form-control" name="kid_id" id="kid_id_{{$item->id}}">
                            <option value="{{$item->kid->id}}">{{ $item->kid->name }}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name_med" class="col-form-label">{{trans('medication.Medication name')}}</label>
                        <input type="text" name="name" class="form-control" id="name_med_{{$item->id}}" value="{{$item->name}}">
                    </div>
                    <div class="form-group">
                        <label for="Dosage" class="col-form-label">{{trans('medication.Dosage')}}</label>
                        <input type="text" name="dosage" class="form-control" id="dosage_{{$item->id}}" value="{{$item->dosage}}">
                    </div>
                    <div class="form-group">
                        <label for="comments" class="col-form-label">{{trans('medication.Comments')}}</label>
                        <input type="text" name="comment" class="form-control" id="comments_{{$item->id}}" value="{{$item->comment}}">
                    </div>
                    <span>{{ trans('menu.Repeat') }}</span>
                    @php
                        $repeatDays = json_decode($item->Repeat, true) ?? [];
                    @endphp
                    <div id="repeatDays_{{$item->id}}" class="row p-4">
                        @php
                            $daysOfWeek = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                        @endphp
                        @foreach($daysOfWeek as $index => $day)
                            <div class="col-md-3 mb-3 custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" name="Repeat[]" value="{{ $day }}" id="customCheck{{$item->id}}__{{ $index + 1 }}" @if(in_array($day, $repeatDays)) checked @endif>
                                <label class="custom-control-label" for="customCheck{{$item->id}}__{{ $index + 1 }}">{{ trans('menu.'.$day) }}</label>
                            </div>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Medication Modal -->
<div class="modal fade" id="deleteModalsearch{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="varyModalLabel">{{ trans('home_dashboard.Delete') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>{{trans('dashboard.sure_delete')}}</p>
            </div>
            <div class="modal-body">
                <form action="{{route('medication.destroy',$item->id)}}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{$item->id}}">
                    <div class="modal-footer">
                        <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                        <button type="submit" class="btn mb-2 btn-danger">{{ trans('home_dashboard.Delete') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach


<script>
    const selectAllCheckboox = document.getElementById('all2');
    const checkboxees = document.querySelectorAll('.checkbox');
    console.log(checkboxees);
    selectAllCheckboox.addEventListener('change', function() {
        checkboxees.forEach(checkbox => {
            checkbox.checked = selectAllCheckboox.checked;
        });
    });
</script>
<script>
    $(document).ready(function () {
        $('select[name="class_room_id"]').on('change', function () {
            var class_room_id = $(this).val();
            var modalId = $(this).closest('.modal').attr('id');
            if (class_room_id) {
                $.ajax({
                    url: "{{ URL::to('classesKid') }}/" + class_room_id,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#' + modalId + ' select[name="kid_id"]').empty();
                        $.each(data, function (key, value) {
                            $('#' + modalId + ' select[name="kid_id"]').append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                });
            } else {
                console.log('AJAX load did not work');
            }
        });
    });
</script>
<style>
    table td a{
        text-decoration: none !important;
    }
    table td a, table td a strong, table td p {
        color:#323C47 !important;
    }
</style>
