<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\Api\TokenTablesController;

class ValidateLastUseToken extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:validate-last-use-token';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Valida los tokens de los usuarios y elimina los que no se han usado en 6 meses';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $db = new TokenTablesController();

        foreach ($db->GetLastUseToken() as $value) {
            print($value->updated_at);

            if ($value->updated_at < now()->subMonth(6)) {
                $db->DeleteToken($value->user_id);
            }
        }
    }
}
