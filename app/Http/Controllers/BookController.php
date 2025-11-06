<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;


class BookController extends Controller
{
    
    public function index(){
        $buku = Buku::all();
        return view('books.index', compact('buku'));
    }
    private $books = [
        ['id' => 1, 
        'title' => 'To Kill Mockingbird', 
        'author' => 'Harper Lee' ],
        ['id' => 2,
        'title' => '1984', 
        'author' => 'George Orwill'],
        ['id' => 3,
        'title' => 'The Great Gatsby',
        'author' => 'F.Scott Fitzgerald'],
    ];

    

    public function show($id){
        $book = collect($this->books)->firstWhere('id',$id);
        if(!$book){
            abort(404);
        }
        return view('books.show',['book'=>$book]);
    }

    public function create(){
        return view('books.create');
    }
    
    //CRUD - Create, Read, Update, Delete
    public function add(Request $request){
        $validated = $request->validate([
            'judul'=>'required|min:3',
            'author'=>'required|min:3',
            'tahun_terbit'=>'required|digits:4',
        ]);
        Buku::create($validated);
        return redirect()->route('books.index')->with('success','Buku berhasil ditambahkan!');
    }

    public function edit($id){
        $buku = Buku::all();
        $bukudetail = Buku::findOrFail($id);
        return view('books.update', compact('bukudetail','buku'));
    }

    public function update(Request $request, $id){
        $validated = $request->validate([
            'judul'=>'required|min:3',
            'author'=>'required|min:3',
            'tahun_terbit'=>'required|digits:4',
          
        ]);
        Buku::where('id', $id)->update($validated);
        return redirect()->route('books.index')->with('success','Buku berhasil diupdate!');

    }
    public function delete($id){
        $buku = Buku::findOrFail($id);
        $buku->delete();
        return redirect()->route('books.index')->with('success','Buku berhasil dihapus!');
    }



}
