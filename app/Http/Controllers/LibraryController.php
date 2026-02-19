<?php

namespace App\Http\Controllers;

use App\Models\Books;
use Illuminate\Http\Request;
use App\Http\Resources\BooksResource;
use App\Http\Requests\StoreLoanRequest;
use App\Models\Loans;

class LibraryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $books = Books::query()
        ->when( 
            $request->has('title'),
            fn ($query) => $query->where('title', 'like', '%' . $request->input('title') . '%')
        )
        ->when( 
            $request->has('isbn'),
            fn ($query) => $query->where('ISBN', 'like', '%' . $request->input('isbn') . '%')
        )
        ->when( 
            $request->has('status'),
            fn ($query) => $query->where('is_available', 'like', '%' . $request->input('status') . '%')
        )
        ->get();

        return BooksResource::collection($books);
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(StoreLoanRequest $request)
    {
        $data = $request->validated();
        $book = Books::find($data['book_id']);

        if (!$book->is_available || $book->available_copies <= 0) {
            return response()->json(['message' => 'El libro no esta disponible para prestamo'], 422);
        }

        Loans::create($data);

        $book->decrement('available_copies');
        if ($book->available_copies == 0){
            $book->update(['is_available' => false]);
        }

        return response()->json(['message' => 'Prestamo creado exitosamente'], 201);
    }

    public function returnBook(Request $request, Loans $loan)
    {
        if ($loan->return_date) {
            return response()->json(['message' => 'El libro ya ha sido devuelto'], 422);
        }

        $loan->update(['return_date' => now()]);

        $book = Books::find($loan['book_id']);
        $book->increment('available_copies');

        if ($book->available_copies > 0){
            $book->update(['is_available' => true]);
        }

        return response()->json(['message' => 'Libro devuelto'], 200);
    }

    public function loanRecord(Request $request)
    {
        $books = Books::with('loans')->get();
        return response()->json($books);
    }

    /**
     * Display the specified resource.
     */
    public function show(Books $books)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Books $books)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Books $books)
    {
        //
    }
}
