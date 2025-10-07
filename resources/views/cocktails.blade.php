<h1>Cocktails</h1>

<ul>
    @foreach ($cocktails as $cocktail)
            <li>{{ $cocktail->name }}</li>
    @endforeach
</ul>