<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearTempFolderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clear-temp-folder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tempHtmlFile = tmpfile();
        $tempHtml = tempnam(sys_get_temp_dir(), 'html_output_');
        $tempDirectory = dirname($tempHtml);
        $files = glob($tempDirectory . '/html_output_*.*');

        foreach ($files as $file) {
            $this->info("Successfully unlinked: {$file}");
            unlink($file);
        }

        $pdfPath = tempnam(sys_get_temp_dir(), 'pdf_');
        $pdfTempDirectory = dirname($pdfPath);
        $pdfFiles = glob($pdfTempDirectory . '/pdf_*.*');
        foreach ($pdfFiles as $file) {
            $this->info("Successfully unlinked: {$file}");
            unlink($file);
        }
    }
}
