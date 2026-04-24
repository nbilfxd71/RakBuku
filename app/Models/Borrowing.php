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
        'transaction_code',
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

    /**
     * Get real-time status
     */
    public function getRealTimeStatus()
    {
        // If rejected, return rejected
        if ($this->status === 'rejected') {
            return 'rejected';
        }

        // If pending, return pending
        if ($this->status === 'pending') {
            return 'pending';
        }

        // If approved but not yet borrowed, return approved
        if ($this->status === 'approved' && !$this->borrowed_at) {
            return 'approved';
        }

        if ($this->status === 'returned') {
            return $this->isOverdue() ? 'returned_late' : 'returned_ontime';
        }

        return $this->isOverdue() ? 'overdue' : 'borrowed';
    }

    /**
     * Get status label
     */
    public function getStatusLabel()
    {
        return match($this->getRealTimeStatus()) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui (Belum Diambil)',
            'borrowed' => 'Sedang Dipinjam (Tepat Waktu)',
            'overdue' => 'Sedang Dipinjam (Terlambat)',
            'returned_ontime' => 'Dikembalikan (Tepat Waktu)',
            'returned_late' => 'Dikembalikan (Terlambat)',
            'rejected' => 'Ditolak',
            default => 'Unknown'
        };
    }

    /**
     * Get status color class
     */
    public function getStatusColorClass()
    {
        return match($this->getRealTimeStatus()) {
            'pending' => 'bg-blue-100 text-blue-800',
            'approved' => 'bg-purple-100 text-purple-800',
            'borrowed' => 'bg-yellow-100 text-yellow-800',
            'overdue' => 'bg-red-100 text-red-800',
            'returned_ontime' => 'bg-green-100 text-green-800',
            'returned_late' => 'bg-orange-100 text-orange-800',
            'rejected' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Generate unique transaction code
     */
    public static function generateTransactionCode()
    {
        do {
            $date = now()->format('Ymd');
            $random = strtoupper(substr(md5(uniqid()), 0, 6));
            $code = "BRW-{$date}-{$random}";

            // Check if transaction_code column exists
            try {
                $exists = self::where('transaction_code', $code)->exists();
            } catch (\Illuminate\Database\QueryException $e) {
                // If column doesn't exist, assume it's unique
                $exists = false;
            }
        } while ($exists);

        return $code;
    }
}
