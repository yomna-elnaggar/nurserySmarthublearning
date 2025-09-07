<table class="table table-hover table-sm">
    <thead>
        <tr>
            <th class="px-2" style="vertical-align: middle;">
                {{ trans('home_dashboard.kid  Name') }}
            </th>
            @for ($i = 1; $i <= 31; $i++)
                <th class="pr-2 pl-1 f-11">{{ $i }}</th>
            @endfor
        </tr>
    </thead>
    <tbody>
        @foreach ($kids as $kid)
            <tr>
                <td><a href="{{route('kidProfile',$kid->id)}}">{{ $kid->name }}</a></td>
                @for ($day = 1; $day <= 31; $day++)
                    @php
                        $date = \Carbon\Carbon::create($currentYear, $currentMonth, $day)->toDateString();
                        $attendance = $attendanceRecords->has($kid->id) ? $attendanceRecords[$kid->id]->firstWhere('date', $date) : null;
                    @endphp
                    <td>
                        @if ($attendance)
                            @if ($attendance->type == 'Present')
                                <svg class="svg-inline--fa fa-check fa-w-16 text-primary" aria-hidden="true"
                                    focusable="false" data-prefix="fa" data-icon="check" role="img"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                    data-fa-i2svg="">
                                    <path fill="currentColor"
                                        d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z">
                                    </path>
                                </svg>
                            @elseif ($attendance->type == 'Absent')
                                <svg class="svg-inline--fa fa-times fa-w-11 text-lightest"
                                    aria-hidden="true" focusable="false" data-prefix="fa" data-icon="times"
                                    role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 352 512"
                                    data-fa-i2svg="">
                                    <path fill="currentColor"
                                        d="M242.72 256l100.07-100.07c12.28-12.28 12.28-32.19 0-44.48l-22.24-22.24c-12.28-12.28-32.19-12.28-44.48 0L176 189.28 75.93 89.21c-12.28-12.28-32.19-12.28-44.48 0L9.21 111.45c-12.28 12.28-12.28 32.19 0 44.48L109.28 256 9.21 356.07c-12.28 12.28-12.28 32.19 0 44.48l22.24 22.24c12.28 12.28 32.2 12.28 44.48 0L176 322.72l100.07 100.07c12.28 12.28 32.2 12.28 44.48 0l22.24-22.24c12.28-12.28 12.28-32.19 0-44.48L242.72 256z">
                                    </path>
                                </svg>
                            @elseif ($attendance->type == 'Holiday')
                                <svg class="svg-inline--fa fa-star fa-w-18 text-warning" aria-hidden="true"
                                    focusable="false" data-prefix="fa" data-icon="star" role="img"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                                    data-fa-i2svg="">
                                    <path fill="currentColor"
                                        d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z">
                                    </path>
                                </svg>
                            @endif
                      
                      		<button type="button"
                                  class="btn btn-sm rounded-circle border border-primary text-primary
                                         d-flex align-items-center justify-content-center p-0 open-attendance-modal"
                                  style="width: 28px; height: 28px;"
                                  data-kid-id="{{ $kid->id }}"
                                  data-type="{{ $attendance->type ?? '' }}"
                                  data-date="{{ $date }}"
                                  title="تعديل الحضور">
                              <i class="fa fa-pen"></i>
                            </button>
                        @endif
                    </td>
                @endfor
            </tr>
        @endforeach
    </tbody>
</table>


<script>
$(document).ready(function () {
    // Delegated event for dynamically replaced elements
    $(document).on('click', '.open-attendance-modal', function () {
      
        let kidId = $(this).data('kid-id');
        let type = $(this).data('type');
        let date = $(this).data('date');

        $('#kid_id_input').val(kidId);
        $('#date_input').val(date);

        $('.attendance-type').prop('checked', false);

        if (type === 'Present') {
            $('#present').prop('checked', true);
        } else if (type === 'Absent') {
            $('#absent').prop('checked', true);
        } else if (type === 'Holiday') {
            $('#holiday').prop('checked', true);
        }

        $('#editAttendanceModal').modal('show');
    });

    $('#updateAttendanceForm').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: '{{ route("attendKid.updateType") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function (res) {
                $('#editAttendanceModal').modal('hide');
                location.reload(); // Optional: replace with AJAX update
            },
            error: function () {
                alert('حدث خطأ أثناء التحديث');
            }
        });
    });
});
</script>
