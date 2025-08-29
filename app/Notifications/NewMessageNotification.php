<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class NewMessageNotification extends Notification
{
    protected $sender;
    protected $content;
    protected $messageId;

    public function __construct($sender, $content, $messageId)
    {
        $this->sender = $sender;
        $this->content = $content;
        $this->messageId = $messageId;
    }

    public function via($notifiable): array
    {
        return [ FcmChannel::class,'database'];
    }


    public function toFcm($notifiable): FcmMessage
    {
        return (new FcmMessage(notification: new FcmNotification(
            title: 'New Message',
            body: $this->content,
        )))
            ->data([
                'type' => 'new_message',
                'sender_id' => (string)$this->sender->id,
                'message_id' => (string)$this->messageId,
            ])
            ->custom([
                'android' => [
                    'notification' => [
                        'color' => '#0A0A0A',
                        'sound' => 'default',
                    ],
                    'fcm_options' => [
                        'analytics_label' => 'analytics',
                    ],
                ],
                'apns' => [
                    'payload' => [
                        'aps' => [
                            'sound' => 'default'
                        ],
                    ],
                    'fcm_options' => [
                        'analytics_label' => 'analytics',
                    ],
                ],
            ]);
    }


    public function toDatabase($notifiable)
    {
        Log::info('Database notification triggered for user: ' . $notifiable->id);

        return new DatabaseMessage([
            'type' => 'new_message',
            'sender_id' => $this->sender->id,
            'message_id' => $this->messageId,
            'content' => $this->content,
        ]);
    }

}
