<!-- addParent_chat.blade -->
<div class="modal fade modal-right2 modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="defaultModalLabel">{{ trans('chat.Chat with Parent') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="parent-chat-form" class="needs-validation" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="parent">
                    <div class="form-group mb-3">
                        <select class="form-control" name="parent_id" id="parent_id">
                            <option value=""> {{ trans('chat.Select Parent') }}</option>
                            @foreach ($parents as $item)
                                <option value="{{$item->id}}">{{$item->father_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer p-0">
                        <button type="submit" class="btn mb-2 btn-primary">{{ trans('chat.Start a chat') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>