@extends('backend.layout.layout')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    <div class="col">
                        <form method="GET" class="form">
                            <div class="form-row row">

                                <div class="form-group col-auto my-0">
                                    <select class="form-control mx-1"
                                        style="font-weight: 600;width:130px;
                                        color: #7A7A7A;"
                                        name="year" id="year">
                                        <option value=" ">{{trans('dashboard.Select Year')}}</option>
                                        @isset($listOfYear)
                                        @foreach ($listOfYear as $year)
                                        <option value="{{$year}}">{{$year}}</option>
                                        @endforeach

                                        @endisset
                                    </select>
                                </div>
                                <div class="form-group col-auto my-0">
                                    <select class="form-control mx-1"
                                        style="font-weight: 600;
                                    color: #7A7A7A;"
                                        name="rooms" id="rooms">
                                        <option value="">{{trans('dashboard.All Rooms')}}</option>
                                        @isset($classrooms)
                                        @foreach ($classrooms as $classroom)
                                        <option value="{{$classroom->id}}">{{$classroom->name}}</option>
                                        @endforeach

                                        @endisset
                                    </select>
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#schedualModal"
                            data-whatever="@mdo">{{trans('dashboard.New Schedual')}}</button>
                    </div>
                </div>

                <!-- modal new Schedaul -->
                @include('backend.calender.schedual.modalAdd')

                <!-- teacher shcedual -->
                <div class="row">

                    <div class="calendar">
                        <div class="months" id="months">
                            <span data-month="0">January</span>
                            <span data-month="1">February</span>
                            <span data-month="2">March</span>
                            <span data-month="3">April</span>
                            <span data-month="4">May</span>
                            <span data-month="5">June</span>
                            <span data-month="6">July</span>
                            <span data-month="7">August</span>
                            <span data-month="8">September</span>
                            <span data-month="9">October</span>
                            <span data-month="10">November</span>
                            <span data-month="11">December</span>
                        </div>
                        <div class="days" id="days">

                        </div>
                        <hr>
                        <table class="table allData">
                            <tbody>
                                
                            </tbody>
                        </table>
                        <div id="mycard" class="getData" style="display: none;"></div>
                    </div>

                </div>

            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
@endsection

@section('script')
    {{-- ajax get classroom of teacher & get subjects of classroom and teacher --}}

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $('#teacherName').on('change', function() {
                const teacher_Ids = $(this).val();
                // console.log(teacher_Ids);
                $.ajax({
                    url: "{{ route('classroomOfteacher') }}",
                    type: "GET",
                    data: {
                        teahcer_id: teacher_Ids
                    },
                    dataType: 'json',
                    success: function(response) {
                        const data = response.getClassroomOfTeacher;
                        $('#classRoom').empty();
                        $('#classRoom').append('<option value="">Select Classroom</option>');
                        $.each(data, function(index, teacher) {
                            // console.log(data.length);

                            $.each(teacher.classrooms, function(index, classroom) {
                                // console.log(teacher.classrooms.length);
                                if (teacher.classrooms.length > 0) {
                                    $('#classRoom').append('<option value="' +
                                        classroom.id + '">' + classroom
                                        .name + '</option>');
                                    // console.log(classroom.name);
                                }
                            });
                        });
                    }
                });

            });
            $('#classRoom').on('change', function() {
                const classRoom_Ids = $(this).val();
                // console.log(classRoom_Ids);
                $.ajax({
                    url: "{{ route('subjectsOfclassroom') }}",
                    type: "GET",
                    data: {
                        classRoom_id: classRoom_Ids
                    },
                    dataType: 'json',
                    success: function(response) {
                        const data = response.getSubjectOfClassroom;
                        // console.log(data);
                        $('#multi').empty();
                        $('#multi').append('<option value="">Select Subject</option>');
                        $.each(data, function(index, teacher) {

                            $.each(teacher.subjects, function(index, subject) {
                                if (teacher.subjects.length > 0) {
                                    $('#multi').append('<option value="' +
                                        subject.id + '">' + subject.name +
                                        '</option>');
                                    // console.log(classroom.name);
                                }
                            });
                        });
                    }
                });

            });

            // Filter Years
            $('#year').on('change', function() {
                const year_Ids = $(this).val();
                console.log(year_Ids);
                $.ajax({
                    url: `/admin/search/year?year=${year_Ids}`,
                    type: "GET",
                    data: {
                        year: year_Ids
                    },
                    dataType: 'json',
                    success: function(response) {

                        // console.log(data);
                        $(".allData").hide();
                        $("#mycard").html(response.data).show();
                    }
                });

            });
            // Filter ClassRooms
            $('#rooms').on('change', function() {
                const room_Ids = $(this).val();
                console.log(room_Ids);
                $.ajax({
                    url: `/admin/search/rooms?id=${room_Ids}`,
                    type: "GET",
                    data: {
                        rooms: room_Ids
                    },
                    dataType: 'json',
                    success: function(response) {

                        // console.log(data);
                        $(".allData").hide();
                        $("#mycard").html(response.data).show();
                    }
                });

            });
        });
    </script>




    {{-- set Month and days for Get data --}}
    <script>
        $(document).ready(function() {
            const today = new Date();
            const months = $('.months span');
            const daysContainer = $('.days');
            const scheduleContainer = $('.table tbody tr');
            let currentMonth = today.getMonth();
            let readableMonth = currentMonth + 1;
            let selectedMonth = readableMonth; // Default to March
            let selectedDay = today.getDate(); // Default to 1st

            months.removeClass('active');
            // "eq()" to target the element that corresponds to the current month and add the active class.
            months.eq(currentMonth).addClass('active');

            months.on('click', function() {
                months.removeClass('active');
                $(this).addClass('active');
                selectedMonth = parseInt($(this).data('month')) + 1;
                // console.log(selectedMonth);
                updateDays(selectedMonth);
            });

            function updateDays(month) {
                daysContainer.empty();

                const currentYear = new Date().getFullYear();
                // console.log(currentYear);
                const daysInMonth = new Date(currentYear, month, 0).getDate();
                // console.log(daysInMonth);
                for (let day = 1; day <= daysInMonth; day++) {
                    const dayDiv = $('<div>').html(
                        `<span>${day}</span><span>${new Date(currentYear, month - 1, day).toLocaleString('en-US', { weekday: 'short' })}</span>`
                    );
                    daysContainer.append(dayDiv);

                    let dayOfMonth = today.getDate();


                    if (day === today.getDate() && month === readableMonth) {
                        dayDiv.addClass('active');
                    }

                    dayDiv.on('click', function() {
                        $('.days div').removeClass('active');
                        $(this).addClass('active');
                        selectedDay = day;
                        // console.log(selectedDay);
                        fetchSchedules(selectedMonth,selectedDay);
                    });
                }
            }

            function fetchSchedules(month, day) {
                $.ajax({
                    url: `/admin/schedule/search?month=${month}&day=${day}`,
                    type: "GET",
                    data: {
                        'month': month,
                        'day': day
                    },
                    // dataType: 'json',
                    success: function(response) {
                        console.log(month);
                            $(".allData").hide();
                            $("#mycard").html(response.data).show();

                    }
                });
            }

            updateDays(selectedMonth);
            fetchSchedules(selectedMonth, selectedDay);
        });
    </script>
@endsection

<style>
    .btnSubjects {
        color: #00B4D3 !important;
    }

    .btnSubjects:hover {
        color: #40cee7 !important;
    }

    select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: url('{{ asset('asset/assets/images/arrow-circle-right.png') }}');
        background-repeat: no-repeat;
        background-position: right center;
        padding-right: 20px;
    }

    #status,
    #date,
    #rooms,
    #year {
        padding: 3px 34px 3px 16px;
        border-radius: 12px;
    }

    .calendar {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        padding: 20px;
        text-align: center;
        max-width: 100%;
        overflow: hidden;
    }

    .months {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        overflow-x: auto;
        white-space: nowrap;
    }

    .months span {
        flex: 1;
        text-align: center;
        padding: 10px;
        cursor: pointer;
        transition: background-color 0.3s;
        min-width: 80px;
        color: #CBCBCB;
        font-weight: 600;
    }

    .months span:hover,
    .months .active {
        color: #00bcd4;
        border-radius: 4px;
    }

    .days {
        display: flex;
        justify-content: space-between;
        white-space: nowrap;
        padding-bottom: 10px;
        -webkit-overflow-scrolling: touch;
    }

    .days {
        overflow: hidden;
    }


    .days:hover {
        overflow-x: auto;
    }

    .days::-webkit-scrollbar {
        height: 5px;

    }

    .days::-webkit-scrollbar-track {
        background: #f1f1f1;

    }

    .days::-webkit-scrollbar-thumb {
        background-color: #00bcd4;
        border-radius: 4px;

    }

    .days::-webkit-scrollbar-thumb:hover {
        background-color: #5ebeca;

    }

    .days div {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        margin: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
        flex-shrink: 0;
        color: #CBCBCB;
        font-weight: 600;
        background: #FAFAFA;
    }

    .days div span {
        display: block;
    }

    .days div:hover,
    .days .active {
        background-color: #00bcd4;
        color: #fff;
        border-radius: 50%;
    }

    .dropdown-toggle.more-vertical::after {
        content: "\e9a5";
        font-size: 26px;
        transform: rotate(90deg);
    }
</style>
