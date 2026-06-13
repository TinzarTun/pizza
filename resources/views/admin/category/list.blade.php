@extends('admin.layouts.master')

@section('content')
<main class="flex-1 overflow-y-auto p-4 sm:p-6 md:p-8">
    <!-- Breadcrumb & Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-red-600 transition-colors">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-900 font-medium">Categories List</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Categories Management</h1>
            <p class="text-gray-500 text-sm mt-1">Manage all registered categories</p>
        </div>
        <a href="{{ route('categories.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-all font-medium text-sm shadow-sm">
            <i class="fas fa-plus"></i> New Category
        </a>
    </div>

    <!-- Search Bar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('categories.list') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search category by name or ID..."
                       class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all outline-none">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-black hover:bg-gray-800 text-white rounded-lg transition-all font-medium">
                    <i class="fas fa-search"></i> Search
                </button>
                @if(request('search'))
                <a href="{{ route('categories.list') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-all font-medium">
                    <i class="fas fa-times"></i> Clear
                </a>
                @endif
            </div>
        </form>
    </div>

    @if(session('success'))
    <div class="mb-6 flex items-center justify-between gap-4 rounded-xl border border-green-200 bg-green-100 px-5 py-4 text-green-800 shadow-sm">

        <div class="flex items-center gap-3">
            <i class="fas fa-circle-check text-green-600"></i>

            <span class="font-medium">
                {{ session('success') }}
            </span>
        </div>

        <button type="button"
            onclick="this.closest('div').remove()"
            class="text-green-700 hover:text-green-900">
            <i class="fas fa-times"></i>
        </button>

    </div>
    @endif

    <!-- Categories Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Category Name</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Created At</th>
                        <th class="px-4 sm:px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $category)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 sm:px-6 py-3 text-sm text-gray-500">#{{ $category->category_id }}</td>
                        <td class="px-4 sm:px-6 py-3">
                            <div class="flex items-center gap-3">
                                <span class="font-semibold text-gray-900">{{ $category->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 sm:px-6 py-3 text-sm text-gray-500">
                            {{ $category->created_at ? $category->created_at->format('M d, Y') : 'N/A' }}
                            @if($category->created_at)
                            <span class="text-xs text-gray-400 block">{{ $category->created_at->diffForHumans() }}</span>
                            @endif
                        </td>
                        <td class="px-4 sm:px-6 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('categories.edit', $category->category_id) }}"
                                   class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-all inline-flex items-center gap-1"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                    <span class="hidden sm:inline text-xs">Edit</span>
                                </a>
                                <a href="{{ route('categories.delete', $category->category_id) }}"
                                   onclick="return confirm('Are you sure you want to delete {{ $category->name }}? This action cannot be undone.');"
                                   class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-all inline-flex items-center gap-1"
                                   title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                    <span class="hidden sm:inline text-xs">Delete</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 sm:px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                    <i class="fas fa-folder-open text-gray-400 text-2xl"></i>
                                </div>
                                <p class="text-gray-500 font-medium">No categories found</p>
                                <p class="text-sm text-gray-400 mt-1">Try a different search term or create a new category</p>
                                <a href="{{ route('categories.create') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-all text-sm">
                                    <i class="fas fa-plus"></i> Add Category
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($categories->hasPages())
        <div class="px-4 sm:px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="text-sm text-gray-500">
                    Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} categories
                </div>
                @if ($categories->hasPages())
                <nav class="flex items-center justify-center">
                    <ul class="inline-flex items-center gap-1">

                        {{-- Previous Page --}}
                        @if ($categories->onFirstPage())
                            <li>
                                <span class="px-3 py-2 text-gray-400 bg-white border rounded-lg cursor-not-allowed">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $categories->previousPageUrl() }}"
                                   class="px-3 py-2 text-gray-700 bg-white border rounded-lg hover:bg-black hover:text-white hover:border-black transition">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                        @endif

                        {{-- Page Numbers --}}
                        @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                            @if ($page == $categories->currentPage())
                                <li>
                                    <span class="px-4 py-2 bg-black text-white rounded-lg font-semibold">
                                        {{ $page }}
                                    </span>
                                </li>
                            @else
                                <li>
                                    <a href="{{ $url }}"
                                       class="px-4 py-2 bg-white border text-gray-700 rounded-lg hover:bg-black hover:text-white hover:border-black transition">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page --}}
                        @if ($categories->hasMorePages())
                            <li>
                                <a href="{{ $categories->nextPageUrl() }}"
                                   class="px-3 py-2 text-gray-700 bg-white border rounded-lg hover:bg-black hover:text-white hover:border-black transition">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        @else
                            <li>
                                <span class="px-3 py-2 text-gray-400 bg-white border rounded-lg cursor-not-allowed">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                            </li>
                        @endif

                    </ul>
                </nav>
                @endif
            </div>
        </div>
        @endif
    </div>
</main>
@endsection
