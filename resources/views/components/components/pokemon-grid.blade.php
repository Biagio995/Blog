<div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-3">
    @foreach($pokemons as $pokemon)
        <div class="col">
            <x-pokemon-card :pokemon="$pokemon" />
        </div>
    @endforeach
</div>