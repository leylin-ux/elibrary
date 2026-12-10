@extends('layouts.app')

@section('title', __('Saved Books'))

@section('content')
<div class="space-y-6">

    <!-- Top Header & Search Bar (អក្សរជួរខាងលើ កន្លែងស្វែងរកដាក់នៅក្រោម) -->
    <div class="space-y-4 pb-4 border-b border-slate-200/80">
        <!-- ជួរខាងលើ: ចំណងជើង និងការពិពណ៌នាពេញលេញ -->
        <div class="space-y-1">
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-[#1E3A8A] font-khmer">
                    {{ __('Saved Books') }}
                </h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap shrink-0">
                    {{ $totalSaved }} {{ __('books unit') }}
                </span>
            </div>
            <p class="text-sm text-slate-500 font-khmer">
                {{ __('Save books you are interested in or studying for easy access anytime.') }}
            </p>
        </div>

        <!-- ជួរខាងក្រោម: កន្លែងស្វែងរក -->
        <div class="flex items-center justify-between gap-4">
            <form action="{{ route('books.saved') }}" method="GET" class="w-full sm:max-w-md">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="{{ __('Search saved books...') }}"
                           class="w-full pl-9 pr-9 py-2.5 rounded-xl bg-white text-slate-800 placeholder-slate-400 text-xs sm:text-sm font-medium border border-slate-200 focus:border-[#1E3A8A] focus:ring-1 focus:ring-[#1E3A8A] outline-none shadow-xs transition-colors">
                    @if(request('search'))
                        <a href="{{ route('books.saved') }}" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600" title="{{ __('Clear') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Main Content Area: Standard Book Cards Grid -->
    @if($savedBooks->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3.5 sm:gap-4">
            @foreach($savedBooks as $book)
                <x-book-card :book="$book" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $savedBooks->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-3xl p-12 text-center border border-dashed border-slate-200">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center shadow-inner mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
            </div>
            <h3 class="text-base font-bold text-slate-800 mb-1 font-khmer">
                {{ request('search') ? __('No saved books found matching your search') : __('No saved books yet') }}
            </h3>
            <p class="text-xs sm:text-sm text-slate-400 max-w-md mx-auto mb-5 font-khmer">
                {{ __('When browsing books in the library, click the Bookmark icon to save them for later reading here.') }}
            </p>
            <a href="{{ route('books.index') }}" 
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#1E3A8A] hover:bg-blue-900 text-white text-xs sm:text-sm font-semibold shadow-xs transition-all font-khmer">
                <span>{{ __('Browse Library Books') }}</span> &rarr;
            </a>
        </div>
    @endif

</div>
@endsection
