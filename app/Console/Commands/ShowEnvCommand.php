<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ShowEnvCommand extends Command
{
    protected $signature = 'show:env {value?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'show env value';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $value = $this->argument('value');

        return $this->info(env($value));
    }
}
