@extends('layouts.app')

@push('css')
<style>
    .art-scorecard {
        --score-ink: #12355b;
        --score-accent: #176b87;
        --score-border: #dce7ee;
        max-width: 1380px;
        padding: 28px 24px 56px;
        background:
            radial-gradient(circle at 85% 4%, rgba(32, 163, 158, .07), transparent 24rem),
            linear-gradient(180deg, #f4f8fa 0%, #f8fafb 100%);
    }

    .scorecard-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 28px;
    }

    .scorecard-back {
        min-height: 42px;
        border: 1px solid #176b87;
        color: #fff;
        background: #176b87;
    }

    .scorecard-back:hover {
        border-color: #12355b;
        color: #fff;
        background: #12355b;
    }

    .scorecard-year {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #66788a;
        font-size: 13px;
        font-weight: 700;
    }

    .scorecard-year select {
        width: 140px;
        min-height: 42px;
        border-color: var(--score-border);
        border-radius: 9px;
        background: #fff;
    }

    .scorecard-heading {
        margin: 0 auto 30px;
        text-align: center;
    }

    .scorecard-heading .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 9px;
        color: var(--score-accent);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .scorecard-heading h1 {
        margin: 0;
        color: var(--score-ink);
        font-size: clamp(28px, 3.2vw, 40px);
        font-weight: 750;
        letter-spacing: -.04em;
    }

    .scorecard-heading h2 {
        margin: 7px 0 0;
        color: #66788a;
        font-size: 18px;
        font-weight: 600;
    }

    .podium-row {
        row-gap: 16px;
        margin-bottom: 22px;
    }

    .certificate-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .certificate-summary-item {
        padding: 16px 18px;
        border: 1px solid var(--score-border);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 5px 16px rgba(31, 63, 87, .05);
    }

    .certificate-summary-item span {
        display: block;
        color: #66788a;
        font-size: 13px;
        font-weight: 600;
    }

    .certificate-summary-item strong {
        display: block;
        margin-top: 3px;
        color: var(--score-ink);
        font-size: 26px;
        line-height: 1.2;
    }

    .winner-card {
        position: relative;
        width: 100%;
        min-height: 170px;
        height: 100%;
        overflow: hidden;
        border: 1px solid transparent;
        border-radius: 16px;
        padding: 22px;
        color: #fff;
        box-shadow: 0 10px 26px rgba(22, 52, 75, .12);
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .winner-card::after {
        position: absolute;
        right: -25px;
        bottom: -48px;
        width: 135px;
        height: 135px;
        border: 20px solid rgba(255, 255, 255, .12);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .winner-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 34px rgba(22, 52, 75, .16);
    }

    .first-place {
        border-color: rgba(37, 99, 235, .35);
        background: linear-gradient(135deg, #12355b, #2563eb);
    }

    .second-place {
        border-color: rgba(20, 184, 166, .35);
        background: linear-gradient(135deg, #0f766e, #14b8a6);
    }

    .third-place {
        border-color: rgba(56, 189, 248, .4);
        background: linear-gradient(135deg, #0e7490, #0284c7);
    }

    .position-top-right {
        position: absolute;
        top: 18px;
        right: 18px;
        z-index: 1;
        display: grid;
        min-width: 52px;
        height: 52px;
        place-items: center;
        border-radius: 50%;
        color: #12355b;
        background: rgba(255, 255, 255, .9);
        font-size: 14px;
        font-weight: 800;
        box-shadow: 0 6px 16px rgba(18, 53, 91, .12);
    }

    .card-content {
        position: relative;
        z-index: 1;
        max-width: calc(100% - 58px);
        text-align: left;
    }

    .card-content h5 {
        margin: 0 0 6px;
        color: inherit;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        opacity: .78;
    }

    .card-content p {
        margin: 4px 0;
        font-size: 14px;
    }

    .card-content p:first-of-type {
        margin-bottom: 14px;
        font-size: 19px;
        font-weight: 750;
    }

    .participants-card {
        overflow: hidden;
        border: 1px solid var(--score-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(31, 63, 87, .07);
    }

    #participantsTable {
        margin: 0;
        font-size: 13px;
    }

    #participantsTable thead th {
        padding: 14px 12px;
        border-bottom: 0;
        color: #35566d;
        background: #eef5f9;
        text-transform: uppercase;
        letter-spacing: .04em;
        white-space: nowrap;
    }

    #participantsTable tbody td {
        padding: 13px 12px;
        vertical-align: middle;
    }

    #participantsTable tbody tr:hover {
        background: #f3f8fb;
    }

    #participantsTable tbody tr:last-child td {
        border-bottom: 0;
    }

    .certificate-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .certificate-status.is-issued {
        color: #146c43;
        background: #d1e7dd;
    }

    .certificate-status.is-pending {
        color: #8a5700;
        background: #fff0c2;
    }

    .certificate-status.is-unknown {
        color: #5d6872;
        background: #e9ecef;
    }

    .scorecard-empty {
        padding: 42px 16px !important;
        color: #66788a;
    }

    @media (max-width: 767.98px) {
        .art-scorecard {
            padding: 20px 14px 40px;
        }

        .scorecard-toolbar {
            margin-bottom: 22px;
        }

        .certificate-summary {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .scorecard-year {
            align-items: flex-end;
            flex-direction: column;
            gap: 5px;
        }

        .scorecard-year select {
            width: 120px;
        }

        .winner-card {
            min-height: 155px;
        }
    }
</style>
@endpush

@section('content')
<div class="container art-scorecard my-4">
    <div class="scorecard-toolbar">
        <a href="{{ route('artcompetitors.index') }}" class="btn scorecard-back">
            <i class='bx bx-arrow-back' aria-hidden="true"></i> Back
        </a>

        <label class="scorecard-year" for="yearFilter">
            <span>Competition year</span>
            <select id="yearFilter" class="form-select form-select-sm">
                <option value="">Year</option>
                @for ($y = 2025; $y <= date('Y') + 5; $y++)
                    <option value="{{ $y }}" {{ $y == $defaultYear ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </label>
    </div>

    <header class="scorecard-heading">
        <div class="eyebrow"><i class='bx bx-award' aria-hidden="true"></i> Competition results</div>
        <h1>Art Competition</h1>
        <h2>Results &amp; Certificate Tracking</h2>
    </header>

    @php
        $issuedCertificates = $participants->filter(fn ($participant) => $participant->certificate_status === 'issued')->count();
        $pendingCertificates = $participants->filter(fn ($participant) => $participant->certificate_status === 'not_issued')->count();
        $unrecordedCertificates = $participants->count() - $issuedCertificates - $pendingCertificates;
    @endphp
    <section class="certificate-summary" aria-label="Certificate issue summary">
        <div class="certificate-summary-item">
            <span>Certificates issued</span>
            <strong id="certificateIssuedCount">{{ $issuedCertificates }}</strong>
        </div>
        <div class="certificate-summary-item">
            <span>Awaiting issue</span>
            <strong id="certificatePendingCount">{{ $pendingCertificates }}</strong>
        </div>
        <div class="certificate-summary-item">
            <span>Status not recorded</span>
            <strong id="certificateUnrecordedCount">{{ $unrecordedCertificates }}</strong>
        </div>
    </section>

    <div class="row text-center podium-row">
        <div class="col-md-4 mb-3">
            <div class="winner-card first-place">
                <div class="position-top-right">1st</div>
                <div class="card-content" id="firstPlaceCard">
                    <h5>Name</h5>
                    <p>{{ $firstPlace->Name ?? '---' }}</p>
                    <p><strong>Prize Amount:</strong> {{ $firstPlace->Prize ?? '---' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="winner-card second-place">
                <div class="position-top-right">2nd</div>
                <div class="card-content" id="secondPlaceCard">
                    <h5>Name</h5>
                    <p>{{ $secondPlace->Name ?? '---' }}</p>
                    <p><strong>Prize Amount:</strong> {{ $secondPlace->Prize ?? '---' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="winner-card third-place">
                <div class="position-top-right">3rd</div>
                <div class="card-content" id="thirdPlaceCard">
                    <h5>Name</h5>
                    <p>{{ $thirdPlace->Name ?? '---' }}</p>
                    <p><strong>Prize Amount:</strong> {{ $thirdPlace->Prize ?? '---' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="participants-card">
        <div class="table-responsive">
            <table class="table table-bordered text-center" id="participantsTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Certificate Status</th>
                        <th>Place</th>
                        <th>Prize</th>
                        <th>Incharge</th>
                        <th>Year</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($participants as $participant)
                    <tr>
                        <td>{{ $participant->Name }}</td>
                        @php
                            $certificateStatus = strtolower((string) $participant->certificate_status);
                        @endphp
                        <td>
                            <span class="certificate-status {{ $certificateStatus === 'issued' ? 'is-issued' : ($certificateStatus === 'not_issued' ? 'is-pending' : 'is-unknown') }}">
                                {{ $certificateStatus === 'issued' ? 'Issued' : ($certificateStatus === 'not_issued' ? 'Not issued' : 'Not recorded') }}
                            </span>
                        </td>
                        <td>{{ $participant->Place }}</td>
                        <td>{{ $participant->Prize }}</td>
                        <td>{{ $participant->Incharge }}</td>
                        <td>{{ $participant->Year }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary edit-certificate-status"
                                data-participant-id="{{ $participant->id }}" data-certificate-status="{{ $participant->certificate_status }}"
                                aria-label="Edit certificate status">
                                <i class="bx bx-edit" aria-hidden="true"></i> Edit
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="scorecard-empty" colspan="7">No participants found for this year.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="certificateStatusModal" tabindex="-1" aria-labelledby="certificateStatusTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="certificateStatusForm">
                    @csrf
                    <input type="hidden" name="participant_id" id="certificateParticipantId">
                    <div class="modal-header">
                        <h5 class="modal-title" id="certificateStatusTitle">Edit certificate status</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label for="certificateStatusSelect" class="form-label">Certificate status</label>
                        <select name="certificate_status" id="certificateStatusSelect" class="form-select" required>
                            <option value="" selected disabled>Choose a status</option>
                            <option value="issued">Issued</option>
                            <option value="not_issued">Not issued</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="saveCertificateStatus">Save status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-4" id="competitionJudgesPanel">
        @include('partials.competition_judges', [
            'competitionType' => 'art_competition',
            'competitionKey' => $defaultYear,
            'competitionLabel' => 'the Art Competition',
        ])
    </div>
</div>
@endsection

@push('js')
@include('jQuery.competition_judges_jQ')
<script>
    $(document).ready(function() {
        function certificateBadge(status) {
            if (status === 'issued') {
                return '<span class="certificate-status is-issued">Issued</span>';
            }
            if (status === 'not_issued') {
                return '<span class="certificate-status is-pending">Not issued</span>';
            }
            return '<span class="certificate-status is-unknown">Not recorded</span>';
        }

        function updateCertificateSummary(participants) {
            let issued = 0;
            let pending = 0;
            let unrecorded = 0;

            participants.forEach(function(p) {
                if (p.certificate_status === 'issued') {
                    issued++;
                } else if (p.certificate_status === 'not_issued') {
                    pending++;
                } else {
                    unrecorded++;
                }
            });

            $('#certificateIssuedCount').text(issued);
            $('#certificatePendingCount').text(pending);
            $('#certificateUnrecordedCount').text(unrecorded);
        }

        function certificateEditButton(participantId, status) {
            const safeId = Number(participantId);
            const safeStatus = status === 'issued' || status === 'not_issued' ? status : '';
            return `<button type="button" class="btn btn-sm btn-outline-primary edit-certificate-status"
                data-participant-id="${safeId}" data-certificate-status="${safeStatus}"
                aria-label="Edit certificate status">
                <i class="bx bx-edit" aria-hidden="true"></i> Edit
            </button>`;
        }

        $(document).on('click', '.edit-certificate-status', function() {
            const status = $(this).data('certificate-status');
            $('#certificateParticipantId').val($(this).data('participant-id'));
            $('#certificateStatusSelect').val(
                status === 'issued' || status === 'not_issued' ? status : ''
            );
            $('#certificateStatusModal').modal('show');
        });

        $('#certificateStatusForm').submit(function(event) {
            event.preventDefault();
            const saveButton = $('#saveCertificateStatus');
            saveButton.prop('disabled', true).text('Saving...');

            $.ajax({
                url: "{{ route('scorecard2.certificate-status.update') }}",
                method: 'POST',
                data: new FormData(this),
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.success) {
                        $('#certificateStatusModal').modal('hide');
                        $('#yearFilter').trigger('change');
                        alert(response.message);
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON || {};
                    const validationMessage = response.errors
                        ? Object.values(response.errors).flat()[0]
                        : null;
                    alert(response.message || validationMessage || 'Unable to update certificate status.');
                },
                complete: function() {
                    saveButton.prop('disabled', false).text('Save status');
                }
            });
        });

        $('#yearFilter').change(function() {
            let year = $(this).val();
            $('#judge-year-art_competition').val(year || @json($defaultYear)).trigger('change');

            $.ajax({
                url: "{{ route('scorecard2.filter') }}",
                type: 'GET',
                data: { year: year },
                success: function(data) {
                    $('#firstPlaceCard').html(`
                        <h5>Name</h5>
                        <p>${data.firstPlace ? data.firstPlace.Name : '---'}</p>
                        <p><strong>Prize Amount:</strong> ${data.firstPlace ? data.firstPlace.Prize : '---'}</p>
                    `);

                    $('#secondPlaceCard').html(`
                        <h5>Name</h5>
                        <p>${data.secondPlace ? data.secondPlace.Name : '---'}</p>
                        <p><strong>Prize Amount:</strong> ${data.secondPlace ? data.secondPlace.Prize : '---'}</p>
                    `);

                    $('#thirdPlaceCard').html(`
                        <h5>Name</h5>
                        <p>${data.thirdPlace ? data.thirdPlace.Name : '---'}</p>
                        <p><strong>Prize Amount:</strong> ${data.thirdPlace ? data.thirdPlace.Prize : '---'}</p>
                    `);

                    let tbody = '';
                    if (!data.participants || data.participants.length === 0) {
                        tbody = '<tr><td class="scorecard-empty" colspan="7">No participants found for this year.</td></tr>';
                    } else {
                        data.participants.forEach(function(p) {
                            tbody += `<tr>
                                <td>${p.Name}</td>
                                <td>${certificateBadge(p.certificate_status)}</td>
                                <td>${p.Place}</td>
                                <td>${p.Prize}</td>
                                <td>${p.Incharge}</td>
                                <td>${p.Year}</td>
                                <td>${certificateEditButton(p.id, p.certificate_status)}</td>
                            </tr>`;
                        });
                    }
                    updateCertificateSummary(data.participants || []);
                    $('#participantsTable tbody').html(tbody);
                },
                error: function() {
                    alert('Failed to fetch data for the selected year.');
                }
            });

        });
    });
</script>
@endpush
