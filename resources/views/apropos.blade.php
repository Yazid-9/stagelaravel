<html>
<body>
    {{--
        Commentaire
        --}}

        <!! 
        Commentaire 2
        !!>
    <h1>A propos</h1>
    <h2>Name:  {{$name}}</h2>
    <h2>ID: {{$id}}</h2>

        @for ($i = 0; $i < 10 ; $i++ )
            <p>{{$i}}</p>

            @if($i == 5)
             <h1>Hi this is {{$i}}</h1>
            @endif    
        @endfor

</body>
</html>