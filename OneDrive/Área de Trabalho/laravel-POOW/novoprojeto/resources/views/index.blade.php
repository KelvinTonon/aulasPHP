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
            <p>{{$product->name}}</p>
            <p>{{$product->description}}</p>
            <p>{{$product->price}}</p>
        </div>
        @endforeach
    </body>
</html>