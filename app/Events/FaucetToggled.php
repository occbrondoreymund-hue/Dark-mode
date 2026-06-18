<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FaucetToggled implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public string $status;

    public function __construct(string $status)
    {
        $this->status = $status;
    }

    public function broadcastOn(): array
    {
        return [new Channel('faucet')];
    }

    public function broadcastAs(): string
    {
        return 'FaucetToggled';
    }
}