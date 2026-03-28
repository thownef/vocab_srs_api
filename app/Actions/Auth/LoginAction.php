<?php

namespace App\Actions\Auth;

use App\Transformers\TokenTransformer;
use Illuminate\Http\JsonResponse;

class LoginAction extends BaseAction
{
    /**
     * @param array $data
     *
     * @return JsonResponse
     */
    public function __invoke(array $data): JsonResponse
    {
        $user = $this->userRepository->where('email', $data['email'])->first();

        if ($user && app('hash')->check($data['password'], $user->password)) {
            $token = $user->createToken('Login', ['*']);

            return $this->httpOK($token, TokenTransformer::class);
        }

        return $this->httpUnauthorized();
    }
}
