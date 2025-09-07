<!doctype html>
<html lang="{{ App::getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/x-icon" href="{{ url('asset/assets/images/favicon.png') }}">
    <meta property="og:image" content="{{ url('asset/assets/images/favicon.png') }}">
    @if (Auth::guard('admin')->check())
        <title>Admin | Dashboard</title>
    @elseif (Auth::guard('superAdmin')->check())
        <title>Super Admin | Dashboard</title>
    @endif

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/css/bootstrap-timepicker.min.css">

    <!-- Simple bar CSS -->
    <link rel="stylesheet" href="{{ url('asset/css/simplebar.css') }}">
    <!-- Fonts CSS -->
    <link
        href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.2.0/fonts/remixicon.css" rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="{{ url('asset/css/feather.css') }}">
    <!-- FullCalendar CSS -->
    @yield('links')
    <link rel="stylesheet" href="{{ url('asset/css/fullcalendar.css') }}">
    <link rel="stylesheet" href="{{ url('asset/css/select2.css') }}">
    <link rel="stylesheet" href="{{ url('asset/css/dropzone.css') }}">
    <link rel="stylesheet" href="{{ url('asset/css/uppy.min.css') }}">
    <link rel="stylesheet" href="{{ url('asset/css/jquery.steps.css') }}">
    <link rel="stylesheet" href="{{ url('asset/css/jquery.timepicker.css') }}">
    <link rel="stylesheet" href="{{ url('asset/css/quill.snow.css') }}">
    <!-- Date Range Picker CSS -->
    <link rel="stylesheet" href="{{ url('asset/css/daterangepicker.css') }}">
    <!-- App CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" rel="stylesheet" />


    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet">
    @if (App::getLocale() == 'ar')
        <link rel="stylesheet" href="{{ url('asset/css/app-light.css') }}" id="lightTheme">
        <link rel="stylesheet" href="{{ url('asset/css/app-dark.css') }}" id="darkTheme" disabled>
        <link rel="stylesheet" href="{{ url('asset/css/styleRTL.css') }}">
        <link rel="stylesheet" href="{{ url('asset/css/dataTables.bootstrap4.css') }}">
        <link rel="stylesheet" href="{{ url('asset-chat/tailwindcss-colors.css') }}">
        <link rel="stylesheet" href="{{ url('asset-chat/style.css') }}">
        <link rel="stylesheet" href="{{ url('asset-chat/rtlStyleChat.css') }}">

        <!-- Dropzone.js CSS -->
        {{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" rel="stylesheet"> --}}
    @else
        <link rel="stylesheet" href="{{ url('asset/css/app-light.css') }}" id="lightTheme">
        <link rel="stylesheet" href="{{ url('asset/css/app-dark.css') }}" id="darkTheme" disabled>
        <link rel="stylesheet" href="{{ url('asset/css/dataTables.bootstrap4.css') }}">
        <link rel="stylesheet" href="{{ url('asset-chat/tailwindcss-colors.css') }}">
        <link rel="stylesheet" href="{{ url('asset-chat/style.css') }}">
    @endif


<style>
  .notificModal{overflow-y: scroll;}  
</style>

</head>

<body class="vertical light @if (App::getLocale() == 'ar') {{ 'rtl' }} @endif">
    <div class="wrapper">
        @include('backend.layout.navbar')
        @include('backend.layout.sidebar')

        <main role="main" class="main-content">
            <div class="container-fluid">
                @yield('content')



                <div class="modal fade modal-notif modal-slide" tabindex="-1" role="dialog"
                    aria-labelledby="defaultModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-sm" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="defaultModalLabel">Notifications
                                    @if(Auth::guard('admin')->check()) 
                                    ({{Auth::guard('admin')->user()->notifications->count()}})
                                    @endif  
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body notificModal">
                                <div class="list-group list-group-flush my-n3">
                                    @if(Auth::guard('admin')->check())
                                        @foreach (Auth::guard('admin')->user()->notifications as $notification)
                                        <div class="list-group-item bg-transparent">
                                            <div class="row align-items-center">
                                                {{-- <div class="col-auto">
                                                    <span class="fe fe-box fe-24"></span>
                                                </div> --}}
                                                <div class="col">
                                                    <small><strong>{{$notification->data['message']}}</strong></small>
                                                      @php
                                                          $createdAt = $notification->created_at;
                                                          $hoursAgo = now()->diffInHours($createdAt);
                                                          $daysAgo = now()->diffInDays($createdAt);
                                                      @endphp

                                                      <small class="badge badge-pill badge-light text-muted">
                                                          @if($hoursAgo < 24)
                                                              {{ $hoursAgo }} {{ trans('dashboard.hours ago') }}
                                                          @else
                                                              {{ $daysAgo }} {{ trans('dashboard.days ago') }}
                                                          @endif
                                                     </small>
                                                </div>
                                            </div>
                                        </div> 
                                        @endforeach
                                    @endif    
                                    
                                </div> 
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-block" id="clear-all-notifications">{{trans('navbar.Clear All')}}</button>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="modal fade modal-shortcut modal-slide" tabindex="-1" role="dialog"
                    aria-labelledby="defaultModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="defaultModalLabel">Shortcuts</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body px-5">
                                <div class="row align-items-center">
                                    <div class="col-6 text-center">
                                        <div class="squircle bg-success justify-content-center">
                                            <i class="fe fe-cpu fe-32 align-self-center text-white"></i>
                                        </div>
                                        <p>Control area</p>
                                    </div>
                                    <div class="col-6 text-center">
                                        <div class="squircle bg-primary justify-content-center">
                                            <i class="fe fe-activity fe-32 align-self-center text-white"></i>
                                        </div>
                                        <p>Activity</p>
                                    </div>
                                </div>
                                <div class="row align-items-center">
                                    <div class="col-6 text-center">
                                        <div class="squircle bg-primary justify-content-center">
                                            <i class="fe fe-droplet fe-32 align-self-center text-white"></i>
                                        </div>
                                        <p>Droplet</p>
                                    </div>
                                    <div class="col-6 text-center">
                                        <div class="squircle bg-primary justify-content-center">
                                            <i class="fe fe-upload-cloud fe-32 align-self-center text-white"></i>
                                        </div>
                                        <p>Upload</p>
                                    </div>
                                </div>
                                <div class="row align-items-center">
                                    <div class="col-6 text-center">
                                        <div class="squircle bg-primary justify-content-center">
                                            <i class="fe fe-users fe-32 align-self-center text-white"></i>
                                        </div>
                                        <p>Users</p>
                                    </div>
                                    <div class="col-6 text-center">
                                        <div class="squircle bg-primary justify-content-center">
                                            <i class="fe fe-settings fe-32 align-self-center text-white"></i>
                                        </div>
                                        <p>Settings</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}

            </div><!-- .container-fluid -->

        </main>

    </div> <!-- .wrapper -->
    <script src="{{ url('asset/js/jquery.min.js') }}"></script>
    <script src="{{ url('asset/js/popper.min.js') }}"></script>
    <script src="{{ url('asset/js/moment.min.js') }}"></script>
    <script src="{{ url('asset/js/bootstrap.min.js') }}"></script>
    <script src="{{ url('asset/js/simplebar.min.js') }}"></script>
    <script src='{{ url('asset/js/daterangepicker.js') }}'></script>
    <script src='{{ url('asset/js/jquery.stickOnScroll.js') }}'></script>
    <script src="{{ url('asset/js/tinycolor-min.js') }}"></script>
    <script src="{{ url('asset/js/config.js') }}"></script>
    <script src="{{ url('asset/js/d3.min.js') }}"></script>
    <script src="{{ url('asset/js/topojson.min.js') }}"></script>
    <script src="{{ url('asset/js/datamaps.all.min.js') }}"></script>
    <script src="{{ url('asset/js/datamaps-zoomto.js') }}"></script>
    <script src="{{ url('asset/js/datamaps.custom.js') }}"></script>
    <script src="{{ url('asset/js/Chart.min.js') }}"></script>

    <script src='{{ url('asset/js/fullcalendar.js') }}'></script>
    <script src='{{ url('asset/js/fullcalendar.custom.js') }}'></script>

    <script>
        /* defind global options */
        Chart.defaults.global.defaultFontFamily = base.defaultFontFamily;
        Chart.defaults.global.defaultFontColor = colors.mutedColor;
    </script>
    <script src='{{ url('asset/js/jquery.mask.min.js') }}'></script>
    <script src='{{ url('asset/js/select2.min.js') }}'></script>
    <script src='{{ url('asset/js/jquery.steps.min.js') }}'></script>
    <script src='{{ url('asset/js/jquery.validate.min.js') }}'></script>
    <script src='{{ url('asset/js/jquery.timepicker.js') }}'></script>
    <script src='{{ url('asset/js/dropzone.min.js') }}'></script>
    <script src='{{ url('asset/js/uppy.min.js') }}'></script>
    <script src='{{ url('asset/js/quill.min.js') }}'></script>
    <script src="{{ url('asset/js/gauge.min.js') }}"></script>
    <script src="{{ url('asset/js/jquery.sparkline.min.js') }}"></script>
    <script src="{{ url('asset/js/apexcharts.min.js') }}"></script>
    <script src="{{ url('asset/js/apexcharts.custom.js') }}"></script>
    <script src="{{ url('asset/js/jquery.dataTables.min.js') }}"></script>

    <script src="{{ url('asset/js/dataTables.bootstrap4.min.js') }}"></script>
    <!-- Dropzone.js JS -->

    <script src="{{ url('asset/js/apps.js') }}"></script>
    <script src="{{ url('asset-chat/script.js') }}"></script>


    @yield('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Dropify
            $('.dropify').dropify({
                messages: {
                    'default': '<span style="font-size: 12px;">{{ trans('document.DragDrop') }}</span>',
                    'replace': '<span style="font-size: 12px;">{{ trans('document.DragDrop') }}</span>',
                    'remove': '<span style="font-size: 12px;">Remove</span>',
                    'error': '<span style="font-size: 12px;">Sorry, an error occurred.</span>'
                }
            });
        });
    </script>

    <script>
      $('.select2').select2(
      {
        theme: 'bootstrap4',
      });
      $('.select2-multi').select2(
      {
        multiple: true,
        theme: 'bootstrap4',
      });


        $('.drgpicker').daterangepicker({
            singleDatePicker: true,
            timePicker: false,
            showDropdowns: true,
            locale: {
                format: 'MM/DD/YYYY'
            }
        });
        $('.time-input').timepicker({
            'scrollDefault': 'now',
            'zindex': '9999' /* fix modal open */
        });
    </script>
    <script>
    $('.modal-notif').on('shown.bs.modal', function () {
        $.ajax({
            url: "{{ route('notifications.markAsRead') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
            },
            success: function (response) {
                console.log('All notifications marked as read');
                $('.notification-count').fadeOut();
            }
        });
    });
    </script>
    <script>
        $('#clear-all-notifications').click(function() {
            $.ajax({
                url: "{{ route('notifications.clearAll') }}",
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log('All notifications cleared');
                  
                    $('.modal-notif .list-group').html('<div class="text-center">No notifications</div>');
                    $('.notification-count').hide(); 
                    $('#defaultModalLabel').fadeOut(); 
                }
            });
        });
    </script>
     <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
       // Enable pusher logging - don't include this in production
       Pusher.logToConsole = true;
        @if(Auth::guard('admin')->check())
          	var adminId = {{ Auth::guard('admin')->user()->id }};
        @else
            var adminId = null; // Set to null if the user is not authenticated
        @endif
        var pusher = new Pusher('52e146a7df5b224d513d', {
            cluster: 'eu',
            authEndpoint: '/broadcasting/auth',
        });
        
        var channel = pusher.subscribe('admin.notifications');
        channel.bind('pusher:subscription_succeeded', function(members) {
            console.log('Successfully subscribed to channel. Members:', members);
        });
        channel.bind('new-notification', function(data) {
   			  console.log(data.notification.admin_id);
          if(adminId !== null && data.notification.admin_id == adminId) {
              let currentCount = parseInt($('.notification-count').text()) || 0;
             // console.log(currentCount);

              $('.notification-count').text(currentCount + 1).fadeIn();


              $('.modal-notif .list-group').prepend(`
                  <div class="list-group-item bg-transparent">
                      <div class="row align-items-center">
                          <div class="col">
                              <small><strong>${data.notification.message}</strong></small>
                              <small class="badge badge-pill badge-light text-muted">Just now</small>
                          </div>
                      </div>
                  </div>
              `);
          }
        });
    </script>
    {{-- <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'UA-56159088-1');

    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Summernote
            $('.summernote').summernote({
                height: 200, // Set the height of the editor
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>


</body>

</html>


<style>
    .modal-footer {
        justify-content: center !important;
    }

    .modal-footer .btn {
        width: 200px;
    }
</style>
