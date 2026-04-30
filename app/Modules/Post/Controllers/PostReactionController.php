<?php

namespace App\Modules\Post\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PostReaction;
use App\Modules\Auth\Actions\PostReactionCreateAction;
use App\Modules\Auth\Actions\PostReactionUpdateAction;
use App\Modules\Post\Requests\PostCreateReactionRequest;
use App\Modules\Post\Requests\PostUpdateReactionRequest;
use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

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
