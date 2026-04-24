<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'borrowed_at',
        'due_date',
        'returned_at',
        'status',
        'fine',
        'notes'
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'due_date' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Calculate fine for late return
     */
    public function calculateFine()
    {
        // Only calculate if not returned yet or overdue
        if ($this->status === 'returned' && $this->returned_at) {
            $returnedDate = $this->returned_at;
        } else {
            $returnedDate = now();
        }

        // Check if overdue
        if ($returnedDate->gt($this->due_date)) {
            $daysLate = $this->due_date->diffInDays($returnedDate);
            $fineSetting = FineSetting::getDefault();
            $calculatedFine = $daysLate * $fineSetting->fine_per_day;
            
            // Apply maximum fine limit
            return min($calculatedFine, $fineSetting->max_fine);
        }

        return 0;
    }

    /**
     * Get days late
     */
    public function getDaysLate()
    {
        $returnedDate = $this->status === 'returned' && $this->returned_at 
            ? $this->returned_at 
            : now();

        if ($returnedDate->gt($this->due_date)) {
            return $this->due_date->diffInDays($returnedDate);
        }

        return 0;
    }

    /**
     * Check if overdue
     */
    public function isOverdue()
    {
        $checkDate = $this->status === 'returned' && $this->returned_at 
            ? $this->returned_at 
            : now();

        return $checkDate->gt($this->due_date);
    }
}
