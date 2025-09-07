<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    protected $chat_id;
    /**
     * Create a new event instance.
     */
    public function __construct($message,$chat_id)
    {
        $this->message = $message ;
        $this->chat_id = $chat_id ;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return new Channel('chat');
    }

    public function broadcastWith()
    {
        $view = view('backend.messages.single_message', ['message' => $this->message,'chat_id' => $this->message->chat_id])->render();
    
        return [
            'chat_id' => $this->chat_id,
            'message' => $this->message->message,
          	'file' => url($this->message->file),
          	'is_admin' => $this->message->is_admin ,
			'is_teacher' => $this->message->is_teacher,
             'view' => $view
        ];
    }

    public function broadcastAs()
    {
        return 'new-message';
    }
}
