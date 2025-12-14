<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'zip_code',
        'payment_method',
        'total_price',
        'status',
        'items',
    ];

    protected $casts = [
        'items' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getItemsCountAttribute()
    {
        if (is_array($this->items)) {
            return count($this->items);
        } elseif (is_object($this->items)) {
            return count(get_object_vars($this->items));
        }
        return 0;
    }

    public function getItemsArrayAttribute()
    {
        if (is_array($this->items)) {
            return $this->items;
        } elseif (is_object($this->items)) {
            return array_values((array) $this->items);
        }
        return [];
    }

    public function getFirstItemNameAttribute()
    {
        $items = $this->items_array;
        if (count($items) > 0) {
            return $items[0]['name'] ?? 'Unknown Product';
        }
        return 'No items';
    }

    
}