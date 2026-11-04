<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fornecedores Index</title>
</head>
<body>
    <h2>Fornecedores Index</h2>

    @php


    @endphp
 

    @if(count($fornecedores) > 0 && count($fornecedores) < 10)
        <h3>Existem alguns fornecedores cadastrados</h3>
    @elseif(count($fornecedores) > 10)
        <h3>Existem vários fornecedores cadastrados</h3>
    @else
        <h3>Não existem fornecedores cadastrados</h3>
    @endif

    @if(count($fornecedores) > 0)
        <table border="1">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Status</th>
                    <th>CNPJ</th>
                    <th>DDD</th>
                    <th>Telefone</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fornecedores as $fornecedor)
                    <tr>
                        <td>{{ $fornecedor['nome'] }}</td>
                        <td>{{ $fornecedor['status'] }}</td>
                        <td>{{ $fornecedor['cnpj'] }}</td>
                        <td>{{ $fornecedor['ddd'] }}</td>
                        <td>{{ $fornecedor['telefone'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    // UNLESS: Verifica se a condição é falsa, ou seja, se não existem fornecedores cadastrados
    @unless(count($fornecedores) > 0)
        <h3>Não existem fornecedores cadastrados</h3>
    @endunless
    
    // Verificando se a variável $fornecedores está definida
    @isset($fornecedores)
        <h3>Fornecedores estão definidos</h3>
    @endisset

</body>
</html>