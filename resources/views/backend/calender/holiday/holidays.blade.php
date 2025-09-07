@extends('backend.layout.layout')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <!-- Holidays -->
                <div class="row align-items-center my-3">
                    <div class="col">

                    </div>
                    <div class="col-auto mb-3">
                        <button type="button" class="btn" data-toggle="modal" data-target="#markModal"
                            style="border-color:#DCDCDC;padding: 12px 0 12px 0; width: 195px;border-color:#00B4D3;border-radius:12px;color:#00B4D3;font-weight:600">
                      	{{trans('dashboard.Mark Default Holidays')}}
                      	</button>
                        <button type="button" class="btn btn-primary added" data-toggle="modal"
                            data-target="#eventModal">{{trans('dashboard.Add Holiday')}}</button>
                    </div>
                </div>

                <div id="calendar"></div>
                <!--===== Mark Holiday Modal ====-->
                @include('backend.calender.holiday.markModal')


                <!-- Event Modal -->
                @include('backend.calender.holiday.eventModal')
            </div> <!-- .row -->
        </div> <!-- .container-fluid -->
    @endsection

    @section('script')
        <script>
            $(document).ready(function() {
                $('.added').click(function() {
                    $('input[type="datetime-local"]').val('');
                    $('input[type="text"]').val('');
                    localStorage.removeItem('eventData');
                    $('#deleteBtn').hide();
                    $('#eventModal').modal('show');
                });
            });
        </script>
        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            /** full calendar */
            document.addEventListener('DOMContentLoaded', function() {
                var calendarEl = document.getElementById('calendar');
                var calendar = new FullCalendar.Calendar(calendarEl, {
                    plugins: ['dayGrid', 'timeGrid', 'interaction'],
                    timeZone: 'UTC',
                    themeSystem: 'bootstrap',
                    header: {
                        left: 'today, prev,next',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    navLinks: true,
                    defaultView: 'dayGridMonth',
                    selectable: false,
                    weekNumbers: false,
                    editable: false,
                    eventLimit: true,
                    eventSources: ['/admin/fetch/events'],

                    eventClick: function(info) {
                        let startDate = new Date(info.event.start);
                        let formattedStart = startDate.toISOString().slice(0,
                            16); // index: "YYYY-MM-DDTHH:MM"
                        let endDate = info.event.end ? new Date(info.event.end) : null;
                        let formattedEnd = endDate ? endDate.toISOString().slice(0, 16) : '';




                        if (info.event.extendedProps.type === 'edit') {
                            console.log('Edit modal should open');
                            $('#eventId').val(info.event.id);
                            $('#eventTitle').val(info.event.title);
                            $('#eventStart').val(formattedStart);
                            $('#eventEnd').val(formattedEnd);
                            $('#eventColor').val(info.event.extendedProps.color);
                            $('#deleteBtn').show();
                            $('#eventModal').modal('show');

                        } else if (info.event.extendedProps.type === 'markHoliday') {
                            console.log('Mark holiday modal should open');
                            $('#holidayId').val(info.event.id);
                            $('#occassion').val(info.event.title);
                            $('.customSave').hide();
                            $('.Allfields').hide();
                          	$('.fieldsOccasstion').hide();
                          	$('.CustomeDeleteMark').show();

                            // // $('#eventStart').val(formattedStart);
                            // // $('#eventEnd').val(formattedEnd);
                            // $('#eventColor').val(info.event.extendedProps.color);
                            $('#deleteMarkBtn').show();
                            $('#markModal').modal('show');
                        }

                        // Show Modal Mark Holiday
                        // $('#markModal').modal('show');


                    },
                });

                calendar.render();
                // Add Events
                $('#addEventForm').on('submit', function(e) {
                    e.preventDefault();

                    let eventId = $('#eventId').val();
                    // console.log(eventId);
                    let url = eventId ? `/admin/events/${eventId}` : '/admin/events';
                    // var url = eventId ? '{{ route('holidays.update', ':id') }}' : "{{ route('holidays.store') }}";
                    // url = url.replace(':id', eventId);

                    $.ajax({
                        url: url,
                        type: eventId ? 'PUT' : 'POST',
                        data: $(this).serialize(),

                        success: function(response) {
                            $('#eventModal').modal('hide');
                            calendar.refetchEvents();
                            location.reload();
                        },
                        error: function(error) {
                            console.log(error);
                        }
                    });
                });


                // Add Mark Default Holidays
                $('#AddHolidayForm').on('submit', function(e) {
                    e.preventDefault();

                    let holidayId = $('#holidayId').val();
                    let url = holidayId ? `/admin/holidays/${holidayId}` : '/admin/add-holiday';
                    let method = holidayId ? 'PUT' : 'POST';

                    // console.log($(this).serializeArray());

                    $.ajax({
                        url: url,
                        type: method,
                        data: $(this).serialize(),
                        success: function(response) {
                            $('#markModal').modal('hide');
                            calendar.refetchEvents();
                        },
                        error: function(error) {
                            console.log(error);
                        }
                    });
                });
                // Delete Event
                $('#deleteBtn').on('click', function() {
                    let eventId = $('#eventId').val();

                    if (eventId) {
                        if (confirm('Are you sure you want to delete this event?')) {
                            $.ajax({
                                url: `/admin/events/${eventId}`,
                                type: 'DELETE',
                                success: function(response) {
                                    $('#eventModal').modal('hide');
                                    calendar
                                        .refetchEvents();
                                },
                                error: function(error) {
                                    console.log(error);
                                }
                            });
                        }
                    }
                });

                // Delete Mark Default Holidays
                $('#deleteMarkBtn').on('click', function() {
                    let holidayId = $('#holidayId').val();
                    console.log(holidayId);
                    if (holidayId) {
                        if (confirm('Are you sure you want to delete this Holiday?')) {
                            $.ajax({
                                url: `/admin/holidays/${holidayId}`,
                                type: 'DELETE',
                                success: function(response) {
                                    $('#markModal').modal('hide');
                                    calendar
                                        .refetchEvents();
                                  location.reload();
                                },
                                error: function(error) {
                                    console.log(error);
                                }
                            });
                        }
                    }
                });

            });
        </script>
        <script>
            // // Here Add More Fields
            // $('#addMoreFields').on('click', function() {
            //     var newFieldGroup = `
    //     <div class="field-group">
    //         <div class="row modal-body">
    //             <div class="col-md-4 form-group">
    //                 <label for="eventStart">Start</label>
    //                 <input type="date" class="form-control" id="eventStart" name="start"
    //                     required>
    //             </div>
    //             <div class="col-md-4 form-group">
    //                 <label for="eventEnd">End</label>
    //                 <input type="date" class="form-control" id="eventEnd" name="end">
    //             </div>
    //             <div class="col-md-4 form-group">
    //                 <label for="eventTitle">Occasion</label>
    //                 <input type="text" class="form-control" id="eventOccasion" name="Occasion"
    //                     required placeholder="Occasion">
    //             </div>
    //             <button type="button" class="btn btn-link removeField" style="color:red;"><span
    //                             style="display: inline-flex;width: 20px;height: 20px;background: #FFF;justify-content: center;align-items: center;font-size: larger;border: 1px solid red;border-radius: 12px;">-</span>
    //                         Remove</button>
    //         </div>
    //     </div>
    //     `;
            //     $('#eventFields').append(newFieldGroup);
            // });
            // // Remove Fields
            // $(document).on('click', '.removeField', function() {
            //     $(this).closest('.field-group').remove();
            // });
        </script>
    @endsection

    <style>
        .btnSubjects {
            color: #00B4D3 !important;
        }

        .btnSubjects:hover {
            color: #40cee7 !important;
        }


        #calendar {
            background-color: #FFF;
            border-radius: 20px;
            padding: 40px 25px 40px 25px;
        }

        .fc-unthemed td.fc-today {
            background: #00b4d31a !important;
        }

        .fc-next-button,
        .fc-prev-button {
            width: 40px;
            height: 40px;
            color: #00B4D3 !important;
            background: #FFF !important;
            border-color: #FFF !important;
            box-shadow: 0px 1px 4px 0px #0000001A;
            border-radius: 100px !important;
        }

        .fc-next-button {
            margin-left: 1rem !important;
        }

        .fc-today-button {
            background: #FFF !important;
            color: #000 !important;
            font-weight: 700 !important;
            border-color: #DCDCDC !important;
            Padding: 10px 20px 10px 20px !important;
            border-radius: 12px !important;
            box-shadow: 0px 2px 5px 0px #26334D08;

        }

        .fc-button {
            background-color: #FFF !important;
            border-color: #F5F6F7 !important;
            font-weight: 900 !important;
        }

        .fc-dayGridMonth-button,
        .fc-timeGridWeek-button,
        .fc-timeGridDay-button {
            color: #000 !important;
            padding: 10px 20px 10px 20px !important;
            box-shadow: 0px 2px 5px 0px #26334D08;
        }

        .fc-dayGridMonth-button {
            border-top-left-radius: 12px !important;
            border-bottom-left-radius: 12px !important;
        }

        .fc-timeGridDay-button {
            border-top-right-radius: 12px !important;
            border-bottom-right-radius: 12px !important;
        }

        .fc-right .fc-button-primary {
            color: #DCDCDC !important;
        }

        .fc-right .fc-button-primary.fc-button-active {
            color: #000 !important;
        }
    </style>
