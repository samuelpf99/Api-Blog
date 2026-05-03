<?php

namespace App\Modules\Post\Repositories;

use App\Models\Post;
use App\Modules\Post\Dtos\PostCreateDto;
use App\Modules\Post\Dtos\PostDeleteDto;
use App\Modules\Post\Dtos\PostGetAllDto;
use App\Modules\Post\Dtos\PostGetDto;
use App\Modules\Post\Dtos\PostTagsDto;
use App\Modules\Post\Dtos\PostUpdateDto;
use App\Modules\Post\Exceptions\PostRepositoryException;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Contracts\RepositoryInterface;
use Closure;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Throwable;

final class PostRepository extends BaseRepository implements CatchExceptionInterface, RepositoryInterface
{
    public function __construct(Post $model)
    {
        parent::__construct($model);
    }

    public function get(BaseDto|PostGetDto $dto): Post
    {
        return $this->catchException(function () use ($dto) {
            $post = Post::with($dto->with)->withCount($dto->counts)->findOrFail($dto->id);
            return $post;
        });
    }

    public function getAll(BaseDto|PostGetAllDto $dto): Collection
    {
        return $this->catchException(function () use ($dto) {
            $query = Post::query();
            $this->model->filter($query, $dto->filters);

            return $query->with($dto->with)->withCount($dto->counts)->orderBy($dto->orderby, $dto->direction)->offset($dto->offset)->limit($dto->limit)->get();
        });
    }

    public function create(BaseDto|PostCreateDto $dto): Post
    {

        return $this->catchException(function () use ($dto) {
            return DB::transaction(function () use ($dto) {
                $post = Post::create([
                    'title' => $dto->title,
                    'content' => $dto->content,
                    'state' => $dto->state,
                    'author_id' => $dto->authorId,
                    'category_id' => $dto->categoryId
                ]);

                $this->addTags($post, $dto->tags);
                return $post;
            });
        });
    }

    public function delete(BaseDto|PostDeleteDto $dto): bool
    {
        return $this->catchException(
            function () use ($dto) {
                $post = Post::findOrFail($dto->id);
                return $post->delete();
            }
        );
    }

    public function update(BaseDto|PostUpdateDto $dto): bool
    {

        return $this->catchException(function () use ($dto) {
            return DB::transaction(function () use ($dto) {
                $post = Post::findOrFail($dto->id);
                $updated = $post->update(
                    $dto->toArray(),
                );
                $this->updateTags($post, $dto->tags);
                return $updated;
            });
        });
    }

    protected function addTags(Post $post, array $tags)
    {
        if (is_null($tags)) {
            return;
        }
        $post->tags()->attachOrFail($tags);
    }
    protected function deleteTags(Post $post, array $tags)
    {
        if (is_null($tags)) {
            return;
        }
        return $post->tags()->detachOrFail($tags);
    }
    protected function updateTags(Post $post, array $tags)
    {
        if (is_null($tags)) {
            return;
        }
        return $post->tags()->syncOrFail($tags);
    }

    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (Throwable $e) {
            throw new PostRepositoryException('Error in ' . $this::class, previous: $e);
        }
    }
}
