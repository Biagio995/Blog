<div class="card text-center h-100">
    <a href="{{route('/pokemons/' . $pokemon['id'])}}" class="text-decoration-none text-dark">
        <img src="{{$pokemon['sprite']}}" alt="" class="card-img-top mx-auto mt-3 pokemon-img">
        <div class="card-body">
            <h6 class="card-title mb-0">#{{$pokemon['id']}} {{$pokemon['name']}}</h6>
        </div>
    </a>
</div>