<?php

namespace App\Support\Fcm;

class DownstreamResponse
{
    private int $success = 0;

    private int $failure = 0;

    /**
     * @param  array<string, mixed>  $body  JSON response from FCM
     */
    public function merge(array $body, int $sent): void
    {
        if (isset($body['success']) || isset($body['failure'])) {
            $this->success += (int) ($body['success'] ?? 0);
            $this->failure += (int) ($body['failure'] ?? 0);

            return;
        }

        $this->failure += $sent;
    }

    public function numberSuccess(): int
    {
        return $this->success;
    }

    public function numberFailure(): int
    {
        return $this->failure;
    }
}
