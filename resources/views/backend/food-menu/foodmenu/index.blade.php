@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    @include('backend.center-management.search')
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#AddMenuModal"
                            data-whatever="@mdo">{{ trans('dashboard.Add Menu') }}</button>
                    </div>
                </div>
                <!---======== Add Menu Modal  =========-->
                @include('backend.food-menu.foodmenu.AddMenuModal')

                <!-- Class Room -->
                <div class="row allData">
                    <div class="col-md-12 mb-4">
                        <div class="accordion w-100" id="accordion1">
                            @foreach ($FoodMenus as $item)
                                <div class="card shadow contFood">
                                    <div class="card-header d-flex justify-content-between text-decoration-none"
                                        id="heading1">
                                        <a role="button" href="#collapse{{ $item->id }}" data-toggle="collapse"
                                            data-target="#collapse{{ $item->id }}" aria-expanded="false"
                                            aria-controls="collapse{{ $item->id }}">
                                            <strong>{{ $item->name }}</strong>
                                        </a>
                                        <div class="div-action">
                                            <div class="custom-controll">
                                                <label class="switch mb-0">
                                                    <input type="checkbox" name="checkStatus"
                                                        data-menu-id="{{ $item->id }}"
                                                        {{ $item->status == 'active' ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                            </div>
                                            <a href="#" class="mr-3 ml-3" data-toggle="modal"
                                                data-target="#EditMenuModal{{ $item->id }}"><img
                                                    src="{{ asset('asset/assets/images/edit-solid.png') }}"
                                                    alt=""></a>
                                            <a class="mr-3" data-toggle="modal"
                                                data-target="#deleteMenuModal{{ $item->id }}" data-whatever="@mdo"
                                                href="javascript:void(0);"><img
                                                    src="{{ asset('asset/assets/images/delete.png') }}" alt=""></a>
                                            <a class="text-decoration-none" role="button"
                                                href="#collapse{{ $item->id }}" data-toggle="collapse"
                                                data-target="#collapse{{ $item->id }}" aria-expanded="false"
                                                aria-controls="collapse{{ $item->id }}">
                                                <i class="fe fe-chevron-down" style="font-size:30px"></i>
                                            </a>

                                        </div>

                                    </div>
                                    <div id="collapse{{ $item->id }}" class="collapse" aria-labelledby="heading1"
                                        data-parent="#accordion1">
                                        <div class="card-body contain d-flex flex-wrap justify-content-center">
                                            <!-- ============================= -->
                                            @if ($item->meals)
                                                @foreach ($item->meals as $meal)
                                                    <div class="section-contain my-3 mx-3" style="position: relative;">
                                                        <div class="card-image text-center mt-3">
                                                            <img src="{{ url($meal->image) }}" alt="">
                                                        </div>
                                                        <div class="card-text text-center mt-3">
                                                            <span>{{ $meal->name }}</span>
                                                            <ul
                                                                class="list-ul d-flex flex-column align-items-center justify-content-center">
                                                                @php
                                                                    $items = json_decode($meal->items, true);
                                                                @endphp
                                                                @if (is_array($items))
                                                                    @foreach ($items as $value)
                                                                        <li>{{ $value }}</li>
                                                                    @endforeach
                                                                @endif
                                                            </ul>
                                                            <!-- Delete Button for Each Meal -->
  															<a class="modalDelete" data-toggle="modal"
  															   data-target="#deleteMealModal{{ $meal->id }}"
  															   data-whatever="@mdo" href="javascript:void(0);">
  															   <img src="{{ asset('asset/assets/images/delete.png') }}" alt="">
  															</a>
                                                            <!--delete modal table -->
                                                            <div class="modal fade" id="deleteMealModal{{ $meal->id }}"
                                                                tabindex="-1" role="dialog"
                                                                aria-labelledby="varyModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="varyModalLabel">
                                                                                {{ trans('home_dashboard.Delete') }}</h5>
                                                                            <button type="button" class="close"
                                                                                data-dismiss="modal" aria-label="Close">
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <p>{{ trans('dashboard.sure_delete') }}</p>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <form
                                                                                action="{{ route('food-menu.destroyMeal') }}"
                                                                                method="POST">
                                                                                @csrf
                                                                                <input type="hidden" name="id"
                                                                                    value="{{ $meal->id }}">
                                                                                <div class="modal-footer">
                                                                                    <button type="button"
                                                                                        class="btn mb-2 btn-secondary"
                                                                                        data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                                                                    <button type="submit"
                                                                                        class="btn mb-2 btn-danger">{{ trans('home_dashboard.Delete') }}</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                            @if ($item->meals->count() < 3)
                                                <div
                                                    class="section-contain d-flex flex-column align-items-center justify-content-center my-3 mx-3">
                                                    <div class="card-image text-center mt-3"
                                                        style="width: 48px;height:48px;">
                                                        <a href="javascript:void(0);" data-toggle="modal"
                                                            data-target="#AddMealModal_{{ $item->id }}">
                                                            <img src="{{ asset('asset/assets/images/add-circle.png') }}"
                                                                alt="add" width="48" height="48px">
                                                        </a>

                                                    </div>
                                                    <div class="card-text text-center">
                                                        <span>{{ trans('menu.Add Meal') }}</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <!---======== Add Meal Modal  =========-->
                                    @include('backend.food-menu.foodmenu.AddMealModal', ['item' => $item])
                                    <!---======== Edit Menu Modal  =========-->
                                    @include('backend.food-menu.foodmenu.EditMenuModal')
                                    <!---======== Delete Menu Modal  =========-->
                                    @include('backend.food-menu.foodmenu.DeleteMenuMoadl')
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="row searchResults"></div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('input[name="checkStatus"]').change(function() {
                let menuId = $(this).data('menu-id');
                let status = $(this).is(':checked') ? 'active' : 'inactive';

                $.ajax({
                    url: '{{ route('food-menu.update-status') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: menuId,
                        status: status
                    },

                });
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#search').on('keyup', function() {
                var query = $(this).val();
                if (query.length > 0) {
                    $.ajax({
                        url: "{{ route('food-menu.search') }}",
                        type: "GET",
                        data: {
                            'q': query
                        },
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
            $('#status').on('change', function() {
                var value = $(this).val();
                if (value) {
                    $('.allData').hide();
                    $('.searchResults').hide().html('');

                    $.ajax({
                        url: "{{ route('food-menu.filterStatus') }}",
                        type: "GET",
                        data: {
                            'q': value
                        },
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
    <script>
    $(document).ready(function() {

    // === Function to add more fields ===
    $(document).on('click', '.addFields', function() {
        var parentModal = $(this).closest('.modal'); // تحديد الـ modal الحالي
        var newFieldGroup = `
            <div class="form-group mb-3 field-group">
                <input type="text" class="form-control" name="items[]" required placeholder="meal items">
                <button type="button" class="btn btn-link removeField" style="color:red;">
                    <span style="display: inline-flex;width: 20px;height: 20px;background: #FFF;justify-content: center;align-items: center;font-size: larger;border: 1px solid red;border-radius: 12px;">-</span>
                    Remove
                </button>
            </div>
        `;

        // Append the new field group to the current modal's field container
        parentModal.find('#eventFields').append(newFieldGroup);

        // Move the "Add" button to the last field group in the current modal
        $(this).appendTo(parentModal.find('#eventFields'));
    });

    // ==== Function to remove fields ====
    $(document).on('click', '.removeField', function() {
        $(this).closest('.field-group').remove();
    });

});
</script>
@endsection
<style>
  .modalDelete {
  position: absolute;
  top: 14px;
  right: 14px;
  opacity: 0; /* مخفية في البداية */
  visibility: hidden; /* مخفية في البداية */
  transition: opacity 0.3s ease-in-out;
}

.section-contain:hover .modalDelete {
  opacity: 1; /* مرئية عند التمرير */
  visibility: visible; /* مرئية عند التمرير */
}
    .btnSubjects {
        color: #00B4D3 !important;
    }

    .btnSubjects:hover {
        color: #40cee7 !important;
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

    .div-action {
        /* width: 11%; */
        display: flex;
        justify-content: space-evenly;
        align-items: center;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 54px;
        height: 27px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        -webkit-transition: .4s;
        transition: .4s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        -webkit-transition: .4s;
        transition: .4s;
    }

    input:checked+.slider {
        background-color: #00B4D3;
    }

    input:focus+.slider {
        box-shadow: 0 0 1px #00B4D3;
    }

    input:checked+.slider:before {
        -webkit-transform: translateX(26px);
        -ms-transform: translateX(26px);
        transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
        border-radius: 34px;
    }

    .slider.round:before {
        border-radius: 50%;
    }

    .avatar-lg img {
        width: 75% !important;
    }

    .section-contain {
        flex-basis: 276px;
        height: 352px;
        background: #FFFF;
        border: 1px solid #DCDCDC;
        border-radius: 12px;
    }

    .contFood .card-text ul {
        width: fit-content;
        margin: 7px auto;
    }

    .contFood .card-text ul li {
        width: -webkit-fill-available;
        font-size: 14px;
        color: #9C9C9C;
    }

    .contFood .card-image {
        width: 120px;
        height: 120px;
        margin: 0 auto;
        border-radius: 50%;
        overflow: hidden;
    }

    .contFood .card-image img {
        width: 100%;
        height: 100%;
    }

    .card-text span {
        color: #2A2A2A;
        font-weight: 600;
    }
</style>
