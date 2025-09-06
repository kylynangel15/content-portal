<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Symfony\Component\Process\Exception\ProcessFailedException;
use App\Models\File;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;


class ConvertJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 7200;

    /**
     * Create a new job instance.
     */

     protected $page;
     protected $package;
     protected $totalPages;

    public function __construct($page, $package, $totalPages)
    {
        $this->page = $page;
        $this->package = $package;
        $this->totalPages = $totalPages;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $fileModel = new File;
        $fileModel->page = $this->page;
        $fileModel->value = 'no value';
        $fileModel->save();
        
        $fileContent = Storage::disk('s3temp')->get('pdf.pdf');
        $currentTimestamp = now()->timestamp; 
        $pdftempHtmlPath = tempnam(sys_get_temp_dir(), "pdf_{$currentTimestamp}_");
        $pdfPath = $pdftempHtmlPath . '.pdf';
        rename($pdftempHtmlPath, $pdfPath);

        file_put_contents($pdfPath, $fileContent);

        $tempHtmlFile = tmpfile();
        $tempHtml = tempnam(sys_get_temp_dir(), 'html_output_');
        $tempHtmlPath = $tempHtml .'_page_'.$this->page. '.html';
        rename($tempHtml, $tempHtmlPath);
        $command = "pdftohtml -c -hidden -noframes -f {$this->page} -l {$this->page} -zoom 1.5 {$pdfPath} {$tempHtmlPath}";
        exec($command . ' 2>&1', $output, $return_var);
        
        Log::info("first command: {$return_var}");

        if ($return_var !== 0) {
            Log::error("conversion failed page: {$this->page} | pdfpath: {$pdfPath} | {$tempHtmlPath}");
            fclose($tempHtmlFile);
            return;
        }

        $tempDirectory = dirname($tempHtml);
        $files = glob($tempDirectory . '/html_output_*.*');

        foreach ($files as $file) {
            $filename = basename($file);
            $extension = pathinfo($file, PATHINFO_EXTENSION);
           

            if ($extension === 'html') {
                $htmlString = file_get_contents($file);
                $htmlString = $this->page == 1 ? $htmlString : preg_replace('/<a name="outline"><\/a><h1>Document Outline<\/h1>\s*<ul>.*<\/ul>/s', '', $htmlString);
                $fileModel->value = $htmlString;
                $fileModel->save();
            }
            
            $s3Path = "output/{$filename}";
            
            if ($extension != 'html') {
                Storage::disk('s3temp')->put($s3Path, file_get_contents($file));
            }

            unlink($file);
        }

        Log::info("DONE Parsing page: {$this->page}");
        unlink($pdfPath);

        if ($this->totalPages == $this->page) {
            $this->package->ended = Carbon::now();
            $this->package->save();
        }

        return;
    }
}
