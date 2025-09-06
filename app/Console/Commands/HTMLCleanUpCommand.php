<?php

namespace App\Console\Commands;

use App\Features\ParserEssentials\Jobs\HTMLCleanUpJob;
use App\Features\ParserEssentials\Jobs\RemoveHRTagJob;
use App\Features\Renditions\Models\RenditionPage;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\HTMLCleanUps;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\RemoveLastHRTagAction;

class HTMLCleanUpCommand extends Command
{
    protected $signature = 'app:html-clean-up {value?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up the html content';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $value = $this->argument('value');

        if (Str::isUuid($value)) {
            $renditionPage = RenditionPage::find($value);

            (new HTMLCleanUps)->execute($renditionPage);
            $this->info("Successfully clean up the html in $renditionPage->id");
            return true;
        } 

        if ($value == 'all') {
            RenditionPage::where(function ($query) {
                $query->where('content', 'like', '%<hr>%')
                    ->orWhere('content', 'like', '%..........%')
                    ->orWhere('content', 'like', '%top:13px%');
            })
            ->chunk(500, function ($renditionPages) {
                foreach ($renditionPages as $renditionPage) {
                    if ($renditionPage->content == null) {
                        LoggerInfo('Rendition page content null', [$renditionPage->toArray()]);
                    } else {
                        HTMLCleanUpJob::dispatch($renditionPage);
                    }
                }
            });
        }
    }
}
