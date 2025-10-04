<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('status')->insert([
            [
        'name_ar' => 'قيد الانتظار',
        'name_en'    => 'pending',
        'color'   => '#f59e0b',
    ],
    [
        'name_ar' => 'قيد المراجعة',
        'name_en'    => 'reviewing',
        'color'   => '#3b82f6',
    ],
    [
        'name_ar' => 'قيد التنفيذ',
        'name_en'    => 'in-progress',
        'color'   => '#0ea5e9',
    ],
    [
        'name_ar' => 'مؤجل',
        'name_en'    => 'on-hold',
        'color'   => '#6b7280',
    ],
    [
        'name_ar' => 'مكتمل',
        'name_en'    => 'completed',
        'color'   => '#16a34a',
    ],
    [
        'name_ar' => 'مرفوض',
        'name_en'    => 'rejected',
        'color'   => '#dc2626',
    ],
    [
        'name_ar' => 'ملغي',
        'name_en'    => 'cancelled',
        'color'   => '#9ca3af',
    ],
        ]);
    }
}
