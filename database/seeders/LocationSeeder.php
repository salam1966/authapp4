<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $csv = storage_path('app/data/employees.csv'); // Employee Name,EID,Designation,Department,Job Location,Email,Mobile Number

        if (! file_exists($csv)) {
            $this->command->error("CSV not found: {$csv}");
            return;
        }

        if (! $handle = fopen($csv, 'r')) {
            $this->command->error("Unable to open CSV: {$csv}");
            return;
        }

        // Read header & find "Job Location" (case-insensitive, trims)
        $header = fgetcsv($handle) ?: [];
        $locIndex = null;
        foreach ($header as $i => $col) {
            if (strcasecmp(trim($col), 'Job Location') === 0) {
                $locIndex = $i;
                break;
            }
        }
        if ($locIndex === null) {
            fclose($handle);
            $this->command->error('CSV missing "Job Location" column.');
            return;
        }

        // Collect unique names (normalize for dedupe, preserve original casing)
        $seen = [];
        $rows = [];
        $now  = now();

        while (($row = fgetcsv($handle)) !== false) {
            $raw = $row[$locIndex] ?? '';
            $name = trim($raw);
            if ($name === '') continue;

            // normalize (collapse spaces + lowercase) to avoid duplicates like "Banani" vs "banani "
            $key = mb_strtolower(preg_replace('/\s+/u', ' ', $name));
            if (isset($seen[$key])) continue;
            $seen[$key] = true;

            $rows[] = [
                'name'       => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        fclose($handle);

        if (empty($rows)) {
            $this->command->info('No locations found to seed.');
            return;
        }

        // Upsert on unique "name" so re-running doesn’t crash or duplicate
        DB::table('locations')->upsert(
            $rows,
            ['name'],      // unique key
            ['updated_at'] // columns to update on conflict
        );

        $this->command->info('Locations seeded/upserted from CSV: '.count($rows));
    }
}
