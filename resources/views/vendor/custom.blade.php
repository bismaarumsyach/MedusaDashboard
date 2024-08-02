<style>
 nav[role="navigation"] {
    font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif !important;
    background-color: #f9fafb !important;
    padding: 10px !important;
    border-radius: 8px !important;
}

nav[role="navigation"] .flex {
    display: flex !important;
    gap: 5px !important;
}

nav[role="navigation"] .flex-1 {
    flex: 1 !important;
}

nav[role="navigation"] .items-center {
    align-items: center !important;
}

nav[role="navigation"] .justify-between {
    justify-content: space-between !important;
}

nav[role="navigation"] a, nav[role="navigation"] span {
    padding: 8px 12px !important;
    margin: 0 2px !important;
    border-radius: 4px !important;
    text-decoration: none !important;
    transition: background-color 0.3s ease !important;
}

nav[role="navigation"] .cursor-not-allowed {
    cursor: not-allowed !important;
    background-color: #e5e7eb !important;
    color: #9ca3af !important;
}

nav[role="navigation"] a:hover, nav[role="navigation"] a:focus {
    background-color: #e2e8f0 !important;
}

nav[role="navigation"] .bg-white {
    background-color: #ffffff !important;
}

nav[role="navigation"] .text-gray-500 {
    color: #6b7280 !important;
}

nav[role="navigation"] .text-gray-700 {
    color: #374151 !important;
}

nav[role="navigation"] .border-gray-300 {
    border-color: #d1d5db !important;
}

nav[role="navigation"] .hover\\:bg-gray-100:hover {
    background-color: #f3f4f6 !important;
}


nav[role="navigation"] .focus\\:ring:focus {
    box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.5) !important;
}

nav[role="navigation"] .relative {
    position: relative !important;
}

nav[role="navigation"] .inline-flex {
    display: inline-flex !important;
    align-items: center !important;
}

nav[role="navigation"] .justify-between {
    justify-content: space-between !important;
}

nav[role="navigation"] .rounded-md {
    border-radius: 4px !important;
}

nav[role="navigation"] .z-0 {
    z-index: 0 !important;
}

nav[role="navigation"] .shadow-sm {
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
}

nav[role="navigation"] .text-sm {
    font-size: 0.875rem !important;
}

nav[role="navigation"] .font-medium {
    font-weight: 500 !important;
}

nav[role="navigation"] .hidden {
    display: none !important;
}

@media (min-width: 640px) {
    nav[role="navigation"] .sm\\:hidden {
        display: none !important;
    }
    nav[role="navigation"] .sm\\:flex {
        display: flex !important;
    }
    nav[role="navigation"] .sm\\:flex-1 {
        flex: 1 !important;
    }
    nav[role="navigation"] .sm\\:items-center {
        align-items: center !important;
    }
    nav[role="navigation"] .sm\\:justify-between {
        justify-content: space-between !important;
    }
}

   
</style>

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
        <div class="sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <!-- Results Information -->
            <div>
                <p class="text-sm text-gray-700">
                    Showing <span class="font-medium">{{ $paginator->firstItem() }}</span> to <span class="font-medium">{{ $paginator->lastItem() }}</span> of <span class="font-medium">{{ $paginator->total() }}</span> results
                </p>
            </div>

            <!-- Pagination Controls -->
            <div>
                <span class="hidden relative z-0 inline-flex shadow-sm rounded-md">

                    <!-- Pagination Links -->
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span aria-disabled="true" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-not-allowed">
                                {{ $element }}
                            </span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 focus:outline-none focus:ring ring-gray-300" aria-label="Go to page {{ $page }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </span>
            </div>
        </div>

        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-not-allowed rounded-md">
                    « Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 focus:outline-none focus:ring ring-gray-300">
                    « Previous
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 focus:outline-none focus:ring ring-gray-300">
                    Next »
                </a>
            @else
                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-not-allowed rounded-md">
                    Next »
                </span>
            @endif
        </div>

    </nav>
@endif
