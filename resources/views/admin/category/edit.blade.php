@extends('admin.layouts.master')

@section('content')
<main class="flex-1 overflow-y-auto p-4 sm:p-6 md:p-8">
    <!-- Breadcrumb -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-red-600 transition-colors"><i class="fas fa-home"></i> Dashboard</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <a href="{{ route('categories.list') }}" class="hover:text-red-600 transition-colors">Categories List</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-900 font-medium">Update Category</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Update Category</h1>
            <p class="text-gray-500 text-sm mt-1">Please update the category for your pizza menu items</p>
        </div>
        <a href="{{ route('categories.list') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-black hover:bg-gray-800 text-white rounded-lg transition-all font-medium text-sm shadow-sm">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Category Update Form Card -->
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            <!-- Form Header -->
            <div class="bg-gradient-to-r from-blue-50 to-sky-50 px-6 sm:px-8 py-5 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-edit text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Category Information</h3>
                        <p class="text-sm text-gray-600">Fill in the details below to update the category</p>
                    </div>
                </div>
            </div>

            <!-- Form Body -->
            <form id="categoryForm" action="{{ route('categories.update', $category->category_id) }}" method="POST" class="p-6 sm:p-8 space-y-6">
                @csrf

                <!-- Category Name -->
                <div class="space-y-2">
                    <label for="categoryName" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-700">
                        Category Name <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-pizza-slice text-gray-400"></i>
                        </div>
                        <input type="text" id="categoryName" name="name" value="{{ old('name', $category->name) }}"
                               class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-400 focus:ring-2 focus:ring-blue-200 transition-all outline-none @error('name') border-red-500 bg-red-50 @enderror"
                               placeholder="e.g., Pizzas, Pastas, Sides, Desserts, Beverages"
                               autocomplete="off"
                               required>
                    </div>
                    @error('name')
                        <p class="text-xs text-red-500 mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-gray-200">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md hover:shadow-lg inline-flex items-center justify-center gap-2">
                        <i class="fas fa-check"></i> Update Category
                    </button>
                    <a href="{{ route('categories.list') }}"
                       class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-xl transition-all inline-flex items-center justify-center gap-2">
                    <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center text-xs text-gray-400 mt-6">
        <i class="far fa-copyright"></i> 2026 Pizzaro Admin — Real-time insights
    </div>
</main>
@endsection
