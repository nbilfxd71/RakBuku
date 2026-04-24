<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use App\Models\FineSetting;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FineCalculationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test data
        $this->fineSetting = FineSetting::create([
            'name' => 'Konfigurasi Denda',
            'fine_per_day' => 5000,
            'max_fine' => 100000,
        ]);
    }

    public function test_it_calculates_zero_fine_for_on_time_return(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['available_quantity' => 1]);
        
        $borrowing = Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => Carbon::now()->subDays(5),
            'due_date' => Carbon::now(),
            'returned_at' => Carbon::now(),
            'status' => 'returned',
        ]);

        $this->assertEquals(0, $borrowing->calculateFine());
    }

    public function test_it_calculates_fine_for_late_return(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['available_quantity' => 1]);
        
        $borrowing = Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => Carbon::now()->subDays(10),
            'due_date' => Carbon::now()->subDays(3), // 3 days late
            'returned_at' => Carbon::now(),
            'status' => 'returned',
        ]);

        $expectedFine = 3 * 5000; // 3 days × Rp 5000
        $this->assertEquals($expectedFine, $borrowing->calculateFine());
    }

    public function test_it_respects_maximum_fine_limit(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['available_quantity' => 1]);
        
        $borrowing = Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => Carbon::now()->subDays(30),
            'due_date' => Carbon::now()->subDays(25), // 25 days late
            'returned_at' => Carbon::now(),
            'status' => 'returned',
        ]);

        // 25 days × Rp 5000 = Rp 125000, but max is Rp 100000
        $calculatedFine = 25 * 5000;
        $expectedFine = min($calculatedFine, 100000);
        
        $this->assertEquals($expectedFine, $borrowing->calculateFine());
        $this->assertEquals(100000, $borrowing->calculateFine()); // Should be max fine
    }

    public function test_it_correctly_identifies_overdue_borrowing(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['available_quantity' => 1]);
        
        $overdueBorrowing = Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => Carbon::now()->subDays(10),
            'due_date' => Carbon::now()->subDays(2),
            'status' => 'borrowed',
        ]);

        $this->assertTrue($overdueBorrowing->isOverdue());
    }

    public function test_it_correctly_counts_days_late(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['available_quantity' => 1]);
        
        $borrowing = Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => Carbon::now()->subDays(10),
            'due_date' => Carbon::now()->subDays(5),
            'returned_at' => Carbon::now(),
            'status' => 'returned',
        ]);

        $this->assertEquals(5, $borrowing->getDaysLate());
    }
}
