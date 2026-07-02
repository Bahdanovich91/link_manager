<?php

declare(strict_types=1);

namespace App\Services\Link;

use App\Models\Link;
use App\Models\User;
use App\Repositories\LinkRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final readonly class LinkService
{
    public function __construct(
        private LinkRepository $repository,
        private ShortCodeGenerator $generator,
    ) {
    }

    public function create(User $user, string $originalUrl): Link
    {
        DB::beginTransaction();

        try {
            $link = $this->repository->create(
                user: $user,
                originalUrl: $originalUrl,
                shortCode: $this->generator->generate(),
            );

            DB::commit();

            return $link;
        } catch (\Throwable $exception) {
            DB::rollBack();

            throw $exception;
        }
    }

    public function findByShortCodeOrFail(string $shortCode): Link
    {
        $link = $this->repository->findByShortCode($shortCode);
        if (!$link) {
            throw new ModelNotFoundException();
        }

        return $link;
    }
}
