<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CleanLivewireTmp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'livewire:clean-tmp {--days=1 : Delete files older than N days}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete Livewire temporary uploaded files older than threshold';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $threshold = Carbon::now()->subDays($days);

        $disk = Storage::disk('local');
        $base = 'livewire-tmp';

        if (! $disk->exists($base)) {
            $this->info("Directory {$base} does not exist.");
            return 0;
        }

        $files = $disk->allFiles($base);
        $deleted = 0;

        foreach ($files as $file) {
            try {
                $mtime = Carbon::createFromTimestamp($disk->lastModified($file));
            } catch (\Throwable $e) {
                continue;
            }

            if ($mtime->lt($threshold)) {
                $disk->delete($file);
                $deleted++;
            }
        }

        $this->info("Deleted {$deleted} files from {$base} older than {$days} days.");

        return 0;
    }
}
