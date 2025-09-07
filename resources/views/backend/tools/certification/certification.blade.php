@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row">
                    <div class="col-md-12 mb-4 mt-5">
                        <div class="row">
                            <div class="col-md-5">
                                <ul class="nav nav-pills nav-fill mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#students-app"
                                            role="tab" aria-controls="teacher-app" aria-selected="false">Students</a>
                                    </li>
                                    {{-- <li class="nav-item">
                                        <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#teahcers-app"
                                            role="tab" aria-controls="teahcers-app" aria-selected="true">Teahcers</a>
                                    </li> --}}
                                </ul>
                            </div>
                        </div>

                        <div class="tab-content mb-1" id="pills-tabContent">

                            @include('backend.tools.certification.students.studentsCertificate')

                            {{-- @include('backend.tools.certification.teahcers.teahcersCertificate') --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<style>
    .nav-fill .nav-item{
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
        height: 100%;
        /* object-fit: none; */
    }


</style>
