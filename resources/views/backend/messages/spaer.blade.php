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
                                        <img src="{{ asset('asset/assets/images/setting-2.png') }}" width="18"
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
                                    <input type="search" class="content-sidebar-input" placeholder="Search...">
                                    <button type="button" class="content-sidebar-submit"><i
                                            class="ri-search-line"></i></button>
                                </form>
                                <div class="content-messages">
                                    <ul class="content-messages-list">
                                        <li class="content-message-title"><span>{{ trans('chat.Recently') }}</span></li>
                                        @include('backend.messages.recently')
                                    </ul>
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
    <script>
        $(document).ready(function() {
            $('#custom-upload-button').on('click', function() {
                $('#file-input').click();
            });

            $('#file-input').on('change', function() {
                // Handle the file upload here ajax
                // let test = this.val();
                var file = this.files[0];

                // console.log('Selected file:', file);
            });
        });
    </script>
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
                console.log("Chat ID: ", chat_id);
                if (chat_id) {
                    $.ajax({
                        url: "{{ route('chats.get_messages') }}",
                        type: 'GET',
                        dataType: 'JSON',
                        data: { chat_id: chat_id },
                        success: function(data) {
                            console.log("Response Data: ", data);
                            if (data.view) {
                                // Clear existing messages before appending new ones
                                $('#append_messages').html('');
                                $('#append_messages').append(data.view);
                                $('.conversation').removeClass('active'); // Ensure no other conversation is active
                                $('#append_messages').addClass('active'); // Activate the current conversation
                                console.log("Messages appended.");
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
    
@endsection
<style>
    .conversation-main {
        background-color: #FFF;
    }

    .conversation {
        display: none;
    }
    #append_messages {
    display: none; /* Initially hidden */
    background-color: #f9f9f9;
    padding: 10px;
    border: 1px solid #ccc;
    }

    #append_messages.active {
        display: block; /* Show when active */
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
