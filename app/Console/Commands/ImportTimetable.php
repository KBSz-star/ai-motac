<?php

namespace App\Console\Commands;

use App\Services\TimetableImporter;
use Illuminate\Console\Command;

class ImportTimetable extends Command
{
    protected $signature = 'timetable:import {path : Path to the .xlsx file}';
    protected $description = 'Import timetable entries from an Excel file';

    public function handle(TimetableImporter $importer): int
    {
        $path = $this->argument('path');
        if (!file_exists($path)) {
            $this->error('File not found: ' . $path);
            return self::FAILURE;
        }
        $count = $importer->import($path);
        $this->info('Imported rows: ' . $count);
        return self::SUCCESS;
    }
}


