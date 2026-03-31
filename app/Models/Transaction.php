<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Transaction extends Model
{
      protected $fillable = [
        'user_id', 'category_id', 'type',
        'amount', 'description', 'date','is_recurring',
        'recurring_frequency', 'recurring_ends_at',
    ];

    protected $casts = [
        'date' => 'date',
        'recurring_ends_at'=>'date',
        'amount' => 'decimal:2',
        'is_recurring'=>'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'transaction_tag');
    }
  public function scopeIncome($query)  { 
    return $query->where('type', 'income');
    }
public function scopeExpense($query) {
     return $query->where('type', 'expense');
      }
}
