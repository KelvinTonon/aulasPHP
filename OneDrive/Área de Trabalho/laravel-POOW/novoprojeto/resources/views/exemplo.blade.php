<!DOCTYPE html>
<html lang="pt">
    <head>
        <meta charset="UTF-8">
    <title>Loja</title>
    </head>
    <body>
        <h1>Listagem de produtos</h1>
        @foreach($products as $product)
        <div>
            <p>NOME: {{$product->name}}</p>
            <p>DESCRIÇÃO: {{$product->description}}</p>
            <p>R$ {{$product->price}}</p>
        </div>
        @endforeach
    </body>
</html>