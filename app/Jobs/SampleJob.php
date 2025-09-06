<?php

namespace App\Jobs;

use App\Models\Package;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class SampleJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 7200;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $this->unlink();

        $package = new Package();
        $package->started = Carbon::now();
        $package->save();
        
        $fileContent = Storage::disk('s3temp')->get('pdf.pdf');
        $currentTimestamp = now()->timestamp; 
        $tempHtmlPath = tempnam(sys_get_temp_dir(), "pdf_{$currentTimestamp}_");
        $pdfPath = $tempHtmlPath . '.pdf';
        rename($tempHtmlPath, $pdfPath);

        file_put_contents($pdfPath, $fileContent);
        

        $process = new Process(['pdfinfo', $pdfPath]);
        $process->run();
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
        $output = $process->getOutput();
        preg_match('/Pages:\s+(\d+)/', $output, $matches);
        $totalPages = isset($matches[1]) ? (int)$matches[1] : 0;



        for ($page = 1; $page <= $totalPages; $page++) {
            Log::debug("Started Parsend Page: {$page} out of {$totalPages}");
            ConvertJob::dispatch($page, $package, $totalPages);
        }
        unlink($pdfPath);
    }

    private function unlink()
    {
        $tempHtmlFile = tmpfile();
        $tempHtml = tempnam(sys_get_temp_dir(), 'html_output_');
        $tempDirectory = dirname($tempHtml);
        $files = glob($tempDirectory . '/html_output_*.*');

        foreach ($files as $file) {
            unlink($file);
        }

        $pdfPath = tempnam(sys_get_temp_dir(), 'pdf_');
        $pdfTempDirectory = dirname($pdfPath);
        $pdfFiles = glob($pdfTempDirectory . '/pdf_*.*');
        foreach ($pdfFiles as $file) {
            unlink($file);
        }
    }
}
