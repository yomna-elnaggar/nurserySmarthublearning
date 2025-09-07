<!-- addTeacher_chat.blade -->
<div class="modal fade modal-right1 modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="defaultModalLabel">{{ trans('chat.Chat with teacher') }} </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="teacher-chat-form" class="needs-validation" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="teacher">
                    <div class="form-group mb-3">
                        <select class="form-control" name="teacher_id" id="teacher_id">
                            <option value="">{{ trans('chat.Select Teacher') }}</option>
                            @foreach ($teachers as $item)
                                <option value="{{$item->id}}">{{$item->name}}</option>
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


