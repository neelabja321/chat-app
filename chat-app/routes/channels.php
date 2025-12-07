<?php
    use Illuminate\Broadcasting\Channel;
    use Illuminate\Broadcasting\PrivateChannel;
    use Illuminate\Broadcasting\PresenceChannel;

    /*
    |-----------------------------------------------------------------------
    | Broadcast Channels
    |-----------------------------------------------------------------------
    |
    | Here you may register all of the event broadcasting channels that your
    | application supports. The given channel authorization callbacks are
    | used to check if an authenticated user can listen to the channel.
    |
    */

    // public channel — no auth required
    Channel::channel('messages.channel', function ($user) {
        return true;
    });
