<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'Accounts & Finance',
            'Billing',
            'Billing (IIG)',
            'Board Secretariat',
            'CAD & Designing',
            'Fiber',
            'Game Developer',
            'General Duty',
            'Human Resources',
            'Interconnection Exchange',
            'IPT & Systems',
            'LAN',
            'Management',
            'NOC Agni',
            'NOC IIG',
            'Regulatory Affairs',
            'Reseller Support',
            'Retail Sales & Marketing',
            'Sales & Marketing (MAC)',
            'Sales ( Project & Govt.)',
            'Service Delivery',
            'SLS CORP',
            'SLS Data',
            'SLS Home',
            'SLS IIG',
            'SLS IPT',
        ];

        foreach ($departments as $name) {
            Department::firstOrCreate(['name' => $name]);
        }
    }
}
