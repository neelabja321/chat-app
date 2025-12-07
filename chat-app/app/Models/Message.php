<?php
    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class Message extends Model
    {
        protected $table = 'messages';

        protected $fillable = [
            'sender_id',
            'message',
            'meta',
            'is_processed'
        ];

        protected $casts = [
            'meta' => 'array',
            'is_processed' => 'boolean'
        ];
    }
