<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="m-0">Candidatures de la campagne</h1>

                <a href="{{ route('admin.campaigns.show', $campaign->id) }}" class="btn btn-outline-secondary">
                    Retour aux détails
                </a>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="mb-1">{{ $campaign->title }}</h5>
                    <p class="mb-0 text-muted">
                        Annonceur : {{ $campaign->advertiser->name ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 80px;">ID</th>
                                    <th>Créateur</th>
                                    <th>Email</th>
                                    <th>Message</th>
                                    <th style="width: 140px;">Prix proposé</th>
                                    <th style="width: 140px;">Statut</th>
                                    <th style="width: 260px;">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($applications as $application)
                                    <tr>
                                        <td>{{ $application->id }}</td>

                                        <td>{{ $application->creator->name ?? '-' }}</td>

                                        <td>{{ $application->creator->email ?? '-' }}</td>

                                        <td style="white-space: pre-line;">
                                            {{ $application->message ?? '-' }}
                                        </td>

                                        <td>{{ $application->proposed_price ?? '-' }}</td>

                                        <td>
                                            @if($application->status === 'pending')
                                                <span class="badge badge-secondary">En attente</span>
                                            @elseif($application->status === 'accepted')
                                                <span class="badge badge-success">Acceptée</span>
                                            @elseif($application->status === 'rejected')
                                                <span class="badge badge-danger">Rejetée</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex flex-wrap" style="gap:8px;">
                                                @if($application->status !== 'accepted')
                                                    <button
                                                        class="btn btn-sm btn-success"
                                                        wire:click="setStatus({{ $application->id }}, 'accepted')">
                                                        Accepter
                                                    </button>
                                                @endif

                                                @if($application->status !== 'rejected')
                                                    <button
                                                        class="btn btn-sm btn-danger"
                                                        wire:click="setStatus({{ $application->id }}, 'rejected')">
                                                        Rejeter
                                                    </button>
                                                @endif

                                                @if($application->status !== 'pending')
                                                    <button
                                                        class="btn btn-sm btn-secondary"
                                                        wire:click="setStatus({{ $application->id }}, 'pending')">
                                                        Remettre en attente
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Aucune candidature trouvée pour cette campagne.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>