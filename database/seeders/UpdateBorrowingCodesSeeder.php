<?php

namespace Database\Seeders;

use App\Models\Borrowing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UpdateBorrowingCodesSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Borrowing::whereNull('transaction_code')->each(function ($borrowing) {
            $borrowing->update([
                'transaction_code' => Borrowing::generateTransactionCode()
            ]);
        });
    }
}