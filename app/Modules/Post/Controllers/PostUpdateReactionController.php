<?php

namespace App\Modules\Post\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PostReactions;
use App\Modules\Post\Dtos\PostUpdateReactionDto;
use App\Modules\Post\Requests\PostCreateReactionRequest;
use App\Modules\Post\Requests\PostUpdateReactionRequest;
use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Support\Facades\Log;

class PostUpdateReactionController extends Controller
{

    public function __invoke(PostUpdateReactionRequest $request)
    { {
            try {

                $dto = $request->toDto();
                $postReaction = PostReactions::find($dto->id);
                if ($postReaction) {
                    $postReaction->update($dto->toArray());
                    return HttpResponseHelper::success(message: 'Reaction updated successfully');
                } else {
                    return HttpResponseHelper::error(message: 'An server error ocurred');
                }
                return HttpResponseHelper::error(message: 'An server error ocurred');
            } catch (LogExceptionInterface $e) {
                Log::error($e->getMessageToLog());
                return HttpResponseHelper::error(message: 'An server error ocurred');
            } catch (\Throwable $e) {
                Log::error($e);
                return HttpResponseHelper::error(message: 'An server error ocurred');
            }
        }
    }
}
