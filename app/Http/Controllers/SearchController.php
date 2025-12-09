<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\HotSearch;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim(urldecode($request->get('q', '')));
        $categoryId = $request->get('category_id');
        $brandId = $request->get('brand_id');
        $sortBy = $request->get('sort_by', 'newest');
        $perPage = $request->get('per_page', 12);
        $priceRange = $request->get('price_range');
        $filter = $request->get('filter');
        
        if (empty($query)) {
            return redirect()->route('home');
        }

        // Build products query
        $productsQuery = Product::with([
            'category', 
            'brand', 
            'images' => function($query) {
                $query->orderBy('sort_order')->orderBy('id');
            }, 
            'baseImage'
        ])->where('status', true);

        // NEW SEARCH LOGIC - Split keywords and use AND logic
        $keywords = $this->extractKeywords($query);
        
        if (!empty($keywords)) {
            $productsQuery->where(function($q) use ($keywords) {
                // Each keyword must exist in at least one of the searchable fields
                foreach ($keywords as $keyword) {
                    $q->where(function($subQuery) use ($keyword) {
                        $subQuery->where('name', 'like', "%{$keyword}%")
                                ->orWhere('description', 'like', "%{$keyword}%")
                                ->orWhere('short_description', 'like', "%{$keyword}%")
                                ->orWhere('sku', 'like', "%{$keyword}%")
                                ->orWhere('meta_keywords', 'like', "%{$keyword}%")
                                ->orWhereHas('category', function($categoryQuery) use ($keyword) {
                                    $categoryQuery->where('name', 'like', "%{$keyword}%");
                                })
                                ->orWhereHas('brand', function($brandQuery) use ($keyword) {
                                    $brandQuery->where('name', 'like', "%{$keyword}%");
                                });
                    });
                }
            });
        }

        // Apply filters
        if ($categoryId) {
            $productsQuery->where('category_id', $categoryId);
        }

        if ($brandId) {
            $productsQuery->where('brand_id', $brandId);
        }

        if ($priceRange) {
            $this->applyPriceFilter($productsQuery, $priceRange);
        }

        // Apply additional filters
        if ($filter) {
            $this->applyAdditionalFilter($productsQuery, $filter);
        }

        // Apply sorting with relevance scoring
        $this->applySortingWithRelevance($productsQuery, $sortBy, $keywords, $query);

        $products = $productsQuery->paginate($perPage)->withQueryString();

        // Get filter data
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();

        // Get suggested products (related products)
        $suggestedProducts = $this->getSuggestedProducts($query, $products->pluck('id')->toArray());

        return view('search.index', compact('products', 'categories', 'brands', 'query', 'suggestedProducts'));
    }

    /**
     * Extract and clean keywords from search query
     */
    private function extractKeywords($query)
    {
        // Remove special characters and extra spaces
        $cleanQuery = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $query);
        
        // Split by spaces and filter empty strings
        $keywords = array_filter(
            array_map('trim', explode(' ', $cleanQuery)),
            function($keyword) {
                return strlen($keyword) >= 2; // Only keep keywords with 2+ characters
            }
        );
        
        return array_unique($keywords); // Remove duplicates
    }

    /**
     * Apply sorting with relevance scoring for better search results
     */
    private function applySortingWithRelevance($query, $sortBy, $keywords, $originalQuery)
    {
        // Add relevance scoring based on where keywords are found
        if (!empty($keywords) && $sortBy === 'relevance') {
            $relevanceQuery = "CASE ";
            
            // Exact match in name gets highest score
            $relevanceQuery .= "WHEN name LIKE '%{$originalQuery}%' THEN 100 ";
            
            // Partial matches in name
            foreach ($keywords as $index => $keyword) {
                $score = 80 - ($index * 5); // Decrease score for each additional keyword
                $relevanceQuery .= "WHEN name LIKE '%{$keyword}%' THEN {$score} ";
            }
            
            // Matches in description get lower scores
            foreach ($keywords as $index => $keyword) {
                $score = 50 - ($index * 5);
                $relevanceQuery .= "WHEN description LIKE '%{$keyword}%' THEN {$score} ";
            }
            
            $relevanceQuery .= "ELSE 0 END";
            
            $query->selectRaw("products.*, ({$relevanceQuery}) as relevance_score")
                  ->orderBy('relevance_score', 'DESC')
                  ->orderBy('is_featured', 'DESC');
        } else {
            $this->applySorting($query, $sortBy);
        }
    }

    // Keep existing methods unchanged...
    public function suggestions(Request $request)
    {
        $query = trim(urldecode($request->get('q', '')));
        
        if (strlen($query) < 2) {
            return response()->json([
                'products' => [],
                'keyword' => $query
            ]);
        }

        // Use new AND logic for suggestions too
        $keywords = $this->extractKeywords($query);
        
        $products = Product::with(['baseImage', 'brand'])
            ->where('status', true);
            
        if (!empty($keywords)) {
            $products->where(function($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->where(function($subQuery) use ($keyword) {
                        $subQuery->where('name', 'like', "%{$keyword}%")
                                ->orWhere('sku', 'like', "%{$keyword}%");
                    });
                }
            });
        }
        
        $products = $products->select('id', 'name', 'slug', 'price', 'sale_price', 'brand_id')
            ->limit(5)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => $product->sale_price ?? $product->price,
                    'formatted_price' => number_format($product->sale_price ?? $product->price) . 'đ',
                    'brand' => $product->brand->name ?? 'SuperWin',
                    'image' => $product->baseImage ? asset($product->baseImage->url) : asset('/image/sp1.png'),
                    'url' => route('products.show', $product->slug ?? $product->id)
                ];
            });

        return response()->json([
            'products' => $products,
            'keyword' => $query,
            'search_url' => route('search', ['q' => $query])
        ]);
    }

    public function hotKeywords()
    {
        $keywords = [
            'máy bơm nước',
            'máy bơm chìm', 
            'quạt công nghiệp',
            'quạt thông gió',
            'máy bơm tăng áp',
            'quạt hút gió',
            'máy bơm nước thải',
            'quạt làm mát'
        ];

        return response()->json($keywords);
    }

    private function applyPriceFilter($query, $priceRange)
    {
        switch ($priceRange) {
            case '0-1000000':
                $query->where(function($q) {
                    $q->where('sale_price', '<', 1000000)->orWhere(function($subQ) {
                        $subQ->whereNull('sale_price')->where('price', '<', 1000000);
                    });
                });
                break;
            case '1000000-3000000':
                $query->where(function($q) {
                    $q->whereBetween('sale_price', [1000000, 3000000])->orWhere(function($subQ) {
                        $subQ->whereNull('sale_price')->whereBetween('price', [1000000, 3000000]);
                    });
                });
                break;
            case '3000000-5000000':
                $query->where(function($q) {
                    $q->whereBetween('sale_price', [3000000, 5000000])->orWhere(function($subQ) {
                        $subQ->whereNull('sale_price')->whereBetween('price', [3000000, 5000000]);
                    });
                });
                break;
            case '5000000-10000000':
                $query->where(function($q) {
                    $q->whereBetween('sale_price', [5000000, 10000000])->orWhere(function($subQ) {
                        $subQ->whereNull('sale_price')->whereBetween('price', [5000000, 10000000]);
                    });
                });
                break;
            case '10000000+':
                $query->where(function($q) {
                    $q->where('sale_price', '>', 10000000)->orWhere(function($subQ) {
                        $subQ->whereNull('sale_price')->where('price', '>', 10000000);
                    });
                });
                break;
        }
    }

    private function applyAdditionalFilter($query, $filter)
    {
        switch ($filter) {
            case 'sale':
                $query->where('is_sale', true);
                break;
            case 'featured':
                $query->where('is_featured', true);
                break;
        }
    }

    private function applySorting($query, $sortBy)
    {
        switch ($sortBy) {
            case 'price_low':
                $query->orderByRaw('COALESCE(sale_price, price) ASC');
                break;
            case 'price_high':
                $query->orderByRaw('COALESCE(sale_price, price) DESC');
                break;
            case 'name':
                $query->orderBy('name', 'ASC');
                break;
            case 'bestseller':
                $query->orderBy('sold_count', 'DESC');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'DESC');
                break;
        }
    }

    private function getSuggestedProducts($searchQuery, $excludeIds = [])
    {
        $keywords = $this->extractKeywords($searchQuery);
        
        $query = Product::with(['baseImage', 'brand'])
            ->where('status', true)
            ->whereNotIn('id', $excludeIds);
            
        if (!empty($keywords)) {
            $query->where(function($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->where(function($subQuery) use ($keyword) {
                        $subQuery->where('name', 'like', "%{$keyword}%")
                                ->orWhereHas('category', function($categoryQuery) use ($keyword) {
                                    $categoryQuery->where('name', 'like', "%{$keyword}%");
                                });
                    });
                }
            });
        }
        
        return $query->inRandomOrder()->limit(10)->get();
    }

    public function hotSuggestions(Request $request)
    {
        $query = trim($request->get('q', ''));
        
        // Get regular search suggestions (existing products)
        $productSuggestions = $this->getProductSuggestions($query);
        
        // Get Hot Search data
        $hotSearchData = $this->getHotSearchSuggestions($query);
        
        return response()->json([
            'success' => true,
            'query' => $query,
            'suggestions' => [
                'products' => $productSuggestions,
                'hot_categories' => $hotSearchData['categories'],
                'hot_brands' => $hotSearchData['brands'],
                'hot_products' => $hotSearchData['products'],
                'hot_keywords' => $hotSearchData['keywords']
            ]
        ]);
    }
    
    private function getProductSuggestions($query, $limit = 5)
    {
        if (empty($query)) {
            return [];
        }
        
        $keywords = $this->extractKeywords($query);
        
        $products = Product::with(['baseImage', 'category', 'brand'])
            ->where('status', true);
            
        if (!empty($keywords)) {
            $products->where(function($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->where(function($subQuery) use ($keyword) {
                        $subQuery->where('name', 'like', "%{$keyword}%")
                                ->orWhere('sku', 'like', "%{$keyword}%");
                    });
                }
            });
        }
        
        return $products->limit($limit)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'price' => $product->price,
                    'sale_price' => $product->sale_price,
                    'image' => $product->baseImage?->url ? asset($product->baseImage->url) : asset('/image/sp1.png'),
                    'category' => $product->category?->name,
                    'brand' => $product->brand?->name,
                    'url' => route('products.show', $product->slug ?? $product->id)
                ];
            });
    }
    
    private function getHotSearchSuggestions($query)
    {
        // Get active Hot Search entries
        $hotSearches = HotSearch::with(['items.product.baseImage', 'items.brand', 'items.category'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('click_count', 'desc')
            ->get();
            
        $categories = [];
        $brands = [];
        $products = [];
        $keywords = [];
        
        foreach ($hotSearches as $hotSearch) {
            switch ($hotSearch->type) {
                case HotSearch::TYPE_CATEGORY:
                    $item = $hotSearch->items->first();
                    if ($item && $item->category) {
                        $categories[] = [
                            'id' => $item->category->id,
                            'name' => $item->category->name,
                            'image' => $hotSearch->display_image,
                            'url' => route('categories.show', $item->category->id),
                            'hot_search_id' => $hotSearch->id
                        ];
                    }
                    break;
                    
                case HotSearch::TYPE_BRAND:
                    $item = $hotSearch->items->first();
                    if ($item && $item->brand) {
                        $brands[] = [
                            'id' => $item->brand->id,
                            'name' => $item->brand->name,
                            'image' => $hotSearch->display_image,
                            'url' => route('search', ['brand_id' => $item->brand->id]),
                            'hot_search_id' => $hotSearch->id
                        ];
                    }
                    break;
                    
                case HotSearch::TYPE_PRODUCT:
                    $item = $hotSearch->items->first();
                    if ($item && $item->product) {
                        $products[] = [
                            'id' => $item->product->id,
                            'name' => $item->product->name,
                            'price' => $item->product->price,
                            'sale_price' => $item->product->sale_price,
                            'image' => $hotSearch->display_image,
                            'url' => route('products.show', $item->product->slug ?? $item->product->id),
                            'hot_search_id' => $hotSearch->id
                        ];
                    }
                    break;
                    
                case HotSearch::TYPE_KEYWORD:
                    $keywords[] = [
                        'keyword' => $hotSearch->keyword,
                        'title' => $hotSearch->display_title,
                        'image' => $hotSearch->display_image,
                        'url' => route('search', ['q' => $hotSearch->keyword]),
                        'hot_search_id' => $hotSearch->id
                    ];
                    break;
            }
        }
        
        return [
            'categories' => array_slice($categories, 0, 4),
            'brands' => array_slice($brands, 0, 4),
            'products' => array_slice($products, 0, 6),
            'keywords' => array_slice($keywords, 0, 5)
        ];
    }
}