@extends('backend.layout.layout')

@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-center mb-2">
                <div class="col">
                    <h2 class="h5 page-title">{{ trans('home_dashboard.Welcome!') }}</h2>
                </div>

            </div>
            <div class="row my-4">
                @foreach ([
              		['title' => ' عدد الحضانات', 'value' => number_format($nurserirs->count()), 'change' => '', 'changeType' => '', 'sparkline' => ''],
                    ['title' => 'إجمالي المبلغ', 'value' => number_format($totalAmount), 'change' => '', 'changeType' => '', 'sparkline' => ''],
                    ['title' => 'المبلغ المدفوع', 'value' => number_format($amountPaid), 'change' => '', 'changeType' => '', 'sparkline' => ''],
                    ['title' => 'الربح', 'value' => number_format($profit), 'change' => '', 'changeType' => '', 'sparkline' => '']
                ] as $widget)
                <div class="col-md-4">
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col">
                                    <small class="text-muted mb-1">{{ $widget['title'] }}</small>
                                    <h3 class="card-title mb-0">{{ $widget['value'] }}</h3>
                                    <p class="small text-muted mb-0">
                                        <span class="fe fe-arrow-{{ $widget['changeType'] }} fe-12 text-{{ $widget['changeType'] == 'up' ? 'success' : 'danger' }}"></span>
                                        <span>{{ $widget['change'] }} </span>
                                    </p>
                                </div>
                                <div class="col-4 text-right">
                                    <span class="sparkline {{ $widget['sparkline'] }}"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
          	 <div class="card shadow allData">
                  <div class="tab-pane fade show active" id="pills-all" role="tabpanel"
            aria-labelledby="pills-all-tab">
            <table class="table table-borderless table-hover">
                <thead>
                    <tr>
                        <th>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="selectAll">
                                <label class="custom-control-label" for="selectAll"></label>
                            </div>
                        </th>

                        <th>الاسم</th>
                        <th>الاميل</th>
                        <th>كلمة المرور</th>
                        <th>رقم الهاتف</th>
                        <th>الباقة</th>
                        <th>تاريخ البداية</th>
                        <th>تاريخ النهاية</th>
                        <th>الحالة</th>
                        <th>حالة الدفع</th>
                       
                    </tr>
                </thead>
                <tbody>
                    @foreach ($nurserirs as $item)
                        <tr>
                            <td>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="checked" class="custom-control-input checkbox" id="i_{{$item->id}}">
                                    <label class="custom-control-label" for="i_{{$item->id}}"></label>
                                </div>
                            </td>
                            <td><a href="{{route('nursery.subscription',$item->id)}}">{{ $item->name }}</a></td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->password }}</td>
                            <td>{{ $item->phone_number }}</td>
                            <td>{{ $item->package?$item->package->name :'...'}}</td>
                            <td>{{ $item->start_date }}</td>
                            <td>{{ $item->end_date }}</td>
                            <td>
                                <a href="{{ route('updateStatus', ['id' => $item->id]) }}">
                                    <span class="{{ $item->status == 'active' ? 'badge badge-success' : 'badge badge-danger' }}">{{ $item->status == 'active' ? 'مفعل' : 'غير مفعل' }}</span>
                                </a>
                            </td>
                            <td>
                                {{--<a href="{{ route('updatepayment_status', ['id' => $item->id]) }}">--}}
                              <a href="#">
                                    <span class="{{ $item->payment_status == 'paid' ? 'badge badge-success' : 'badge badge-danger' }}">{{ $item->payment_status == 'paid' ? 'مدفوع' : 'غير مدفوع' }}</span>
                                </a>
                            </td>
                           

                        </tr>

          
                    @endforeach
                </tbody>
            </table>
        </div>
              </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#dataTable-1').DataTable({
        "autoWidth": true,
        "lengthMenu": [[5, 10, 15, 20], [5, 10, 15, 20]]
    });
});
</script>
@endsection
