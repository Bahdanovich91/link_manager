<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Link;
use App\Models\User;

final class LinkRepository
{
    public function create(
        User $user,
        string $originalUrl,
        string $shortCode,
    ): Link {
        return Link::query()->create([
            'user_id' => $user->id,
            'original_url' => $originalUrl,
            'short_code' => $shortCode,
        ]);
    }

    public function existsByShortCode(string $shortCode): bool
    {
        return Link::query()
            ->where('short_code', $shortCode)
            ->exists();
    }

    public function findByShortCode(string $shortCode): ?Link
    {
        return Link::query()
            ->where('short_code', $shortCode)
            ->first();
    }

    public function incrementClicks(Link $link): void
    {
        $link->increment('clicks_count');
    }

    public function delete(Link $link): void
    {
        $link->delete();
    }

    public function createVisit(Link $link, string $ip): void
    {
        $link->visits()->create([
            'ip_address' => $ip,
        ]);
    }
}
