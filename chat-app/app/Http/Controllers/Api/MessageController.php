<?php
    namespace App\Http\Controllers\Api;

    use App\Http\Controllers\Controller;
    use Illuminate\Http\Request;
    use App\Models\Message;
    use App\Jobs\ProcessMessage;
    use Illuminate\Validation\Rule;

    class MessageController extends Controller
    {
        /**
         * Store a new message and dispatch a background job.
         */
        public function store(Request $request)
        {
            $data = $request->validate([
                'sender_id' => ['required', 'integer'],
                'message' => ['required', 'string', 'max:2000'],
            ]);

            // Create message (unprocessed)
            $message = Message::create([
                'sender_id' => $data['sender_id'],
                'message' => $data['message'],
                'meta' => null,
                'is_processed' => false,
            ]);

            // Dispatch job to process the message on the "messages" queue
            ProcessMessage::dispatch($request->all())->onQueue('messages');

            return response()->json([
                'status' => 'ok',
                'message_id' => $message->id
            ], 201);
        }
    }
