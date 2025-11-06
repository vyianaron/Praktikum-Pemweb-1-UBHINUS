<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
public function index()
{
$index = 5;
$posts = [
[
    'title' => 'Laravel Menyenangkan', 
    'content' => 'Laravel membuat pengembangan web menjadi mudah...',
    'detail' => 'lihat selengkapnya','index' => 0
],
[
    'title' => 'MVC dalam Laravel',
    'content' => 'Model-View-Controller adalah...',
    'detail' => 'lihat selengkapnya'
],
['title'=> 'Fitur - fitur dalam laravel', 'content' => 'Laraver mempunyai banyak sekali fitur yang sangat membantu dalam pembuatan sebuah pro....']];
return view('blog.index', compact('posts'));
}

public function detail(){
    
    $link = [
    'title' => 'Belajar Laravel Menyenangkan', 
    'content' => 'Laravel telah menjadi framework PHP paling populer karena dirancang secara fundamental untuk membuat pengembangan web menjadi mudah dan menyenangkan. Filosofi Laravel berpusat pada menyediakan sintaks yang elegan dan ekspresif, yang secara drastis mengurangi waktu dan usaha yang diperlukan untuk membangun aplikasi web modern, dari yang sederhana hingga yang kompleks.'];
    
         $content =[
        [
            'subtitle' => 'Sintaks yang Elegan dan Fitur Bawaan',
            'isi' => 'Kemudahan ini berasal dari beberapa faktor kunci. Pertama, sintaks yang elegan dan mudah dibaca (terutama dengan templating engine Blade) membuat kode terlihat bersih dan intuitif, yang mempercepat proses coding dan meminimalkan bug. Kedua, Laravel hadir dengan sejumlah besar fitur bawaan yang biasanya harus di-coding secara manual di framework lain. Fitur-fitur seperti sistem routing yang kuat, otentikasi (login/register) yang siap pakai, dan queues untuk tugas latar belakang, memungkinkan pengembang untuk langsung fokus pada fitur unik aplikasi mereka daripada membangun fondasi dasarnya berulang kali.'    
        ],
        [
            'subtitle' => 'Kekuatan ORM dan Ekosistem',
            'isi' => 'Kemudahan Laravel juga diperkuat oleh Eloquent ORM (Object-Relational Mapping), yang berfungsi sebagai jembatan yang sangat efektif antara kode PHP dan database. Eloquent memungkinkan pengembang berinteraksi dengan tabel database menggunakan sintaks PHP yang mudah dipahami, sehingga menghilangkan kebutuhan untuk menulis kueri SQL mentah yang rumit. Selain itu, ekosistem Laravel yang kaya, termasuk alat bantu command-line Artisan dan lingkungan pengembangan lokal Homestead/Valet, menyederhanakan tugas-tugas administratif seperti migrasi database dan scaffolding (pembuatan kerangka) kode, menjadikan seluruh siklus pengembangan menjadi lebih efisien.'
        ]
        ];

    return view('blog.detail', compact('link'), compact('content'));
    
    }

}

