@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center mb-2">
                    <div class="col">
                        <h2 class="h5 page-title">{{ trans('home_dashboard.Welcome!') }}</h2>
                    </div>
                    <div class="col-auto">
                        <form class="form-inline">
                            <div class="form-group d-none d-lg-inline">
                                <label for="reportrange" class="sr-only">Date Ranges</label>
                                <div id="reportrange" class="px-2 py-2 text-muted">
                                    <span class="small"></span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- widgets -->
                <div class="edited" style="margin-bottom: 24px;">
                    <div class="contain_boxs left_topBoxs pl-0 pr-0">
                        <div class="boxs pl-0 pr-0">
                            <div class="card shadow crd">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <small class="textColorDash mb-1 d-flex align-items-center">
                                                <img src="{{ asset('asset/assets/images/teacher.png') }}" class="mr-2"
                                                    alt="{{ trans('sidebar.Classrooms') }}">
                                                {{ trans('sidebar.Classrooms') }}
                                            </small>
                                            <div class="mt-3">
                                                <h3 class="card-title mb-0">{{ $classrooms }}</h3>
                                                <p class="small textColorDash mb-0"><span
                                                        class="fe fe-arrow-up fe-12 text-success"></span><span>37.7% Last
                                                        week</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div> <!-- /. row -->
                                </div> <!-- /. card-body -->
                            </div> <!-- /. card -->
                        </div> <!-- /. col -->
                        <div class="boxs pl-0 pr-0">
                            <div class="card shadow crd">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <small class="textColorDash mb-1 d-flex align-items-center">
                                                <img src="{{ asset('asset/assets/images/book.png') }}" class="mr-2"
                                                    alt="{{ trans('dashboard.teachers') }}">
                                                {{ trans('dashboard.teachers') }}
                                            </small>
                                            <div class="mt-3">
                                                <h3 class="card-title mb-0">{{ $teachers }}</h3>
                                                <p class="small textColorDash mb-0"><span
                                                        class="fe fe-arrow-up fe-12 text-success"></span><span>37.7% Last
                                                        week</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div> <!-- /. row -->
                                </div> <!-- /. card-body -->
                            </div> <!-- /. card -->
                        </div> <!-- /. col -->
                        <div class="boxs pl-0 pr-0">
                            <div class="card shadow crd">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <small class="textColorDash mb-1 d-flex align-items-center">
                                                <img src="{{ asset('asset/assets/images/group.png') }}" class="mr-2"
                                                    alt="{{ trans('dashboard.kids') }}">
                                                {{ trans('dashboard.kids') }}
                                            </small>
                                            <div class="mt-3">
                                                <h3 class="card-title mb-0">{{ $kids }}</h3>
                                                <p class="small textColorDash mb-0"><span
                                                        class="fe fe-arrow-up fe-12 text-success"></span><span>37.7% Last
                                                        week</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div> <!-- /. row -->
                                </div> <!-- /. card-body -->
                            </div> <!-- /. card -->
                        </div> <!-- /. col -->
                        <div class="boxs pl-0 pr-0">
                            <div class="card shadow crd">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <small class="textColorDash mb-1 d-flex align-items-center">
                                                <img src="{{ asset('asset/assets/images/wallet.png') }}" class="mr-2"
                                                    alt="{{ trans('dashboard.Revenue') }}">
                                                {{ trans('dashboard.Revenue') }}
                                            </small>
                                            <div class="mt-3">
                                                <h3 class="card-title mb-0">{{ $totalRevenue }}</h3>
                                                <p class="small textColorDash mb-0"><span
                                                        class="fe fe-arrow-up fe-12 text-success"></span><span>{{ $revenueIncreasePercentage }}%
                                                        Last
                                                        month</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div> <!-- /. row -->
                                </div> <!-- /. card-body -->
                            </div> <!-- /. card -->
                        </div> <!-- /. col -->
                        <div class="boxs pl-0 pr-0">
                            <div class="card shadow crd">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <small class="textColorDash mb-1 d-flex align-items-center">
                                                <img src="{{ asset('asset/assets/images/all-student.png') }}"
                                                    class="mr-2" alt="{{ trans('dashboard.Student attendance') }}">
                                                {{ trans('dashboard.Student attendance') }}
                                            </small>
                                            <div class="mt-3">
                                                <h3 class="card-title mb-0">{{ $kidsAttendancePercentage }}%</h3>
                                                <p class="small textColorDash mb-0"><span
                                                        class="fe fe-arrow-up fe-12 text-success"></span><span>{{ $kidAttendanceIncreasePercentage }}%
                                                        Last
                                                        month</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div> <!-- /. row -->
                                </div> <!-- /. card-body -->
                            </div> <!-- /. card -->
                        </div> <!-- /. col -->
                        <div class="boxs pl-0 pr-0">
                            <div class="card shadow crd">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <small class="textColorDash mb-1 d-flex align-items-center">
                                                <img src="{{ asset('asset/assets/images/all-student.png') }}"
                                                    class="mr-2" alt="{{ trans('dashboard.teachers attendance') }}">
                                                {{ trans('dashboard.teachers attendance') }}
                                            </small>
                                            <div class="mt-3">
                                                <h3 class="card-title mb-0">{{ $teachersAttendancePercentage }}%</h3>
                                                <p class="small textColorDash mb-0"><span
                                                        class="fe fe-arrow-up fe-12 text-success"></span><span>{{ $teacherAttendanceIncreasePercentage }}%
                                                        Last
                                                        month</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div> <!-- /. row -->
                                </div> <!-- /. card-body -->
                            </div> <!-- /. card -->
                        </div> <!-- /. col -->

                    </div>
                    <div class="contain_boxs p-0" style="height:315px">
                        <div class="card shadow" style="border-radius: 12px;height: 100%;">
                            <div class="card-header" style="border-top-left-radius: 12px;border-top-right-radius: 12px;">
                                <strong class="card-title mb-0">Activity</strong>
                                
                            </div>
                            <div class="card-body">
                                <div class="chartjs-size-monitor">
                                    <div class="chartjs-size-monitor-expand">
                                        <div class=""></div>
                                    </div>
                                    <div class="chartjs-size-monitor-shrink">
                                        <div class=""></div>
                                    </div>
                                </div>
                                <canvas id="myChart"></canvas>
                            </div> <!-- /.card-body -->
                        </div> <!-- /.card -->
                    </div>
                </div>
                <!-- end section -->

                <div class="section_birth_act d-flex" style="margin-bottom: 21px;">
                    <div class="bdate pl-0 pr-0" style="height: fit-content">
                        <div class="card shadow p-2 cardUpcoming" style="border-radius: 12px;">
                            <div class="card-header d-flex justify-content-between align-items-center"
                                style="border-top-left-radius: 12px;border-top-right-radius: 12px;">

                                <strong>{{trans('dashboard.Upcoming Birthdays')}}</strong>
                            
                                {{$currentMonthName}}
                               

                                 {{-- <strong>{{ trans('dashboard.Upcoming Birthdays') }}</strong>
                                <select class="form-control mx-1"
                                    style="font-weight: 600;
                                        width:25%;
                                        color: #7A7A7A;"
                                    name="rooms" id="rooms">
                                    <option value="">{{ $currentMonthName }}</option>

                                </select>  --}}

                            </div>
                            <div class="card allData">
                                <div class="card-bodyy">
                                    <table class="table table-borderless table-hover">
                                        <thead style="background: #00b4d31a;">
                                            <tr style="border-bottom: 0">

                                                <th>{{trans('columns.name') }}</th>
                                                <th>{{trans('columns.class_room') }}</th>

                                                <th>{{ trans('invoice.Date') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($currentMonthKids as $KidsItem)
                                            <tr>
                                                <td>{{$KidsItem->name}}</td>
                                                <td>{{$KidsItem->classroom?$KidsItem->classroom->name: trans('dashboard.nothing') }}</td>
                                                <td>{{$KidsItem->birth_date}}</td>
                                            </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div> <!-- .card -->
                    </div> <!-- .col -->
                    <div class="bbG pl-0 pr-0">
                        <div class="card shadow mb-1" style="border-radius: 12px;">
                            <div class="card-header" style="border-top-left-radius: 12px;border-top-right-radius: 12px;">
                                <strong class="card-title"
                                    style="color: #2A2A2A">{{ trans('dashboard.Today’s Gallery') }}</strong>
                            </div>
                            <div class="container mt-3">

                                <div class="row justify-content-start">
                                    <!-- Gallery Item -->
                                    @foreach ($todaymedia as $item)
                                        <div class="col-sm-6 col-md-4 mb-4">
                                            <div class="card">
                                                <img src="{{ url($item->image) }}" class="card-img-top"
                                                    alt="Class Image">
                                                <div class="card-body p-2">
                                                    <h5 class="card-title">KG1</h5> {{-- {{$item->name}} --}}
                                                    @php
                                                        $createdAt = $item->created_at;
                                                        $hoursAgo = now()->diffInHours($createdAt);
                                                    @endphp
                                                    <p class="card-text">{{ $hoursAgo }}
                                                        {{ trans('dashboard.hours ago') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>

                        </div> <!-- .col -->
                    </div> <!-- .row -->
                </div> <!-- /.col -->


                <div class="section_actives">
                    <div class="row actRow">
                        <div class="col-sm-12 col-md-6 mb-2 pl-0 actStd">
                            <div class="active-students-section">
                                <div class="header">
                                    <h4>{{ trans('dashboard.ActiveStudents') }}</h4>
                                </div>
                                <div class="carousel-container">
                                    <div class="carousel" id="students-carousel">
                                        @foreach ($activekids as $AKitem)
                                            <div class="student">
                                                <img src="{{ url($AKitem->image) }}" alt="Profile Picture">
                                                <p style="color:#2A2A2A">{{ $AKitem->name }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="navigation">
                                    <button id="students-prev" class="fe fe-chevron-left"></button>
                                    <button id="students-next" class="fe fe-chevron-right"></button>
                                </div>
                                <div class="view-all">
                                    <a href="{{ route('kids') }}"
                                        class="text-decoration-none d-flex justify-conent-center align-items-center">
                                        <p class="mb-0">{{ trans('dashboard.ViewAllStudents') }}</p>
                                        <span class="fe fe-chevron-right"></span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 mb-2 pr-0 actstdright">
                            <div class="active-students-section">
                                <div class="header">
                                    <h4>{{ trans('dashboard.ActiveTeachers') }}</h4>
                                </div>
                                <div class="carousel-container">
                                    <div class="carousel" id="teachers-carousel">
                                        @foreach ($activeteachers as $Atitem)
                                            <div class="student">
                                                <img src="{{ url($Atitem->image) }}" alt="Profile Picture">
                                                <p style="color:#2A2A2A">{{ $Atitem->name }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="navigation">
                                    <button id="teachers-prev" class="fe fe-chevron-left"></button>
                                    <button id="teachers-next" class="fe fe-chevron-right"></button>
                                </div>
                                <div class="view-all">
                                    <a href="{{ route('teacher') }}"
                                        class="text-decoration-none d-flex justify-conent-center align-items-center">
                                        <p class="mb-0">{{ trans('dashboard.ViewAllTeachers') }}</p>
                                        <span class="fe fe-chevron-right"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- .row -->
        </div> <!-- .container-fluid -->
    @endsection
    @section('script')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('myChart').getContext('2d');
            const classroomActivityData = @json($classroomActivityData);
            const classroomNames = classroomActivityData.map(classroom => classroom.name);
            const classroomData = classroomActivityData.map(classroom => classroom.averageActivity);

            const myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: classroomNames,
                    datasets: [{
                        label: 'Activity',
                        data: classroomData,
                        backgroundColor: 'rgba(0, 180, 216, 0.8)',
                        borderColor: '#FFF',
                        borderWidth: 11,
                        borderRadius: 20,
                    }]
                },
                options: {
                    scales: {
                        x: {
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                stepSize: 25
                            },
                            grid: {
                                display: false
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // Students
                const studentsCarousel = document.getElementById('students-carousel');
                const studentsPrevButton = document.getElementById('students-prev');
                const studentsNextButton = document.getElementById('students-next');
                const studentsToShow = 3;
                const totalStudents = studentsCarousel.children.length;
                let studentsCurrentIndex = 0;

                function updateStudentsButtons() {
                    studentsPrevButton.style.display = studentsCurrentIndex > 0 ? 'block' : 'none';
                    studentsNextButton.style.display = studentsCurrentIndex < totalStudents - studentsToShow ? 'block' :
                        'none';
                }

                function updateStudentsCarousel() {
                    const offset = -studentsCurrentIndex * (100 / studentsToShow);
                    studentsCarousel.style.transform = `translateX(${offset}%)`;
                    updateStudentsButtons();
                }

                studentsPrevButton.addEventListener('click', () => {
                    if (studentsCurrentIndex > 0) {
                        studentsCurrentIndex--;
                        updateStudentsCarousel();
                    }
                });

                studentsNextButton.addEventListener('click', () => {
                    if (studentsCurrentIndex < totalStudents - studentsToShow) {
                        studentsCurrentIndex++;
                        updateStudentsCarousel();
                    }
                });

                updateStudentsCarousel();

                // Teachers
                const teachersCarousel = document.getElementById('teachers-carousel');
                const teachersPrevButton = document.getElementById('teachers-prev');
                const teachersNextButton = document.getElementById('teachers-next');
                const teachersToShow = 3;
                const totalTeachers = teachersCarousel.children.length;
                let teachersCurrentIndex = 0;

                function updateTeachersButtons() {
                    teachersPrevButton.style.display = teachersCurrentIndex > 0 ? 'block' : 'none';
                    teachersNextButton.style.display = teachersCurrentIndex < totalTeachers - teachersToShow ? 'block' :
                        'none';
                }

                function updateTeachersCarousel() {
                    const offset = -teachersCurrentIndex * (100 / teachersToShow);
                    teachersCarousel.style.transform = `translateX(${offset}%)`;
                    updateTeachersButtons();
                }

                teachersPrevButton.addEventListener('click', () => {
                    if (teachersCurrentIndex > 0) {
                        teachersCurrentIndex--;
                        updateTeachersCarousel();
                    }
                });

                teachersNextButton.addEventListener('click', () => {
                    if (teachersCurrentIndex < totalTeachers - teachersToShow) {
                        teachersCurrentIndex++;
                        updateTeachersCarousel();
                    }
                });

                updateTeachersCarousel();
            });
        </script>
    @endsection
    <style>
        .bbG .card {
            border: none;

            /* box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); */
            /* border-radius: 15px; */
        }

        .bbG .card img {
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            width: 100%;
            height: 154px;
            object-fit: fill;
        }

        .bbG .card-title {
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
            color: #7A7A7A;
            font-weight: 500
        }

        .bbG .card-text {
            color: #B2B2B2;
            font-size: 14px;
        }

        .textColorDash {
            color: #7A7A7A;
        }

        .section_actives .actRow {
            margin: 0;
        }

        .section_birth_act .bdate {
            width: 62%;
        }

        .section_birth_act .bbG {
            width: 38%
        }

        .section_actives .actStd {
            padding-right: 9px;
        }

        .edited {
            display: flex;
        }

        .left_topBoxs {
            display: flex;
            justify-content: flex-start;
            flex-wrap: wrap;
            gap: 17px 18px;
        }

        .contain_boxs {
            width: 50%;
        }

        .edited .boxs {
            width: 31%
        }

        .edited .crd {
            width: 100%;
            border-radius: 20px !important;
        }

        .col {
            padding: 5px !important;
        }

        #myChart {
            width: 100% !important;
            height: 100% !important;
            margin: auto;
            display: block;
        }


        /* .crd .card-body {
            padding: 13px;
        } */

        .bdate .card-header {
            border-bottom: 0;
        }

        .bdate .card {
            border: 0;
            margin-left: 0px;
            margin-right: 21px;
            margin-bottom: 8px;
        }

        .bdate table tr {
            border-bottom: 1px solid #ede9e9;
        }

        .active-students-section {
            padding: 30 54px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .header h4 {
            margin: 0 0 20px 0;
            text-align: justify;
            color: #272727;
        }

        .carousel-container {
            overflow: hidden;
            width: 100%;
            position: relative;
        }

        .carousel {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }

        .student {
            flex: 0 0 33.33%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .student img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        .card-deck {
            width: max-content;
        }

        .navigation {
            position: absolute;
            top: 50%;
            width: 100%;
            transform: translateY(-50%);
        }

        #students-prev {
            position: absolute;
            left: -45px;
            top: 50%;
            transform: translateY(-50%);
        }

        #students-next {
            position: absolute;
            right: 75px;
            top: 50%;
            transform: translateY(-50%);
        }

        #teachers-prev {
            position: absolute;
            left: -17px;
            top: 50%;
            transform: translateY(-50%);
        }

        #teachers-next {
            position: absolute;
            right: 70px;
            top: 50%;
            transform: translateY(-50%);
        }

        .navigation button {
            background-color: #FFF;
            border: none;
            box-shadow: 4px 4px 18px -2px #E7E4E8CC;
            color: #00bcd4;
            border-radius: 20px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            font-size: 24px;
        }

        .view-all {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            cursor: pointer;
            color: #00bcd4;
            font-weight: bold;
        }

        .view-all a {
            color: #00bcd4;
        }

        .view-all span {
            margin-left: 10px;
            font-size: 18px;
        }

        @media (max-width: 1650px) {
            .left_topBoxs {
                gap: 17px 9px;
            }
        }

        @media (max-width: 1200px) {
            .section_actives {
                margin-top: -19px;
            }

            .section_birth_act .bbG,
            .section_birth_act .bdate {
                width: 100%;
                margin-bottom: 19px;
            }

            .bdate .card {
                margin-right: 0;
            }

            .section_birth_act {
                flex-direction: column;
            }

            .edited {
                flex-direction: column;
                margin-bottom: 6px !important;
                margin-bottom: 12px
            }

            .edited .left_topBoxs {
                margin-bottom: 19px
            }

            .contain_boxs {
                width: 100%;
                margin-bottom: 1rem
            }

            .edited .boxs {
                width: 32.33%;
            }
        }

        @media (max-width: 768px) {
            .bbG .card img {
                object-fit: contain;
            }

            .bbG .card {
                text-align: center;
            }

            .section_birth_act {
                margin-bottom: 0 !important;
            }

            .edited .boxs {
                width: 48.33%;
            }

            .left_topBoxs {
                gap: 17px 19px;
            }

            .section_actives .col-md-6 {
                padding: 0 !important;
                margin-top: 1rem;
            }

            .cardUpcoming {
                margin: 0 !important;
            }

            .crd {
                width: 100%;
            }

            .student {
                flex: 0 0 100%;
            }

            .navigation button {
                width: 30px;
                height: 30px;
                font-size: 20px;
            }
        }

        @media (max-width: 576px) {
            .edited .boxs {
                width: 100%;
            }

            .navigation button {
                width: 25px;
                height: 25px;
                font-size: 18px;
            }
        }
    </style>
