<?php

namespace App\Domain\PurchaseOrder\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use App\Domain\Supplier\Models\Supplier;
use App\Domain\User\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrder extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Domain\Scopes\CompanyScope);
    }

    protected $fillable = [
        'company_id',
        'branch_id',
        'supplier_id',
        'po_number',
        'order_date',
        'expected_delivery',
        'status',
        'total_amount',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'order_date' => 'date',
        'expected_delivery' => 'date',
        'total_amount' => 'decimal:2',
        'status' => \App\Domain\PurchaseOrder\Enums\PurchaseOrderStatus::class,
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function isPending(): bool
    {
        return $this->status === \App\Domain\PurchaseOrder\Enums\PurchaseOrderStatus::PENDING;
    }

    public function isReceived(): bool
    {
        return $this->status === \App\Domain\PurchaseOrder\Enums\PurchaseOrderStatus::RECEIVED;
    }

    public function isCancelled(): bool
    {
        return $this->status === \App\Domain\PurchaseOrder\Enums\PurchaseOrderStatus::CANCELLED;
    }
}
