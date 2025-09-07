@extends('backend.layout.layout')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 p-0">
                <div class="row align-items-center my-4">
                    <div class="col">


                    </div>
                </div>

                <div class="row allData">
                @isset($classrooms)
                    @forelse ($classrooms as $classroom )
                        <div class="col-md-4 mb-4">
                            <div class="card shadow markE">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                    <div class="col">
                                        <span class="h2 mb-0">{{ $classroom->name }}</span>
                                        <p class="small text-muted mb-0">{{ $classroom->kids->where('status','active')->count() }} {{trans('dashboard.kids') }}</p>
                                    </div>
                                    <div class="col-auto">
                                        <span class="fe fe-32 fe-users text-muted mb-0"></span>
                                    </div>
                                    </div>
                                    <hr>
                                    <a href="{{route('assessments.show',$classroom->id)}}" class="btn btn-primary w-100">{{trans('dashboard.view') }}</a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-md-12 mb-4">
                            <div class="card shadow">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-12">
                                            {{trans('dashboard.There are no Classrooms') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforelse
                @endisset
                </div>

            </div>
        </div>
    </div>
@endsection

<style>
    #search {
        padding: 16px;
        border-radius: 12px;
        margin-left: 8px;
        color: #7A7A7A;
    }

    select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: url('http://127.0.0.1:8000/asset/assets/images/arrow-circle-right.png');
        background-repeat: no-repeat;
        background-position: right center;
        padding-right: 20px;
    }

    #status,
    #rooms {
        padding: 3px 34px 3px 16px;
        border-radius: 12px;
    }

    .lodaing {
        width: 66px;
        height: 65px;
        border: 1px solid #00B4D3;
        border-radius: 50%;
    }

    .lodaing .count {
        font-size: 15px;
        font-weight: 600;
    }
</style>
