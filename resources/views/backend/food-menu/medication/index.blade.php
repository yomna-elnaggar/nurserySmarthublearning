@extends('backend.layout.layout')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 p-0">
                <div class="row align-items-center my-4">
                    <div class="col">
                        <form method="GET" class="form">
                            <div class="form-row row">
                                <div class="form-group col-auto my-0">
                                    <label for="search" class="sr-only">{{ trans('columns.search') }}</label>
                                    <input type="text" class="form-control" id="search" name="q"
                                        placeholder="{{ trans('columns.search') }}">
                                </div>
                                <div class="form-group col-auto my-0">
                                    <select class="form-control mx-1"
                                        style="font-weight: 600;
                                        color: #7A7A7A;"
                                        name="rooms" id="rooms">
                                        <option value="">{{ trans('columns.class_room') }}</option>
                                        @foreach ($classrooms as $row)
                                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-auto">
                        <a href="{{route('medication.export')}}" class="btn"
                        style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF; margin-right: 8px;"><span
                            class="fe fe-file-plus fe-16 mr-2"></span>{{ trans('dashboard.Export') }}</a>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#MedModal"
                            data-whatever="@mdo">{{trans('medication.Add Medication')}}</button>
                      <button type="button" id="deleteSelected" class="btn btn-danger" style="display: none; margin-left: 10px;">
                            {{ trans('invoice.DeleteSelected') }}
                        </button>
                    </div>
                </div>

                <!-- modal Add Med -->
                @include('backend.food-menu.medication.AddMedModal')
                <!-- table -->
                <div class="card shadow allData">
                    <div class="card-bodyy">
                        <table class="table table-borderless table-hover">
                            <thead style="background: #00b4d31a;">
                                <tr>
                                    <th>
                                         <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="selectAll">
                                            <label class="custom-control-label" for="selectAll"></label>
                                        </div>
                                    </th>
                                    <th class="col-auto">{{trans('columns.name') }}</th>
                                    <th class="col-auto">{{trans('columns.class_room') }}</th>
                                    <th class="col-auto">{{trans('medication.Medication name')}}</th>
                                    <th class="col-auto">{{trans('medication.Dosage')}}</th>
                                    <th class="col-auto">{{trans('medication.Comments')}}</th>
                                    <th>{{trans('columns.action') }}</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($KidMedications as $item)
                                <tr>
                                    <td>
                                         <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="checked" class="custom-control-input checkbox" id="i_{{$item->id}}">
                                            <label class="custom-control-label" for="i_{{$item->id}}"></label>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="row d-flex align-items-baseline">
                                            <div class="avatar avatar-sm mx-2">
                                                <img src="{{ url($item->kid->image) }}"
                                                    alt="image" class="avatar-img rounded-circle">
                                            </div>
                                            <p class="mb-0"> <a  href="{{ route('kidProfile', $item->kid->id) }}"><strong>{{$item->kid->name}}</strong>
                                                </a></p>
                                        </div>

                                    </td>
                                    <td>
                                        <p class="mb-0">{{$item->kid->classroom->name}}</p>
                                    </td>
                                    <td>
                                        <p class="mb-0">{{$item->name}}</p>
                                    </td>
                                    <td>
                                        <p class="mb-0">
                                            {{$item->dosage}}
                                        </p>
                                    </td>
                                    <td>
                                        <p class="mb-0">
                                            {{$item->comment}}
                                        </p>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="#" data-toggle="modal" data-target="#EditMedModal{{$item->id}}"><img
                                                    src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                                            <a data-toggle="modal" data-target="#DeleteMedModal{{$item->id}}"
                                                data-whatever="@mdo" href="javascript:void(0);"><img src="{{ asset('asset/assets/images/delete.png') }}"
                                                    alt=""></a>
                                        </div>

                                    </td>
                                </tr>
                                @include('backend.food-menu.medication.DeleteMedModal')
                                <!-- modal Edit Medication -->
                                @include('backend.food-menu.medication.EditMedModal')
                                <!-- modal Delete Medication -->

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card shadow searchResults"></div>
                {{ $KidMedications->links('backend.center-management.pagination') }}

            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    const selectAllCheckbox = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.checkbox');
    const deleteButton = document.getElementById('deleteSelected');

    selectAllCheckbox.addEventListener('change', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
        });
        toggleDeleteButton();
    });

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', toggleDeleteButton);
    });

    function toggleDeleteButton() {
        const anyChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);
        deleteButton.style.display = anyChecked ? 'inline-block' : 'none';
    }

    deleteButton.addEventListener('click', function() {
        const checkedIds = Array.from(checkboxes)
            .filter(checkbox => checkbox.checked)
            .map(checkbox => checkbox.id.replace('i_', ''));

        if (checkedIds.length === 0) {
            alert('No invoices selected.');
            return;
        }

        // Confirmation alert
        const confirmation = confirm('{{ __("dashboard.sure_delete") }}');
        if (confirmation) {
            deleteInvoices(checkedIds);
        }
    });

    function deleteInvoices(ids) {
        // AJAX request to delete the invoices
        $.ajax({
            url: '{{ route("medication.deleteSelected") }}', // Update with the correct route
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}', // CSRF token
                ids: ids
            },
            success: function(response) {
                // Reload the page or remove the deleted rows from the table
                location.reload();
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                alert('An error occurred while deleting the invoices.');
            }
        });
    }
</script>
<script>
    $(document).ready(function () {
        $('select[name="class_room_id"]').on('change', function () {
            var class_room_id = $(this).val();
            if (class_room_id) {
                $.ajax({
                    url: "{{ URL::to('classesKid') }}/" + class_room_id,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('select[name="kid_id"]').empty();
                        $.each(data, function (key, value) {
                            $('select[name="kid_id"]').append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                });
            } else {
                console.log('AJAX load did not work');
            }
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function () {
        $('#search').on('keyup', function() {
            var query = $(this).val();
            if (query.length > 0) {
                $.ajax({
                    url: "{{ route('medication.search') }}",
                    type: "GET",
                    data: {'q': query},
                    success: function(data) {
                        $('.allData').hide();
                        $('.searchResults').show().html(data);
                    },
                    error: function(xhr) {
                        console.log('Error:', xhr);
                    }
                });
            } else {
                $('.allData').show();
                $('.searchResults').hide().html('');
            }
        });
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#rooms').on('change', function() {
            var value = $(this).val();
            if (value) {
                $('.allData').hide();
                $('.searchResults').hide().html('');

                $.ajax({
                    url: "{{ route('medication.filterRooms') }}",
                    type: "GET",
                    data: {'q': value},
                    success: function(data) {
                        $('.searchResults').show().html(data);
                    },
                    error: function(xhr) {
                        console.log('Error:', xhr);
                    }
                });
            } else {
                $('.allData').show();
                $('.searchResults').hide().html('');
            }
        });
    });
</script>

@endsection
<style>
    table td a{
        text-decoration: none !important;
    }
    table td a, table td a strong, table td p {
        color:#323C47 !important;
    }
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
        background-image: url('{{ asset('asset/assets/images/arrow-circle-right.png') }}');
        background-repeat: no-repeat;
        background-position: right center;
        padding-right: 20px;
    }
    #status,
    #rooms {
        padding: 3px 34px 3px 16px;
        border-radius: 12px;
    }
</style>
