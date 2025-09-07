<li class="content-message-title"><span>{{ trans('chat.Recently') }}</span></li>
@foreach ($chats as $item)
<li>
    <a class="get_user_messages"  href="#conversation-{{$item->id}}" data-chat="{{$item->id}}" id="li-chat-{{$item->id}}">
        @if($item->AdTeacherChat)
        <img class="content-message-image"
            src="{{url($item->AdTeacherChat->teacher->image)}}"
            alt="">
        @elseif($item->AdParentChat) 
        <img class="content-message-image"
            src="{{asset('upload/parent/parent.png')}}"
            alt="">
        @endif       
        <span class="content-message-info">
            <span class="content-message-name">
                @if($item->AdTeacherChat)
                 {{$item->AdTeacherChat->teacher->name}}
                @elseif($item->AdParentChat)
                 {{$item->AdParentChat->parent->father_name}}
                @endif   
            </span>
            <span class="content-message-text">{{$item->last_message}}</span>
        </span>
        <span class="content-message-more d-flex flex-column align-items-end">
            <span class="content-message-time">{{ Carbon\Carbon::parse($item->updated_at)->format('h:i A') }}</span>
            @if($item->unread_count > 0)
            <span class="content-message-unread">{{ $item->unread_count }}</span>
            @endif
        </span>
    </a>
</li>

@endforeach

