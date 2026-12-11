@php
    $yearScoped = in_array($competitionType, ['water_rocket', 'art_competition'], true);
@endphp

<section class="card shadow-sm mb-4 competition-judges-panel"
    data-list-url="{{ route('admin.competition-judges.index') }}"
    data-store-url="{{ route('admin.competition-judges.store') }}"
    data-delete-url="{{ route('admin.competition-judges.destroy', ['judgeId' => '__JUDGE_ID__']) }}">
    <div class="card-body">
        <h2 class="h5 mb-1">Competition judges</h2>
        <p class="text-muted mb-3">Add or remove judge names for {{ $competitionLabel }}.</p>

        <form class="competition-judges-form">
            @csrf
            <input type="hidden" name="competition_type" value="{{ $competitionType }}">
            @if ($yearScoped)
                <div class="row g-2 align-items-end">
                    <div class="col-sm-3">
                        <label class="form-label" for="judge-year-{{ $competitionType }}">Competition year</label>
                        <input class="form-control competition-judges-key" id="judge-year-{{ $competitionType }}"
                            type="number" name="competition_key" min="2025" max="9999"
                            value="{{ $competitionKey }}" required>
                    </div>
                    <div class="col-sm">
                        <label class="form-label" for="judge-name-{{ $competitionType }}">Judge name</label>
                        <input class="form-control" id="judge-name-{{ $competitionType }}"
                            type="text" name="judge_name" maxlength="255" required>
                    </div>
                    <div class="col-sm-auto">
                        <button class="btn btn-primary" type="submit">Add judge</button>
                    </div>
                </div>
            @else
                <input type="hidden" name="competition_key" value="{{ $competitionKey }}">
                <div class="row g-2 align-items-end">
                    <div class="col">
                        <label class="form-label" for="judge-name-{{ $competitionType }}-{{ $competitionKey }}">Judge name</label>
                        <input class="form-control" id="judge-name-{{ $competitionType }}-{{ $competitionKey }}"
                            type="text" name="judge_name" maxlength="255" required>
                    </div>
                    <div class="col-sm-auto">
                        <button class="btn btn-primary" type="submit">Add judge</button>
                    </div>
                </div>
            @endif
        </form>

        <div class="competition-judges-message small mt-3" role="status" aria-live="polite"></div>
        <ul class="list-group list-group-flush competition-judges-list mt-2">
            <li class="list-group-item text-muted">Loading judges...</li>
        </ul>
    </div>
</section>
