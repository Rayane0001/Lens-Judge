@if($role === 'admin')
    <!-- Afficher des options d'administration -->
    <button>Modifier l'équipe</button>
    <button>Supprimer l'équipe</button>
@elseif($role === 'coach')
    <!-- Afficher des options pour le coach -->
    <button>Gérer les participants</button>
@elseif($role === 'contestant')
    <!-- Afficher des informations pour le participant -->
    <p>Problèmes résolus : {{ $team->solved_count }}</p>
@else
    <!-- Afficher des informations de spectateur -->
    <p>Score total de l'équipe : {{ $team->score }}</p>
@endif
