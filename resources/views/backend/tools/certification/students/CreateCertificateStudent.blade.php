@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row">
                    <div class="col-md-12 mb-4 mt-5">
                        <form action="{{route('createCertificates')}}" method="POST">
                            @csrf
                            <input type="hidden" name="card_type" value="{{ $card }}">
                            
                            <div class="row">
                                <div class="col-auto mb-3">
                                    <a href="{{url()->previous()}}" type="button" class="btn btn-outline-secondary"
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
                                                    <select class="form-control" name="classrom" id="classrom">
                                                        @isset($classrooms)
                                                            @foreach ($classrooms as $classroom)
                                                                <option value="{{$classroom->id}}">{{$classroom->name}}</option>
                                                            @endforeach
                                                        @endisset
                                                        
                                                    </select>
                                                </div>

                                                <div class="form-row mb-3">
                                                    <div class="col-md-12 mb-3">
                                                        <label for="student" class="student">Student</label>
                                                        <select class="form-control" name="student" id="student">
                                                            @isset($getstudents)
                                                            @foreach ($getstudents as $getstudent)
                                                                <option value="{{$getstudent->id}}">{{$getstudent->name}}</option>
                                                            @endforeach
                                                        @endisset
                                                        </select>
                                                    </div>

                                                    <div class="col-md-12 mb-3">
                                                        <label for="date">Date</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control drgpicker"
                                                                id="date" name="date" value="04/24/2020"
                                                                aria-describedby="button-addon2">
                                                            <div class="input-group-append">
                                                                <div class="input-group-text" id="button-addon-date"><span
                                                                        class="fe fe-calendar fe-16 mx-2"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label for="signature">Signature</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" id="signature" name="signature">
                                                        </div>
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
                                                <img src="{{ $cardImage }}" class="imgCard" alt="">
                                                <div class="overlay">
                                                    <div class="logoPre">
                                                        <img src="{{$logo}}" class="logoSch" width="42" height="42" style="border-radius:50%; position: absolute;top: 1rem;left: 24rem;object-fit:fill;" alt="شعار المدرسة">
                                                    </div>
                                                    @if ($card === "certificate_two")
                                                    <div class="form">
                                                        <h4 class="name" style="
                                                        position: absolute;
                                                        top: 7.5rem;
                                                        left: 12.5rem;
                                                        font-size: 10px;
                                                        color: #272727;
                                                    ">
                                                            Student Name
                                                        </h4>
                                                        <ul class="list-unstyled" style="
                                                        position: absolute;
                                                        top: 10rem;
                                                        left: 8.5rem;
                                                        font-size: 10px;
                                                        line-height: 1.2rem;
                                                        ">
                                                            <li>Classroom: KG1</li>
                                                            <li>Date Of Birth:2/2/2019</li>
                                                        </ul>
                                                    </div>
                                                    @elseif ($card === "certificate_one")
                                                    <div class="form">
                                                        <h4 class="name" style="
                                                        position: absolute;
                                                        top: 9.5rem;
                                                        left: 11.5rem;
                                                        font-size: 13px;
                                                        color: #272727;
                                                    ">
                                                            Student Name
                                                        </h4>
                                                        <ul class="list-unstyled" style="
                                                        position: absolute;
                                                        top: 11.3rem;
                                                        left: 11.5rem;
                                                        font-size: 10px;
                                                        line-height: 1.2rem;
                                                        ">
                                                            <li>Classroom: KG1</li>
                                                            <li>Date Of Birth:2/2/2019</li>
                                                        </ul>
                                                    </div>
                                                    @else

                                                    @endif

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
    .imgCard {
        width: 429px;
        height: 304px;
        object-fit: contain;
    }
</style>
