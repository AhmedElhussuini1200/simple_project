<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         DB::table('faqs')->insert([
            [
                'question_ar' => 'ما هو نظام المهمة؟',
                'question_en' => 'What is the Mission System?',
                'answer_ar'   => 'نظام المهمة هو منصة لإدارة المهام بين العملاء والمستقلين.',
                'answer_en'   => 'The Mission System is a platform for managing tasks between clients and freelancers.',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ],
            [
                'question_ar' => 'كيف أستلم أموالي؟',
                'question_en' => 'How do I receive my payment?',
                'answer_ar'   => 'يمكنك استلام الأموال عبر التحويل البنكي أو المحافظ الإلكترونية.',
                'answer_en'   => 'You can receive payments via bank transfer or e-wallets.',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ],
        ]);
    }
}
