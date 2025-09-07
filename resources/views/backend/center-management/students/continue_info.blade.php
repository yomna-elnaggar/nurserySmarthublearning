@extends('backend.layout.layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">

            <div class="row align-items-center my-4 info-student">
                <a href="{{ route('kids') }}" class="text-decoration-none">
                    <span>
                        {{-- <img src="http://127.0.0.1:8000/asset/assets/images/arrow-left.png" alt=""> --}}
                        {{ trans('dashboard.kids') }} /
                    </span>
                </a>

              <span class="nameStd">{{ trans('dashboard.Kid_profile') }}</span>
                <span class="nameStd">/{{ $kid->name }}</span>
            </div>
        </div> <!-- .col-12 -->
    </div> <!-- .row -->
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="row align-items-start my-4 info-student">
                <!-- Side view Info Student -->
                @include('backend.center-management.students.partiale.side_info')
                <!-- Side view for Add Info Student -->
                <div class="col-md-9 infoStd">
                    <div class="card shadow bord">
                        <div class="card-bodyy">
                            <ul class="nav nav-pills nav-fill mb-3 navi-taps" id="pills-tab" role="tablist"
                                style="background-color: #00b4d31a; border-top-left-radius: 12px; border-top-right-radius: 12px; padding: 8px 22px;">
                                <li class="nav-item">
                                    <a class="nav-link active" id="pills-stud-info-tab" data-toggle="pill" href="#pills-stud-info"
                                        role="tab"
                                        aria-controls="pills-stud-info">{{ trans('columns.kid_Information') }}</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-attendance-tab" data-toggle="pill"
                                        href="#pills-attendance" role="tab"
                                        aria-controls="pills-attendance">{{ trans('columns.Attendance') }}</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-document-tab" data-toggle="pill" href="#pills-document"
                                        role="tab" aria-controls="pills-document">{{ trans('columns.Documents') }}</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-invoices-tab" data-toggle="pill" href="#pills-invoices"
                                        role="tab" aria-controls="pills-invoices">{{ trans('columns.Invoices') }}</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-notes-tab" data-toggle="pill" href="#pills-notes"
                                        role="tab" aria-controls="pills-notes">{{ trans('columns.Notes') }}</a>
                                </li>
                            </ul>


                            <div class="tab-content mb-1" id="pills-tabContent" style="padding: 1.25rem;height: 558px;
    overflow-y: auto;">
                                <!--================= Student Information Tab ================-->
                                @include('backend.center-management.students.studentInfo')
                                <!--================= Attendance Tab ================-->
                                @include('backend.center-management.students.attendance')
                                <!--================= Documents Tab ================-->
                                @include('backend.center-management.students.documents')
                                <!--================= Invoices Tab ================-->
                                @include('backend.center-management.students.invoices')
                                <!--================= Notes Tab ================-->
                                @include('backend.center-management.students.notes')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- .col-12 -->
    </div><!-- .row -->
@endsection

{{-- @section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Retrieve the active tab from localStorage if available
            let activeTabId = localStorage.getItem('activeTabId');

            if (activeTabId) {
                // Find the tab element by ID and activate it
                let tabElement = document.getElementById(activeTabId);
                // alert(tabElement);
                if (tabElement) {
                    // Trigger the click event programmatically to activate the tab
                    tabElement.click();
                }
            }

            // Add event listeners to all tabs
            document.querySelectorAll('.nav-link').forEach(function(tab) {
                tab.addEventListener('click', function() {
                    // Store the tab's ID in localStorage
                    let clickedTabId = tab.getAttribute('id');
                    localStorage.setItem('activeTabId', clickedTabId);
                });
            });
        });
    </script>
@endsection --}}
<style>
    .pic-info {
        position: relative;
        display: inline-block;
    }

    .image-wrapper {
        position: relative;
        cursor: pointer;
        width: 100px;
        height: 100px;
    }

    .image-wrapper img {
        width: 100%;
    }

    .kid-image {
        display: block;

    }

    .overlay {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        right: 0;
        background-color: rgba(0, 0, 0, 0.5);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        border-radius: 100%;
        transition: opacity 0.3s;
    }

    .image-wrapper:hover .overlay {
        opacity: 1;
    }

    .sideInfo {
        background-color: #00B4D3;
        border-radius: 12px;
        padding: 40px 48px 40px 48px;
        text-align: center;
    }

    .pic-info {
        display: flex;
        flex-direction: column;
        width: fit-content;
        margin: 0 auto;
      	align-items:center;
    }

    .pic-info span {
        margin-top: 1rem;
        color: #fff !important;
    }

    /* .pic-info span::before {
        display: inline-block;
        margin-right: 4px;
        width: 10px;
        height: 10px;
        margin-right: .5rem;
        background-color: #07FFC3;
        border-radius: 100%;
        font-size: 14px;
        font-family: SimSun, sans-serif;
        line-height: 1;
        content: "";
    } */

    .text-info ul {
        padding-left: 19px;
        padding-right: 19px;
    }

    .text-info ul li {
        color: #fff !important;
        font-weight: 300;
        line-height: 26px;
    }

    .text-info ul li strong {
        color: #fff;
        font-weight: 400;
    }

    .navi-taps .nav-link {
        color: #7A7A7A !important;
        font-size: 16px;
        font-weight: 600;
    }

    .navi-taps .nav-link.active {
        color: #00B4D3 !important;
        background-color: transparent !important;
    }

    .attendance .card-body {
        /* padding: 14px 8px 14px 8px; */
        padding: 14px 30px;
    }

    .attendance .pa-text {
        font-weight: 500;
        text-align: center;
        border-radius: 31px;
        width: fit-content;
    }

    .attendance .parag {
        font-weight: 500;
        text-align: center;
        border-radius: 31px;
        width: fit-content;
        padding: 4px 10px 4px 10px;
    }

    .attendance .shadow {
        border-color: #DCDCDC;
        border-radius: 12px
    }

    .attendance-nav .shadow {
        border-color: #00B4D3;
        border-radius: 12px
    }

    .attendance .absent {
        background: #7a7a7a17;
        color: #7A7A7A;
    }

    .attendance .present {
        background: #31d0aa21;
        color: #31D0AA;
    }

    .attendance .holiday {
        background: #eabb2b17;
        color: #EABB2B;
    }

    .docs table {
        font-size: 14px;
    }

    .docs .avatar i {
        font-size: 23px;
        margin-right: 5px !important;
        color: #00B4D3
    }

    @media (max-width: 768px) {
        .infoStd {
            margin-top: 1rem;
            padding: 0 !important;
        }
    }
</style>


@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('kid-example-month').addEventListener('change', function() {
                let month = this.value;
                let kidId = "{{ $kid->id }}";

                fetch(`/kid/${kidId}/attendance?month=${month}`)
                    .then(response => response.json())
                    .then(data => {
                        updateAttendanceSummary(data);
                        updateAttendanceRecords(data);
                    })
                    .catch(error => console.error('Error:', error));
            });

            function updateAttendanceSummary(data) {
                let presentDays = data.filter(item => item.type === 'Present').length;
                let absentDays = data.filter(item => item.type === 'Absent').length;
                let holidayDays = data.filter(item => item.type === 'Holiday').length;
                let totalDays = data.length;
                let attendancePercentage = totalDays > 0 ? (presentDays / totalDays) * 100 : 0;

                document.getElementById('attendance-summary').innerHTML = `
            <div class="col-md-6 col-xl-3 mb-4 attendance-nav">
                <div class="card shadow text-white border-1">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-4 text-center">
                                <img src="{{ asset('asset/assets/images/percent.png') }}" alt="percent">
                            </div>
                            <div class="col pr-0">
                                <span class="small text-dark">${attendancePercentage.toFixed(2)}%</span>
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
                            <div class="col-4 text-center">
                                <img src="{{ asset('asset/assets/images/check.png') }}" alt="check">
                            </div>
                            <div class="col pr-0">
                                <span class="small text-dark">${presentDays}</span>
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
                            <div class="col-4 text-center">
                                <img src="{{ asset('asset/assets/images/close.png') }}" alt="close">
                            </div>
                            <div class="col pr-0">
                                <span class="small text-dark">${absentDays}</span>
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
                            <div class="col-4 text-center">
                                <img src="{{ asset('asset/assets/images/stars.png') }}" alt="stars">
                            </div>
                            <div class="col">
                                <span class="small text-dark">${holidayDays}</span>
                                <p class="small text-secondary pa-text mb-0">{{ trans('columns.Holidays') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
            }

            function updateAttendanceRecords(data) {
                let content = '';
                data.forEach(item => {
                    content += `
                <div class="col-md-6 col-xl-4 mb-4 attendance">
                    <div class="card shadow border-1">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-8 text-center">
                                    <span class="small text-dark">${item.date}</span>
                                </div>
                                <div class="col-3 d-flex justify-content-end pr-0">
                                    <p class="small parag ${item.type.toLowerCase()} mb-0">
                                        ${item.type === 'Present' ? '{{ trans('columns.Present') }}' : item.type === 'Holiday' ? '{{ trans('columns.Holidays') }}' : '{{ trans('columns.Absent') }}'}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
                });
                document.getElementById('attendance-content').innerHTML = content;
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            function fetchInvoices() {
                var fromDate = $('#from-date').val();
                var toDate = $('#to-date').val();
                var kidId = $('#kid-id').val();
                var token = $('meta[name="csrf-token"]').attr('content');

                $('.allData').hide();
                $('.searchResults').hide().html('');

                $.ajax({
                    url: '{{ route('invoice.filter') }}',
                    method: 'GET',
                    data: {
                        _token: token,
                        from_date: fromDate,
                        to_date: toDate,
                        kid_id: kidId
                    },
                    success: function(response) {
                        $('.allData').hide();
                        $('.searchResults').show().html(response);
                    },
                    error: function() {
                        $('.allData').show();
                        $('.searchResults').hide().html('');
                    }
                });
            }

            // Trigger fetchInvoices when date inputs change
            $('#from-date, #to-date').on('change', function() {
                fetchInvoices();
            });

        });
    </script>
    <script>
        function goBack() {
            window.history.back();
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#export-invoices-btn').click(function(e) {
                e.preventDefault();

                console.log('Button clicked');
                var kidId = "{{ $kid->id }}";
                console.log(kidId);


                $.ajax({
                    url: '{{ route('invoice-excel', $kid->id) }} ',
                    type: 'GET',
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'Invoices.xlsx';
                        link.click();
                    },
                    error: function(response) {
                        console.log(response);
                    }
                });
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#kidImageEdit').on('click', function() {
                $('#fileInput').click();
            });

            // Handle the file input change event
            $('#fileInput').on('change', function() {
                var formData = new FormData();
                var file = $('#fileInput')[0].files[0];
                formData.append('image', file);
                formData.append('_token', '{{ csrf_token() }}');
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('kids.updateImage', $kid->id) }}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.success) {
                            $('#kidImageDisplay').attr('src', response.image_url);
                        } else {
                            alert('Image update failed.');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                    }
                });
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // Handle teacher filter change
            $('#filterTeacher').change(function() {
                var formData = $('#filterForm').serialize();

                $.ajax({
                    type: 'POST',
                    url: '{{ route('notes.filter') }}',
                    data: formData,
                    success: function(response) {
                        $('#notes-container').html(response.notesHtml);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });

            // Handle save note
            $('#saveNote').click(function(e) {
                e.preventDefault();

                var formData = $('#noteForm').serialize();

                $.ajax({
                    type: 'POST',
                    url: '{{ route('notes.store') }}',
                    data: formData,
                    success: function(response) {
                        $('#description').val('');
                        $('#noteModal').modal('hide');
                        $('#notes-container').html(response.notesHtml);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function () {
            $('#documentForm').on('submit', function (event) {
                event.preventDefault();
                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('file.store') }}",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        if (response.success) {
                            alert(response.success);
                            $('#documentModal').modal('hide');
                            updateTable();
                        }
                    },
                    error: function (xhr) {
                        let response = xhr.responseJSON;
                        if (response.error) {
                            alert(response.error);
                        } else {
                            alert('An unexpected error occurred.');
                        }
                    }
                });
            });

            $('#folderForm').on('submit', function (event) {
                event.preventDefault();
                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('folder.store') }}",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        if (response.success) {
                            alert(response.success);
                            $('#folderModal').modal('hide');
                            updateTable();
                        }
                    },
                    error: function (xhr) {
                        let response = xhr.responseJSON;
                        if (response.error) {
                            alert(response.error);
                        } else {
                            alert('An unexpected error occurred.');
                        }
                    }
                });
            });

            $(document).ready(function () {
                // Handle file deletion
                $(document).on('click', '.delete-btn-file', function (e) {
                    e.preventDefault();
                    var itemId = $(this).data('id');
                    var url = "{{ route('file.destroy', ':id') }}".replace(':id', itemId);

                    if (confirm('Are you sure you want to delete this file?')) {
                        $.ajax({
                            url: url,
                            method: 'DELETE',
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function (response) {
                                if (response.success) {
                                    $('a.delete-btn-file[data-id="' + itemId + '"]').closest('tr').remove();
                                } else {
                                    alert('Failed to delete file.');
                                }
                            },
                            error: function (xhr) {
                                alert('An unexpected error occurred.');
                            }
                        });
                    }
                });

                // Handle folder deletion
                $(document).on('click', '.delete-btn-folder', function (e) {
                    e.preventDefault();
                    var itemId = $(this).data('id');
                    var url = "{{ route('folder.destroy', ':id') }}".replace(':id', itemId);

                    if (confirm('Are you sure you want to delete this folder?')) {
                        $.ajax({
                            url: url,
                            method: 'DELETE',
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function (response) {
                                if (response.success) {
                                    $('a.delete-btn-folder[data-id="' + itemId + '"]').closest('tr').remove();
                                } else {
                                    alert('Failed to delete folder.');
                                }
                            },
                            error: function (xhr) {
                                alert('An unexpected error occurred.');
                            }
                        });
                    }
                });
            });

            $(document).ready(function() {
                $('.save-folder').on('click', function() {
                    var folderId = $(this).data('folder-id');
                    var form = $('#folderEditForm' + folderId);
                    var formData = form.serialize();

                    $.ajax({
                        url: "{{ route('folder.update', ':id') }}".replace(':id', folderId),
                        method: 'PUT',
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                    $('#folderEditModal' + folderId).modal('hide');
                                    updateTable();
                                }

                        },
                        error: function(xhr) {
                            alert('An error occurred while updating the folder.');
                        }
                    });
                });
            });

            function updateTable() {
                var kidId = @json($kid->id);
                console.log(kidId);

                $.ajax({
                    url: "{{ route('folder.fetch.updated.data') }}",
                    method: "GET",
                    data: { kid_id: kidId },
                    success: function (response) {
                        $('tbody').html(response.html);
                    },
                    error: function (xhr) {
                        alert('Failed to fetch updated data.');
                    }
                });
            }

        });
    </script>


    <script>
            $(document).ready(function() {
                $('#add-invoice-form').on('submit', function(e) {
                    e.preventDefault();

                    let formData = new FormData(this);

                    $.ajax({
                        url: "{{ route('invoice.store') }}",
                        method: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            if (response) {
                                $('#add-invoice-form')[0].reset();
                                $('#addinvoiceModal').modal('hide');

                                $('.searchResults').show().html(response);
                                $('.allData').hide();
                            } else {
                                $('.allData').show();
                                $('.searchResults').hide().html('');
                            }
                        },
                        error: function(xhr) {
                            alert('An unexpected error occurred.');
                        }
                    });
                });
            });
    </script>

    <script>

        $(document).ready(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Handle invoice deletion
            $(document).on('click', '.delete-btn-invoice', function (e) {
                e.preventDefault();
                var itemId = $(this).data('id');

                var url = "{{ route('invoice.destroy', ':id') }}".replace(':id', itemId);

                if (confirm('Are you sure you want to delete this invoice?')) {
                    $.ajax({
                        url: url,
                        method: 'DELETE',
                        success: function (response) {
                            if (response.success) {
                                $('a[data-id="' + itemId + '"]').closest('tr').remove();
                            } else {
                                alert('Failed to delete invoice.');
                            }
                        },
                        error: function (xhr) {
                            alert('An unexpected error occurred.');
                        }
                    });
                }
            });
        });

    </script>



@endsection
