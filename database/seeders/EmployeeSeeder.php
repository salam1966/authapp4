<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Location;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $csv = storage_path('app/data/employees.csv');

        if (! file_exists($csv)) {
            $this->command->error("CSV not found: {$csv}");
            return;
        }

        if (! $handle = fopen($csv, 'r')) {
            $this->command->error("Unable to open CSV: {$csv}");
            return;
        }

        $header = fgetcsv($handle); // read header row
        if (! $header) {
            $this->command->error("CSV has no header row.");
            return;
        }

        // Map headers to column indexes
        $map = array_flip($header);

        $count = 0;
        while (($row = fgetcsv($handle)) !== false) {
            $eid         = trim($row[$map['EID']] ?? '');
            $name        = trim($row[$map['Employee Name']] ?? '');
            $designation = trim($row[$map['Designation']] ?? '');
            $department  = trim($row[$map['Department']] ?? '');
            $location    = trim($row[$map['Job Location']] ?? '');
            $email       = trim($row[$map['Email']] ?? '');
            $mobile      = trim($row[$map['Mobile Number']] ?? '');

            if ($eid === '' || $name === '') {
                continue; // skip incomplete rows
            }

            // Ensure related records exist or fetch them
            $designationModel = Designation::firstOrCreate(['title' => $designation]);
            $departmentModel  = Department::firstOrCreate(['name' => $department]);
            $locationModel    = Location::firstOrCreate(['name' => $location]);

            // Insert/update employee
            Employee::updateOrCreate(
                ['eid' => $eid], // unique condition
                [
                    'name'           => $name,
                    'email'          => $email ?: null,
                    'mobile'         => $mobile ?: null,
                    'designation_id' => $designationModel->id,
                    'department_id'  => $departmentModel->id,
                    'location_id'    => $locationModel->id,
                    'status'         => 'active',
                ]
            );

            $count++;
        }

        fclose($handle);

        $this->command->info("Employees seeded/updated from CSV: {$count}");
    }
}
