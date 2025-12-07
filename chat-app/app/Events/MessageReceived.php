<?php
    namespace App\Events;

    use Illuminate\Broadcasting\Channel;
    use Illuminate\Broadcasting\InteractsWithSockets;
    use Illuminate\Broadcasting\PresenceChannel;
    use Illuminate\Broadcasting\PrivateChannel;
    use Illuminate\Broadcasting\ShouldBroadcast;
    use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
    use Illuminate\Queue\SerializesModels;
    use App\Models\Message;

    class MessageReceived implements ShouldBroadcast
    {
        use InteractsWithSockets, SerializesModels;

        public $message;

        /**
         * Create a new event instance.
         */
        public function __construct(Message $message)
        {
            $this->message = $message;
        }

        /**
         * The channel the event should broadcast on.
         *
         * @return Channel|array
         */
        public function broadcastOn()
        {
            // public channel for all connected clients
            return new Channel('messages.channel');
        }

        /**
         * Data to broadcast
         */
        public function broadcastWith()
        {
            return [
                'id' => $this->message->id,
                'sender_id' => $this->message->sender_id,
                'message' => $this->message->message,
                'meta' => $this->message->meta,
                'created_at' => $this->message->created_at->toDateTimeString()
            ];
        }
    }
