<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'brand_id',
        'description',
        'short_description',
        'price',
        'sale_price',
        'sku',
        'stock_quantity',
        'min_stock_level',
        'weight',
        'status',
        'is_featured',
        'is_sale',
        'view_count',
        'sold_count',
        'rating_average',
        'rating_count',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_robots',
        'meta_author',
        'meta_canonical_url',
        'power',
        'voltage',
        'flow_rate',
        'pressure',
        'efficiency',
        'noise_level',
        'warranty_period',
        'is_vat'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'min_stock_level' => 'integer',
        'weight' => 'decimal:3',
        'status' => 'boolean',
        'is_featured' => 'boolean',
        'is_sale' => 'boolean',
        'is_vat' => 'boolean',
        'view_count' => 'integer',
        'sold_count' => 'integer',
        'rating_average' => 'decimal:1',
        'rating_count' => 'integer',
        'sort_order' => 'integer'
    ];

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function baseImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_base', true);
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function attributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function activeVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true)->ordered();
    }

    // Product type specific relationships
    public function bomDetails(): HasOne
    {
        return $this->hasOne(BomDetail::class);
    }

    public function bomChimDetails(): HasOne
    {
        return $this->hasOne(BomChimDetail::class);
    }

    public function bomNhapDetails(): HasOne
    {
        return $this->hasOne(BomNhapDetail::class);
    }

    public function quatDetails(): HasOne
    {
        return $this->hasOne(QuatDetail::class);
    }

    public function motorDetails(): HasOne
    {
        return $this->hasOne(MotorDetail::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOnSale($query)
    {
        return $query->where('is_sale', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    // Accessors
    public function getFinalPriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    public function getDiscountPercentageAttribute()
    {
        if ($this->sale_price && $this->price > $this->sale_price) {
            return round((($this->price - $this->sale_price) / $this->price) * 100);
        }
        return 0;
    }

    public function getIsOnSaleAttribute()
    {
        return $this->sale_price && $this->sale_price < $this->price;
    }

    // Get display image (base image first, then first image)
    public function getDisplayImageAttribute()
    {
        return $this->baseImage ?? $this->images->first() ?? null;
    }

    public function getAverageRatingAttribute()
    {
        // Return cached rating_average if available
        if ($this->rating_average !== null) {
            return $this->rating_average;
        }

        // Calculate from reviews if not cached
        $approvedReviews = $this->reviews()->where('is_approved', true)->get();
        if ($approvedReviews->count() > 0) {
            return round($approvedReviews->avg('rating'), 1);
        }

        return 0;
    }

    public function getReviewsCountAttribute()
    {
        // Return cached rating_count if available
        if ($this->rating_count !== null) {
            return $this->rating_count;
        }

        // Calculate from reviews if not cached
        return $this->reviews()->where('is_approved', true)->count();
    }

    // Static method to generate unique SKU
    public static function generateSKU($categoryId = null, $brandId = null)
    {
        $prefix = 'SP';

        // Add category prefix if available
        if ($categoryId) {
            $category = \App\Models\Category::find($categoryId);
            if ($category) {
                $prefix .= strtoupper(substr($category->name, 0, 2));
            }
        }

        // Add brand prefix if available
        if ($brandId) {
            $brand = \App\Models\Brand::find($brandId);
            if ($brand) {
                $prefix .= strtoupper(substr($brand->name, 0, 2));
            }
        }

        // Generate unique number
        $counter = 1;
        do {
            $sku = $prefix . str_pad($counter, 4, '0', STR_PAD_LEFT);
            $exists = self::where('sku', $sku)->exists();
            $counter++;
        } while ($exists);

        return $sku;
    }

    // Method to auto-generate SKU for current product
    public function generateUniqueSKU()
    {
        $baseSKU = $this->generateSKU($this->category_id, $this->brand_id);
        $counter = 1;
        $uniqueSKU = $baseSKU;

        while (static::where('sku', $uniqueSKU)->where('id', '!=', $this->id)->exists()) {
            $uniqueSKU = $baseSKU . '-' . $counter;
            $counter++;
        }

        return $uniqueSKU;
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'id';
    }
}
