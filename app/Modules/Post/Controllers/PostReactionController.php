<?php

namespace App\Modules\Post\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PostReaction;
use App\Modules\Post\Requests\PostCreateReactionRequest;
use App\Modules\Post\Requests\PostUpdateReactionRequest;
use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Support\Facades\Log;

class PostReactionController extends Controller
{
    public function create(PostCreateReactionRequest $request)
    {
        try {
          
        } catch (LogExceptionInterface $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function update(PostUpdateReactionRequest $request)
    {
        try {

          
        } catch (LogExceptionInterface $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }
}
