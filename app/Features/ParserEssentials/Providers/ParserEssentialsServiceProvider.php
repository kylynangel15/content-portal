<?php

namespace App\Features\ParserEssentials\Providers;

use App\Features\ParserEssentials\Actions\GetParserEmailsAction;
use Illuminate\Support\ServiceProvider;

class ParserEssentialsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('parser.emails', function ($app) {
            return app(GetParserEmailsAction::class)->execute();
        });
    }

    public function boot(): void
    {
        //
    }
}
