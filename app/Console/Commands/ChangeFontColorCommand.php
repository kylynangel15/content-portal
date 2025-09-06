<?php

namespace App\Console\Commands;

use App\Features\ParserEssentials\Jobs\PageFontColorJob;
use App\Features\Renditions\Models\RenditionPage;
use Illuminate\Console\Command;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PDFPageParsers\PageFontColorATagAction;
use Illuminate\Support\Str;

class ChangeFontColorCommand extends Command
{
    protected $signature = 'app:fix-font-color {value?}';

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

        if (Str::isUuid($value)) {
            $renditionPage = RenditionPage::find($value);

            (new PageFontColorATagAction)->execute($renditionPage);
            $this->info("Successfully fix the font and color a tag in $renditionPage->id");
            return true;
        } 

        if ($value == 'all') {
            RenditionPage::whereNotLike('content', '%font_color_processed%')
            ->chunk(500, function ($renditionPages) {
                foreach ($renditionPages as $renditionPage) {
                    if ($renditionPage->content == null) {
                        LoggerInfo('Rendition page content null', [$renditionPage->toArray()]);
                    } else {
                        PageFontColorJob::dispatch($renditionPage);
                    }
                }
            });
        }

        if ($value == 'unknown') {
            RenditionPage::where('content', 'like', '%font-family: unknown;%')
                ->chunk(500, function ($renditionPages) {
                    foreach ($renditionPages as $renditionPage) {
                        if ($renditionPage->content == null) {
                            LoggerInfo('Rendition page content null', [$renditionPage->toArray()]);
                        } else {
                            $updatedHtml = str_replace('font-family: unknown;', 'font-family: sans-serif;', $renditionPage->content);
                            
                            $renditionPage->content = $updatedHtml;
                            $renditionPage->save(); 
                        }
                    }
                });
        }
    }
}
