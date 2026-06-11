<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Bookshelf;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil input kata kunci dari form pencarian
        $search = $request->query('search');

        // Jika ada input pencarian, filter berdasarkan title atau author
        $data['books'] = Book::when($search, function ($query, $search) {
            return $query->where('title', 'like', '%' . $search . '%')
                         ->orWhere('author', 'like', '%' . $search . '%');
        })->get(); // Menggunakan ->get() agar cocok dengan perulangan di view kamu

        return view('books.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() 
    {
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');
        return view('books.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Tambahkan Validasi
        $request->validate([
            'title'        => 'required',
            'author'       => 'required',
            'year'         => 'required|integer',
            'publisher'    => 'required',
            'city'         => 'required',
            'category'     => 'required',
            'bookshelf_id' => 'required',
            'cover'        => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $coverName = null;

        // 2. Logika Upload File
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $coverName = time() . '.' . $file->extension();
            $file->move(public_path('covers'), $coverName);
        }

        // 3. Eksekusi Create
        Book::create([
            'title'        => $request->title,
            'author'       => $request->author,
            'year'         => $request->year,
            'publisher'    => $request->publisher,
            'city'         => $request->city,
            'category'     => $request->category,
            'bookshelf_id' => $request->bookshelf_id,
            'cover'        => $coverName,
        ]);

        // 4. Cek tombol mana yang diklik
        if ($request->has('save_and_create')) {
            return redirect()->route('books.create')->with('success', 'Buku berhasil disimpan dan siap menambah data baru!');
        }

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['book'] = Book::findOrFail($id);
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');

        return view('books.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 1. Cari data buku
        $book = Book::findOrFail($id);

        // 2. WAJIB: Validasi data
        $request->validate([
            'title'        => 'required',
            'author'       => 'required',
            'year'         => 'required|integer',
            'publisher'    => 'required',
            'city'         => 'required',
            'category'     => 'required', 
            'bookshelf_id' => 'required',
            'cover'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 3. Logika Update Cover
        if ($request->hasFile('cover')) {
            // Hapus file lama jika ada
            if ($book->cover && file_exists(public_path('covers/' . $book->cover))) {
                unlink(public_path('covers/' . $book->cover));
            }

            $coverName = time() . '.' . $request->cover->extension();
            $request->cover->move(public_path('covers'), $coverName);
            $book->cover = $coverName;
        }

        // 4. Eksekusi Update ke Database
        $book->update([
            'title'         => $request->title,
            'author'        => $request->author,
            'year'          => $request->year,
            'publisher'     => $request->publisher,
            'city'          => $request->city,
            'category'      => $request->category,
            'bookshelf_id'  => $request->bookshelf_id,
            'cover'         => $book->cover,
        ]);

        // 5. Redirect ke halaman utama
        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        if($book->cover && file_exists(public_path('covers/' . $book->cover))){
            unlink(public_path('covers/' . $book->cover));
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }
}