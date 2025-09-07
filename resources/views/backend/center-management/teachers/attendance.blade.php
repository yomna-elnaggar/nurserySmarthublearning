<div class="tab-pane fade" id="pills-attendance" role="tabpanel"
    aria-labelledby="pills-attendance-tab">
    <form id="attendance-form" action="" method="GET">
        <div class="row">
            <div class="form-group col-md-3">
                <label for="example-month">{{ trans('columns.Month') }}</label>
                <input class="form-control" id="example-month" type="month"
                    name="month" value="{{ date('Y-m') }}">
            </div>
        </div>
    </form>
    <div class="row" id="attendance-summary">
        <div class="col-md-6 col-xl-3 mb-4 attendance-nav">
            <div class="card shadow text-white border-1">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4 text-center d-flex">
                            <img src="{{ asset('asset/assets/images/percent.png') }}"
                                alt="percent">
                        </div>
                        <div class="col pr-0">
                            <span class="small text-dark">{{$attendanceRate}}%</span>
                            <p class="small text-secondary pa-text mb-0">{{ trans('columns.Attendance') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-4 attendance-nav">
            <div class="card shadow border-1">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4 text-center d-flex">
                            <img src="{{ asset('asset/assets/images/check.png') }}"
                                alt="check">
                        </div>
                        <div class="col pr-0">
                            <span class="small text-dark">{{$presentCount}}</span>
                            <p class="small text-secondary pa-text mb-0">{{ trans('columns.Present') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-4 attendance-nav">
            <div class="card shadow border-1">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4 text-center d-flex">
                            <img src="{{ asset('asset/assets/images/close.png') }}"
                                alt="close">
                        </div>
                        <div class="col pr-0">
                            <span class="small text-dark">{{$absentCount}}</span>
                            <p class="small text-secondary pa-text mb-0">{{ trans('columns.Absent') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-4 attendance-nav">
            <div class="card shadow border-1">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4 text-center d-flex">
                            <img src="{{ asset('asset/assets/images/stars.png') }}"
                                alt="stars">
                        </div>
                        <div class="col">
                            <span class="small text-dark">{{$holidaysCount}}</span>
                            <p class="small text-secondary pa-text mb-0">{{ trans('columns.Holidays') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===================================-->
    <div class="content_attend mt-4">
        <div class="row" id="attendance-content">
            @foreach ($teacherAttendances as $item)
            <div class="mb-4 attendance">
                <div class="card shadow text-white border-1">
                    <div class="card-body">
                        <div class="row align-items-center" style="
                        padding-left: 8px;
                        padding-right: 8px;
                    ">
                            <div class="col-8 text-center d-flex">
                                <span class="small text-dark">{{ $item['date'] }}</span>
                            </div>
                            <div class="col-3 d-flex justify-content-end pr-0">
                                <p class="small parag {{ strtolower($item['type']) }} mb-0">
                                    {{ $item['type'] === 'Present' ? trans('columns.Present') : ($item['type'] === 'Holiday' ? trans('columns.Holidays') : trans('columns.Absent')) }}
                                </p>
                            </div>
                            <div class="col-md-12 content-time text-secondary">
                                <small>{{ trans('columns.chec_in_time') }}<br><p>{{ $item['check_in']? \Carbon\Carbon::parse($item['check_in'])->format('h:iA'):'-' }}</p></small>
                                <small>{{ trans('columns.check_out_time') }}<br><p>{{ $item['check_out'] ? \Carbon\Carbon::parse($item['check_out'])->format('h:iA') : '-' }}</p></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>


<style>

    .row{
        /* margin-left: 0 !important;
        margin-right: 0 !important; */
    }
    #attendance-content {
        display: flex;
        justify-content: start;
    }


    @media only screen and (max-width: 2560px) {
        .attendance {
            width: 18% !important;
        	margin-left: 16px;
        	margin-right: 16px;
        }
    }
  	@media only screen and (max-width: 1768px){
  		.attendance {
            width: 21% !important;
        	margin-left: 20px;
        	margin-right: 20px;
        }
  	
  	}
    @media only screen and (max-width: 1441px) {
        .attendance {
            width: 30.5% !important;
            margin-left: 11px;
            margin-right: 10px;
        }
    }
  	@media (min-width: 1290px) and (max-width: 1440px) {
  		.attendance {
            width: 29.5% !important;
        	margin-left: 14px;
        	margin-right: 14px;
        }
  	}
  	@media only screen and (max-width: 1024px) {
  		.attendance {
            width: 45.5% !important;
            margin-left: 11px;
            margin-right: 10px;
        }
  	}
    @media only screen and (max-width: 992px) {
        .attendance {
            width: 48% !important;
            margin-left: 11px;
            margin-right: 11px;
        }
    }

    @media only screen and (max-width: 768px) {
        .attendance {
            width: 100% !important;
            margin-left: 11px;
            margin-right: 11px;
        }
    }


</style>
