<?php

namespace App\Modules\Auth\Actions;

use App\Models\PostReaction;
use App\Modules\Auth\Exceptions\UserLoginActionException;
use App\Modules\Post\Dtos\PostCreateReactionDto;
use App\Modules\Post\Exceptions\PostReactionCreateActionException;
use App\Modules\User\Repositories\UserRepository;

final class PostReactionCreateAction
{
    public function __construct(protected UserRepository $userRepository) {}

    public function execute(PostCreateReactionDto $dto): PostReaction
    {
        try {

            $postReaction = PostReaction::create($dto->toArray());
            return $postReaction;
        } catch (\Throwable $e) {
            throw new PostReactionCreateActionException('An error ocurred while creating post reaction', previous: $e);
        }
    }
}
