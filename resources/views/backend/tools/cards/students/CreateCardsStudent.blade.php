@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row">
                    <div class="col-md-12 mb-4 mt-5">
                        <form action="{{ route('createCards') }}" method="POST">
                            @csrf
                            <input type="hidden" name="card_type" value="{{ $card }}">
                            <div class="row">
                                <div class="col-auto mb-3">
                                    <a href="{{ url()->previous() }}" type="button" class="btn btn-outline-secondary"
                                        style="border-color:#DCDCDC;padding: 12px 0 12px 0; width: 160px;border-color:#00B4D3;border-radius:12px;color:#00B4D3;font-weight:600">Back</a>
                                    <button type="submit" class="btn btn-primary"
                                        style="padding: 12px 0 12px 0; width: 160px;">Download</button>
                                </div>
                            </div>

                            <div class="tab-content mb-1" id="pills-tabContent">

                                <div class="tab-pane fade active show" id="teacher-app" role="tabpanel"
                                    aria-labelledby="teacher-app-tab">
                                    <div class="row">
                                        <div class="col-md-6 mb-3" style="overflow: hidden;">
                                            <div class="needs-validation">
                                                <div class="form-group mb-3">
                                                    <label for="classrom" class="classrom">Classroom</label>
                                                    <select class="form-control @error('classrom') is-invalid @enderror"
                                                        name="classrom" id="classrom">
                                                        <option value=" ">Select Classroom</option>
                                                        @isset($calssroom)
                                                            @foreach ($calssroom as $row)
                                                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                                                            @endforeach
                                                        @endisset

                                                    </select>
                                                    @error('classrom')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="form-row mb-3">
                                                    <div class="col-md-12 mb-3">
                                                        <label for="student" class="student">Student</label>
                                                        <select class="form-control @error('student') is-invalid @enderror"
                                                            name="student" id="student">
                                                            <option value=" ">Select Student</option>
                                                            @isset($getstudents)
                                                                @foreach ($getstudents as $item)
                                                                    <option value="{{ $item->id }}">{{ $item->name }}
                                                                    </option>
                                                                @endforeach
                                                            @endisset

                                                        </select>
                                                        @error('student')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label for="bloodGroup" class="bloodGroup">Blood Group</label>
                                                        <select
                                                            class="form-control @error('bloodGroup') is-invalid @enderror"
                                                            name="bloodGroup" id="bloodGroup">
                                                            @isset($type_Blood)
                                                                @foreach ($type_Blood as $index => $item)
                                                                    <option value="{{ $index }}">{{ $item }}
                                                                    </option>
                                                                @endforeach
                                                            @endisset

                                                        </select>
                                                        @error('bloodGroup')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label for="date">Date</label>
                                                        <div class="input-group">
                                                            <input type="text"
                                                                class="form-control drgpicker @error('S_Date') is-invalid @enderror"
                                                                id="Sdate" name="S_Date" value="04/24/2020"
                                                                aria-describedby="button-addon2">
                                                            <div class="input-group-append">
                                                                <div class="input-group-text" id="button-addon-date"><span
                                                                        class="fe fe-calendar fe-16 mx-2"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @error('S_Date')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label for="fontColor" class="fontColor">Font Color</label>
                                                        <input type="color" id="fontColor" name="fontColor"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label for="fontSizeName" class="fontSizeName">Font Size Name(font
                                                            size in px)</label>
                                                        <select
                                                            class="form-control @error('fontSizeName') is-invalid @enderror"
                                                            name="fontSizeName" id="fontSizeName">
                                                            @isset($fontSizes)
                                                                @foreach ($fontSizes as $index => $item)
                                                                    <option value="{{ $index }}">{{ $item }}px
                                                                    </option>
                                                                @endforeach
                                                            @endisset

                                                        </select>
                                                        @error('fontSizeName')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label for="fontSizeBody" class="fontSizeBody">Font Size Body(font
                                                            size in px)</label>
                                                        <select
                                                            class="form-control @error('fontSizeBody') is-invalid @enderror"
                                                            name="fontSizeBody" id="fontSizeBody">
                                                            <option value=" ">Select Font Size</option>
                                                            @isset($fontSizes)
                                                                @foreach ($fontSizes as $index => $item)
                                                                    <option value="{{ $index }}">{{ $item }}px
                                                                    </option>
                                                                @endforeach
                                                            @endisset

                                                        </select>
                                                        @error('fontSizeBody')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    {{-- <div class="col-md-12 mb-3">
                                                        <label for="logo">Logo</label>
                                                        <div class="form-group">
                                                            <div class="fallback">
                                                                <input name="logo" id="logo" type="file"
                                                                    class="dropify">
                                                            </div>
                                                        </div>
                                                    </div> --}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3 d-flex justify-content-start" style="overflow: hidden;">
                                            <a>
                                                <img src="{{ $cardImage }}" class="imgCard" alt="صورة البطاقة">
                                                <div class="overlay">
                                                    <div class="logoPre">
                                                        <img src="{{ $logo }}" class="logoSch" width="42"
                                                            height="42"
                                                            style="border-radius:50%; position: absolute;top: 2rem;left: 2rem;object-fit:fill;"
                                                            alt="شعار المدرسة">
                                                    </div>
                                                    <div class="form" style="position: absolute;top: 9rem;left: 14%;">
                                                        <h4 class=" {{ $card === 'card_two' ? 'Stylename' : '' }} name">
                                                            <span id="selected-student">Student Name</span>
                                                        </h4>
                                                        <hr>

                                                        <ul
                                                            class="list-unstyled {{ $card === 'card_two' ? 'listStyle' : '' }}">
                                                            <li id="selected-classroom">Classroom:</li>
                                                            <li id="blood_symbol">Blood Group:</li>
                                                            <li id="dateD">Date Of Birth:</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function () {
    // استهداف الحقول المختلفة
    const studentSelect = document.getElementById('student');
    const classroomSelect = document.getElementById('classrom');
    const bloodGroupSelect = document.getElementById('bloodGroup');
    const dateInput = document.getElementById('Sdate');
    console.log("date:"+dateInput);
    const fontColorInput = document.getElementById('fontColor');
    const fontSizeNameSelect = document.getElementById('fontSizeName');
    const fontSizeBodySelect = document.getElementById('fontSizeBody');
    
    // استهداف العناصر لعرض البيانات
    const studentNameDisplay = document.getElementById('selected-student');
    const classroomDisplay = document.getElementById('selected-classroom');
    const bloodGroupDisplay = document.getElementById('blood_symbol'); // عنصر "Blood Group" في البطاقة
    const dateDisplay = document.getElementById('dateD'); // عنصر "Date Of Birth" في البطاقة
    
    // عند تغيير اسم الطالب
    studentSelect.addEventListener('change', function () {
        const selectedName = studentSelect.options[studentSelect.selectedIndex].text;
        studentNameDisplay.textContent = selectedName.trim() === "" ? "Student Name" : selectedName;
    });

    // عند تغيير الفصل الدراسي
    classroomSelect.addEventListener('change', function () {
        const selectedClassroom = classroomSelect.options[classroomSelect.selectedIndex].text;
        classroomDisplay.textContent = selectedClassroom.trim() === "" ? "Classroom:" : `Classroom: ${selectedClassroom}`;
    });

    // عند تغيير مجموعة الدم
    bloodGroupSelect.addEventListener('change', function () {
        const selectedBloodGroup = bloodGroupSelect.options[bloodGroupSelect.selectedIndex].text;
        bloodGroupDisplay.textContent = selectedBloodGroup.trim() === "" ? "Blood Group:" : `Blood Group: ${selectedBloodGroup}`;
    });

    // عند تغيير التاريخ
    dateInput.addEventListener('input', function () {
        dateDisplay.textContent = `Date Of Birth: ${dateInput.value}`;
    });

    // عند تغيير لون الخط
    fontColorInput.addEventListener('input', function () {
        studentNameDisplay.style.color = fontColorInput.value;
    });

    // عند تغيير حجم الخط لاسم الطالب
    fontSizeNameSelect.addEventListener('change', function () {
        const selectedSize = fontSizeNameSelect.value;
        if (selectedSize) {
            studentNameDisplay.style.fontSize = `${selectedSize}px`;
        }
    });

    // عند تغيير حجم الخط لباقي النصوص
    fontSizeBodySelect.addEventListener('change', function () {
        const selectedSize = fontSizeBodySelect.value;
        if (selectedSize) {
            classroomDisplay.style.fontSize = `${selectedSize}px`;
            bloodGroupDisplay.style.fontSize = `${selectedSize}px`;
            dateDisplay.style.fontSize = `${selectedSize}px`;
        }
    });
});

</script>
<style>
    .nav-fill .nav-item {
        flex: 0 !important;
        margin: 10px;
    }

    .nav-pills .nav-item .active {
        background-color: #00B4D3 !important;
        border-color: #00B4D3 !important;
        border-radius: 12px !important;
        padding: 10px 22px 10px 22px !important;
        width: 160px !important;
        color: #FFF !important;
    }

    .nav-pills .nav-link {
        background-color: #F2F2F2 !important;
        border: 1px solid #00B4D3 !important;
        border-radius: 12px !important;
        padding: 10px 22px 10px 22px !important;
        width: 160px !important;
        color: #00B4D3 !important;
    }

    .needs-validation {
        background-color: #FFF;
        padding: 8px 25px;
        border-radius: 12px;
        margin-bottom: 2rem;
        font-weight: 600;
        color: #2A2A2A;
    }

    .imgCard {
        width: 100%;
        height: 436px;
        object-fit: contain;
    }

    .btn-outline-secondary:hover {
        background-color: #F2F2F2 !important;
    }

    .form-control {
        width: 100% !important;
        height: 56px !important;
        border-radius: 12px !important;
    }

    .drgpicker {
        border-top-right-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
        border-top-left-radius: 12px !important;
        border-bottom-left-radius: 12px !important;
    }

    #button-addon-date {
        border-top-right-radius: 12px !important;
        border-bottom-right-radius: 12px !important;
    }

    .needs-validation label {
        color: #7A7A7A;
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

    .form h4.Stylename {
        color: #FFF;
    }

    .form ul.list-unstyled.listStyle li {
        color: #FFF;
    }

    #selected-student {
        display: block;
        width: 150px;
        text-align: center;
    }
</style>
