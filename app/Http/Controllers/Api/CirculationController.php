<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\ReadingHistory;
use App\Models\Reservation;
use App\Models\SavedBook;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CirculationController extends Controller
{
    /**
     * Reserve a book for patron pickup
     * POST /api/books/{id}/reserve
     */
    public function reserve(Request $request, string|int $id): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['message' => 'សូមចូលប្រើប្រាស់គណនីជាមុនសិន'], 401);
        }

        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'រកមិនឃើញសៀវភៅនេះឡើយ'], 404);
        }

        if ($book->available_copies <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'សៀវភៅនេះមានគេខ្ចីអស់ពីស្តុកហើយ (០ ក្បាល) តែលោកអ្នកអាចបើកមើលជា PDF បានធម្មតា!',
            ], 422);
        }

        // Check if user already has an active reservation
        $existing = Reservation::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['Pending', 'Approved'])
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'លោកអ្នកបានកក់សៀវភៅនេះរួចហើយ (លេខកូដ: ' . $existing->reservation_code . ')',
                'reservation' => $existing
            ], 400);
        }

        // Create reservation
        $reservation = Reservation::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'reservation_date' => now(),
            'pickup_deadline' => now()->addDays(3),
            'status' => 'Pending',
            'notes' => 'Reserved via Android Mobile Application',
        ]);

        // Notify Admin / Librarian
        AdminNotification::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'reservation_id' => $reservation->id,
            'type' => 'reservation_request',
            'recipient_role' => 'admin',
            'title' => 'សំណើកក់សៀវភៅថ្មី',
            'message' => "សិស្ស {$user->name} បានកក់សៀវភៅ \"{$book->title}\" តាមរយៈ Android App។",
            'action_url' => route('reservations.index'),
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'បានកក់សៀវភៅដោយជោគជ័យ! បណ្ណាល័យនឹងពិនិត្យសំណើរបស់អ្នក។',
            'reservation' => [
                'id' => $reservation->id,
                'code' => $reservation->reservation_code,
                'status' => $reservation->status,
                'date' => $reservation->reservation_date->format('Y-m-d'),
                'pickup_deadline' => $reservation->pickup_deadline ? $reservation->pickup_deadline->format('Y-m-d') : null,
                'book_title' => $book->title,
            ]
        ]);
    }

    /**
     * Retrieve user's reservations
     * GET /api/user/reservations
     */
    public function reservations(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['message' => 'សូមចូលប្រើប្រាស់ជាមុនសិន'], 401);
        }

        $list = Reservation::with('book')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn($r) => [
                'id' => $r->id,
                'code' => $r->reservation_code,
                'status' => $r->status,
                'date' => $r->reservation_date ? $r->reservation_date->format('Y-m-d') : '',
                'pickup_deadline' => $r->pickup_deadline ? $r->pickup_deadline->format('Y-m-d') : '',
                'book_id' => $r->book_id,
                'book_title' => $r->book ? $r->book->title : 'Unknown Book',
                'book_author' => $r->book ? $r->book->author : '',
                'book_cover' => $r->book ? $this->formatCoverUrl($r->book->cover_image, $request) : null,
                'location_shelf' => $r->book ? ($r->book->location_shelf ?? 'Shelf A-1') : '',
                'notes' => (string) ($r->notes ?? ''),
            ]);

        return response()->json($list);
    }

    /**
     * Retrieve user's physical book loans (Borrowed, Overdue, Returned, Lost)
     * GET /api/user/loans
     */
    public function loans(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['message' => 'សូមចូលប្រើប្រាស់ជាមុនសិន'], 401);
        }

        $borrows = Borrow::with('book.category')
            ->where('user_id', $user->id)
            ->orderByDesc('borrow_date')
            ->orderByDesc('id')
            ->get()
            ->map(function (Borrow $b) use ($request) {
                $daysOverdue = $b->daysOverdue();
                $unpaidAmount = $b->unpaidAmount();
                $effectiveStatus = $daysOverdue > 0 ? 'Overdue' : (string) $b->status;
                $displayFine = $unpaidAmount > 0 ? $unpaidAmount : max(0.0, (float) $b->fine_amount);

                return [
                    'id' => (int) $b->id,
                    'book_id' => (int) $b->book_id,
                    'book_title' => (string) ($b->book?->title ?? 'Unknown Book'),
                    'book_author' => (string) ($b->book?->author ?? ''),
                    'book_cover' => $b->book ? $this->formatCoverUrl($b->book->cover_image, $request) : null,
                    'location_shelf' => (string) ($b->book?->location_shelf ?? 'Shelf A-1'),
                    'borrow_date' => $b->borrow_date ? $b->borrow_date->format('Y-m-d') : '',
                    'due_date' => $b->due_date ? $b->due_date->format('Y-m-d') : '',
                    'return_date' => $b->return_date ? $b->return_date->format('Y-m-d') : '',
                    'status' => $effectiveStatus,
                    'days_overdue' => $daysOverdue,
                    'fine_amount' => round($displayFine, 2),
                    'unpaid_amount' => round($unpaidAmount, 2),
                    'fine_paid' => (bool) ($b->fine_paid && $unpaidAmount == 0.0),
                    'fine_waived' => (bool) $b->fine_waived,
                    'notes' => (string) ($b->notes ?? ''),
                ];
            });

        return response()->json($borrows);
    }

    /**
     * Cancel reservation
     * POST /api/user/reservations/{id}/cancel
     */
    public function cancelReservation(Request $request, string|int $id): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['message' => 'សូមចូលប្រើប្រាស់ជាមុនសិន'], 401);
        }

        $reservation = Reservation::with('book')->where('user_id', $user->id)->where('id', $id)->first();
        if (!$reservation) {
            return response()->json(['message' => 'រកមិនឃើញការកក់នេះឡើយ'], 404);
        }

        if ($reservation->status === 'Fulfilled') {
            return response()->json(['message' => 'មិនអាចបោះបង់ការកក់ដែលបានទទួលសៀវភៅរួចហើយបានទេ'], 400);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($reservation, $user) {
            $wasApproved = $reservation->status === 'Approved';
            $reservation->status = 'Cancelled';
            $reservation->save();

            if ($wasApproved && $reservation->book) {
                $reservation->book->increment('available_copies');
            }

            AdminNotification::create([
                'user_id' => $user->id,
                'book_id' => $reservation->book_id,
                'reservation_id' => $reservation->id,
                'type' => 'reservation_cancelled',
                'recipient_role' => 'admin',
                'title' => 'សមាជិកបានបោះបង់ការកក់សៀវភៅ',
                'message' => "សមាជិក {$user->name} បានបោះបង់ការកក់សៀវភៅ \"" . ($reservation->book?->title ?? 'Book') . "\" (កូដ៖ {$reservation->reservation_code}) តាមរយៈ Android App។",
                'action_url' => route('reservations.index', ['status' => 'Cancelled']),
                'is_read' => false,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'បានបោះបង់ការកក់សៀវភៅរួចរាល់'
        ]);
    }

    /**
     * Retrieve user's borrowed books and reading history formatted for Android BookModel
     * GET /api/user/borrows
     */
    public function borrows(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json([]);
        }

        $items = collect();

        // 1. Reading History (online PDF reads)
        $histories = $user->readingHistories()
            ->with('book.category')
            ->orderBy('last_read_at', 'desc')
            ->get();

        foreach ($histories as $h) {
            if ($h->book) {
                $book = $h->book;
                $items->push([
                    'id' => (int) $book->id,
                    'title' => (string) $book->title,
                    'author' => (string) $book->author,
                    'isbn' => (string) ($book->isbn ?? ''),
                    'category' => (string) ($book->category?->name ?? $book->subcategory ?? 'ទូទៅ'),
                    'category_name' => (string) ($book->category?->name ?? $book->subcategory ?? 'ទូទៅ'),
                    'cover' => $this->formatCoverUrl($book->cover_image, $request),
                    'cover_image' => $this->formatCoverUrl($book->cover_image, $request),
                    'cover_url' => $this->formatCoverUrl($book->cover_image, $request),
                    'pdf' => $this->formatPdfUrl($book->pdf_file, $request),
                    'pdf_file' => $this->formatPdfUrl($book->pdf_file, $request),
                    'pdf_url' => $this->formatPdfUrl($book->pdf_file, $request),
                    'description' => (string) ($book->description ?? ''),
                    'status' => 'បានអាន (Online)',
                    'borrow_date' => $h->last_read_at ? $h->last_read_at->format('Y-m-d') : '',
                    'due_date' => '',
                    'is_overdue' => false,
                    'is_saved' => $book->isSavedBy($user),
                ]);
            }
        }

        // 2. Physical Borrows (library circulation)
        $borrows = Borrow::with('book.category')
            ->where('user_id', $user->id)
            ->orderBy('borrow_date', 'desc')
            ->get();

        foreach ($borrows as $b) {
            if ($b->book && !$items->contains('id', $b->book->id)) {
                $book = $b->book;
                $items->push([
                    'id' => (int) $book->id,
                    'borrow_id' => (int) $b->id,
                    'title' => (string) $book->title,
                    'author' => (string) $book->author,
                    'isbn' => (string) ($book->isbn ?? ''),
                    'category' => (string) ($book->category?->name ?? $book->subcategory ?? 'ទូទៅ'),
                    'category_name' => (string) ($book->category?->name ?? $book->subcategory ?? 'ទូទៅ'),
                    'cover' => $this->formatCoverUrl($book->cover_image, $request),
                    'cover_image' => $this->formatCoverUrl($book->cover_image, $request),
                    'cover_url' => $this->formatCoverUrl($book->cover_image, $request),
                    'pdf' => $this->formatPdfUrl($book->pdf_file, $request),
                    'pdf_file' => $this->formatPdfUrl($book->pdf_file, $request),
                    'pdf_url' => $this->formatPdfUrl($book->pdf_file, $request),
                    'description' => (string) ($book->description ?? ''),
                    'status' => (string) ($b->status === 'Returned' ? 'បានសង' : ($b->status === 'Overdue' ? 'ហួសកំណត់' : 'កំពុងខ្ចី')),
                    'borrow_date' => $b->borrow_date ? $b->borrow_date->format('Y-m-d') : '',
                    'due_date' => $b->due_date ? $b->due_date->format('Y-m-d') : '',
                    'is_overdue' => $b->status === 'Overdue' || ($b->due_date && now()->gt($b->due_date) && !$b->return_date),
                    'is_saved' => $book->isSavedBy($user),
                ]);
            }
        }

        return response()->json($items);
    }

    /**
     * Patron Circulation Dashboard Stats
     * GET /api/user/dashboard
     */
    public function dashboard(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['message' => 'សូមចូលប្រើប្រាស់ជាមុនសិន'], 401);
        }

        $activeBorrows = Borrow::where('user_id', $user->id)->whereIn('status', ['Borrowed', 'Overdue'])->count();
        $activeReservations = Reservation::where('user_id', $user->id)->whereIn('status', ['Pending', 'Approved'])->count();
        $overdueBorrows = Borrow::where('user_id', $user->id)->where('status', 'Overdue')->count();
        $totalBorrowedAllTime = Borrow::where('user_id', $user->id)->count();

        return response()->json([
            'user_name' => $user->name,
            'card_id' => $user->card_id ?? 'LIB-MEM-' . $user->id,
            'active_borrows' => $activeBorrows,
            'active_reservations' => $activeReservations,
            'overdue_count' => $overdueBorrows,
            'total_borrowed' => $totalBorrowedAllTime,
        ]);
    }

    /**
     * Get user saved books
     * GET /api/user/saved-books
     */
    public function savedBooks(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json([
                'success' => true,
                'count' => 0,
                'data' => [],
            ]);
        }

        $saved = $user->savedBookItems()
            ->with('category')
            ->orderBy('saved_books.created_at', 'desc')
            ->get()
            ->map(function ($book) use ($request) {
                $cover = $this->formatCoverUrl($book->cover_image, $request);
                $pdf = $this->formatPdfUrl($book->pdf_file, $request);
                $catName = $book->category?->name ?? $book->subcategory ?? 'ទូទៅ';
                return [
                    'id' => (int) $book->id,
                    'title' => (string) $book->title,
                    'author' => (string) $book->author,
                    'isbn' => (string) ($book->isbn ?? ''),
                    'category' => (string) $catName,
                    'category_name' => (string) $catName,
                    'cover' => $cover,
                    'cover_image' => $cover,
                    'cover_url' => $cover,
                    'pdf' => $pdf,
                    'pdf_file' => $pdf,
                    'pdf_url' => $pdf,
                    'description' => (string) ($book->description ?? ''),
                    'is_saved' => true,
                ];
            });

        if ($request->input('format') === 'array') {
            return response()->json($saved);
        }

        return response()->json([
            'success' => true,
            'count' => $saved->count(),
            'data' => $saved,
        ]);
    }

    /**
     * Toggle save book
     * POST /api/user/saved-books/toggle
     */
    public function toggleSavedBook(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['message' => 'សូមចូលប្រើប្រាស់ជាមុនសិន'], 401);
        }

        $bookId = $request->input('book_id', $request->input('id'));
        $book = Book::find($bookId);
        if (!$book) {
            return response()->json(['message' => 'រកមិនឃើញសៀវភៅនេះឡើយ'], 404);
        }

        $existing = SavedBook::where('user_id', $user->id)->where('book_id', $book->id)->first();
        if ($existing) {
            $existing->delete();
            return response()->json([
                'success' => true,
                'is_saved' => false,
                'message' => 'បានដកចេញពីបញ្ជីរក្សាទុក',
                'book_id' => (int) $book->id,
            ]);
        }

        SavedBook::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);

        return response()->json([
            'success' => true,
            'is_saved' => true,
            'message' => 'បានរក្សាទុកក្នុងបញ្ជីជោគជ័យ',
            'book_id' => (int) $book->id,
        ]);
    }

    /**
     * Get user reading history
     * GET /api/user/history
     */
    public function readingHistory(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json([
                'success' => true,
                'count' => 0,
                'data' => [],
            ]);
        }

        $histories = $user->readingHistories()
            ->with('book.category')
            ->orderBy('last_read_at', 'desc')
            ->get()
            ->map(function ($h) use ($request) {
                return [
                    'id' => (int) $h->id,
                    'book_id' => (int) $h->book_id,
                    'title' => (string) ($h->book?->title ?? 'Unknown'),
                    'author' => (string) ($h->book?->author ?? ''),
                    'category' => (string) ($h->book?->category?->name ?? $h->book?->subcategory ?? 'ទូទៅ'),
                    'cover_image' => $h->book ? $this->formatCoverUrl($h->book->cover_image, $request) : null,
                    'cover_url' => $h->book ? $this->formatCoverUrl($h->book->cover_image, $request) : null,
                    'pdf_url' => $h->book ? $this->formatPdfUrl($h->book->pdf_file, $request) : null,
                    'read_count' => (int) $h->read_count,
                    'status' => (string) ($h->status ?? 'Reading'),
                    'last_read_at' => $h->last_read_at ? $h->last_read_at->diffForHumans() : 'ថ្មីៗនេះ',
                ];
            });

        return response()->json([
            'success' => true,
            'count' => $histories->count(),
            'data' => $histories,
        ]);
    }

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

    private function formatCoverUrl(?string $cover, ?Request $request = null): string
    {
        $baseUrl = $request ? $request->getSchemeAndHttpHost() : config('app.url');
        if (empty($cover)) {
            return rtrim($baseUrl, '/') . '/uploads/covers/bundle_homework.jpg';
        }
        if (str_starts_with($cover, 'http://') || str_starts_with($cover, 'https://')) {
            return $cover;
        }
        $clean = ltrim($cover, '/');
        if (file_exists(public_path($clean))) {
            return rtrim($baseUrl, '/') . '/' . $clean;
        }
        if (file_exists(public_path('storage/' . $clean))) {
            return rtrim($baseUrl, '/') . '/storage/' . $clean;
        }
        return rtrim($baseUrl, '/') . '/' . $clean;
    }

    private function formatPdfUrl(?string $pdf, ?Request $request = null): ?string
    {
        if (empty($pdf)) return null;
        if (str_starts_with($pdf, 'http://') || str_starts_with($pdf, 'https://')) {
            return $pdf;
        }
        $baseUrl = $request ? $request->getSchemeAndHttpHost() : config('app.url');
        $clean = ltrim($pdf, '/');
        if (file_exists(public_path($clean))) {
            return rtrim($baseUrl, '/') . '/' . $clean;
        }
        if (file_exists(public_path('storage/' . $clean))) {
            return rtrim($baseUrl, '/') . '/storage/' . $clean;
        }
        return rtrim($baseUrl, '/') . '/' . $clean;
    }
}
