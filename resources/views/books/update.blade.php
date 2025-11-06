<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            
            background-color: #FF714B;;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container{
            padding-top: 30px;
            padding-bottom: 30px;
            width: 50rem;
            height:fit-content;
            margin: 50px;
        }
        .content{
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 20px 20px 15px #ffe695;
            border-top: 8px solid black;
            border-right: 8px solid black;
            border-top-left-radius: 30px;
        }
        #back_button{
    text-align: center;
    margin-bottom: 20px;
    background-color: rgb(255, 255, 255);
    border-radius: 10px;
    width: 150px;
    border-color: rgb(0, 0, 0);
    height: 50px;
    margin-top: 5px;
    margin-left: 20px;
    padding: 3px;
    text-decoration: none;
    
}
#back_button a{
    text-decoration: none;
    color: black;
    
}
#back_button:hover{
    background-color: #FF714B;
    text-decoration: none;
    color: white;
    cursor: pointer;
}
.update-btn{
    text-align: center;
    margin-bottom: 20px;
    background-color: rgb(255, 255, 255);
    border-radius: 10px;
    width: 150px;
    border-color: rgb(0, 0, 0);
    height: 50px;
    margin-top: 5px;
    padding: 3px;
    text-decoration: none;
}
.update-btn:hover{
    background-color: #08CB00;
    text-decoration: none;
    color: white;
    cursor: pointer;
}
.footer{
    display: flex;
    justify-content: center;
    align-items: center;
}
.label{
    font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 10px;
    color: #343434;
    
}
.input_text{
    width: 100%;
    height: 35px;
    border-radius: 5px;
    border: 1.5px solid rgb(255, 255, 255);
    margin-bottom: 20px;
    background-color: rgb(236, 236, 236);
    padding: 3px;
}
.top{
    text-align: center;
    text-size-adjust: 20px;
    font-family: GardenSans;
    text-align: center;
    font-weight: bold;
    color: rgb(30, 30, 30);
    margin:10px;
    font-size: 40px;
}

    </style>
</head>
<body>

<div class="container">
        <div class="content">
        <div class="top">
            <h2>Form Edit Buku</h2>
        </div>
        <div class="form">
            <form action="{{ route('books.update', $bukudetail->id) }}" method="post">
                    @csrf
                    @method('PUT')
                <label for="title" class="label">Title:</label><br>
                <input type="text" class="input_text" id="title" name="judul" value="{{ $bukudetail->judul }}"><br><br>
                <label for="author" class="label">Author:</label><br>
                <input type="text" class="input_text" id="author" name="author" value="{{ $bukudetail->author }}"><br><br>
                <label for="year" class="label">Tahun Terbit:</label><br>
                <input type="text" class="input_text" id="year" name="tahun_terbit"  value="{{ $bukudetail->tahun_terbit }}"><br><br>
                <div class="footer">
                <input type="submit" class="update-btn" value="confirm">
            </form>
            <button type="button" id="back_button">
                <a href="{{ route('books.index') }}">Back</a>
            </button>
        </div>
        </div>
    </div>
    
</body>
</html>