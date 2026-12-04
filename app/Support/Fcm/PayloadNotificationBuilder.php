<?php

namespace App\Support\Fcm;

class PayloadNotificationBuilder
{
    /** @var array<string, mixed> */
    private array $payload = [];

    public function __construct(?string $title = null)
    {
        if ($title !== null) {
            $this->payload['title'] = $title;
        }
    }

    public function setTitle(?string $title): static
    {
        $this->payload['title'] = $title;

        return $this;
    }

    public function setBody(?string $body): static
    {
        $this->payload['body'] = $body;

        return $this;
    }

    public function setSound(?string $sound): static
    {
        $this->payload['sound'] = $sound;

        return $this;
    }

    public function setIcon(?string $icon): static
    {
        $this->payload['icon'] = $icon;

        return $this;
    }

    public function setBadge(?string $badge): static
    {
        $this->payload['badge'] = $badge;

        return $this;
    }

    public function setTag(?string $tag): static
    {
        $this->payload['tag'] = $tag;

        return $this;
    }

    public function setColor(?string $color): static
    {
        $this->payload['color'] = $color;

        return $this;
    }

    public function setClickAction(?string $action): static
    {
        $this->payload['click_action'] = $action;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function build(): array
    {
        return array_filter($this->payload, fn ($v) => $v !== null);
    }
}
