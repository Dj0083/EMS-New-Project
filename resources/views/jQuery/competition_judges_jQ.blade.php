<script>
    $(function() {
        function showError(xhr, $panel) {
            const message = xhr.responseJSON?.message ?? 'Could not update judges. Please try again.';
            $panel.find('.competition-judges-message')
                .removeClass('text-success')
                .addClass('text-danger')
                .text(message);
        }

        $('.competition-judges-panel').each(function() {
            const $panel = $(this);
            const $form = $panel.find('.competition-judges-form');
            const $list = $panel.find('.competition-judges-list');
            const $message = $panel.find('.competition-judges-message');
            const $key = $form.find('[name="competition_key"]');

            function loadJudges() {
                const competitionKey = $key.val();
                if (!competitionKey) {
                    $list.html('<li class="list-group-item text-muted">Choose a competition year.</li>');
                    return;
                }

                $.get($panel.data('list-url'), {
                    competition_type: $form.find('[name="competition_type"]').val(),
                    competition_key: competitionKey
                }).done(function(response) {
                    $list.empty();
                    if (response.judges.length === 0) {
                        $list.append($('<li>', {
                            class: 'list-group-item text-muted',
                            text: 'No judges added yet.'
                        }));
                        return;
                    }

                    response.judges.forEach(function(judge) {
                        const $row = $('<li>', {
                            class: 'list-group-item d-flex justify-content-between align-items-center'
                        });
                        $('<span>').text(judge.judge_name).appendTo($row);
                        $('<button>', {
                            type: 'button',
                            class: 'btn btn-sm btn-outline-danger competition-judge-remove',
                            text: 'Remove'
                        }).attr('data-judge-id', judge.id).appendTo($row);
                        $list.append($row);
                    });
                }).fail(function(xhr) {
                    $list.html('<li class="list-group-item text-danger">Unable to load judges.</li>');
                    showError(xhr, $panel);
                });
            }

            $key.on('change', loadJudges);

            $form.on('submit', function(event) {
                event.preventDefault();
                const $button = $form.find('[type="submit"]');
                $button.prop('disabled', true);
                $.ajax({
                    url: $panel.data('store-url'),
                    method: 'POST',
                    data: $form.serialize(),
                    dataType: 'json',
                    headers: {
                        Accept: 'application/json'
                    }
                }).done(function() {
                    $form.find('[name="judge_name"]').val('');
                    $message.removeClass('text-danger').addClass('text-success').text('Judge added.');
                    loadJudges();
                }).fail(function(xhr) {
                    showError(xhr, $panel);
                }).always(function() {
                    $button.prop('disabled', false);
                });
            });

            $panel.on('click', '.competition-judge-remove', function() {
                const judgeId = $(this).attr('data-judge-id');
                const url = $panel.data('delete-url').replace('__JUDGE_ID__', judgeId);
                const csrfToken = $form.find('[name="_token"]').val();

                $.ajax({
                    url: url,
                    method: 'DELETE',
                    data: {
                        _token: csrfToken
                    },
                    dataType: 'json',
                    headers: {
                        Accept: 'application/json'
                    }
                }).done(function() {
                    $message.removeClass('text-danger').addClass('text-success').text('Judge removed.');
                    loadJudges();
                }).fail(function(xhr) {
                    showError(xhr, $panel);
                });
            });

            loadJudges();
        });
    });
</script>
