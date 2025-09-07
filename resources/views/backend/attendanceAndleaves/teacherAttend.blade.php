@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4 responStudents">
                    <div class="col cold">
                        <form method="GET" class="form">
                            <div class="form-row align-items-center">
                                <div class="form-group col-auto my-0 ml-3">
                                    <label for="search" class="sr-only">{{ trans('columns.search') }}</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="{{ trans('columns.search') }}">
                                </div>

                        </form>
                        <div class="col ml-auto mr-3">
                            <div class="dropdown float-right">
                                <button type="button" class="btn btn-primary float-right ml-3"
                                                data-toggle="modal" data-target="#varyModal"
                                                data-whatever="@mdo" style="width: 180px">{{ trans('home_dashboard.Mark Attendance') }}
                                                +</button>
                                                <a href="{{route('attendTeacher.export')}}" class="btn"
                                                    style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF; margin-right: 8px;"><span
                                                    class="fe fe-file-plus fe-16 mr-2"></span>{{ trans('dashboard.Export') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 my-4">
                        {{-- <h2 class="h4 mb-1">{{ trans('home_dashboard.Attendance list for teachers') }}</h2> --}}
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="toolbar row mb-3 ">
                                    <div class="col">
                                        <form id="attendance-form"  method="GET">
                                            <div class="row">
                                                <div class="form-group col-md-3">
                                                    <label for="example-month">{{ trans('columns.Month') }}</label>
                                                    <input class="form-control" id="example-month" type="month" name="month" value="{{ $currentYear . '-' . $currentMonth }}" style="min-width: 160px;
    border-radius: 12px;">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="div_note">
                                    <span>{{ trans('home_dashboard.Note') }}:</span>
                                    <ul class="flex-wrap">
                                        <li>
                                            <svg class="svg-inline--fa fa-star fa-w-18 text-warning" aria-hidden="true"
                                                focusable="false" data-prefix="fa" data-icon="star" role="img"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                                                data-fa-i2svg="">
                                                <path fill="currentColor"
                                                    d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z">
                                                </path>
                                            </svg>
                                            {{ trans('home_dashboard.Holiday') }}
                                        </li>
                                        <li>
                                            <svg class="svg-inline--fa fa-check fa-w-16 text-primary" aria-hidden="true"
                                                focusable="false" data-prefix="fa" data-icon="check" role="img"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                                data-fa-i2svg="">
                                                <path fill="currentColor"
                                                    d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z">
                                                </path>
                                            </svg>
                                            {{ trans('home_dashboard.Present') }}
                                        </li>
                                        <li>
                                            <svg class="svg-inline--fa fa-times fa-w-11 text-lightest"
                                                aria-hidden="true" focusable="false" data-prefix="fa" data-icon="times"
                                                role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 352 512"
                                                data-fa-i2svg="">
                                                <path fill="currentColor"
                                                    d="M242.72 256l100.07-100.07c12.28-12.28 12.28-32.19 0-44.48l-22.24-22.24c-12.28-12.28-32.19-12.28-44.48 0L176 189.28 75.93 89.21c-12.28-12.28-32.19-12.28-44.48 0L9.21 111.45c-12.28 12.28-12.28 32.19 0 44.48L109.28 256 9.21 356.07c-12.28 12.28-12.28 32.19 0 44.48l22.24 22.24c12.28 12.28 32.2 12.28 44.48 0L176 322.72l100.07 100.07c12.28 12.28 32.2 12.28 44.48 0l22.24-22.24c12.28-12.28 12.28-32.19 0-44.48L242.72 256z">
                                                </path>
                                            </svg>
                                            {{ trans('home_dashboard.Absent') }}
                                        </li>
                                        <li>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" aria-hidden="true" focusable="false" viewBox="0 0 512 512">
                                                <path
                                                  fill="currentColor"
                                                  d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm0 448c-110.5 0-200-89.5-200-200S145.5 56 256 56s200 89.5 200 200-89.5 200-200 200zm61.8-104.4l-84.9-61.7c-3.1-2.3-4.9-5.9-4.9-9.7V116c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v141.7l66.8 48.6c5.4 3.9 6.5 11.4 2.6 16.8L334.6 349c-3.9 5.3-11.4 6.5-16.8 2.6z"
                                                />
                                              </svg>
                                                {{ trans('home_dashboard.Onleave') }}
                                        </li>
                                    </ul>
                                </div>
                                <!-- modal -->
                                <!-- modal -->
                                <div class="modal fade" id="varyModal" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="varyModalLabel">{{ trans('home_dashboard.Mark Attendance') }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('attendTeacher.store') }}" method="POST">
                                                    @csrf
                                                    <div class="form-row">
                                                        <div class="form-group col-md-12">
                                                            <label for="eventType">{{ trans('home_dashboard.Teachers') }}</label>
                                                            <select id="eventType" name="teacher_ids[]" class="form-control select2" multiple required>
                                                                @foreach ($addTeacher as $teacher)
                                                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="col-md-12">
                                                            <label for="atte">{{ trans('home_dashboard.Mark Attendance By') }}</label>
                                                            <div class="d-flex">
                                                                <div class="form-check col-md-2">
                                                                    <input class="form-check-input" type="radio" name="attendance_type" id="month_attend" value="month">
                                                                    <label class="form-check-label" for="month_attend">{{ trans('home_dashboard.Month') }}</label>
                                                                </div>
                                                                <div class="form-check col-md-2">
                                                                    <input class="form-check-input" type="radio" name="attendance_type" id="day_attend" value="day" checked>
                                                                    <label class="form-check-label" for="day_attend">{{ trans('home_dashboard.Day') }}</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-row mt-4 day-fields">
                                                        <div class="form-group col-md-4">
                                                            <label for="year">{{ trans('home_dashboard.Year') }}</label>
                                                            <select id="year" name="year" class="form-control">
                                                                @for ($i = date('Y'); $i >= 1900; $i--)
                                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label for="month">{{ trans('home_dashboard.Month') }}</label>
                                                            <select id="month" name="month" class="form-control">
                                                                @foreach (['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'] as $month)
                                                                    <option value="{{ $month }}">{{ $month }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-4 day-only">
                                                            <label for="day">{{ trans('home_dashboard.Day') }}</label>
                                                            <select id="day" name="day" class="form-control">
                                                                @for ($i = 1; $i <= 31; $i++)
                                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-row mt-4">
                                                        <div class="form-group col-md-3">
                                                            <label for="check_in">{{ trans('home_dashboard.Check in') }}</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text" id="button-addon-time"><span class="fe fe-clock fe-16"></span></div>
                                                                </div>
                                                                <input type="text" name="check_in" class="form-control time-input" id="check_in" >
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label for="check_out">{{ trans('home_dashboard.Check out') }}</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text" id="button-addon-time"><span class="fe fe-clock fe-16"></span></div>
                                                                </div>
                                                                <input type="text" name="check_out" class="form-control time-input" id="check_out" >
                                                            </div>
                                                        </div>

                                                        <div class="col-md-2">
                                                            <label for="half_day">{{ trans('home_dashboard.Half Day') }}</label>
                                                            <div class="d-flex">
                                                                <div class="form-check col-md-3">
                                                                    <input class="form-check-input" type="radio" name="half_day" id="halfYes" value="yes">
                                                                    <label class="form-check-label" for="halfYes">{{ trans('home_dashboard.Yes') }}</label>
                                                                </div>
                                                                <div class="form-check col-md-2 mx-4">
                                                                    <input class="form-check-input" type="radio" name="half_day" id="halfNo" value="no" checked>
                                                                    <label class="form-check-label" for="halfNo">{{ trans('home_dashboard.No') }}</label>
                                                                </div>
                                                            </div>
                                                        </div>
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

                                <!-- table -->
                                <div class="table-responsive allData">
                                     @include('backend.attendanceAndleaves.teacherAttendSearch')
                                </div>
                                <div class="table-responsive searchResults"></div>
                          
                          			 @include('backend.attendanceAndleaves.teacher_type_att')

                                {{ $teachers->links('backend.center-management.pagination') }}

                            </div>
                        </div>
                    </div>
                </div> <!-- .row -->

            </div> <!-- /.col -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
@endsection
@section('script')
<script>
    $(document).ready(function() {
        toggleFields();
        $('input[name="attendance_type"]').on('change', function() {
            toggleFields();
        });

        function toggleFields() {
            if ($('#month_attend').is(':checked')) {
                $('.day-only').hide();
            } else {
                $('.day-only').show();
            }
        }
    });
</script>
<script type="text/javascript">
    $(document).ready(function () {
    $('#search').on('keyup', function() {
        var query = $(this).val();
        var selectedMonth = $('#example-month').val(); // Get selected month
        
        if (query.length > 0 || selectedMonth.length > 0) {
            $.ajax({
                url: "{{ route('teachers-attendance.search') }}",
                type: "GET",
                data: {
                    'q': query,
                    'month': selectedMonth  // Pass the selected month
                },
                success: function(data) {
                    $('.allData').hide();
                    $('.searchResults').show().html(data);
                },
                error: function(xhr) {
                    console.log('Error:', xhr);
                }
            });
        } else {
            $('.allData').show();
            $('.searchResults').hide();
        }
    });

    // Add an event listener for the month change
    $('#example-month').on('change', function() {
        var query = $('#search').val();  // Get the search query
        var selectedMonth = $(this).val();  // Get the selected month
        
        $.ajax({
            url: "{{ route('teachers-attendance.search') }}",
            type: "GET",
            data: {
                'q': query,
                'month': selectedMonth  // Pass the selected month
            },
            success: function(data) {
                $('.allData').hide();
                $('.searchResults').show().html(data);
            },
            error: function(xhr) {
                console.log('Error:', xhr);
            }
        });
    });
});
  
  
</script>


@endsection
<style>
    table td a {
        color:#323C47 !important;
    }
    #search {
        padding: 16px;
        border-radius: 12px;
        margin-left: -6px;
        color: #7A7A7A;
    }
    .div_note {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
    }

    #absence {
        color: red;
        width: 12px;
    }

    .div_note svg,
    table svg {
        width: 16px;
    }

    .div_note .fa-times {
        color: red;
    }

    .div_note span {
        font-size: 14px;
    }

    .div_note ul {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        list-style: none;
        padding-left: 1rem;
        margin-bottom: 0;
    }

    .div_note ul li {
        margin-right: 1rem;
    }

    .modal-body {
        padding: 2rem !important;
    }

    @media (max-width: 768px) {
        .toolbar {
            display: flex !important;
            flex-direction: column !important;
        }
        .div_note {
            flex-wrap: wrap;
        }
    }
    @media (min-width: 576px) {
        .modal-dialog {
            max-width: 900px !important;
        }
    }
</style>
