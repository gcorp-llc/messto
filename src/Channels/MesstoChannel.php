<?php

namespace Gcorpllc\Messto\Channels;

use Gcorpllc\Messto\Facades\Messto;
use Illuminate\Notifications\Notification;

class MesstoChannel
{
    public function send($notifiable, Notification $notification)
    {
        if (! method_exists($notification, 'toMessto')) {
            return;
        }

        $to = null;
        if (method_exists($notifiable, 'routeNotificationFor')) {
            $to = $notifiable->routeNotificationFor('messto', $notification)
                ?? $notifiable->routeNotificationFor('sms', $notification);
        }

        $to = $to
            ?? $notifiable->phone_number ?? null
            ?? $notifiable->mobile ?? null
            ?? $notifiable->phone ?? null;

        if (! $to) {
            return;
        }

        $message = $notification->toMessto($notifiable);

        if (is_string($message)) {
            return Messto::to($to)->message($message)->send();
        }

        if (is_array($message)) {
            $pending = Messto::to($to);
            if (isset($message['driver'])) {
                $pending->driver($message['driver']);
            }
            if (isset($message['pattern'])) {
                $pending->pattern($message['pattern'], $message['params'] ?? []);
            } elseif (isset($message['message'])) {
                $pending->message($message['message']);
            }
            return $pending->send();
        }

        // If toMessto returns a Messto instance or MesstoFake builder
        if (is_object($message) && method_exists($message, 'send')) {
            return $message->send();
        }
    }
}
