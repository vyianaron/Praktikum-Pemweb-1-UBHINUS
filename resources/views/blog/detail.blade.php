<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>laravel menyenangkan</title>
    <link rel="stylesheet" href="css/indexstyle.css">

</head>
<body>
    <div class="container">
        
        <h2>{{ $link['title'] }}</h2>
         <p>{{ $link['content'] }}</p>
     <br>
         @foreach ($content as $isi)
         <h3>{{$isi['subtitle']}}</h3>
         <p>{{$isi['isi'] }}</p>
         <br>
         @endforeach

         <button>
            <a href="/" class="back">Back</a>
         </button>

    </div>
</body>
</html>