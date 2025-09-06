<?php

namespace App\Features\ParserEssentials\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\HTMLCleanUps;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\PageFontColorATagAction;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\RemoveLastHRTagAction;

class HTMLCleanUpJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 7200;

    public $renditionPage;

    /**
     * Create a new job instance.
     */
    public function __construct($renditionPage)
    {
        $this->renditionPage = $renditionPage;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        (new HTMLCleanUps)->execute($this->renditionPage);
    }

}
