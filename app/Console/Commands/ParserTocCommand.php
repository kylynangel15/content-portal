<?php

namespace App\Console\Commands;

use App\Features\ParserEssentials\Jobs\PageDeepLinkJob;
use App\Features\ParserEssentials\Jobs\ParseContentValueJob;
use App\Features\ParserEssentials\Jobs\ParseTocJob;
use App\Features\Renditions\Models\Rendition;
use App\Features\Renditions\Models\RenditionPage;
use Illuminate\Console\Command;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\PageDeepLinkAction;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\ParseContentValueAction;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\ParseTOCAction;

class ParserTocCommand extends Command
{
    protected $signature = 'app:parse-toc {value?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'parse toc';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $value = $this->argument('value');

        if ($value != 'all') {
            $rendition = Rendition::find($value);
            
            (new ParseTOCAction)->execute($rendition, null);
        }


        if ($value == 'all') {
            Rendition::whereNotNull('outline')
            ->chunk(500, function ($renditions) {
                foreach ($renditions as $rendition) {
                    if ($rendition->outline == null) {
                        LoggerInfo('Rendition outline is null', [$rendition->toArray()]);
                    } else {
                        ParseTocJob::dispatch($rendition);
                    }
                }
            });
        }

    }
}
