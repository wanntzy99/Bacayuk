<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Promo;
use App\Models\Publisher;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Book::query()
            ->with(['category', 'publisher'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('is_active', true);

        $search = trim((string) $request->input('q', ''));
        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        $categorySlug = $request->input('category');
        if ($categorySlug) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        $publisherSlug = $request->input('publisher');
        if ($publisherSlug) {
            $query->whereHas('publisher', fn ($q) => $q->where('slug', $publisherSlug));
        }

        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderByRaw('COALESCE(discount_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(discount_price, price) DESC'),
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count'),
            default => $query->orderByDesc('is_featured')->orderByDesc('created_at'),
        };

        $books = $query->paginate(12)->withQueryString();

        $categories = Category::withCount(['books' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $publishers = Publisher::withCount(['books' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $activePromos = Promo::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('valid_from')->orWhere('valid_from', '<=', now()))
            ->where(fn ($q) => $q->whereNull('valid_until')->orWhere('valid_until', '>=', now()))
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('store.catalog', compact(
            'books',
            'categories',
            'publishers',
            'activePromos',
            'search',
            'categorySlug',
            'publisherSlug',
            'sort'
        ));
    }

    public function show(Book $book): View
    {
        abort_unless($book->is_active || (Auth::check() && Auth::user()->isAdmin()), 404);

        $book->load(['category', 'publisher', 'reviews.user']);
        $avgRating = round((float) ($book->reviews()->avg('rating') ?? 0), 1);
        $reviewCount = $book->reviews()->count();

        $relatedBooks = Book::with(['category', 'publisher'])
            ->withAvg('reviews', 'rating')
            ->where('is_active', true)
            ->where('id', '!=', $book->id)
            ->where('category_id', $book->category_id)
            ->take(4)
            ->get();

        $canReview = false;
        $userReview = null;
        if (Auth::check() && Auth::user()->isCustomer()) {
            $userReview = Review::where('user_id', Auth::id())
                ->where('book_id', $book->id)
                ->first();

            $canReview = Order::where('user_id', Auth::id())
                ->whereIn('status', [Order::STATUS_SHIPPED, Order::STATUS_COMPLETED])
                ->whereHas('items', fn ($q) => $q->where('book_id', $book->id))
                ->exists();
        }

        return view('store.book-detail', compact(
            'book',
            'avgRating',
            'reviewCount',
            'relatedBooks',
            'canReview',
            'userReview'
        ));
    }
}
