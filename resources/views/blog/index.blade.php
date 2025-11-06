<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog</title>
    <link rel="stylesheet" href="css/indexstyle.css">
    
    
   

</head>
<body>
    <div class="header">
        <h1>Welcome To My Blog</h1>

    </div>
    @foreach($posts as $post)
<div class='blog'>
    <article>
        <h2>{{ $post['title'] }}</h2>
        <p>{{$post['content']}}</p>
        <a href="/{{$post['title'] }}">baca selengkapnya</a>
    </article>
    @endforeach
</div>
</body>
</html>]