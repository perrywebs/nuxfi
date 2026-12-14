<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompoundInvestmentTopUp extends Model
{
    protected $table = 'compound_investment_topups';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'investment_id',
        'user_id',
        'amount',
        'frequency',
        'scheduled_for',
        'attempt_number',
        'status',
        'submission_key',
        'payment_method',
        'payment_currency',
        'payment_network',
        'payment_reference',
        'wallet_address',
        'proof',
        'balance_deducted',
        'balance_refunded_at',
        'reviewed_by',
        'reviewed_by_name',
        'submitted_at',
        'reviewed_at',
        'rejection_reason',
    ];

    protected $casts = [
        'amount' => 'float',
        'attempt_number' => 'integer',
        'balance_deducted' => 'boolean',
        'scheduled_for' => 'date',
        'balance_refunded_at' => 'datetime',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function investment()
    {
        return $this->belongsTo(CompoundInvestment::class, 'investment_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
