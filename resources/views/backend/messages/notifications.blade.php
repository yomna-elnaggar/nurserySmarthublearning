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
                                        <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#teacher-app"
                                            role="tab" aria-controls="teacher-app" aria-selected="false">{{ trans('chat.Teacher App') }}</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#parents-app"
                                            role="tab" aria-controls="parents-app" aria-selected="true">{{ trans('chat.Parents App') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="tab-content mb-1" id="pills-tabContent">

                            <div class="tab-pane fade active show" id="teacher-app" role="tabpanel"
                                aria-labelledby="teacher-app-tab">
                                <div class="row">
                                    <div class="col-md-8">
                                        <form action="" id="teacherForm" method="POST" class="needs-validation" novalidate="">
                                            @csrf
                                            <div class="form-group mb-3">
                                                <label for="validationTextarea1" class="pt-3">{{ trans('chat.Message') }}</label>
                                                <textarea class="form-control" name="message" id="validationTextarea1" placeholder="{{ trans('chat.enter_message') }}" required="" rows="5" required></textarea>
                                                <div class="invalid-feedback"> {{ trans('chat.enter_message') }} </div>
                                            </div>

                                            <div class="form-row mb-3">
                                                <div class="col-md-6 mb-3">
                                                    <label for="date-input1"> {{ trans('chat.Start Date') }} </label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control drgpicker"
                                                            id="date-input1" name="S_Date" 
                                                            aria-describedby="button-addon2">
                                                        <div class="input-group-append">
                                                            <div class="input-group-text" id="button-addon-date"><span
                                                                    class="fe fe-calendar fe-16 mx-2"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="date-input2"> {{ trans('chat.End Date') }} </label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control drgpicker"
                                                            id="date-input2" name="E_Date" 
                                                            aria-describedby="button-addon2">
                                                        <div class="input-group-append">
                                                            <div class="input-group-text" id="button-addon-date"><span
                                                                    class="fe fe-calendar fe-16 mx-2"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="example-time"> {{ trans('chat.Start Time') }} </label>
                                                    <input class="form-control" id="example-time" type="time"
                                                        name="Stime" required="">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="example-time"> {{ trans('chat.End Time') }} </label>
                                                    <input class="form-control" id="example-time" type="time"
                                                        name="Etime" required="">
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-3" style="text-align: right">
                                                <button id="saveTnotif" class="btn btn-primary" type="button">{{ trans('chat.Save Notification') }}</button>
                                            </div>
                                        </form>
                                        <div class="notification-table-container">
                                            <div class="notification-table-header">
                                                {{ trans('chat.Scheduled Notifications') }}  
                                            </div>
                                            <table class="notification-table teacher-notification-table">
                                                <tbody>
                                                    @foreach ($teacherNotifications as $item)
                                                    <tr>
                                                        <td class="date-range d-flex flex-row">
                                                            <span>{{$item->S_Date}}<br><p class="text-muted">{{$item->Stime}}</p></span> - <span>{{$item->E_Date}}<br><p class="text-muted">{{$item->Etime}}</p></span>
                                                        </td>
                                                        <td class="notification-text">{{$item->message}}</td>
                                                    </tr>
                                                    @endforeach
                                                    <!-- Add more rows as needed -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mt-3 mb-3 d-flex justify-content-end align-items-center" style="100%; height:685px;">
                                        <img src="{{asset('asset/assets/images/2.png')}}" class="w-100 h-100" style="object-fit: contain;" alt="">
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="parents-app" role="tabpanel" aria-labelledby="parents-app-tab">
                                <div class="row">
                                    <div class="col-md-8">
                                        <form action=""id="parentForm" method="POST" class="needs-validation" novalidate="">
                                            @csrf
                                            <div class="form-group mb-3">
                                                <label for="validationTextarea11" class="pt-3">{{ trans('chat.Message') }}</label>
                                                <textarea class="form-control" name="message" id="validationTextarea11" placeholder="{{ trans('chat.enter_message') }}" required="" rows="5"></textarea>
                                                <div class="invalid-feedback"> {{ trans('chat.enter_message') }}
                                                    </div>
                                            </div>

                                            <div class="form-row mb-3">
                                                <div class="col-md-6 mb-3">
                                                    <label for="date-input22">{{ trans('chat.Start Date') }}</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control drgpicker"
                                                            id="date-input22" name="S_Date" 
                                                            aria-describedby="button-addon2">
                                                        <div class="input-group-append">
                                                            <div class="input-group-text" id="button-addon-date"><span
                                                                    class="fe fe-calendar fe-16 mx-2"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="date-input33">{{ trans('chat.End Date') }} </label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control drgpicker"
                                                            id="date-input33" name="E_Date" 
                                                            aria-describedby="button-addon2">
                                                        <div class="input-group-append">
                                                            <div class="input-group-text" id="button-addon-date"><span
                                                                    class="fe fe-calendar fe-16 mx-2"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="example-time">{{ trans('chat.Start Time') }} </label>
                                                    <input class="form-control" id="example-time" type="time"
                                                        name="Stime" required="">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="example-time">{{ trans('chat.End Time') }} </label>
                                                    <input class="form-control" id="example-time" type="time"
                                                        name="Etime" required="">
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-3" style="text-align: right">
                                                <button id="savePnotif" class="btn btn-primary" type="button">{{ trans('chat.Save Notification') }}</button>
                                            </div>
                                        </form>
                                        <div class="notification-table-container">
                                            <div class="notification-table-header">
                                                {{ trans('chat.Scheduled Notifications') }}
                                            </div>
                                            <table class="notification-table parent-notification-table">
                                                <tbody>
                                                    @foreach ($parentNotifications as $item)
                                                    <tr>
                                                        <td class="date-range d-flex flex-row">
                                                            <span>{{$item->S_Date}}<br><p class="text-muted">{{$item->Stime}}</p></span> - <span>{{$item->E_Date}}<br><p class="text-muted">{{$item->Etime}}</p></span>
                                                        </td>
                                                        <td class="notification-text">{{$item->message}}</td>
                                                    </tr>
                                                    @endforeach
                                                    <!-- Add more rows as needed -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mt-3 mb-3 d-flex justify-content-end align-items-center" style="100%; height:685px;">
                                        <img src="{{asset('asset/assets/images/1.png')}}" class="w-100 h-100" style="object-fit: contain;" alt="">
                                    </div>
                                </div>
                            </div>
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

    .notification-table-container {
        width: 100%;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .notification-table-header {
        background-color: #e1f3f8;
        padding: 16px;
        font-size: 18px;
        font-weight: bold;
        color: #333;
    }

    .notification-table {
        width: 100%;
        border-collapse: collapse;
    }

    .notification-table td,
    .notification-table th {
        padding: 12px;
        border: 1px solid #ddd;
        vertical-align: top;
    }

    .notification-table th {
        background-color: #f9f9f9;
        font-weight: normal;
        color: #555;
    }

    .notification-table td {
        color: #555;
    }

    .notification-table .date-range {
        /* width: 20%; */
        font-weight: 400;
        white-space: nowrap;
    }

    .notification-table .notification-text {
        width: 80%;
    }
</style>

@section('script')
<script>
$(document).ready(function() {
    $('#saveTnotif').click(function() {
        var form = $('#teacherForm');
        $.ajax({
            url: '{{ route('teacherNotifications.store') }}',
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                alert('Notification saved successfully.');
                form[0].reset();
                addNotificationToTable(response.notification, 'teacher');
            },
            error: function(xhr) {
                alert('An error occurred while saving the notification.');
            }
        });
    });

    $('#savePnotif').click(function() {
        var form = $('#parentForm');
        $.ajax({
            url: '{{ route('parentNotifications.store') }}',
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                alert('Notification saved successfully.');
                form[0].reset();
                addNotificationToTable(response.notification, 'parent');
            },
            error: function(xhr) {
                alert('An error occurred while saving the notification.');
            }
        });
    });

    function addNotificationToTable(notification, type) {
    var table = type === 'teacher' ? '.teacher-notification-table tbody' : '.parent-notification-table tbody';
    var formattedStartTime = moment(notification.Stime, 'HH:mm:ss').format('h:mm A');
    var formattedEndTime = moment(notification.Etime, 'HH:mm:ss').format('h:mm A');

    var newRow = `
        <tr>
            <td class="date-range">
                <span>${notification.S_Date}<br><p class="text-muted">${formattedStartTime}</p></span> - 
                <span>${notification.E_Date}<br><p class="text-muted">${formattedEndTime}</p></span>
            </td>
            <td class="notification-text">${notification.message}</td>
        </tr>
    `;
    $(table).append(newRow);
    }
});

</script>

@endsection