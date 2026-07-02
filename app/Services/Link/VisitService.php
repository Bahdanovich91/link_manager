<?php

declare(strict_types=1);

namespace App\Services\Link;

use App\Models\Link;
use App\Repositories\LinkRepository;
use Illuminate\Http\Request;

final readonly class VisitService
{
    public function __construct(
        private LinkRepository $repository,
    ) {
    }

    public function handle(Link $link, Request $request): void
    {
        $this->repository->incrementClicks($link);

        $this->repository->createVisit(
            $link,
            $request->ip()
        );
    }
}
