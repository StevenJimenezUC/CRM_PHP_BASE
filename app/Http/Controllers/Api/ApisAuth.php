<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Events\token_request;
use App\Http\Controllers\Api\TokenTablesController;
use Illuminate\Http\JsonResponse;
use App\Models\User;

class ApisAuth extends Controller
{

    private $tokenTablesController;

    public function __construct()
    {
        $this->tokenTablesController = new TokenTablesController();
    }

    /**
     * Get Token JWT
     * 
     * @param int $user_id
     * @return $token
     */
    public function GetToken(int $user_id)
    {
        $ValidToken = $this->tokenTablesController->GetTokenbyUser($user_id);

        $user = User::find($user_id);

        if ($user) {
            if ($ValidToken->isEmpty()) {

                $token = auth('api')->setTTL(null)->login($user);

                event(new token_request($user, $token));

                return 'Bearer ' . $token;
            } else {
                return null;
            }
        } else {

            return null;
        }
    }

    /**
     * Validate Token JWT
     * 
     * @param string $token
     * @return bool
     */
    public function ValidateToken(string $token): bool
    {
        $ValidToken = $this->tokenTablesController->CompareToken($token);
        if ($ValidToken->isEmpty()) {
            return false;
        } else {
            return true;
        }
    }
}
