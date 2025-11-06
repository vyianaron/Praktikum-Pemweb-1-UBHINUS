<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$book['title']}}</title>
    <style>
        @font-face {
    font-family: 'GardenSans';
    src: url('font/Garden Sans.ttf') format('truetype');
    font-family: 'Judul';
    src: url('font/AgenorNeue-Regular.otf');
    font-weight: normal;
    font-style: normal;
}
@font-face {
    font-family: 'GardenSans';
    src: url('font/Garden Sans.ttf') format('truetype');
    font-weight: normal;
    font-style: normal;
}
*{
    margin:0;
}

body{
    background-color: rgb(191, 255, 196);
}

h1{
    font-family:GardenSans;
    color: rgb(202, 104, 0);
    font-size: 40px;
    stroke: black 1px;
}
.container{
    width: 80%;
    margin: auto;
    padding: 20px;
    background-color: #f9ffd9;
    border-radius: 30px;
}

    </style>

</head>
<body>
    <div class="container">
        
        <h1>{{$book['title']}}</h1>
        <p>Author : {{$book['author']}}</p>
        <a href="{{route('books.index')}}">Back To book list</a>
    
    </div>
</body>
</html>