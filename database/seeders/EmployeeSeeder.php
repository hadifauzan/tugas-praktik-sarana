<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Seed the outsourcing employees across two placement sites.
     */
    public function run(): void
    {
        $employees = [
            [
                'employee_code' => 'OS-001',
                'name' => 'Ahmad Fauzi',
                'site' => 'Site Jakarta Pusat - Gedung Graha',
            ],
            [
                'employee_code' => 'OS-002',
                'name' => 'Siti Rahmawati',
                'site' => 'Site Jakarta Pusat - Gedung Graha',
            ],
            [
                'employee_code' => 'OS-003',
                'name' => 'Budi Santoso',
                'site' => 'Site Jakarta Pusat - Gedung Graha',
            ],
            [
                'employee_code' => 'OS-004',
                'name' => 'Dewi Lestari',
                'site' => 'Site Jakarta Pusat - Gedung Graha',
            ],
            [
                'employee_code' => 'OS-005',
                'name' => 'Rizky Pratama',
                'site' => 'Site Cikarang - Kawasan Jababeka',
            ],
            [
                'employee_code' => 'OS-006',
                'name' => 'Nurul Hidayah',
                'site' => 'Site Cikarang - Kawasan Jababeka',
            ],
            [
                'employee_code' => 'OS-007',
                'name' => 'Hendra Wijaya',
                'site' => 'Site Cikarang - Kawasan Jababeka',
            ],
            [
                'employee_code' => 'OS-008',
                'name' => 'Putri Amelia',
                'site' => 'Site Cikarang - Kawasan Jababeka',
            ],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['employee_code' => $employee['employee_code']],
                [
                    'name' => $employee['name'],
                    'site' => $employee['site'],
                ]
            );
        }
    }
}
