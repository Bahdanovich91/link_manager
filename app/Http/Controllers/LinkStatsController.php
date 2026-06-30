<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class LinkStatsController
{
    public function show(Request $request, Link $link): View
    {
        abort_if($link->user_id !== $request->user()->id, 403);

        $link->load('visits');

        return view('links.show', compact('link'));
    }
}
