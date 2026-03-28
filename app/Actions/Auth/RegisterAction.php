<?php

namespace App\Actions\Auth;

use App\Transformers\UserTransformer;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class RegisterAction extends BaseAction
{
    /**
     * @param array $data
     *
     * @return JsonResponse
     */
    public function __invoke(array $data): JsonResponse
    {
        $user = $this->userRepository->create($data);

        return $this->httpOK($user, UserTransformer::class);
    }
}
