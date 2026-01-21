<?php

namespace App\Listeners;

use App\Events\token_request;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

//
use OwenIt\Auditing\Models\Audit;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\TokenTablesController;

class ListenerToken
{
    protected $request;
    protected $tokenTablesController;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->tokenTablesController = new TokenTablesController();
    }

    public function handle(token_request $event): void
    {
        $user = $event->user;
        $token = $event->token;

        if (!$user) {
            return;
        }

        Audit::create([
            'company_id'     => $user->company_id,
            'user_type'      => get_class($user),
            'user_id'        => $user->id,
            'event'          => 'token_requested',
            'auditable_type' => get_class($user),
            'old_values'     => [],
            'new_values'     => [
                'message'    => 'Token JWT solicitado',
                'login_at'   => now()->toDateTimeString(),
                'token'      => $token,
                'token_type' => 'bearer',
                'expires_in' => 'Null',
            ],
            'url'            => $this->request->fullUrl(),
            'ip_address'     => $this->request->ip(),
            'user_agent'     => $user->name,
            'tags'           => 'auth,jwt',
        ]);

        $this->tokenTablesController->PostToken($user->id, $token);
    }
}
