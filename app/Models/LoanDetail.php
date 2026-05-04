<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanDetail extends Model
{
    use HasFactory;

    protected $fillable = ['loan_id', 'item_id'];

    /**
     * Get the loan that owns the loan detail.
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * Get the item that owns the loan detail.
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
