<div class="col-md-3 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col">
                    <small class="text-muted mb-1 d-flex align-items-center">
                        <img src="{{ asset('asset/assets/images/group.png') }}" class="mr-2"
                            alt="{{ trans('dashboard.kids') }}">
                        {{ trans('dashboard.Students') }}
                    </small>
                    <div class="mt-3">
                        <h3 class="card-title mb-0">{{ $kids }}</h3>

                    </div>
                </div>
                <div class="col-4 text-right">
                    <span class="sparkline inlineline"></span>
                </div>
            </div> <!-- /. row -->
        </div> <!-- /. card-body -->
    </div> <!-- /. card -->
</div> <!-- /. col -->
<div class="col-md-3 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col">
                    <small class="text-muted mb-1 d-flex align-items-center">
                        <img src="{{ asset('asset/assets/images/book.png') }}" class="mr-2" alt="Teachers">
                        {{ trans('dashboard.Teachers') }}
                    </small>
                    <div class="mt-3">
                        <h3 class="card-title mb-0">{{ $teachers }}</h3>
                    </div>
                </div>
                <div class="col-4 text-right">
                    <span class="sparkline inlineline"></span>
                </div>
            </div> <!-- /. row -->
        </div> <!-- /. card-body -->
    </div> <!-- /. card -->
</div> <!-- /. col -->
<div class="col-md-3 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col">
                    <small class="text-muted mb-1 d-flex align-items-center">
                        <img src="{{ asset('asset/assets/images/all-student.png') }}" class="mr-2" alt="Students">
                        {{ trans('dashboard.Att.Students') }}
                    </small>
                    <div class="mt-3">
                        <h3 class="card-title mb-0">{{ $kidAttendanceCount }}</h3>
                    </div>
                </div>
                <div class="col-4 text-right">
                    <span class="sparkline inlineline"></span>
                </div>
            </div> <!-- /. row -->
        </div> <!-- /. card-body -->
    </div> <!-- /. card -->
</div> <!-- /. col -->
<div class="col-md-3 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col">
                    <small class="text-muted mb-1 d-flex align-items-center">
                        <img src="{{ asset('asset/assets/images/all-student.png') }}" class="mr-2" alt="Teachers">
                        {{ trans('dashboard.Att.Teachers') }}
                    </small>
                    <div class="mt-3">
                        <h3 class="card-title mb-0">{{ $teacherAttendanceCount }}</h3>
                    </div>
                </div>
                <div class="col-4 text-right">
                    <span class="sparkline inlineline"></span>
                </div>
            </div> <!-- /. row -->
        </div> <!-- /. card-body -->
    </div> <!-- /. card -->
</div> <!-- /. col -->
