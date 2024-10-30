<?php

namespace App\Listeners;

use App\Events\MessageSended;
use App\Models\Message;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Queue\InteractsWithQueue;

class MessageAutoresponder
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\MessageSended  $event
     * @return void
     */
    public function handle(MessageSended $event)
    {
        $message = $event->message;

        /** @var User $user */
        $user = User::find($message->to_user_id);

        if ($user === null || !$user->autoresponder) {
            return;
        }

        $recentAutoresponderMessage = Message::query()
            ->where('user_id', $message->to_user_id)
            ->where('to_user_id', $message->user_id)
            ->where('text', $user->autoresponder_message)
            ->where('created_at', '>', now()->subDays(4))
            ->orWhereExists(function (Builder $query) use ($message) {
                $query->from('messages', 'm2')
                    ->where('m2.created_at', '>', now()->subMinutes(5))
                    ->where('m2.chat_id_from', $message->chat_id_to);
            })
            ->orderBy('id', 'desc')
            ->first();

        if ($recentAutoresponderMessage !== null) {
            return;
        }

        Message::add_message(
            request: new Request(),
            user_id: $message->to_user_id,
            to_user_id: $message->user_id,
            message_params: [
                'text' => $user->autoresponder_message,
                'flag_new' => 1
            ]
        );
        //dump('after listener');
    }
}
