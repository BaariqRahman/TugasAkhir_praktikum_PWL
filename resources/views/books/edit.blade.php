<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="post" action="{{ route('books.update', $book->id) }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Judul -->
                    <div class="max-w-xl">
                        <x-input-label for="title" value="Judul"/>
                        <x-text-input id="title" type="text" name="title" class="mt-1 block w-full" value="{{ old('title', $book->title) }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    </div>

                    <!-- Penulis -->
                    <div class="max-w-xl">
                        <x-input-label for="author" value="Penulis"/>
                        <x-text-input id="author" type="text" name="author" class="mt-1 block w-full" value="{{ old('author', $book->author) }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('author')" />
                    </div>

                    <!-- Tahun Terbit (Field Baru) -->
                    <div class="max-w-xl">
                        <x-input-label for="year" value="Tahun Terbit"/>
                        <x-text-input id="year" type="number" name="year" class="mt-1 block w-full" value="{{ old('year', $book->year) }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('year')" />
                    </div>

                    <!-- Penerbit (Field Baru) -->
                    <div class="max-w-xl">
                        <x-input-label for="publisher" value="Penerbit"/>
                        <x-text-input id="publisher" type="text" name="publisher" class="mt-1 block w-full" value="{{ old('publisher', $book->publisher) }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('publisher')" />
                    </div>

                    <!-- Kota Terbit (Field Baru) -->
                    <div class="max-w-xl">
                        <x-input-label for="city" value="Kota Terbit"/>
                        <x-text-input id="city" type="text" name="city" class="mt-1 block w-full" value="{{ old('city', $book->city) }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('city')" />
                    </div>

                    <!-- Kategori (PENTING: Agar tidak error null) -->
                    <div class="max-w-xl">
                        <x-input-label for="category" value="Kategori"/>
                        <x-text-input id="category" type="text" name="category" class="mt-1 block w-full" value="{{ old('category', $book->category) }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('category')" />
                    </div>

                    <!-- Kategori Rak Buku -->
                    <div class="max-w-xl">
                        <x-input-label for="bookshelf" value="Kategori Rak Buku"/>
                        <x-select-input id="bookshelf" name="bookshelf_id" class="mt-1 block w-full" required>
                            @foreach($bookshelves as $key => $value)
                                <option value="{{ $key }}" {{ (old('bookshelf_id', $book->bookshelf_id) == $key) ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </x-select-input>
                    </div>

                    <!-- Cover -->
                    <div class="max-w-xl">
                        <x-input-label for="cover" value="Halaman Sampul Depan"/>
                        @if($book->cover)
                            <img src="{{ asset('covers/' . $book->cover) }}" width="100" class="mb-3 rounded shadow">
                        @endif
                        <x-file-input id="cover" name="cover" class="mt-1 block w-full"/>
                        <x-input-error class="mt-2" :messages="$errors->get('cover')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-secondary-button tag="a" href="{{ route('books.index') }}">Cancel</x-secondary-button>
                        <x-primary-button>Update Buku</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>