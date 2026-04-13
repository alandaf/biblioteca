<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Tag;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Book::with(['author', 'tags']);

        if ($request->has('tag_id') && $request->tag_id != '') {
            $query->whereHas('tags', function($q) use ($request) {
                $q->where('tags.id', $request->tag_id);
            });
        }

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('registration_number', 'like', "%$search%")
                  ->orWhere('isbn', 'like', "%$search%")
                  ->orWhereHas('author', function($aq) use ($search) {
                      $aq->where('name', 'like', "%$search%");
                  });
            });
        }

        $books = $query->latest()->paginate(20)->withQueryString();
        $tags = Tag::orderBy('name')->get();
        return view('books.index', compact('books', 'tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $authors = Author::all();
        $tags = Tag::all();
        $categories = \App\Models\Category::all();
        return view('books.create', compact('authors', 'tags', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'registration_number' => 'required|string|unique:books,registration_number',
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'isbn' => 'nullable|string',
            'published_at' => 'nullable|string',
            'dewey_code' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'type' => 'required|in:physical,digital,both',
            'digital_file' => 'nullable|file|mimes:pdf|max:40960',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Capturar todos los campos dinámicos
        $data = $request->all();
        $data['has_copyright'] = $request->has('has_copyright');

        if ($request->hasFile('digital_file')) {
            $data['file_path'] = $request->file('digital_file')->store('books', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book = Book::create($data);

        if ($request->has('tags')) {
            $book->tags()->sync($request->tags);
        }

        return redirect()->route('books.index')->with('success', 'Libro registrado con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $book->load(['author', 'tags', 'loans.reader']);
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $authors = Author::all();
        $tags = Tag::all();
        $categories = \App\Models\Category::all();
        return view('books.edit', compact('book', 'authors', 'tags', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'registration_number' => 'required|string|unique:books,registration_number,' . $book->id,
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'category_id' => 'nullable|exists:categories,id',
            'type' => 'required|in:physical,digital,both',
        ]);

        $data = $request->all();
        $data['has_copyright'] = $request->has('has_copyright');

        if ($request->hasFile('digital_file')) {
            $data['file_path'] = $request->file('digital_file')->store('books', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book->update($data);

        if ($request->has('tags')) {
            $book->tags()->sync($request->tags);
        }

        return redirect()->route('books.index')->with('success', 'Libro actualizado con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Libro eliminado del catálogo.');
    }

    public function read(Book $book)
    {
        if (!$book->file_path) {
            abort(404, 'Archivo no encontrado');
        }
        return view('books.read', compact('book'));
    }
}
