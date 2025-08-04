<x-components.layout title="Lista Pokémon">
    <h2 class="mb-4">I primi Pokémon delle prime 3 generazioni</h2>
    <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-3">
        @foreach($pokemons as $key => $pokemon)
        <div class="col">
            <div class="card text-center h-100">
                <a href="{{ route('pokemons.show', $key+1) }}" class="text-decoration-none text-dark">
                    <img src="{{ 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/dream-world/'.($key+1).'.svg' }}" class="card-img-top" alt="{{ $pokemon->name }}">
                </a>
                <div class="card-body">
                    <h6 class="card-title mb-0">#{{ $key+1 }} {{ ucfirst($pokemon->name) }}</h6>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</x-components.layout>