<?php

namespace App\Domain\Product\Models;

use App\Domain\Branch\Models\Branch;
use App\Domain\PurchaseOrder\Models\PurchaseOrder;
use App\Domain\User\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCostHistory extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'product_cost_history';

    protected $fillable = [
        'product_id',
        'branch_id',
        'cost_price',
        'quantity',
        'purchase_order_id',
        'effective_from',
        'created_by',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'quantity' => 'decimal:2',
        'effective_from' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
