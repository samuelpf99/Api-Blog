<?php

namespace App\Modules\Post\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PostReactions;
use App\Modules\Post\Requests\PostCreateReactionRequest;
use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Support\Facades\Log;

class PostCreateReactionController extends Controller
{

    public function __invoke(PostCreateReactionRequest $request)
    { {
            try {
                $dto = $request->toDto();
                $success = PostReactions::create($dto->toArray());
                if ($success) {
                    return HttpResponseHelper::success(message: 'Reaction saved successfully');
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
