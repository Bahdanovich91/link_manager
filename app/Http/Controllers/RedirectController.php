<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Link\LinkService;
use App\Services\Link\VisitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class RedirectController
{
    public function __construct(
        private readonly LinkService $linkService,
        private readonly VisitService $visitService,
    ) {
    }

    public function handle(Request $request, string $shortCode): RedirectResponse
    {
        $link = $this->linkService->findByShortCodeOrFail($shortCode);
        $this->visitService->handle($link, $request);

        return redirect()->away($link->original_url);
    }
}
