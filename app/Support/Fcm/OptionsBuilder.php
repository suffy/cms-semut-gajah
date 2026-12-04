<?php

namespace App\Support\Fcm;

class OptionsBuilder
{
    /** @var array<string, mixed> */
    private array $options = [];

    public function setTimeToLive(int $seconds): static
    {
        $this->options['time_to_live'] = $seconds;

        return $this;
    }

    public function setPriority(string $priority): static
    {
        $this->options['priority'] = $priority;

        return $this;
    }

    public function setCollapseKey(string $key): static
    {
        $this->options['collapse_key'] = $key;

        return $this;
    }

    public function setContentAvailable(bool $available): static
    {
        $this->options['content_available'] = $available;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function build(): array
    {
        return $this->options;
    }
}
