<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TesteController extends Controller
{
    public function teste($p1, $p2){
        echo "A soma dos valores $p1 + $p2 é: ".($p1 + $p2);
    }
}
