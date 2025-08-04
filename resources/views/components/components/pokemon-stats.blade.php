<ul class="list-group">
    @foreach($stats as $stat)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            {{ ucfirst($stat['stat']['name']) }}
            <span class="badge bg-secondary">{{ $stat['base_stat'] }}</span>
        </li>
    @endforeach
</ul>