<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book</title>
    <link rel="stylesheet" href="css/book.css">
</head>
<body>
    
    <div class="container">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            </button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="feature">
        <h1>Book list</h1>
    <div class="crud">
        <button class="add_book">
            <a href="{{ Route('books.create') }}" class="judul">Add New Book</a>
        </button>
        <!-- <button class="add_book" id="delete_book">
            <a href="" class="judul">Delete Book</a>
        </button> -->
        
    </div>
    </div>
        <div class="content">

                @foreach($buku as $book)
                <div class="card">
                    <div class="top">
                        <button class="edit_button" id="edit">
                            <a href="{{ route('books.edit', $book['id']) }}">

                                <img src="{{ asset('images/image.png') }}" alt="Gambar Edit" id="edit-img">
                            </a>
                        </button>
                    </div>
                    <div class="bottom">

                        <li>
                            <a href="{{ route('books.show', $book['id']) }}" class="judul">
                            {{ $book->judul }} 
                            </a>
                            <p>
                                by {{ $book->author }}
                            </p>
                            <p>
                                 {{ $book->tahun_terbit }}
                            </p>
                        </li>
                        <form action="{{ route('books.delete', ['id' => $book->id]) }}" method="POST" >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete_button" id="delete_book">
                                    Hapus
                            </button>
                        </form>
                    </div>
                    
                </div>
                
                @endforeach
    </div>
</div>
<script>
document.addEventListener('click', function(e){
  const btn = e.target.closest('.btn-close');
  if (!btn) return;
  const alert = btn.closest('.alert');
  if (!alert) return;
  const btnUpdate = e.target.closest('.edit_button');
  
  alert.remove();
 
});

document.getElementById('delete_book').addEventListener('click', function() {
    if(!confirm("Are you sure you want to delete this book?")) {
        event.preventDefault();
    }
});

</script>
</body>
</html>