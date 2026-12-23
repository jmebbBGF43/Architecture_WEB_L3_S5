$(document).ready(function() {
  var boutonSupprimer = $('#btn-supprimer-action');
  if (boutonSupprimer.length === 0) {
    return;
  }

  var zoneConfirmation = $('#zone-confirmation-suppression');
  var confirmationAffichee = false;

  boutonSupprimer.on('click', function() {
    var mode = boutonSupprimer.data('mode');
    var url = boutonSupprimer.data('url');

    if (!confirmationAffichee) {
      var labelTexte = mode === 'reservation'
        ? 'Je confirme vouloir annuler cette réservation'
        : 'Je confirme vouloir supprimer ce voyage';

      var html =
        '<div class="form-check mt-2">' +
        '<input class="form-check-input" type="checkbox" id="check-confirmer-suppression">' +
        '<label class="form-check-label fw-semibold" for="check-confirmer-suppression">' +
        labelTexte +
        '</label>' +
        '</div>';

      zoneConfirmation.html(html);
      confirmationAffichee = true;
      return;
    }

    var caseCochee = $('#check-confirmer-suppression').is(':checked');
    if (!caseCochee) {
      var bandeau = $('#bandeau-notification');
      bandeau.removeClass('d-none alert-success alert-warning alert-danger alert-info');
      bandeau.addClass('alert-warning');
      bandeau.text('Veuillez cocher la case de confirmation avant de valider');
      return;
    }

    $.ajax({
      url: url,
      type: 'POST',
      data: {
        _csrf: yii.getCsrfToken()
      },
      dataType: 'json',
      success: function(reponse) {
        if (reponse.redirect) {
          window.location.href = reponse.redirect;
          return;
        }
        var bandeau = $('#bandeau-notification');
        bandeau.removeClass('d-none alert-success alert-warning alert-danger alert-info');
        bandeau.addClass(reponse.type || 'alert-warning');
        bandeau.text(reponse.message || 'Opération impossible.');
      },
      error: function() {
        var bandeau = $('#bandeau-notification');
        bandeau.removeClass('d-none alert-success alert-warning alert-info');
        bandeau.addClass('alert-danger');
        bandeau.text('Erreur lors de la communication avec le serveur');
      }
    });
  });
});
