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

        $books = $query->latest()->get();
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
            'author_id' => 'nullable|exists:authors,id',
            'new_author' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'new_category' => 'nullable|string|max:255',
            'isbn' => 'nullable|string',
            'published_at' => 'nullable|string',
            'dewey_code' => 'nullable|string',
            'type' => 'required|in:physical,digital,both',
            'digital_file' => 'nullable|file|mimes:pdf|max:40960',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Manejar Autor Nuevo
        $authorId = $request->author_id;
        if (empty($authorId) && $request->filled('new_author')) {
            $author = Author::firstOrCreate(['name' => trim($request->new_author)]);
            $authorId = $author->id;
        }

        // Manejar Categoría Nueva
        $categoryId = $request->category_id;
        if (empty($categoryId) && $request->filled('new_category')) {
            $category = \App\Models\Category::firstOrCreate(['name' => trim($request->new_category)]);
            $categoryId = $category->id;
        }

        // Si después de intentar crear/buscar aún no hay autor o categoría (y son requeridos)
        if (empty($authorId)) {
            return back()->withErrors(['author_id' => 'Debe seleccionar un autor o ingresar uno nuevo.'])->withInput();
        }
        if (empty($categoryId)) {
            return back()->withErrors(['category_id' => 'Debe seleccionar una categoría o ingresar una nueva.'])->withInput();
        }

        $data = $request->all();
        $data['author_id'] = $authorId;
        $data['category_id'] = $categoryId;
        $data['has_copyright'] = $request->has('has_copyright');

        if ($request->hasFile('digital_file')) {
            $data['file_path'] = $request->file('digital_file')->store('books', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book = Book::create($data);

        // Manejar Etiquetas (Tags) desde JSON
        if ($request->filled('tags_json')) {
            $tagsData = json_decode($request->tags_json, true);
            $tagIds = [];
            if (is_array($tagsData)) {
                foreach ($tagsData as $tagItem) {
                    if (isset($tagItem['id']) && strpos((string)$tagItem['id'], 'NEW:') === 0) {
                        $newTagName = substr($tagItem['id'], 4);
                        $tag = Tag::firstOrCreate(['name' => trim($newTagName)]);
                        $tagIds[] = $tag->id;
                    } elseif (isset($tagItem['id'])) {
                        $tagIds[] = $tagItem['id'];
                    }
                }
            }
            $book->tags()->sync($tagIds);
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
            'author_id' => 'nullable|exists:authors,id',
            'new_author' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'new_category' => 'nullable|string|max:255',
            'type' => 'required|in:physical,digital,both',
        ]);

        // Manejar Autor Nuevo
        $authorId = $request->author_id;
        if (empty($authorId) && $request->filled('new_author')) {
            $author = Author::firstOrCreate(['name' => trim($request->new_author)]);
            $authorId = $author->id;
        }

        // Manejar Categoría Nueva
        $categoryId = $request->category_id;
        if (empty($categoryId) && $request->filled('new_category')) {
            $category = \App\Models\Category::firstOrCreate(['name' => trim($request->new_category)]);
            $categoryId = $category->id;
        }

        $data = $request->all();
        if ($authorId) $data['author_id'] = $authorId;
        if ($categoryId) $data['category_id'] = $categoryId;
        $data['has_copyright'] = $request->has('has_copyright');

        if ($request->hasFile('digital_file')) {
            $data['file_path'] = $request->file('digital_file')->store('books', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book->update($data);

        // Manejar Etiquetas (Tags) desde JSON
        if ($request->filled('tags_json')) {
            $tagsData = json_decode($request->tags_json, true);
            $tagIds = [];
            if (is_array($tagsData)) {
                foreach ($tagsData as $tagItem) {
                    if (isset($tagItem['id']) && strpos((string)$tagItem['id'], 'NEW:') === 0) {
                        $newTagName = substr($tagItem['id'], 4);
                        $tag = Tag::firstOrCreate(['name' => trim($newTagName)]);
                        $tagIds[] = $tag->id;
                    } elseif (isset($tagItem['id'])) {
                        $tagIds[] = $tagItem['id'];
                    }
                }
            }
            $book->tags()->sync($tagIds);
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

    public function generateLabel(Book $book)
    {
        $book->load('author');
        return view('books.label', compact('book'));
    }

    public function bulkLabels(Request $request)
    {
        $ids = $request->input('book_ids');
        if (!$ids) {
            return back()->with('error', 'Debes seleccionar al menos un libro.');
        }

        $books = Book::with('author')->whereIn('id', $ids)->get();
        return view('books.bulk-labels', compact('books'));
    }

    public function read(Book $book)
    {
        if (!$book->file_path) {
            abort(404, 'Archivo no encontrado');
        }

        // Registrar el acceso digital
        \App\Models\DigitalView::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'ip_address' => request()->ip()
        ]);

        return view('books.read', compact('book'));
    }

    public function stream(Book $book)
    {
        if (!$book->file_path || !\Illuminate\Support\Facades\Storage::disk('public')->exists($book->file_path)) {
            abort(404, 'Archivo físico no encontrado en el servidor.');
        }

        $path = \Illuminate\Support\Facades\Storage::disk('public')->path($book->file_path);
        
        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $book->title . '.pdf"'
        ]);
    }

    public function cover(Book $book)
    {
        if (!$book->cover_image || !\Illuminate\Support\Facades\Storage::disk('public')->exists($book->cover_image)) {
            // Si no hay imagen, podríamos devolver una imagen por defecto o 404
            abort(404);
        }

        $path = \Illuminate\Support\Facades\Storage::disk('public')->path($book->cover_image);
        return response()->file($path);
    }
}
