<div class="col-sm-12 col-md-6 col-xl-4 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-3 text-center">
                    <img src="{{asset('asset/assets/images/income.png')}}" class="w-100" alt="...">
                </div>
                <div class="col pr-0">
                    <p class="small text-secondary mb-0">{{trans('dashboard.Income')}}</p>
                    <span class="h3 mb-0" style="color:#2A2A2A;">{{$Income}} EGP</span>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-sm-12 col-md-6 col-xl-4 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-3 text-center">
                        <img src="{{asset('asset/assets/images/expenses.png')}}" class="w-100" alt="...">
                </div>
                <div class="col pr-0">
                    <p class="small text-secondary mb-0">{{trans('dashboard.Expense')}}</p>
                    <span class="h3 mb-0" style="color:#2A2A2A;">{{$Expenses}} EGP</span>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-sm-12 col-md-6 col-xl-4 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-3 text-center">
                        <img src="{{asset('asset/assets/images/revenue.png')}}" class="w-100" alt="...">
                </div>
                <div class="col pr-0">
                    <p class="small text-secondary mb-0">{{trans('dashboard.Revenue')}}</p>
                    <span class="h3 mb-0" style="color:#2A2A2A;">{{$Revenue}} EGP</span>
                </div>
            </div>
        </div>
    </div>
</div>
