<?php

namespace App\Modules\Auth\Actions;

use App\Models\PostReaction;
use App\Modules\Auth\Exceptions\UserLogoutActionException;
use App\Modules\Post\Dtos\PostUpdateReactionDto;
use App\Modules\Post\Exceptions\PostReactionUpdateActionException;
use App\Modules\User\Repositories\UserRepository;
use Exception;
use Illuminate\Database\QueryException;

final class PostReactionUpdateAction
{
    public function __construct(protected UserRepository $userRepository) {}

    public function execute(PostUpdateReactionDto $dto): bool
    {
        try {
            $postReaction = PostReaction::findOrFail($dto->id);
            $updated = $postReaction->update($dto->toArray());
            if (!$updated) {
                throw new Exception('Error updating the post reaction ' . $dto->id);
            }
            return $updated;
        } catch (\Throwable $e) {
            throw new PostReactionUpdateActionException('An error ocurred while updating post reaction', previous: $e);
        }
    }
}
