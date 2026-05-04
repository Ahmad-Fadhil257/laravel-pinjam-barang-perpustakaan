<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'stock'];

    /**
     * Get the loan details for the item.
     */
    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class);
    }

    /**
     * Get the loans for the item through loan details.
     */
    public function loans()
    {
        return $this->hasManyThrough(Loan::class, LoanDetail::class, 'item_id', 'id', 'id', 'loan_id');
    }

    /**
     * Check if item is available (stock > 0).
     */
    public function isAvailable()
    {
        return $this->stock > 0;
    }

    /**
     * Get availability status.
     */
    public function getAvailabilityAttribute()
    {
        return $this->stock > 0 ? 'Tersedia' : 'Tidak Tersedia';
    }
}
