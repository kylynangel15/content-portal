<?php

namespace App\Console\Commands;

use App\Features\ParserEssentials\Jobs\PageDeepLinkJob;
use App\Features\Renditions\Models\RenditionPage;
use Illuminate\Console\Command;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\PageDeepLinkAction;

class ChangeDeeplinkCommand extends Command
{
    protected $signature = 'app:fix-deeplink {value?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'fix deep links';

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

            (new PageDeepLinkAction)->execute($renditionPage);
            $this->info("Successfully fix the deeplink in $renditionPage->id");
            return true;
        } 

        if ($value == 'all') {
            $renditionPages = RenditionPage::all();

            foreach($renditionPages as $renditionPage) {
                if ($renditionPage->content == null) {
                    LoggerInfo('Rendition page content null', [$renditionPage->toArray()]);
                } else {
                    PageDeepLinkJob::dispatch($renditionPage);
                }
            }
        }
       
    }
}
