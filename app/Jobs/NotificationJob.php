<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class NotificationJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    private $notificationService;

    private $clients;
    private $type;
    private $title;

    private $message;

    private $object_id;
    public function __construct($clients, $type, $title,$message, $object_id)
    {
        $this->clients = $clients;
        $this->type = $type;
        $this->title = $title;
        $this->message = $message;
        $this->object_id = $object_id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $notificationService = app(\App\Services\NotificationService::class);
        foreach ($this->clients as $client) {
            $notification =$notificationService->send(
                $client,
                $this->type,
                $this->title,
                $this->message,
                $this->object_id
            );
        }
    }
}
