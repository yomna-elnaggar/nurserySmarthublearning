@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <!-- start: Chat -->
                <section class="chat-section">
                    <div class="chat-container">

                        <!-- start: Content -->
                        <div class="chat-content">
                            <!-- start: Content side -->
                            <div class="content-sidebar sideer">
                                <div class="content-sidebar-title d-flex justify-content-between">
                                    <span>Chats</span>
                                    <button type="button"
                                        class="btn btn-link dropdown-toggle more-vertical p-0 text-muted mx-auto"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <img  src="{{ asset('asset/assets/images/add.png') }}"  width="18"
                                            height="18" alt="select">
                                    </button>
                                    <div class="dropdown-menu m-2" style="">
                                        <a class="nav-link text-decoration-none" href="javascript:void(0);"
                                            data-toggle="modal" data-target=".modal-right1">
                                            {{ trans('chat.Chat with teacher') }}
                                        </a>
                                        <a class="nav-link text-decoration-none" href="javascript:void(0);"
                                            data-toggle="modal" data-target=".modal-right2">
                                            {{ trans('chat.Chat with Parent') }}
                                        </a>
                                    </div>

                                </div>
                                <!--========== Slide Modal =========-->
                                <!-- Slide Modal 1 -->
                                @include('backend.messages.addTeacher_chat')
                                <!-- Slide Modal 2-->
                                @include('backend.messages.addParent_chat')

                                <form action="" class="content-sidebar-form">
                                    <input type="text" class="form-control" id="search" name="q"
                                    placeholder="{{ trans('columns.search') }}">
                                </form>

                                <div class="content-messages">
                                    <ul class="content-messages-list allData">

                                        @include('backend.messages.recently')
                                    </ul>
                                    <ul class="content-messages-list searchResults"></ul>
                                </div>
                            </div>

                            <!-- end: Content side -->
                            <!-- start: Conversation -->
                            <div class="conversation conversation-default active" id="allData" >
                                <i class="ri-chat-3-line"></i>
                                <p>{{ trans('chat.Select_chat') }}</p>
                            </div>


                            <div class="conversation" id="append_messages">
                                <!-- Messages will be appended here -->
                            </div>

                            <!-- end: Conversation -->
                        </div>
                        <!-- end: Content -->
                    </div>
                </section>
                <!-- end: Chat -->
            </div>
        </div>
    </div>
@endsection

@section('script')

{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/pusher/7.0.3/pusher.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.11.0/echo.iife.js"></script> --}}
    <script>
        $(document).ready(function() {
            // AJAX for Teacher Chat Form
            $('#teacher-chat-form').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: '{{ route('chats.store') }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if(response.status) {
                        window.location.href = response.route;

                    }
                    },
                    error: function(response) {
                        alert('Error starting chat. Please try again.');
                    }
                });
            });

            // AJAX for Parent Chat Form
            $('#parent-chat-form').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: '{{ route('chats.store') }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if(response.status) {
                        window.location.href = response.route;
                        }
                    },
                    error: function(response) {
                        alert('Error starting chat. Please try again.');
                    }
                });
            });
        });


        $(document).ready(function() {
            $("body").on("click", ".get_user_messages", function(e) {
                e.preventDefault();
                var chat_id = $(this).attr('data-chat');
                //console.log("Chat ID: ", chat_id);
                if (chat_id) {
                    $.ajax({
                        url: "{{ route('chats.get_messages') }}",
                        type: 'GET',
                        dataType: 'JSON',
                        data: { chat_id: chat_id },
                        success: function(data) {
                            if (data.view) {
                                $('#append_messages').html('');
                                $('#append_messages').append(data.view);
                                $('.conversation').removeClass('active');
                                $('#append_messages').addClass('active');
                            } else {
                                console.log("No view in response data.");
                            }
                        },
                        error: function(response) {
                            alert('Error fetching messages. Please try again.');
                            console.log("Error response: ", response);
                        }
                    });
                } else {
                    console.log("Chat ID not found.");
                }
            });
        });
    </script>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

    <script>
        // Enable pusher logging - don't include this in production
        Pusher.logToConsole = true;

        var pusher = new Pusher('52e146a7df5b224d513d', {
            cluster: 'eu',
            authEndpoint: '/broadcasting/auth',
        });
        var channel = pusher.subscribe('chat');
        channel.bind('pusher:subscription_succeeded', function(members) {
            console.log('Successfully subscribed to channel. Members:', members);
        });
        channel.bind('new-message', function(data) {
           // Assuming 'data' contains the chat_id and message details
            var chat_id = data.chat_id; // Chat ID of the received message
            var current_chat_id = $('#chat_id').val(); // The ID of the currently open chat
            console.log('chat_id',chat_id);
            console.log('current_chat_id',current_chat_id);

          if (chat_id == current_chat_id) {
                // Append the new message to the chat
                $('#all_messages').append(data.view);

                // Scroll to the bottom of the messages
                var scrollableDiv = $('#all_messages');
                scrollableDiv.scrollTop(scrollableDiv[0].scrollHeight);
            } else {
                // If the chat is not currently open, update the chat list with the new message
                // Optionally, you can add some visual notification here
                $('#li-chat-' + chat_id + ' .content-message-text').text(data.message);
            }

            console.log('New message received:', data);

        });
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            $('#search').on('keyup', function() {
                var query = $(this).val();
                if (query.length > 0) {
                    $.ajax({
                        url: "{{ route('chats.search') }}",
                        type: "GET",
                        data: {'q': query},
                        success: function(data) {

                            $('.allData').hide();
                            $('.searchResults').show().html(data.html);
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

    .conversation-main {
        background-color: transparent;
        width: 100%;
    }
    .conversation {
        display: none;
    }
    /* #append_messages {
    display: none;
    background-color: #f9f9f9;
    padding: 10px;
    border: 1px solid #ccc;
    } */
    #append_messages.active {
        /* display: block; */
        overflow-y: auto;
    }
    .active {
        display: block;
    }

    .content-sidebar {
        border-right: 1px solid #DCDCDC;
    }

    .sideer .dropdown-toggle.more-vertical::after {
        content: '' !important
    }

    .chat-content .dropdown-toggle {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    .chat-content .dropdown-toggle img {
        transform: rotate(0deg);
        transition: all .6s ease-in-out;
    }

    .chat-content .dropdown-toggle img:hover {
        text-decoration: none;
        transform: rotate(104deg);
        transition: all 1s ease-in-out;
    }
    #defaultModalLabel {
        color: #00B4D3;
        font-weight: 600
    }
</style>

