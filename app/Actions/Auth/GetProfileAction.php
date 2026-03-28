<?php

namespace App\Actions\Auth;

use App\Transformers\UserTransformer;
use Illuminate\Http\JsonResponse;

class GetProfileAction extends BaseAction
{
    /**
     *
     * @return JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        return $this->httpOK(auth()->user(), UserTransformer::class);
    }
}
