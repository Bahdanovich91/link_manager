<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Models\Link;
use App\Services\Link\LinkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LinkController extends Controller
{
    public function __construct(
        private readonly LinkService $linkService,
    ) {
    }

    public function index(Request $request): View
    {
        $links = Link::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('links.index', compact('links'));
    }

    public function store(StoreLinkRequest $request): RedirectResponse
    {
        $this->linkService->create(
            user: $request->user(),
            originalUrl: $request->validated('original_url'),
        );

        return redirect()
            ->route('links.index')
            ->with('success', 'Link created successfully');
    }

    public function destroy(Request $request, Link $link)
    {
        abort_if($link->user_id !== $request->user()->id, 403);

        $link->delete();

        return redirect()
            ->route('links.index')
            ->with('success', 'Link deleted successfully');
    }
}
