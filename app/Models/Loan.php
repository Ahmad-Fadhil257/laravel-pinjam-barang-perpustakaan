<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Loan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'loan_date',
        'due_date',
        'return_date',
        'status',
    ];

    /**
     * Get the user that owns the loan.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the loan details for the loan.
     */
    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class);
    }

    /**
     * Get the items for the loan through loan details.
     */
    public function items()
    {
        return $this->hasManyThrough(Item::class, LoanDetail::class, 'loan_id', 'id', 'id', 'item_id');
    }

    /**
     * Check if loan is pending.
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if loan is returned.
     */
    public function isReturned()
    {
        return $this->status === 'returned';
    }

    /**
     * Check if loan is overdue.
     */
    public function isOverdue()
    {
        return $this->status === 'overdue';
    }

    /**
     * Check if loan is overdue based on due date.
     */
    public function checkOverdue()
    {
        if ($this->status === 'pending' && $this->due_date < now()->toDateString()) {
            $this->status = 'overdue';
            $this->save();
            return true;
        }
        return false;
    }
}
