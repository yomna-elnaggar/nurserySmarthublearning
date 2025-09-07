<div class="tab-pane fade" id="pills-attendance" role="tabpanel" aria-labelledby="pills-attendance-tab">
    <form id="attendance-form" action="" method="GET">
        <div class="row">
            <div class="form-group col-md-3">
                <label for="kid-example-month">{{ trans('columns.Month') }}</label>
                <input class="form-control" id="kid-example-month" type="month" name="month" value="{{ date('Y-m') }}">
            </div>
        </div>
    </form>

    <div class="row" id="attendance-summary">
        <div class="col-md-6 col-xl-3 mb-4 attendance-nav">
            <div class="card shadow text-white border-1">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4 text-center p-0">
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
                        <div class="col-4 text-center p-0">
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
                        <div class="col-4 text-center p-0">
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
                        <div class="col-4 text-center p-0">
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
    <div class="content_attend mt-4">
        <div class="row" id="attendance-content">
            @foreach($kidAttendances as $item)
            <div class="col-md-6 col-xl-4 mb-4 attendance">
                <div class="card shadow border-1">
                    <div class="card-body">
                        <div class="row align-items-center justify-content-between">
                            <div class="text-center">
                                <span class="small text-dark">{{$item->date}}</span>
                            </div>
                            <div class="d-flex justify-content-end pr-0">
                                <p class="small parag {{ strtolower($item->type) }} mb-0">{{ $item->type }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <nav aria-label="Table Paging" class="my-3">
            {{-- {{ $kidAttendances->links() }} --}}
        </nav>
    </div>

</div>

<style>

    /* .row{
        margin-left: 0 !important;
        margin-right: 0 !important;
    } */

</style>
