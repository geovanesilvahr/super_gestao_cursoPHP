<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FornecedoresController extends Controller
{
    public function index() {
        $fornecedores = [
            ['nome' => 'Fornecedor 1', 'status' => 'N', 'cnpj' => '00.000.000/0001-00', 'ddd' => '11', 'telefone' => '1111-1111'],
            ['nome' => 'Fornecedor 2', 'status' => 'S', 'cnpj' => '00.000.000/0002-00', 'ddd' => '22', 'telefone' => '2222-2222'],
            ['nome' => 'Fornecedor 3', 'status' => 'N', 'cnpj' => '00.000.000/0003-00', 'ddd' => '33', 'telefone' => '3333-3333'],
        ];
        return view('app.fornecedores.index', compact('fornecedores'));
    }
}
