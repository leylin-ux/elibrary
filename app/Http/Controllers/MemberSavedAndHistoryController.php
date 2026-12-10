<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\ReadingHistory;
use App\Models\SavedBook;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MemberSavedAndHistoryController extends Controller
{
    /**
     * Display the member's saved / bookmarked books list.
     * GET /saved-books
     */
    public function savedBooks(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');

        $query = $user->savedBookItems()
            ->with('category')
            ->orderBy('saved_books.created_at', 'desc');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        $savedBooks = $query->paginate(12)->withQueryString();
        $totalSaved = $user->savedBooks()->count();

        return view('books.saved', compact('savedBooks', 'totalSaved', 'search'));
    }

    /**
     * Toggle save/bookmark for a book (Save if not saved, Unsave if already saved).
     * POST /books/{book}/toggle-save
     */
    public function toggleSave(Request $request, Book $book)
    {
        $user = Auth::user();
        $existing = SavedBook::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $isSaved = false;
            $message = __('បានដកសៀវភៅ ":title" ចេញពីបញ្ជីរក្សាទុក!', ['title' => $book->title]);
        } else {
            SavedBook::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
            ]);
            $isSaved = true;
            $message = __('បានរក្សាទុកសៀវភៅ ":title" ទៅក្នុងបញ្ជីអានពេលក្រោយដោយជោគជ័យ!', ['title' => $book->title]);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_saved' => $isSaved,
                'message' => $message,
                'total_saved' => $user->savedBooks()->count(),
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Remove a book from saved list directly.
     * DELETE /books/{book}/unsave
     */
    public function unsave(Request $request, Book $book)
    {
        $user = Auth::user();
        SavedBook::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->delete();

        $message = __('បានដកសៀវភៅ ":title" ចេញពីបញ្ជីរក្សាទុករួចរាល់!', ['title' => $book->title]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_saved' => false,
                'message' => $message,
                'total_saved' => $user->savedBooks()->count(),
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Display member's reading and borrow history.
     * GET /reading-history
     */
    public function readingHistory(Request $request)
    {
        $user = Auth::user();
        $tab = $request->input('tab', 'all'); // 'all', 'reading', 'completed', 'borrows'

        // 1. Digital PDF reading records
        $readingQuery = ReadingHistory::with(['book.category'])
            ->where('user_id', $user->id)
            ->orderBy('last_read_at', 'desc');

        if ($tab === 'reading') {
            $readingQuery->where('status', 'reading');
        } elseif ($tab === 'completed') {
            $readingQuery->where('status', 'completed');
        }

        $readingHistories = $readingQuery->paginate(15)->withQueryString();

        // 2. Physical Borrows history
        $myBorrows = Borrow::with(['book.category'])
            ->where('user_id', $user->id)
            ->orderBy('borrow_date', 'desc')
            ->get();

        $totalReadCount = ReadingHistory::where('user_id', $user->id)->count();
        $totalBorrowCount = $myBorrows->count();
        $readingCount = ReadingHistory::where('user_id', $user->id)->where('status', 'reading')->count();
        $completedCount = ReadingHistory::where('user_id', $user->id)->where('status', 'completed')->count();

        return view('books.history', compact(
            'readingHistories',
            'myBorrows',
            'tab',
            'totalReadCount',
            'totalBorrowCount',
            'readingCount',
            'completedCount'
        ));
    }

    /**
     * Mark a book as completed / finished reading.
     * POST /books/{book}/mark-completed
     */
    public function markCompleted(Request $request, Book $book)
    {
        $user = Auth::user();
        ReadingHistory::updateOrCreate(
            ['user_id' => $user->id, 'book_id' => $book->id],
            [
                'status' => 'completed',
                'last_read_at' => now(),
            ]
        );

        $message = __('បានកំណត់សៀវភៅ ":title" ជា «អានរួចរាល់»!', ['title' => $book->title]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'status' => 'completed',
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Clear a specific reading history item or all history.
     * POST /reading-history/clear
     */
    public function clearHistory(Request $request)
    {
        $user = Auth::user();
        if ($request->filled('book_id')) {
            ReadingHistory::where('user_id', $user->id)
                ->where('book_id', $request->input('book_id'))
                ->delete();
            $message = __('បានលុបប្រវត្តិអានសៀវភៅនេះរួចរាល់!');
        } else {
            ReadingHistory::where('user_id', $user->id)->delete();
            $message = __('បានសម្អាតប្រវត្តិការអានទាំងអស់ដោយជោគជ័យ!');
        }

        return back()->with('success', $message);
    }
}
