<?php

namespace App\Modules\Comment\Repositories;

use App\Models\Comment;
use App\Modules\Comment\Dtos\CommentCreateDto;
use App\Modules\Comment\Dtos\CommentDeleteDto;
use App\Modules\Comment\Dtos\CommentGetAllDto;
use App\Modules\Comment\Dtos\CommentGetDto;
use App\Modules\Comment\Dtos\CommentUpdateDto;
use App\Modules\Comment\Exceptions\CommentRepositoryException;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Contracts\RepositoryInterface;
use Closure;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Throwable;

class CommentRepository extends BaseRepository implements CatchExceptionInterface, RepositoryInterface
{
    public function __construct(Comment $model)
    {
        parent::__construct($model);
    }

    public function get(BaseDto|CommentGetDto $dto): ?Model
    {
        return $this->catchException(function () use ($dto) {
            $comment = Comment::with($dto->with)->withCount($dto->counts)->find($dto->id);
            if (! $comment) {
                throw new CommentRepositoryException('Comment not found');
            }

            return $comment;
        });
    }

    public function getAll(BaseDto|CommentGetAllDto $dto): Collection
    {
        return $this->catchException(function () use ($dto) {
            $query = Comment::query();
            $this->model->filter($query, $dto->filters);

            return $query->with($dto->with)->withCount($dto->counts)->orderBy($dto->orderby, $dto->direction)->offset($dto->offset)->limit($dto->limit)->get();
        });
    }

    public function create(BaseDto|CommentCreateDto $dto): Comment
    {

        return $this->catchException(function () use ($dto) {
            return Comment::create([
                'content' => $dto->content,
                'author_id' => $dto->authorId,
                'post_id' => $dto->postId,
            ]);
        });
    }

    public function delete(BaseDto|CommentDeleteDto $dto): bool
    {
        return $this->catchException(function () use ($dto) {

            $comment = Comment::findOrFail($dto->id);
            return $comment->delete();
        });
    }

    public function update(BaseDto|CommentUpdateDto $dto): Model
    {

        return $this->catchException(function () use ($dto) {

            $comment = Comment::find($dto->id);
            return $comment->update(
                $dto->toArray(),
            );
        });
    }

    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (Throwable $e) {
            throw new CommentRepositoryException('Error in ' . $this::class, previous: $e);
        }
    }
}
