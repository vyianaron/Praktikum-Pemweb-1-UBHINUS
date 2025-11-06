<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GreetingController extends Controller
{
 public function hello(){
    return 'Hello From Controller';
 }

 public function greet($name){
    return "Hello, $name from controller!";
 }

 public function sum($a,$b){
    return "the result $a + $b is ".($a+$b)."count by controller";
 }
}
