<?php

declare(strict_types=1);

namespace App\Services\Link;

use App\Repositories\LinkRepository;
use Illuminate\Support\Str;

final readonly class ShortCodeGenerator
{
    private const LENGTH = 6;

    public function __construct(
        private LinkRepository $repository,
    ) {
    }

    public function generate(): string
    {
        do {
            //TODO подумать, мб что то другое и перенести класс
            $shortCode = Str::random(self::LENGTH);
        } while ($this->repository->existsByShortCode($shortCode));

        return $shortCode;
    }
}
