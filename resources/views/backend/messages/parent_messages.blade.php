{{-- parent-message --}}
<div class="conversation-top">
    <button type="button" class="conversation-back"><i class="ri-arrow-left-line"></i></button>
    <div class="conversation-user">
        <img class="conversation-user-image" src="{{asset('upload/parent/parent.png')}}" alt="">
        <div>
            <div class="conversation-user-name">{{$private_chat->parent->father_name}}</div>
            <div class="conversation-user-status online">online</div>
        </div>
    </div>
</div>
<div class="conversation-main"> <!-- Added scrollable area -->
    <ul class="conversation-wrapper">
        <div id="all_messages">
            @if($messages)
            @foreach($messages as $message)
                <li class="conversation-item {{auth('admin')->id() == $message->user_sent ? 'me' : 'sender' }}" id="message-{{ $message->id }}">
                    <div class="conversation-item-content">
                        <div class="conversation-item-wrapper">
                            <div class="conversation-item-box">
                                <div class="conversation-item-text">
                                    <p>
                                    @if($message->file)
                                        <img src="{{ url($message->file) }}" class="w-100" alt="">
                                    @else
                                        {{$message->message}}
                                    @endif
                                    </p>
                                    <div class="conversation-item-time">{{ Carbon\Carbon::parse($message->updated_at)->format('h:i A') }}</div>
                                </div>
                                <div class="conversation-item-dropdown">
                                    <button type="button"
                                        class="btn btn-link dropdown-toggle more-vertical p-0 text-muted mx-auto"
                                        data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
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
            @endforeach
            @endif
        </div>
    </ul>

</div>
<form action="#" method="POST" id="message_form" enctype="multipart/form-data">
    <input type="hidden" id="chat_id" value="{{ $chat->id }}">
    <div class="conversation-form">
        <button type="button" class="conversation-form-button" id="custom-upload-button">
            <img src="{{ asset('asset/assets/images/add.png') }}" alt="">
        </button>
        <input type="file" id="file-input" name="file" style="display: none;">
        <div class="conversation-form-group">
            <textarea class="conversation-form-input" id="message" rows="1" placeholder="{{trans('dashboard.writemessage')}}"></textarea>
            <button type="button" class="conversation-form-record"><i class="ri-mic-line"></i></button>
        </div>
        <button type="submit" id="send_message" class="conversation-form-button conversation-form-submit"><i class="ri-send-plane-2-line"></i></button>
    </div>
</form>
<script>
    $(document).ready(function() {
        $('#custom-upload-button').on('click', function() {
            $('#file-input').click();
        });

        // Ensure the conversation scrolls to the bottom on page load
        scrollToBottom();

        $('body').on('click', '#send_message', function(e) {
            e.preventDefault();
            sendMessage();
        });

        function sendMessage() {
            var chat_id = $('#chat_id').val();
            var message = $('#message').val();
            var file_data = $('#file-input').prop('files')[0];
            $('#message').val('').attr("placeholder", "اكتب رسالتك هنا ...");
            $('#file-input').val('');

            var formData = new FormData();
            formData.append('chat_id', chat_id);
            formData.append('message', message);
            formData.append('file', file_data);
            formData.append('_token', '{{ csrf_token() }}');

            if (message || file_data) {
                $.ajax({
                    url: "{{ route('chats.send_message') }}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                       // $('#all_messages').append(data.view);
                        scrollToBottom(); // Scroll to the bottom after adding the new message
                        console.log('append_messages');
                    }
                });
            }
        }

        // Event listener for delete message
        $('body').on('click', '.delete-message', function(e) {
            e.preventDefault();
            var messageId = $(this).data('id');
            var chatType = 'parent';
            deleteMessage(messageId, chatType);
        });

        function deleteMessage(messageId, chatType) {
            $.ajax({
                url: "{{ route('chats.delete_message') }}",
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}',
                    messageId: messageId,
                    chatType: chatType
                },
                success: function(response) {
                    if (response.status === 'success') {
                        $('#message-' + messageId).remove();
                        console.log('Message deleted');
                    } else {
                        console.log('Error deleting message:', response.message);
                    }
                },
                error: function(error) {
                    console.log('Error deleting message:', error);
                }
            });
        }

        function scrollToBottom() {
            var scrollableDiv = $('.conversation-main');
            scrollableDiv.scrollTop(scrollableDiv[0].scrollHeight);
        }

        // Uncomment this if you are using Pusher to update messages in real-time
        // Echo.private(`chat.${$('#chat_id').val()}`)
        //     .listen('MessageSent', (e) => {
        //         $('#all_messages').append(e.message.view);
        //         scrollToBottom();
        //     });
    });
</script>
<style>
    .dropdown-toggle.more-vertical::after {
        font-size: 19px;
    }
</style>
