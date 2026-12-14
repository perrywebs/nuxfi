<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpgradeRequest extends Model
{
    use HasFactory;

    public const STATUS_PENDING  = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $table = 'upgrade_requests';

    protected $fillable = [
        'user_id',
        'upgrade_package_id',
        'package_name',
        'amount',
        'currency',
        'payment_method_id',
        'payment_method_name',
        'payment_network',
        'wallet_address',
        'transaction_reference',
        'proof',
        'status',
        'rejection_reason',
        'approved_by',
        'approved_by_name',
        'approved_at',
        'rejected_by',
        'rejected_by_name',
        'rejected_at',
        'submitted_at',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'submitted_at' => 'datetime',
        'approved_at'  => 'datetime',
        'rejected_at'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function upgradePackage()
    {
        return $this->belongsTo(UpgradePackage::class, 'upgrade_package_id');
    }

    public function package()
    {
        return $this->belongsTo(UpgradePackage::class, 'upgrade_package_id');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(Wdmethod::class, 'payment_method_id');
    }

    public function approver()
    {
        return $this->belongsTo(Admin::class, 'approved_by');
    }

    public function rejecter()
    {
        return $this->belongsTo(Admin::class, 'rejected_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function statusBadgeClass(): string
    {
        switch ($this->status) {
            case self::STATUS_APPROVED:
                return 'bg-gain/10 text-gain';
            case self::STATUS_REJECTED:
                return 'bg-loss/10 text-loss';
            default:
                return 'bg-warning/10 text-warning';
        }
    }

    public function methodLabel(): string
    {
        if (!$this->payment_method_name) {
            return 'Not selected';
        }

        return trim($this->payment_method_name . ($this->payment_network ? ' (' . $this->payment_network . ')' : ''));
    }

    public function proofIsImage(): bool
    {
        $extension = strtolower(pathinfo((string) $this->proof, PATHINFO_EXTENSION));

        return in_array($extension, ['jpg', 'jpeg', 'png'], true);
    }
}
