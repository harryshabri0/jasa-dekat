<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class UserNotificationService
{
    public function notify(User $user, string $title, string $body, ?string $actionUrl = null, bool $sendMail = true): void
    {
        $user->notifications()->create([
            'title' => $title,
            'body' => $body,
            'action_url' => $actionUrl,
        ]);

        if (! $sendMail || ! $user->email) {
            return;
        }

        try {
            Mail::raw($body, function ($message) use ($user, $title): void {
                $message->to($user->email)->subject($title);
            });
        } catch (Throwable $exception) {
            Log::warning('Failed sending notification email', [
                'user_id' => $user->id,
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
