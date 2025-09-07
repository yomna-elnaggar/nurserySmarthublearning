<!-- Edit Menu Modal -->
<div class="modal fade" id="EditMenuModal{{$item->id}}" tabindex="-1" role="dialog"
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
                                <input type="checkbox" class="custom-control-input" name="Repeat[]" value="{{ $day }}" id="customCheck{{ $item->id }}_{{ $index + 1 }}" 
                                @if(in_array($day, $repeatDays)) checked @endif>
                                <label class="custom-control-label" for="customCheck{{ $item->id }}_{{ $index + 1 }}">{{ trans('menu.'.$day) }}</label>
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
