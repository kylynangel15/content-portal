<?php

namespace App\Features\ParserEssentials\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\ParseTOCAction;

class ParseTocJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 7200;

    public $rendition;

    /**
     * Create a new job instance.
     */
    public function __construct($rendition)
    {
        $this->rendition = $rendition;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        (new ParseTOCAction)->execute($this->rendition, null);
    }

}
