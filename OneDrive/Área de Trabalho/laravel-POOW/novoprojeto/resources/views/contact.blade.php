<!DOCTYPE html>
<html lang="pt">
    <head>
        <meta charset="UTF-8">
        <title>Lista de Comandos</title>
    </head>
    <body>
        <h1>LIstagem de Contatos</h1>
        @foreach($contacts as $contact);
        <div>
            <p>{{$contact->nome}}</p>
            <p>{{$contact->email}}</p>
            <p>{{$contact->telefone}}</p>
            <p>{{$contact->data_nascimento}}</p>
        </div>
        
        @endforeach

        <h2>Salvar contato</h2>
        <form action="{{route('contato.salvar')}}" method="POST">
            @csrf
            <button type = "submit">Salvar contato</button>
        </form>
    </body>
</html>
