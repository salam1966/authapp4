<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DesignationSeeder extends Seeder
{
    public function run(): void
    {
        $csv = storage_path('app/data/employees.csv'); // your CSV location

        if (! file_exists($csv)) {
            $this->command->error("CSV not found: {$csv}");
            return;
        }

        if (! $handle = fopen($csv, 'r')) {
            $this->command->error("Unable to open CSV: {$csv}");
            return;
        }

        // Read header and find "Designation" column (case-insensitive)
        $header = fgetcsv($handle) ?: [];
        $designationIndex = null;
        foreach ($header as $i => $col) {
            if (strcasecmp(trim($col), 'Designation') === 0) {
                $designationIndex = $i;
                break;
            }
        }
        if ($designationIndex === null) {
            fclose($handle);
            $this->command->error('CSV missing "Designation" header.');
            return;
        }

        // Collect unique designations (normalize to avoid "Manager" vs "manager ")
        $seen = [];
        $rows = [];

        while (($row = fgetcsv($handle)) !== false) {
            $raw = $row[$designationIndex] ?? '';
            $title = trim($raw);
            if ($title === '') continue;

            $key = mb_strtolower(preg_replace('/\s+/u', ' ', $title)); // normalize
            if (isset($seen[$key])) continue;
            $seen[$key] = true;

            $rows[] = [
                'title'      => $title, // keep original casing
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        fclose($handle);

        if (empty($rows)) {
            $this->command->info('No designations to seed.');
            return;
        }

        // ✅ Handle duplicates gracefully:
        // Upsert on the unique key "title" (no duplicate-key error; safe to re-run)
        DB::table('designations')->upsert(
            $rows,
            ['title'],      // unique key
            ['updated_at']  // columns to update if "title" already exists
        );

        $this->command->info('Designations seeded/upserted from CSV.');
    }
}
