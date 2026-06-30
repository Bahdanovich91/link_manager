<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Repositories\LinkRepository;
use App\Services\Link\VisitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class RedirectController
{
    public function __construct(
        private readonly LinkRepository $repository,
        private readonly VisitService $visitService,
    ) {
    }

    public function handle(Request $request, string $short_code): RedirectResponse
    {
        $link = $this->repository->findByShortCode($short_code);
        if (!$link) {
            abort(404);
        }

        $this->visitService->handle($link, $request);

        return redirect()->away($link->original_url);
    }
}
