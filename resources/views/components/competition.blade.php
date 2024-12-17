<!-- Display the competition name -->
<h1>{{ $competition->name }}</h1>
<!-- Display the competition description -->
<p>{{ $competition->description }}</p>

<!-- List of challenges associated with the competition -->
<h2>Challenges</h2>
<ul>
    @foreach ($competition->challenges as $challenge)
        <li>
            <!-- Link to the specific challenge page -->
            <a href="{{ route('competitions.challenges.show', [$competition->id, $challenge->id]) }}">{{ $challenge->name }}</a>
        </li>
    @endforeach
</ul>
