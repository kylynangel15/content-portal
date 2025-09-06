<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

class CacheDurationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:durations 
                            {action : The action to perform (show|clear|config)}
                            {--clear-s3 : Clear S3 related cache entries}
                            {--clear-pages : Clear publication page cache entries}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage cache durations and clear specific cache entries to prevent S3 URL expiration issues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');

        switch ($action) {
            case 'show':
                $this->showCacheConfiguration();
                break;
            case 'clear':
                $this->clearSpecificCache();
                break;
            case 'config':
                $this->showConfigurationHelp();
                break;
            default:
                $this->error('Invalid action. Use: show, clear, or config');
                return 1;
        }

        return 0;
    }

    /**
     * Show current cache configuration
     */
    private function showCacheConfiguration()
    {
        $this->info('Current Cache Duration Configuration:');
        $this->line('');
        
        $s3Hours = config('cache-durations.s3_temporary_url_hours', 8);
        $internalHours = config('cache-durations.internal_cache_hours', 8);
        $resourceHours = config('cache-durations.resource_cache_hours', 6);
        $bufferHours = config('cache-durations.safety_buffer_hours', 2);

        $this->table(
            ['Setting', 'Value', 'Description'],
            [
                ['S3 Temporary URL Duration', $s3Hours . ' hours', 'How long S3 URLs remain valid'],
                ['Internal Cache Duration', $internalHours . ' hours', 'How long internal cache is stored'],
                ['Resource Cache Duration', $resourceHours . ' hours', 'How long resource cache is stored'],
                ['Safety Buffer', $bufferHours . ' hours', 'Buffer between cache expiration'],
            ]
        );

        $this->line('');
        
        if ($internalHours >= $s3Hours || $resourceHours >= $s3Hours) {
            $this->error('⚠️  WARNING: Internal cache duration should be SHORTER than S3 URL duration!');
            $this->line('Current setup may cause 404 errors when S3 URLs expire before cache.');
        } else {
            $this->info('✅ Cache configuration looks good!');
            $this->line('Internal cache will expire before S3 URLs, preventing 404 errors.');
        }
    }

    /**
     * Clear specific cache entries
     */
    private function clearSpecificCache()
    {
        $cleared = [];

        if ($this->option('clear-s3')) {
            $this->clearS3Cache();
            $cleared[] = 'S3 asset cache';
        }

        if ($this->option('clear-pages')) {
            $this->clearPageCache();
            $cleared[] = 'Publication page cache';
        }

        if (empty($cleared)) {
            // Clear all cache if no specific options
            Cache::flush();
            $this->info('✅ All cache cleared successfully!');
        } else {
            $this->info('✅ Cleared: ' . implode(', ', $cleared));
        }
    }

    /**
     * Clear S3 related cache entries
     */
    private function clearS3Cache()
    {
        // Clear cache entries that start with 'rendition-page-asset-'
        $cacheStore = Cache::getStore();
        
        if (method_exists($cacheStore, 'flush')) {
            // For stores that support pattern-based clearing, we'd implement it here
            // For now, we'll clear all cache as a safe approach
            Cache::flush();
            $this->line('S3 asset cache cleared (full cache flush performed)');
        }
    }

    /**
     * Clear publication page cache entries
     */
    private function clearPageCache()
    {
        // Clear cache entries that start with 'publication-rendition-pages:'
        $cacheStore = Cache::getStore();
        
        if (method_exists($cacheStore, 'flush')) {
            // For stores that support pattern-based clearing, we'd implement it here
            // For now, we'll clear all cache as a safe approach
            Cache::flush();
            $this->line('Publication page cache cleared (full cache flush performed)');
        }
    }

    /**
     * Show configuration help
     */
    private function showConfigurationHelp()
    {
        $this->info('Cache Duration Configuration Help:');
        $this->line('');
        $this->line('To prevent S3 URL expiration issues, ensure:');
        $this->line('1. S3 temporary URL duration > Internal cache duration');
        $this->line('2. Maintain a safety buffer of at least 1-2 hours');
        $this->line('');
        $this->line('Configuration file: config/cache-durations.php');
        $this->line('');
        $this->line('Recommended settings:');
        $this->line('- S3 Temporary URLs: 8 hours');
        $this->line('- Internal Cache: 6 hours');
        $this->line('- Resource Cache: 6 hours');
        $this->line('- Safety Buffer: 2 hours');
        $this->line('');
        $this->line('After changing configuration, run: php artisan cache:clear');
    }
}
