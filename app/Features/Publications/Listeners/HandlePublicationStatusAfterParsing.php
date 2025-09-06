<?php

namespace App\Features\Publications\Listeners;

use App\Features\Publications\Enums\PublicationStatusEnum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Shakewellagency\ContentPortalPdfParser\Events\ParsingFailedEvent;
use Shakewellagency\ContentPortalPdfParser\Events\ParsingFinishedEvent;

class HandlePublicationStatusAfterParsing
{
    /**
     * Handle the event.
     */
    public function handle(ParsingFinishedEvent|ParsingFailedEvent $event): void
    {
        $publication = $event->version->publication;

        if (! $publication) return;

        try {
            if ($event instanceof ParsingFinishedEvent) {
                /** update the status value to the intended one after parsing successfully */
                $statusAfterParsing = $publication->status_after_parsing;
                $publication->status = $statusAfterParsing;
                $publication->save();

                return;
            }

            $publication->status = PublicationStatusEnum::Failed->value;
            $publication->save();
        } catch (\Throwable $th) {
            LoggerInfo("publication:{$publication->id} - Failed updating publication status after parsing", [
                'message' => $th->getMessage(),
                'publication' => $publication->toArray(),
            ]);
        }
    }
}
