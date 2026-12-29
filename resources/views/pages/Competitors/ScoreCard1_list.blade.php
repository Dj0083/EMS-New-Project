@extends('layouts.app')

@push('css')
<style>
    .scorecard-page {
        --score-ink: #12355b;
        --score-accent: #176b87;
        --score-border: #d8e6ef;
        --score-soft: #eef5f9;
        max-width: 1380px;
        padding: 28px 24px 56px;
        background: linear-gradient(180deg, rgba(225, 239, 247, .7), rgba(244, 247, 250, 0) 440px);
    }

    .scorecard-back {
        border-color: #176b87;
        color: #fff;
        background: #176b87;
    }

    .scorecard-back:hover {
        border-color: #12355b;
        color: #fff;
        background: #12355b;
    }

    .scorecard-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 30px;
    }

    .scorecard-year {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #66788a;
        font-size: 13px;
        font-weight: 600;
    }

    .scorecard-year select {
        width: 140px;
        min-height: 42px;
        border-color: var(--score-border);
        background-color: #fff;
    }

    .scorecard-year select:focus {
        border-color: #77b3c5;
        box-shadow: 0 0 0 .22rem rgba(23, 107, 135, .14);
    }

    .scorecard-heading {
        margin: 0 auto 34px;
        text-align: center;
    }

    .scorecard-heading .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        color: var(--score-accent);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .scorecard-heading h1 {
        margin: 0;
        color: var(--score-ink);
        font-size: clamp(26px, 3.2vw, 40px);
        font-weight: 700;
        letter-spacing: -.04em;
    }

    .scorecard-heading h2 {
        margin: 8px 0 0;
        color: #66788a;
        font-size: 18px;
        font-weight: 500;
    }

    .podium-row {
        row-gap: 18px;
        margin-bottom: 24px;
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
        min-height: 186px;
        height: 100%;
        padding: 22px;
        overflow: hidden;
        border: 1px solid transparent;
        border-radius: 16px;
        box-shadow: 0 10px 26px rgba(22, 52, 75, .08);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .winner-card::after {
        position: absolute;
        right: -24px;
        bottom: -44px;
        width: 130px;
        height: 130px;
        border: 20px solid rgba(255, 255, 255, .18);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .winner-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 34px rgba(22, 52, 75, .14);
    }

    .first-place {
        color: #fff;
        border-color: rgba(37, 99, 235, .35);
        background: linear-gradient(135deg, #12355b, #2563eb);
    }

    .second-place {
        color: #fff;
        border-color: rgba(20, 184, 166, .35);
        background: linear-gradient(135deg, #0f766e, #14b8a6);
    }

    .third-place {
        color: #fff;
        border-color: rgba(56, 189, 248, .4);
        background: linear-gradient(135deg, #0e7490, #38bdf8);
    }

    .position-top-right {
        position: absolute;
        top: 18px;
        right: 18px;
        z-index: 1;
        display: grid;
        width: 48px;
        height: 48px;
        place-items: center;
        border-radius: 50%;
        color: #12355b;
        background: rgba(255, 255, 255, .72);
        font-size: 14px;
        font-weight: 800;
    }

    .card-content {
        position: relative;
        z-index: 1;
        text-align: left;
    }

    .card-content h5 {
        margin: 0 0 2px;
        color: inherit;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        opacity: .7;
    }

    .card-content p {
        margin: 4px 0 0;
        font-size: 14px;
    }

    .card-content p:first-of-type {
        margin-bottom: 14px;
        font-size: 18px;
        font-weight: 700;
    }

    .best-shooter-card {
        margin-bottom: 22px;
        padding: 20px 24px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 16px;
        color: #fff;
        background: linear-gradient(115deg, #12355b, #176b87);
        box-shadow: 0 12px 28px rgba(18, 53, 91, .18);
    }

    .best-shooter-card .row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px 28px;
        margin: 0;
    }

    .best-shooter-card .row > div {
        width: auto;
        padding: 0;
    }

    .best-shooter-card h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
    }

    .best-shooter-card strong {
        color: rgba(255, 255, 255, .72);
        font-size: 12px;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .best-shooter-card .row > div:not(:first-child) {
        font-size: 14px;
        font-weight: 600;
    }

    .participants-table-card {
        overflow: hidden;
        border: 1px solid var(--score-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(31, 63, 87, .07);
    }

    #participantsTable {
        margin: 0;
        font-size: 14px;
    }

    #participantsTable thead th {
        padding: 14px 12px;
        color: #35566d;
        background: var(--score-soft);
        white-space: nowrap;
    }

    #participantsTable tbody td {
        padding: 13px 12px;
    }

    #participantsTable tbody tr:last-child td {
        border-bottom: 0;
    }

    #participantsTable tbody tr:hover {
        background: #f3f8fb;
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

    #participantsTable .empty-state {
        padding: 48px 16px;
        color: #66788a;
        text-align: center;
    }

    #participantsTable .empty-state i {
        display: block;
        margin-bottom: 8px;
        color: #8ca3b4;
        font-size: 28px;
    }

    @media (max-width: 767.98px) {
        .scorecard-page {
            padding: 20px 14px 40px;
        }

        .scorecard-toolbar {
            margin-bottom: 24px;
        }

        .certificate-summary {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .scorecard-heading {
            margin-bottom: 26px;
        }

        .winner-card {
            min-height: 166px;
        }

        .best-shooter-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')
<div class="container scorecard-page">

    <div class="scorecard-toolbar">
        <a href="{{ route('student.index') }}" class="btn scorecard-back">
            <i class='bx bx-arrow-back' aria-hidden="true"></i> Back
        </a>
        <label class="scorecard-year" for="yearFilter">
            <span>Competition year</span>
            <select id="yearFilter" class="form-select">
                <option value="">Year</option>
                @for ($y = 2025; $y <= date('Y') + 5; $y++)
                    <option value="{{ $y }}" {{ $y == $defaultYear ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
            </select>
        </label>
    </div>

    <div class="scorecard-heading">
        <div class="eyebrow"><i class="bx bx-trophy" aria-hidden="true"></i> Competition results</div>
        <h1>National Water Rocket Competition</h1>
        <h2>Results &amp; Certificate Tracking</h2>
    </div>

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

    <div class="row podium-row">
        <div class="col-md-4 mb-3">
            <div class="winner-card first-place" id="firstPlaceCard">
                <div class="position-top-right">1st</div>
                <div class="card-content">
                    <h5 class="fw-bold">Name:</h5>
                    <p>{{ $firstPlace->Name ?? '---' }}</p>
                    <p><strong>Avg:</strong> {{ isset($firstPlace->average) ? number_format($firstPlace->average,3) : '---' }}</p>
                    <p><strong>Prize Amount:</strong> {{ $firstPlace->prize ?? '---' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="winner-card second-place" id="secondPlaceCard">
                <div class="position-top-right">2nd</div>
                <div class="card-content">
                    <h5 class="fw-bold">Name:</h5>
                    <p>{{ $secondPlace->Name ?? '---' }}</p>
                    <p><strong>Avg:</strong> {{ isset($secondPlace->average) ? number_format($secondPlace->average,3) : '---' }}</p>
                    <p><strong>Prize Amount:</strong> {{ $secondPlace->prize ?? '---' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="winner-card third-place" id="thirdPlaceCard">
                <div class="position-top-right">3rd</div>
                <div class="card-content">
                    <h5 class="fw-bold">Name:</h5>
                    <p>{{ $thirdPlace->Name ?? '---' }}</p>
                    <p><strong>Avg:</strong> {{ isset($thirdPlace->average) ? number_format($thirdPlace->average,3) : '---' }}</p>
                    <p><strong>Prize Amount:</strong> {{ $thirdPlace->prize ?? '---' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="best-shooter-card" id="bestShooterCard">
        <div class="row">
            <div><h5><i class="bx bx-medal me-2" aria-hidden="true"></i>Best Shooter</h5></div>
            <div><strong>Name</strong><br>{{ $bestShooter->Name ?? '---' }}</div>
            <div><strong>Attempt 1</strong><br>{{ isset($bestShooter->Attempt_1) ? number_format($bestShooter->Attempt_1, 3) : '---' }}</div>
            <div><strong>Attempt 2</strong><br>{{ isset($bestShooter->Attempt_2) ? number_format($bestShooter->Attempt_2, 3) : '---' }}</div>
            <div><strong>Average</strong><br>{{ isset($bestShooter->average) ? number_format($bestShooter->average, 3) : '---' }}</div>
        </div>
    </div>


    <div class="table-responsive participants-table-card">
        <table class="table table-bordered text-center" id="participantsTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Certificate Status</th>
                    <th>Attempt 1 (m)</th>
                    <th>Attempt 2 (m)</th>
                    <th>Average (m)</th>
                    <th>Place</th>
                    <th>Prize</th>
                    <th>Year</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($participants as $p)
                <tr>
                    <td>{{ $p->Name }}</td>
                    @php
                        $certificateStatus = strtolower((string) $p->certificate_status);
                    @endphp
                    <td>
                        <span class="certificate-status {{ $certificateStatus === 'issued' ? 'is-issued' : ($certificateStatus === 'not_issued' ? 'is-pending' : 'is-unknown') }}">
                            {{ $certificateStatus === 'issued' ? 'Issued' : ($certificateStatus === 'not_issued' ? 'Not issued' : 'Not recorded') }}
                        </span>
                    </td>
                    <td>{{ $p->Attempt_1 }}</td>
                    <td>{{ $p->Attempt_2 }}</td>
                    <td>{{ isset($p->average) ? number_format($p->average,3) : '---' }}</td>
                    <td>{{ $p->place ?? '---' }}</td>
                    <td>{{ $p->prize ?? '---' }}</td>
                    <td>{{ $p->Year }}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-primary edit-certificate-status"
                            data-participant-id="{{ $p->id }}" data-certificate-status="{{ $p->certificate_status }}"
                            aria-label="Edit certificate status">
                            <i class="bx bx-edit" aria-hidden="true"></i> Edit
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="empty-state" colspan="9">
                        <i class="bx bx-trophy" aria-hidden="true"></i>
                        No participants found for this year.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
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
            'competitionType' => 'water_rocket',
            'competitionKey' => $defaultYear,
            'competitionLabel' => 'the Water Rocket Competition',
        ])
    </div>

</div>
@endsection

@push('js')
@include('jQuery.competition_judges_jQ')
<script>
    $(document).ready(function() {

        function formatNumber(value) {
            return (value !== null && value !== undefined) ? Number(value).toFixed(3) : '---';
        }

        function updateWinnerCards(data) {
            $('#firstPlaceCard').html(`
                <div class="position-top-right">1st</div>
                <div class="card-content">
                    <h5>Name</h5>
                    <p>${data.firstPlace?.Name ?? '---'}</p>
                    <p><strong>Average:</strong> ${formatNumber(data.firstPlace?.average)}</p>
                    <p><strong>Prize:</strong> ${data.firstPlace?.prize ?? '---'}</p>
                </div>
            `);
            $('#secondPlaceCard').html(`
                <div class="position-top-right">2nd</div>
                <div class="card-content">
                    <h5>Name</h5>
                    <p>${data.secondPlace?.Name ?? '---'}</p>
                    <p><strong>Average:</strong> ${formatNumber(data.secondPlace?.average)}</p>
                    <p><strong>Prize:</strong> ${data.secondPlace?.prize ?? '---'}</p>
                </div>
            `);
            $('#thirdPlaceCard').html(`
                <div class="position-top-right">3rd</div>
                <div class="card-content">
                    <h5>Name</h5>
                    <p>${data.thirdPlace?.Name ?? '---'}</p>
                    <p><strong>Average:</strong> ${formatNumber(data.thirdPlace?.average)}</p>
                    <p><strong>Prize:</strong> ${data.thirdPlace?.prize ?? '---'}</p>
                </div>
            `);
        }

        function updateBestShooterCard(data) {
            $('#bestShooterCard').html(`
                <div class="row">
                    <div><h5><i class="bx bx-medal me-2" aria-hidden="true"></i>Best Shooter</h5></div>
                    <div><strong>Name</strong><br>${data.bestShooter?.Name || '---'}</div>
                    <div><strong>Attempt 1</strong><br>${formatNumber(data.bestShooter?.Attempt_1)}</div>
                    <div><strong>Attempt 2</strong><br>${formatNumber(data.bestShooter?.Attempt_2)}</div>
                    <div><strong>Average</strong><br>${formatNumber(data.bestShooter?.average)}</div>
                </div>
            `);
        }


        function updateParticipantsTable(participants) {
            let tbody = '';
            if (participants.length === 0) {
                tbody = `<tr><td colspan="9">No participants found for this year.</td></tr>`;
            } else {
                participants.forEach(p => {
                    tbody += `<tr>
                    <td>${p.Name}</td>
                    <td>${certificateBadge(p.certificate_status)}</td>
                    <td>${p.Attempt_1}</td>
                    <td>${p.Attempt_2}</td>
                    <td>${formatNumber(p.average)}</td>
                    <td>${p.place ?? '---'}</td>
                    <td>${p.prize ?? '---'}</td>
                    <td>${p.Year}</td>
                    <td>${certificateEditButton(p.id, p.certificate_status)}</td>
                </tr>`;
                });
            }
            $('#participantsTable tbody').html(tbody);
        }

        function certificateBadge(status) {
            if (status === 'issued') {
                return '<span class="certificate-status is-issued">Issued</span>';
            }
            if (status === 'not_issued') {
                return '<span class="certificate-status is-pending">Not issued</span>';
            }
            return '<span class="certificate-status is-unknown">Not recorded</span>';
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

        function updateCertificateSummary(participants) {
            let issued = 0;
            let pending = 0;
            let unrecorded = 0;

            participants.forEach(p => {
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
                url: "{{ route('scorecard1.certificate-status.update') }}",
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
            $('#judge-year-water_rocket').val(year || @json($defaultYear)).trigger('change');
            $.ajax({
                url: "{{ route('scorecard1.filter') }}",
                type: 'GET',
                data: {
                    year: year
                },
                success: function(data) {
                    updateWinnerCards(data);
                    updateBestShooterCard(data);
                    updateCertificateSummary(data.participants);
                    updateParticipantsTable(data.participants);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    alert('Failed to fetch data for the selected year.');
                }
            });
        });

    });
</script>
@endpush