@extends('layouts.app')

@section('title', __('Reading History'))

@section('content')
<div class="space-y-6">

    <!-- Top Header & Action Row (រៀបចំអក្សរស្អាត ស្ដង់ដារដូចរូបទី ៣) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200/80">
        <div class="space-y-1">
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl font-bold tracking-tight text-[#1E3A8A] font-khmer">
                    {{ __('Reading History') }}
                </h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-[#1E3A8A] border border-blue-200 whitespace-nowrap shrink-0">
                    {{ $totalReadCount }} {{ __('records unit') }}
                </span>
            </div>
            <p class="text-sm text-slate-500 font-khmer">
                {{ __('Track books you have opened online as PDF and circulation loan history directly from the library.') }}
            </p>
        </div>

        <!-- Stats & Quick Actions -->
        <div class="flex items-center gap-2.5 shrink-0">
            @if($readingHistories->isNotEmpty())
                <form action="{{ route('books.history.clear') }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to clear all reading history?') }}')">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:border-rose-300 hover:bg-rose-50 text-slate-600 hover:text-rose-600 text-xs font-semibold shadow-xs transition-colors flex items-center gap-1.5 font-khmer">
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span>{{ __('Clear History') }}</span>
                    </button>
                </form>
            @endif

            <a href="{{ route('books.index') }}" class="px-4 py-2 rounded-xl bg-[#1E3A8A] hover:bg-blue-900 text-white text-xs sm:text-sm font-semibold shadow-xs transition-colors flex items-center gap-1.5 font-khmer">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span>{{ __('Read New Book') }}</span>
            </a>
        </div>
    </div>

    <!-- Filter Tabs Bar -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-slate-200">
        <a href="{{ route('books.history', ['tab' => 'all']) }}" 
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-2 shrink-0 {{ $tab === 'all' ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/20' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/60' }}">
            <span class="inline-flex items-center gap-1.5"><x-icon name="book-open" class="w-4 h-4 shrink-0" /> {{ __('All E-Books History') }}</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $tab === 'all' ? 'bg-white/25 text-white' : 'bg-slate-100 text-slate-600' }}">
                {{ $totalReadCount }}
            </span>
        </a>

        <a href="{{ route('books.history', ['tab' => 'reading']) }}" 
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-2 shrink-0 {{ $tab === 'reading' ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/20' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/60' }}">
            <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="w-4 h-4 shrink-0" /> {{ __('Currently Reading') }}</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $tab === 'reading' ? 'bg-white/25 text-white' : 'bg-amber-100 text-amber-800' }}">
                {{ $readingCount }}
            </span>
        </a>

        <a href="{{ route('books.history', ['tab' => 'completed']) }}" 
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-2 shrink-0 {{ $tab === 'completed' ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/20' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/60' }}">
            <span class="inline-flex items-center gap-1.5"><x-icon name="check-circle" class="w-4 h-4 shrink-0" /> {{ __('Finished Reading') }}</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $tab === 'completed' ? 'bg-white/25 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                {{ $completedCount }}
            </span>
        </a>

        <a href="{{ route('books.history', ['tab' => 'borrows']) }}" 
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-2 shrink-0 {{ $tab === 'borrows' ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/20' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/60' }}">
            <span class="inline-flex items-center gap-1.5"><x-icon name="books" class="w-4 h-4 shrink-0" /> {{ __('Library Loans History') }}</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $tab === 'borrows' ? 'bg-white/25 text-white' : 'bg-blue-100 text-blue-800' }}">
                {{ $totalBorrowCount }}
            </span>
        </a>
    </div>

    @if($tab === 'borrows')
        <!-- Physical Borrows History View -->
        @if($myBorrows->isNotEmpty())
            <div class="bg-white rounded-3xl border border-slate-100 shadow-xs overflow-hidden">
                <div class="divide-y divide-slate-100">
                    @foreach($myBorrows as $borrow)
                        <div class="p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover:bg-slate-50/60 transition-colors">
                            <div class="flex items-center gap-4">
                                <img src="{{ $borrow->book?->cover_image ? asset(ltrim($borrow->book->cover_image, '/')) : 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=150&auto=format&fit=crop&q=80' }}" 
                                     class="w-12 h-16 rounded-xl object-cover ring-1 ring-slate-200 shrink-0 shadow-xs">
                                <div>
                                    <h4 class="font-bold text-slate-900 text-sm">
                                        <a href="{{ $borrow->book ? route('books.show', $borrow->book) : '#' }}" class="hover:text-blue-600">
                                            {{ $borrow->book?->title ?? __('សៀវភៅត្រូវបានលុប') }}
                                        </a>
                                    </h4>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $borrow->book?->author }}</p>
                                    <div class="flex items-center gap-3 mt-1.5 text-xs text-slate-400">
                                        <span class="inline-flex items-center gap-1"><x-icon name="calendar" class="w-3.5 h-3.5 shrink-0" /> {{ __('ថ្ងៃខ្ចី ៖') }} {{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d M Y') }}</span>
                                        <span>&bull;</span>
                                        <span class="inline-flex items-center gap-1"><x-icon name="clock" class="w-3.5 h-3.5 shrink-0" /> {{ __('ថ្ងៃកំណត់សង ៖') }} {{ \Carbon\Carbon::parse($borrow->due_date)->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 self-end sm:self-center">
                                @if($borrow->status === 'Returned')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <x-icon name="check" class="w-3.5 h-3.5 shrink-0" /> {{ __('បានសងរួច') }}
                                    </span>
                                @elseif($borrow->status === 'Overdue')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                        <x-icon name="alert-triangle" class="w-3.5 h-3.5 shrink-0" /> {{ __('ហួសកាលកំណត់') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                        <x-icon name="book-open" class="w-3.5 h-3.5 shrink-0" /> {{ __('កំពុងខ្ចី') }}
                                    </span>
                                @endif

                                @if($borrow->book)
                                    <a href="{{ route('books.show', $borrow->book) }}" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold">
                                        {{ __('ព័ត៌មាន') }} &rarr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-white rounded-3xl p-12 text-center border border-dashed border-slate-200">
                <p class="text-slate-500 text-sm font-semibold">{{ __('មិនទាន់មានប្រវត្តិខ្ចីសៀវភៅនៅឡើយទេ') }}</p>
            </div>
        @endif

    @else
        <!-- Digital Reading History View -->
        @if($readingHistories->isNotEmpty())
            <div class="bg-white rounded-3xl border border-slate-100 shadow-xs overflow-hidden">
                <div class="divide-y divide-slate-100">
                    @foreach($readingHistories as $record)
                        @php
                            $book = $record->book;
                        @endphp
                        @if($book)
                            <div class="p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover:bg-slate-50/60 transition-colors group">
                                <div class="flex items-center gap-4 flex-1 min-w-0">
                                    <div class="relative shrink-0">
                                        <img src="{{ $book->cover_image ? asset(ltrim($book->cover_image, '/')) : 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=150&auto=format&fit=crop&q=80' }}" 
                                             class="w-14 h-18 rounded-xl object-cover ring-1 ring-slate-200 shadow-xs">
                                        @if($record->status === 'completed')
                                            <span class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] shadow-xs" title="{{ __('អានរួចរាល់') }}">
                                                <x-icon name="check" class="w-3 h-3" />
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                                {{ $book->category ? __($book->category->name) : __('General') }}
                                            </span>
                                            @if($record->status === 'completed')
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                    {{ __('អានរួចរាល់') }}
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                                    {{ __('កំពុងអាន') }}
                                                </span>
                                            @endif
                                        </div>

                                        <h4 class="font-bold text-slate-900 text-sm sm:text-base mt-1 truncate group-hover:text-blue-600 transition-colors">
                                            <a href="{{ route('books.show', $book) }}">
                                                {{ $book->title }}
                                            </a>
                                        </h4>

                                        <p class="text-xs text-slate-500 truncate mt-0.5">
                                            {{ __('អ្នកនិពន្ធ ៖') }} <span class="font-medium text-slate-700">{{ $book->author ?: __('មិនបញ្ជាក់') }}</span>
                                        </p>

                                        <div class="flex items-center gap-3 mt-1.5 text-[11px] text-slate-400">
                                            <span class="inline-flex items-center gap-1"><x-icon name="clock" class="w-3.5 h-3.5 shrink-0" /> {{ __('អានចុងក្រោយ ៖') }} <strong class="text-slate-600 font-medium">{{ $record->last_read_at ? $record->last_read_at->diffForHumans() : __('ថ្មីៗ') }}</strong></span>
                                            <span>&bull;</span>
                                            <span class="inline-flex items-center gap-1"><x-icon name="book-open" class="w-3.5 h-3.5 shrink-0" /> {{ __('បើកអានបាន ៖') }} <strong class="text-slate-600 font-medium">{{ $record->read_count }} {{ __('ដង') }}</strong></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex items-center gap-2 self-end sm:self-center shrink-0">
                                    @if($record->status !== 'completed')
                                        <form action="{{ route('books.mark-completed', $book) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" 
                                                    title="{{ __('សម្គាល់ថាបានអានរួច') }}"
                                                    class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 text-xs font-semibold transition-colors flex items-center gap-1">
                                                <x-icon name="check" class="w-3.5 h-3.5 shrink-0" />
                                                <span>{{ __('អានរួច') }}</span>
                                            </button>
                                        </form>
                                    @endif

                                    @if($book->pdf_file)
                                        <a href="{{ route('books.read', $book) }}" 
                                           target="_blank"
                                           class="px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs shadow-blue-600/20 transition-all flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                            <span>{{ __('បន្តអាន PDF') }}</span>
                                        </a>
                                    @endif

                                    <!-- Delete single history record -->
                                    <form action="{{ route('books.history.clear') }}" method="POST" class="m-0" onsubmit="return confirm('{{ __('លុបប្រវត្តិអានសៀវភៅនេះ?') }}')">
                                        @csrf
                                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                                        <button type="submit" 
                                                title="{{ __('លុបចេញពីប្រវត្តិ') }}"
                                                class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-600 flex items-center justify-center transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="p-4 border-t border-slate-100">
                    {{ $readingHistories->links() }}
                </div>
            </div>
        @else
            <!-- Empty Reading History State -->
            <div class="bg-white rounded-3xl p-12 text-center border border-dashed border-slate-200">
                <div class="w-20 h-20 rounded-3xl bg-blue-50 text-blue-600 mx-auto flex items-center justify-center shadow-inner mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-1 font-khmer">
                    {{ __('No reading history yet') }}
                </h3>
                <p class="text-xs sm:text-sm text-slate-400 max-w-md mx-auto mb-6 font-khmer">
                    {{ __('Every time you open and read a PDF in the library, it will be automatically recorded here so you can easily continue reading later.') }}
                </p>
                <a href="{{ route('books.index') }}" 
                   class="inline-flex items-center gap-2 px-6 py-2.5 rounded-2xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-md shadow-blue-600/20 transition-all font-khmer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span>{{ __('Start Reading Books Now') }}</span> &rarr;
                </a>
            </div>
        @endif
    @endif

</div>
@endsection
