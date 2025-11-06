<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/book.css">
</head>
<body>
    <div class="container">

        <div class="feature">
            <div class="covertop">
                
                <h2>Form penambah buku</h2>
            </div>
    
        </div>
        <div class="content">
        <div class="cover">
                <form action="{{ route('books.add') }}" method="post">
                    @csrf
                <label for="title" class="label">Title:</label><br>
                <input type="text" class="input_text" id="title" name="judul" placeholder="Isikan Judul Buku"><br><br>
                <label for="author" class="label">Author:</label><br>
                <input type="text" class="input_text" id="author" name="author" placeholder="Isikan Nama Penulis"><br><br>
                <label for="year" class="label">Tahun Terbit:</label><br>
                <input type="text" class="input_text" id="year" name="tahun_terbit" placeholder="Isikan Tahun Terbit"><br><br>
                <div class="footer">
                <input type="submit" class="add_book" value="Submit">
            </form>

            <button type="button" id="back_button">
                <a href="{{ route('books.index') }}">Back to Book List</a>
            </button>
            </div>
        </div>
        </div>
    </div>

    <script>
        document.getElementById('back_button').addEventListener('click', function() {
            window.location.href = "{!! route('books.index') !!}";
        });
    </script>
</body>
</html>