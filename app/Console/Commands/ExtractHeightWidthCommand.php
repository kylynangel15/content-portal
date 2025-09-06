<?php

namespace App\Console\Commands;

use App\Features\ParserEssentials\Jobs\ExtractHeightWidthJob;
use App\Features\Renditions\Models\RenditionPage;
use Illuminate\Console\Command;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\ExtractHeightWidthAction;
use Illuminate\Support\Str;

class ExtractHeightWidthCommand extends Command
{
    protected $signature = 'app:extract-height-width {value?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'extract height width';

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

            (new ExtractHeightWidthAction)->execute($renditionPage);
            $this->info("Successfully extract height and width in $renditionPage->id");
            return true;
        } 

        if ($value == 'all') {
            RenditionPage::whereNull('unit')
                ->chunk(1000, function ($renditionPages) {
                    foreach ($renditionPages as $renditionPage) {
                        ExtractHeightWidthJob::dispatch($renditionPage);
                    }
                });
        }
       
    }
}
