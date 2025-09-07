<li class="conversation-item {{ $message->is_admin ==  true ? 'me' : '' }}" id="message-{{ $message->id }}">
    <div class="conversation-item-content">
        <div class="conversation-item-wrapper">
            <div class="conversation-item-box">
                <div class="conversation-item-text">
                    <p>
                        @if($message->file)
                            <img src="{{ url($message->file) }}" class="w-100" alt="">
                        @else
                            {{ $message->message }}
                        @endif
                    </p>
                    <div class="conversation-item-time">{{ Carbon\Carbon::parse($message->updated_at)->format('h:i A') }}</div>
                </div>
                <div class="conversation-item-dropdown">
                    <button type="button" class="btn btn-link dropdown-toggle more-vertical p-0 text-muted mx-auto" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="text-muted sr-only">Action</span>
                    </button>
                    <div class="dropdown-menu m-2" style="">
                        <a class="dropdown-item delete-message" href="#" data-id="{{ $message->id }}"><i class="fe fe-delete fe-12 mr-4"></i>{{ trans('home_dashboard.Delete') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</li>