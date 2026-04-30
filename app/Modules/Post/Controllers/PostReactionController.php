<?php

namespace App\Modules\Post\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PostReaction;
use App\Modules\Post\Actions\PostReactionCreateAction;
use App\Modules\Post\Actions\PostReactionUpdateAction;
use App\Modules\Post\Requests\PostCreateReactionRequest;
use App\Modules\Post\Requests\PostUpdateReactionRequest;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Response;

class PostReactionController extends Controller
{

    public function __construct(
        protected PostReactionCreateAction $postReactionCreateAction,
        protected  PostReactionUpdateAction $postReactionUpdateAction
    ) {}
    public function create(PostCreateReactionRequest $request)
    {
        $dto = $request->toDto();
        $this->postReactionCreateAction->execute($dto);
        return HttpResponseHelper::success(message: 'Reaction created successfully', status: Response::HTTP_CREATED);
    }

    public function update(PostUpdateReactionRequest $request)
    {
        $dto = $request->toDto();
        $this->postReactionUpdateAction->execute($dto);
        return HttpResponseHelper::success(message: 'Reaction updated successfully');
    }
}
