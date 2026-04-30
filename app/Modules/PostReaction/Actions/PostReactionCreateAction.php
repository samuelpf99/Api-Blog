<?php

namespace App\Modules\PostReaction\Actions;

use App\Models\PostReaction;
use App\Modules\Post\Exceptions\PostReactionCreateActionException;
use App\Modules\PostReaction\Dtos\PostReactionCreateDto;
use App\Modules\User\Repositories\UserRepository;

final class PostReactionCreateAction
{
    public function __construct(protected UserRepository $userRepository) {}

    public function execute(PostReactionCreateDto $dto): PostReaction
    {
        try {

            $postReaction = PostReaction::create($dto->toArray());

            return $postReaction;
        } catch (\Throwable $e) {
            throw new PostReactionCreateActionException('An error ocurred while creating post reaction', previous: $e);
        }
    }
}
