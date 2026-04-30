<?php

namespace App\Modules\PostReaction\Repositories;

use App\Models\PostReaction;
use App\Modules\Post\Dtos\PostCreateDto;
use App\Modules\Post\Dtos\PostDeleteDto;
use App\Modules\Post\Dtos\PostGetAllDto;
use App\Modules\Post\Dtos\PostGetDto;
use App\Modules\Post\Dtos\PostUpdateDto;
use App\Modules\Post\Exceptions\PostReactionRepositoryException;
use App\Modules\PostReaction\Dtos\PostReactionCreateDto;
use App\Modules\PostReaction\Dtos\PostReactionDeleteDto;
use App\Modules\PostReaction\Dtos\PostReactionGetAllDto;
use App\Modules\PostReaction\Dtos\PostReactionGetDto;
use App\Modules\PostReaction\Dtos\PostReactionUpdateDto;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Contracts\RepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class PostReactionRepository extends BaseRepository implements CatchExceptionInterface, RepositoryInterface
{
    public function __construct(PostReaction $model)
    {
        parent::__construct($model);
    }

    public function get(BaseDto|PostReactionGetDto $dto): PostReaction
    {
        return $this->catchException(function () use ($dto) {
            $post = PostReaction::with($dto->with)->withCount($dto->counts)->findOrFail($dto->id);

            return $post;
        });
    }

    public function getAll(BaseDto|PostReactionGetAllDto $dto): Collection
    {
        return $this->catchException(function () use ($dto) {
            $query = PostReaction::query();
            $this->model->filter($query, $dto->filters);

            return $query->with($dto->with)->withCount($dto->counts)->orderBy($dto->orderby, $dto->direction)->offset($dto->offset)->limit($dto->limit)->get();
        });
    }

    public function create(BaseDto|PostReactionCreateDto $dto): PostReaction
    {

        return $this->catchException(function () use ($dto) {

            return PostReaction::create([
                'post_id' => $dto->postId,
                'user_id' => $dto->userId,
                'reaction_type' => $dto->reactionType,
            ]);
        });
    }

    public function delete(BaseDto|PostReactionDeleteDto $dto): bool
    {
        return $this->catchException(
            function () use ($dto) {
                $post = PostReaction::findOrFail($dto->id);

                return $post->delete();
            }
        );
    }

    public function update(BaseDto|PostReactionUpdateDto $dto): Model
    {

        return $this->catchException(function () use ($dto) {
            $post = PostReaction::findOrFail($dto->id);

            return $post->update(
                $dto->toArray(),
            );
        });
    }

    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (Throwable $e) {
            throw new PostReactionRepositoryException('Error in ' . $this::class, previous: $e);
        }
    }
}
