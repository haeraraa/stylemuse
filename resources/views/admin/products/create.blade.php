<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700">Products</a>
            <span class="text-gray-400">/</span>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create Product') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Basic Info --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <x-input-error :messages="$errors->get('name')" class="mt-1" />
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <select name="category_id" id="category_id" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" id="status" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-1" />
                        </div>

                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price (Rp)</label>
                            <input type="number" name="price" id="price" value="{{ old('price') }}" required min="0" step="1" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <x-input-error :messages="$errors->get('price')" class="mt-1" />
                        </div>

                        <div>
                            <label for="cost_price" class="block text-sm font-medium text-gray-700 mb-1">Cost Price (Rp) <span class="text-gray-400">- optional</span></label>
                            <input type="number" name="cost_price" id="cost_price" value="{{ old('cost_price') }}" min="0" step="1" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <x-input-error :messages="$errors->get('cost_price')" class="mt-1" />
                        </div>

                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" id="description" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-1" />
                        </div>

                        <div class="md:col-span-2">
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Product Image</label>
                            <input type="file" name="image" id="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <x-input-error :messages="$errors->get('image')" class="mt-1" />
                        </div>
                    </div>
                </div>

                {{-- Tags --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>

                    @php
                        $tagGroups = [
                            'body_shape' => ['label' => 'Body Shape', 'values' => ['hourglass', 'pear', 'apple', 'rectangle', 'inverted_triangle']],
                            'skin_tone' => ['label' => 'Skin Tone', 'values' => ['fair', 'light', 'medium', 'olive', 'tan', 'brown', 'dark']],
                            'undertone' => ['label' => 'Undertone', 'values' => ['warm', 'cool', 'neutral']],
                            'torso' => ['label' => 'Torso', 'values' => ['short', 'average', 'long']],
                            'preferred_styles' => ['label' => 'Preferred Styles', 'values' => ['casual', 'formal', 'sporty', 'bohemian', 'minimalist', 'streetwear', 'vintage', 'preppy']],
                            'favorite_colors' => ['label' => 'Favorite Colors', 'values' => ['red', 'blue', 'green', 'black', 'white', 'pink', 'yellow', 'purple', 'orange', 'brown', 'gray', 'navy']],
                        ];
                    @endphp

                    <div class="space-y-4">
                        @foreach ($tagGroups as $type => $group)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ $group['label'] }}</label>
                                <div class="flex flex-wrap gap-3">
                                    @foreach ($group['values'] as $value)
                                        <label class="inline-flex items-center">
                                            <input type="checkbox" name="tags[{{ $type }}][]" value="{{ $value }}"
                                                {{ in_array($value, old("tags.{$type}", [])) ? 'checked' : '' }}
                                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                            <span class="ml-2 text-sm text-gray-600">{{ ucwords(str_replace('_', ' ', $value)) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Variants --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6" x-data="{
                    variants: {{ json_encode(old('variants', [['size' => '', 'color' => '', 'sku' => '', 'stock' => '', 'min_stock' => '']])) }},
                    addVariant() {
                        this.variants.push({ size: '', color: '', sku: '', stock: '', min_stock: '' });
                    },
                    removeVariant(index) {
                        if (this.variants.length > 1) {
                            this.variants.splice(index, 1);
                        }
                    }
                }">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Variants</h3>
                        <button type="button" @click="addVariant()" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Varian
                        </button>
                    </div>

                    <template x-for="(variant, index) in variants" :key="index">
                        <div class="border border-gray-200 rounded-md p-4 mb-3">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-sm font-medium text-gray-700" x-text="'Variant #' + (index + 1)"></span>
                                <button type="button" @click="removeVariant(index)" x-show="variants.length > 1" class="text-red-500 hover:text-red-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Size</label>
                                    <input type="text" :name="'variants[' + index + '][size]'" x-model="variant.size" placeholder="e.g. M" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Color</label>
                                    <input type="text" :name="'variants[' + index + '][color]'" x-model="variant.color" placeholder="e.g. Black" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">SKU</label>
                                    <input type="text" :name="'variants[' + index + '][sku]'" x-model="variant.sku" placeholder="e.g. PROD-M-BLK" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Stock</label>
                                    <input type="number" :name="'variants[' + index + '][stock]'" x-model="variant.stock" min="0" placeholder="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Min Stock</label>
                                    <input type="number" :name="'variants[' + index + '][min_stock]'" x-model="variant.min_stock" min="0" placeholder="5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Submit --}}
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                        Create Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
