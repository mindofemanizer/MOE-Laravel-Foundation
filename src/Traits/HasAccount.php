<?php

namespace Moe\Foundation\Traits;

use Moe\Profiles\Traits\HasProfiles;

trait HasAccount
{
    use HasProfiles;

    public function getAvatarUrl(): ?string
    {
        return $this->getProfile('avatar_url');
    }

    public function getDisplayName(): string
    {
        return $this->getProfile('display_name') ?? $this->name;
    }

    public function getBio(): ?string
    {
        return $this->getProfile('bio');
    }
}
