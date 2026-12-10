<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\ReadingHistory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    /**
     * Display a listing of books, with category filtering, search, or saved books.
     * GET /api/books?category=...&query=...
     */
    public function index(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        $categoryInput = $request->input('category');

        // Check if requesting saved books for current user
        if ($categoryInput && strtolower(trim($categoryInput)) === 'saved') {
            return $this->getSavedBooksResponse($user, $request);
        }

        $query = Book::with('category');

        // Filter by category name, slug, subcategory, or subject
        if ($request->filled('category')) {
            $cat = trim($categoryInput);
            if (!in_array(strtoupper($cat), ['ALL', 'ទាំងអស់', 'ទូទៅ', ''])) {
                $query->where(function ($q) use ($cat) {
                    $q->whereHas('category', function ($sub) use ($cat) {
                        $sub->where('name', 'LIKE', "%{$cat}%")
                            ->orWhere('slug', 'LIKE', "%{$cat}%");
                    })
                    ->orWhere('subcategory', 'LIKE', "%{$cat}%")
                    ->orWhere('subject', 'LIKE', "%{$cat}%");

                    if (is_numeric($cat)) {
                        $q->orWhere('category_id', (int) $cat);
                    }
                });
            }
        }

        // Filter by academic year (1-4 or 'general')
        if ($request->filled('academic_year')) {
            $yearParam = trim((string) $request->input('academic_year'));
            if (strtolower($yearParam) === 'general') {
                $query->where(function ($q) {
                    $q->whereNull('target_academic_year')
                      ->orWhere('recommended_major', 'LIKE', '%ទូទៅ%')
                      ->orWhere('recommended_major', 'LIKE', '%General%')
                      ->orWhere('education_level', 'LIKE', '%ទូទៅ%');
                });
            } elseif (is_numeric($yearParam)) {
                $query->where('target_academic_year', (int) $yearParam);
            }
        }

        // Filter by search query
        $searchTerm = trim($request->input('query', $request->input('q', $request->input('search', ''))));
        if ($searchTerm !== '') {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('author', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('isbn', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('subject', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%");
            });
        }

        $books = $query->orderByDesc('id')->get();

        $formatted = $books->map(fn($book) => $this->formatBook($book, $request, $user));

        return response()->json($formatted);
    }

    /**
     * Dedicated search endpoint for Retrofit: searchBooks(query)
     * GET /api/books/search?query=...
     */
    public function search(Request $request): JsonResponse
    {
        return $this->index($request);
    }

    /**
     * Smart Academic Year & General Recommendations for Students
     * GET /api/books/recommended?year=auto|general|1|2|3|4
     */
    public function recommended(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        $yearFilter = strtolower(trim((string) $request->input('year', 'auto')));

        $books = collect();
        $sectionTitle = 'សៀវភៅណែនាំសម្រាប់និស្សិត (តាមឆ្នាំសិក្សា និងទូទៅ)';

        if ($yearFilter === 'general') {
            $sectionTitle = 'សៀវភៅណែនាំទូទៅ និងចំណេះដឹងសកល';
            $books = Book::with('category')
                ->where(function ($q) {
                    $q->whereNull('target_academic_year')
                      ->orWhere('recommended_major', 'LIKE', '%ទូទៅ%')
                      ->orWhere('recommended_major', 'LIKE', '%General%')
                      ->orWhere('education_level', 'LIKE', '%ទូទៅ%');
                })
                ->orderByDesc('views_count')
                ->orderByDesc('id')
                ->take(12)
                ->get();
        } elseif (in_array($yearFilter, ['1', '2', '3', '4'], true)) {
            $yr = (int) $yearFilter;
            $khmerYears = [1 => 'ឆ្នាំទី ១', 2 => 'ឆ្នាំទី ២', 3 => 'ឆ្នាំទី ៣', 4 => 'ឆ្នាំទី ៤'];
            $sectionTitle = 'សៀវភៅណែនាំសម្រាប់និស្សិត ' . $khmerYears[$yr];
            $books = Book::with('category')
                ->where('target_academic_year', $yr)
                ->orderByDesc('views_count')
                ->orderByDesc('id')
                ->take(12)
                ->get();
        } else {
            // Auto smart mode (mirrors DashboardController)
            $majorKeywords = [];
            if ($user && !empty(trim((string) ($user->major ?? '')))) {
                $majorStr = trim((string) $user->major);
                if (preg_match('/^([^(]+)(?:\(([^)]+)\))?/', $majorStr, $matches)) {
                    if (!empty(trim($matches[1] ?? ''))) $majorKeywords[] = trim($matches[1]);
                    if (!empty(trim($matches[2] ?? ''))) $majorKeywords[] = trim($matches[2]);
                }
                $majorKeywords[] = $majorStr;
                $majorKeywords = array_values(array_unique(array_filter($majorKeywords)));
            }

            if ($user && $user->isStudent() && $user->academic_year) {
                $targetYear = (int) $user->academic_year;
                $sectionTitle = 'សៀវភៅណែនាំសម្រាប់និស្សិត ' . $user->academic_year_label;

                if (!empty($majorKeywords)) {
                    $books = Book::with('category')
                        ->where('target_academic_year', $targetYear)
                        ->where(function ($q) use ($majorKeywords) {
                            foreach ($majorKeywords as $kw) {
                                $q->orWhere('recommended_major', 'LIKE', "%{$kw}%")
                                  ->orWhere('subject', 'LIKE', "%{$kw}%");
                            }
                        })
                        ->orderByDesc('views_count')
                        ->take(8)
                        ->get();
                } else {
                    $books = Book::with('category')
                        ->where('target_academic_year', $targetYear)
                        ->orderByDesc('views_count')
                        ->take(8)
                        ->get();
                }

                if ($books->count() < 5 && !empty($majorKeywords)) {
                    $extra = Book::with('category')
                        ->whereNotIn('id', $books->pluck('id'))
                        ->where(function ($q) use ($majorKeywords) {
                            foreach ($majorKeywords as $kw) {
                                $q->orWhere('recommended_major', 'LIKE', "%{$kw}%")
                                  ->orWhere('subject', 'LIKE', "%{$kw}%");
                            }
                        })
                        ->orderByDesc('views_count')
                        ->take(8 - $books->count())
                        ->get();
                    $books = $books->merge($extra);
                }
            }

            if ($books->count() < 8) {
                $existingIds = $books->pluck('id')->all();
                $generalFill = Book::with('category')
                    ->when(!empty($existingIds), fn($q) => $q->whereNotIn('id', $existingIds))
                    ->where(function ($q) {
                        $q->whereNotNull('target_academic_year')
                          ->orWhere('recommended_major', 'LIKE', '%ទូទៅ%')
                          ->orWhere('recommended_major', 'LIKE', '%General%')
                          ->orWhere('education_level', 'LIKE', '%បរិញ្ញាបត្រ%')
                          ->orWhere('education_level', 'LIKE', '%ទូទៅ%');
                    })
                    ->orderByDesc('views_count')
                    ->orderByDesc('id')
                    ->take(10 - $books->count())
                    ->get();
                $books = $books->merge($generalFill);
            }
        }

        return response()->json([
            'success' => true,
            'title' => $sectionTitle,
            'user_academic_year' => $user && $user->academic_year ? (int) $user->academic_year : null,
            'user_major' => $user ? (string) ($user->major ?? '') : '',
            'books' => $books->map(fn($book) => $this->formatBook($book, $request, $user))->values(),
        ]);
    }

    /**
     * Display the specified book detail.
     * GET /api/books/{id}
     */
    public function show(Request $request, string|int $id): JsonResponse
    {
        $book = Book::with('category')->find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Book not found',
            ], 404);
        }

        // Increment view count safely
        $book->increment('views_count');

        $user = $this->resolveUser($request);

        // Record reading history if user is resolved
        if ($user) {
            $this->logReadingEvent($user->id, $book->id);
        }

        return response()->json($this->formatBook($book, $request, $user));
    }

    /**
     * Record reading progress or event from Android PDF Reader
     * POST /api/books/{id}/read
     */
    public function recordRead(Request $request, string|int $id): JsonResponse
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $book->increment('views_count');

        $user = $this->resolveUser($request);
        if ($user) {
            $this->logReadingEvent($user->id, $book->id);
        }

        return response()->json([
            'success' => true,
            'message' => 'បានកត់ត្រាការអានដោយជោគជ័យ',
            'book_id' => $book->id,
            'views_count' => $book->views_count,
        ]);
    }

    /**
     * Track PDF download event from Android App
     * POST /api/books/{id}/download
     */
    public function recordDownload(Request $request, string|int $id): JsonResponse
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        if (!$book->allow_pdf_download || empty($book->pdf_file)) {
            return response()->json([
                'success' => false,
                'message' => 'សៀវភៅនេះមិនអនុញ្ញាតឱ្យទាញយកទេ។',
            ], 403);
        }

        $book->increment('downloads_count');
        $book->refresh();

        return response()->json([
            'success' => true,
            'message' => 'បានកត់ត្រាការទាញយកដោយជោគជ័យ',
            'book_id' => $book->id,
            'downloads_count' => $book->downloads_count,
        ]);
    }

    /**
     * Log reading event to MySQL reading_histories
     */
    private function logReadingEvent(int $userId, int $bookId): void
    {
        $history = ReadingHistory::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->first();

        if ($history) {
            $history->last_read_at = now();
            $history->read_count = ($history->read_count ?? 0) + 1;
            $history->status = 'reading';
            $history->save();
        } else {
            ReadingHistory::create([
                'user_id' => $userId,
                'book_id' => $bookId,
                'last_read_at' => now(),
                'read_count' => 1,
                'status' => 'reading',
            ]);
        }
    }

    /**
     * Return saved books list for user in BookModel format
     */
    private function getSavedBooksResponse(?User $user, Request $request): JsonResponse
    {
        if (!$user) {
            return response()->json([]);
        }

        $savedBooks = $user->savedBookItems()
            ->with('category')
            ->orderBy('saved_books.created_at', 'desc')
            ->get();

        $formatted = $savedBooks->map(fn($book) => $this->formatBook($book, $request, $user));

        return response()->json($formatted);
    }

    /**
     * Normalize and format Book data for Android Gson Model
     */
    public function formatBook(Book $book, ?Request $request = null, ?User $user = null): array
    {
        $coverUrl = $this->formatAssetUrl($book->cover_image, $request, true);
        $pdfUrl = $this->formatAssetUrl($book->pdf_file, $request, false);

        $categoryName = $book->category ? $book->category->name : ($book->subcategory ?? 'ទូទៅ');

        $isSaved = false;
        $activeReservation = null;
        if ($user) {
            $isSaved = $book->isSavedBy($user);
            $activeReservation = \App\Models\Reservation::where('user_id', $user->id)
                ->where('book_id', $book->id)
                ->whereIn('status', ['Pending', 'Approved'])
                ->first();
        }

        return [
            'id' => (int) $book->id,
            'title' => (string) $book->title,
            'author' => (string) $book->author,
            'isbn' => (string) ($book->isbn ?? ''),
            'category' => (string) $categoryName,
            'category_name' => (string) $categoryName,
            'cover' => $coverUrl,
            'cover_image' => $coverUrl,
            'cover_url' => $coverUrl,
            'pdf' => $pdfUrl,
            'pdf_file' => $pdfUrl,
            'pdf_url' => $pdfUrl,
            'description' => (string) ($book->description ?? ''),
            'published_year' => $book->published_year ? (int) $book->published_year : null,
            'views_count' => (int) ($book->views_count ?? 0),
            'downloads_count' => (int) ($book->downloads_count ?? 0),
            'available_copies' => (int) ($book->available_copies ?? 0),
            'total_copies' => (int) ($book->total_copies ?? 1),
            'location_shelf' => (string) ($book->location_shelf ?? 'Shelf A-1'),
            'allow_pdf_download' => (bool) ($book->allow_pdf_download ?? true),
            'is_featured' => (bool) ($book->is_featured ?? false),
            'target_academic_year' => $book->target_academic_year ? (int) $book->target_academic_year : null,
            'recommended_major' => (string) ($book->recommended_major ?? ''),
            'education_level' => (string) ($book->education_level ?? ''),
            'subject' => (string) ($book->subject ?? ''),
            'is_saved' => (bool) $isSaved,
            'is_reserved' => (bool) $activeReservation,
            'reservation_code' => $activeReservation ? (string) $activeReservation->reservation_code : null,
            'reservation_status' => $activeReservation ? (string) $activeReservation->status : null,
        ];
    }

    /**
     * Resolve asset URL with physical path validation and request host detection
     */
    public function formatAssetUrl(?string $path, ?Request $request = null, bool $isCover = true): ?string
    {
        $baseUrl = $request ? $request->getSchemeAndHttpHost() : config('app.url');

        if (empty($path)) {
            if ($isCover) {
                return rtrim($baseUrl, '/') . '/uploads/covers/bundle_homework.jpg';
            }
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $clean = ltrim($path, '/');

        // Direct in public (e.g. uploads/covers/... or uploads/pdfs/...)
        if (file_exists(public_path($clean))) {
            return rtrim($baseUrl, '/') . '/' . $clean;
        }

        // Storage linked (public/storage/...)
        if (file_exists(public_path('storage/' . $clean))) {
            return rtrim($baseUrl, '/') . '/storage/' . $clean;
        }

        if (str_starts_with($clean, 'storage/')) {
            return rtrim($baseUrl, '/') . '/' . $clean;
        }

        return rtrim($baseUrl, '/') . '/' . $clean;
    }

    /**
     * Resolve user from Bearer Token, X-User-Id header, or explicit parameter
     */
    public function resolveUser(Request $request): ?User
    {
        $token = $request->bearerToken() ?: $request->input('token');

        if ($token) {
            $user = User::where('remember_token', $token)->first();
            if ($user) return $user;
        }

        if ($request->filled('user_id') && (int) $request->input('user_id') > 0) {
            return User::find((int) $request->input('user_id'));
        }

        if ($request->header('X-User-Id') && (int) $request->header('X-User-Id') > 0) {
            return User::find((int) $request->header('X-User-Id'));
        }

        if ($request->filled('id') && (int) $request->input('id') > 0) {
            return User::find((int) $request->input('id'));
        }

        if ($request->filled('email')) {
            return User::where('email', $request->input('email'))->first();
        }

        return null;
    }
}
