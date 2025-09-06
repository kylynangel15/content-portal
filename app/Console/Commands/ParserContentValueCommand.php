<?php

namespace App\Console\Commands;

use App\Features\ParserEssentials\Jobs\PageDeepLinkJob;
use App\Features\ParserEssentials\Jobs\ParseContentValueJob;
use App\Features\Renditions\Models\RenditionPage;
use Illuminate\Console\Command;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\PageDeepLinkAction;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\ParseContentValueAction;

class ParserContentValueCommand extends Command
{
    protected $signature = 'app:parse-content-value {value?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'generate content value';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $value = $this->argument('value');

        if ($value != 'all') {
            $renditionPage = RenditionPage::find($value);
            
            (new ParseContentValueAction)->execute($renditionPage);
        }


        if ($value == 'all') {
            RenditionPage::whereNull('content_value')
            ->chunk(500, function ($renditionPages) {
                foreach ($renditionPages as $renditionPage) {
                    if ($renditionPage->content == null) {
                        LoggerInfo('Rendition page content null', [$renditionPage->toArray()]);
                    } else {
                        ParseContentValueJob::dispatch($renditionPage);
                    }
                }
            });
        }

    }
}
