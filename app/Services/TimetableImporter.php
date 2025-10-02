<?php

namespace App\Services;

use App\Models\TimetableEntry;
use Illuminate\Support\Facades\Log;

class TimetableImporter
{
    public function import(string $filePath, ?string $sourceFileName = null): int
    {
        $count = 0;

        if (class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class)) {
            try {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
                foreach ($spreadsheet->getWorksheetIterator() as $sheet) {
                    $sheetName = $sheet->getTitle();
                    foreach ($sheet->getRowIterator() as $row) {
                        $cellIterator = $row->getCellIterator();
                        $cellIterator->setIterateOnlyExistingCells(false);
                        $cells = [];
                        foreach ($cellIterator as $cell) {
                            $cells[] = trim((string) $cell->getValue());
                        }
                        if (count(array_filter($cells, fn($v) => $v !== '')) === 0) {
                            continue;
                        }
                        TimetableEntry::create([
                            'source_file' => $sourceFileName ?: basename($filePath),
                            'sheet_name' => $sheetName,
                            'row_index' => $row->getRowIndex(),
                            'columns' => $cells,
                            'normalized' => $this->normalizeRow($cells),
                        ]);
                        $count++;
                    }
                }
                return $count;
            } catch (\Throwable $e) {
                Log::error('Spreadsheet import failed', ['error' => $e->getMessage()]);
                return 0;
            }
        }

        // Fallback: store a single placeholder row
        TimetableEntry::create([
            'source_file' => $sourceFileName ?: basename($filePath),
            'sheet_name' => 'N/A',
            'row_index' => 1,
            'columns' => ['Parsing not available without PhpSpreadsheet'],
            'normalized' => [],
        ]);
        return 1;
    }

    private function normalizeRow(array $cells): array
    {
        // Optional normalization: try to map common timetable columns
        // Keep generic to accommodate arbitrary sheet formats
        return [
            'joined' => trim(implode(' | ', array_filter($cells, fn($v) => $v !== ''))),
        ];
    }
}


