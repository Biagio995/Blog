<x-components.layout :title="ucfirst($pokemon->name) . ' - Dettagli'">
    <div class="text-center">
        <h2>#{{ $pokemon->id }} {{ ucfirst($pokemon->name) }}</h2>
        <img src="{{ $pokemon->sprites->front_default }}" alt="{{ $pokemon->name }}" class="pokemon-img mb-3">

        <p><strong>Descrizione:</strong> {{ $description }}</p>

        <div class="row mt-4">
            <div class="col-md-6 text-start">
                <p><strong>Tipo:</strong>
                    @foreach($pokemon->types as $type)
                        <span class="badge bg-info text-dark me-1">{{ ucfirst($type->type->name) }}</span>
                    @endforeach
                </p>
                <p><strong>Altezza:</strong> {{ $pokemon->height / 10 }} m</p>
                <p><strong>Peso:</strong> {{ $pokemon->weight / 10 }} kg</p>
            </div>

            <div class="col-md-6">
                <p><strong>Statistiche:</strong></p>
                <ul class="list-group">
                    @foreach($pokemon->stats as $stat)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ ucfirst($stat->stat->name) }}
                            <span class="badge bg-secondary">{{ $stat->base_stat }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <a href="{{ route('pokemons.index') }}" class="btn btn-outline-secondary mt-4">← Torna alla lista</a>
    </div>
</x-components.layout>
