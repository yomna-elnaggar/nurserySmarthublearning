<div class="col-md-12 mb-4">
    <div class="accordion w-100" id="accordion1">
        @foreach ($FoodMenus as $item)
        <div class="card shadow contFood">
            <div class="card-header d-flex justify-content-between text-decoration-none" id="heading1">
                <a role="button" href="#collapse{{$item->id}}" data-toggle="collapse" data-target="#collapse{{$item->id}}"
                    aria-expanded="false" aria-controls="collapse{{$item->id}}">
                    <strong>{{$item->name}}</strong>
                </a>
                <div class="div-action">
                    <div class="custom-controll">
                        <label class="switch mb-0">
                            <input type="checkbox" name="checkStatus" data-menu-id="{{ $item->id }}" {{ $item->status == 'active' ? 'checked' : '' }}>
                            <span class="slider round"></span>
                        </label>
                    </div>
                    <a href="#" class="mr-3 ml-3" data-toggle="modal" data-target="#EditMenuModalsearch{{$item->id}}"><img
                            src="{{ asset('asset/assets/images/edit-solid.png') }}" alt=""></a>
                    <a class="mr-3" data-toggle="modal" data-target="#deleteMenuModalsearch{{$item->id}}" data-whatever="@mdo"
                        href="javascript:void(0);"><img
                            src="{{ asset('asset/assets/images/delete.png') }}" alt=""></a>
                    <a class="text-decoration-none" role="button" href="#collapse{{$item->id}}"
                        data-toggle="collapse" data-target="#collapse{{$item->id}}" aria-expanded="false"
                        aria-controls="collapse{{$item->id}}">
                        <i class="fe fe-chevron-down" style="font-size:30px"></i>
                    </a>

                </div>

            </div>
            <div id="collapse{{$item->id}}" class="collapse" aria-labelledby="heading1"
                data-parent="#accordion1">
                <div class="card-body contain d-flex flex-wrap justify-content-center">
                    <!-- ============================= -->
                    @if ($item->meals )
                    @foreach ($item->meals as $meal)
                    <div class="section-contain my-3 mx-3">
                        <div class="card-image text-center mt-3">
                            <img src="{{ url($meal->image) }}" alt="">
                        </div>
                        <div class="card-text text-center mt-3">
                            <span>{{ $meal->name }}</span>
                            <ul class="list-ul d-flex flex-column align-items-center justify-content-center">
                                @php
                                    $items = json_decode($meal->items, true);
                                @endphp
                                @if(is_array($items))
                                    @foreach($items as $value)
                                        <li>{{ $value }}</li>
                                    @endforeach
                                @endif
                            </ul>
                            <!-- Delete Button for Each Meal -->
                            <a class="mr-3" data-toggle="modal"
                            data-target="#deleteMealModalS{{ $meal->id }}" data-whatever="@mdo"
                            href="javascript:void(0);"><img
                                src="{{ asset('asset/assets/images/delete.png') }}" alt="">
                            </a>
                            <!--delete modal table -->
                            <div class="modal fade" id="deleteMealModalS{{$meal->id}}" tabindex="-1" role="dialog"
                                aria-labelledby="varyModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="varyModalLabel">{{ trans('home_dashboard.Delete') }}</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>{{trans('dashboard.sure_delete')}}</p>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{route('food-menu.destroyMeal')}}" method="POST">
                                                @csrf
                                                <input type="hidden" name="id" value="{{$meal->id}}">
                                                <div class="modal-footer">
                                                    <button type="button" class="btn mb-2 btn-secondary"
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
                    <div class="section-contain d-flex flex-column align-items-center justify-content-center my-3 mx-3">
                        <div class="card-image text-center mt-3" style="width: 48px;height:48px;">
                            <a href="javascript:void(0);" data-toggle="modal" data-target="#AddMealModalsearch{{$item->id}}">
                                <img src="{{asset('asset/assets/images/add-circle.png')}}" alt="add" width="48" height="48px">
                            </a>

                        </div>
                        <div class="card-text text-center">
                            <span>{{trans('menu.Add Meal')}}</span>
                        </div>
                    </div>

                </div>
            </div>
            <!---======== Add Meal Modal  =========-->
            <div class="modal fade" id="AddMealModalsearch{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="AddMealModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="AddMealModalLabel">{{ trans('menu.Add Meal') }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('food-menu.addMeal') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="food_menu_id" value="{{ $item->id }}">
                                <div id="eventFieldss">
                                    <div class="form-group mb-3">
                                        <label for="customFile">{{ trans('columns.image') }}</label>
                                        <div class="col-md-12 p-0">
                                            <input type="file" class="form-control dropify" data-height="100" name="image" id="image">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="mealname" class="col-form-label mealname">{{ trans('menu.Meal Name') }}</label>
                                        <input type="text" name="name" class="form-control" id="mealname" placeholder="">
                                    </div>

                                    <div class="form-group mb-3 field-group">
                                        <label for="myeditorinstance">{{ trans('menu.Meal items') }}</label>
                                        <input type="text" class="form-control" id="eventTitle" name="items[]" required placeholder="meal items">
                                        {{-- <button type="button" class="btn btn-link removeField" style="color:red;">
                                            <span style="display: inline-flex;width: 20px;height: 20px;background: #FFF;justify-content: center;align-items: center;font-size: larger;border: 1px solid red;border-radius: 12px;">-</span>
                                            Remove
                                        </button> --}}
                                    </div>
                                    <button type="button" class="btn btn-link addFieldss">
                                        <span style="display: inline-flex;width: 20px;height: 20px;background: #FFF;justify-content: center;align-items: center;font-size: larger;border: 1px solid #00B4D3;border-radius: 12px;">+</span>
                                        Add
                                    </button>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn mb-2 btn-secondary"
                                        data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                    <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!---======== Edit Menu Modal  =========-->
            <div class="modal fade" id="EditMenuModalsearch{{$item->id}}" tabindex="-1" role="dialog"
                aria-labelledby="EditMenuModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="EditMenuModalLabel">
                                {{ trans('menu.Edit Menu')}}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('food-menu.update', $item->id) }}" method="POST">
                                @csrf

                                <div class="form-group">
                                    <label for="foodMenu" class="col-form-label foodMenu">{{ trans('menu.Food Menu Name') }}</label>
                                    <input type="text" name="name" class="form-control" id="foodMenu" value="{{ $item->name }}">
                                </div>
                                <span>{{ trans('menu.Repeat') }}</span>
                                @php
                                    $repeatDays = json_decode($item->Repeat, true) ?? [];
                                @endphp
                                <div id="kidsList" class="row p-4">
                                    @php
                                        $daysOfWeek = [
                                            'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'
                                        ];
                                    @endphp
                                    @foreach($daysOfWeek as $index => $day)
                                        <div class="col-md-3 mb-3 custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" name="Repeat[]" value="{{ $day }}" id="customCheck{{ $item->id }}__{{ $index + 1 }}"
                                            @if(in_array($day, $repeatDays)) checked @endif>
                                            <label class="custom-control-label" for="customCheck{{ $item->id }}__{{ $index + 1 }}">{{ trans('menu.'.$day) }}</label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">{{ trans('home_dashboard.Cancel') }}</button>
                                    <button type="submit" class="btn mb-2 btn-primary">{{ trans('home_dashboard.Save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!---======== Delete Menu Modal  =========-->
            <div class="modal fade" id="deleteMenuModalsearch{{$item->id}}" tabindex="-1" role="dialog"
                aria-labelledby="varyModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="varyModalLabel">{{ trans('home_dashboard.Delete') }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <p>{{trans('dashboard.sure_delete')}}</p>
                        </div>
                        <div class="modal-body">
                            <form action="{{route('food-menu.destroy',$item->id)}}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{$item->id}}">
                                <div class="modal-footer">
                                    <button type="button" class="btn mb-2 btn-secondary"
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
        @endforeach
    </div>
</div>
<style>
    .btn-linkk {
        color: #00B4D3 !important;
        text-decoration: none !important;
        padding-left: 0 !important;
    }
    .btn-link{
        text-decoration: none !important;
        padding-left: 0 !important;
    }
</style>

<script>
    $(document).ready(function () {
        $('input[name="checkStatus"]').change(function () {
            let menuId = $(this).data('menu-id');
            let status = $(this).is(':checked') ? 'active' : 'inactive';

            $.ajax({
                url: '{{ route("food-menu.update-status") }}',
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
<script>
    $(document).ready(function() {

    // === Function to add more fields ===
    $(document).on('click', '.addFieldss', function() {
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
        parentModal.find('#eventFieldss').append(newFieldGroup);

        // Move the "Add" button to the last field group in the current modal
        $(this).appendTo(parentModal.find('#eventFields'));
    });

    // ==== Function to remove fields ====
    $(document).on('click', '.removeField', function() {
        $(this).closest('.field-group').remove();
    });

});
</script>
