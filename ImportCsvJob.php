<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Imports\CsvImport;
use App\Services\CsvImportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Maatwebsite\Excel\Facades\Excel;

class ImportCsvJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 1;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 500;

    /**
     * Indicate if the job should be marked as failed on timeout.
     *
     * @var bool
     */
    public $failOnTimeout = false; // not recommended

    public function __construct(private readonly string $path) {}

    /**
     * Execute the job.
     */
    public function handle(CsvImportService $csvImportService): void
    {
        $import = new CsvImport();
        Excel::import($import, $this->path);
        $items = $import->getResults();
        $csvImportService->importCsv($items);
    }
}
