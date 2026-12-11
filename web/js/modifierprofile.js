$(document).ready(function() {
  $('#modifier-profile-form').on('beforeSubmit', function() {
    var formulaire = $(this);
    $.ajax({
      url: formulaire.attr('action'),
      type: 'POST',
      data: formulaire.serialize(),
      dataType: 'json',
      success: function(reponse) {
        if(reponse.redirect) {
          window.location.href = reponse.redirect;
        }
        else {
          var bandeau = $('#bandeau-notification');
          bandeau.removeClass('d-none alert-success alert-warning alert-danger alert-info');
          bandeau.addClass(reponse.type);
          bandeau.text(reponse.message);
        }
      },
      error: function() {
        var bandeau = $('#bandeau-notification');
        bandeau.removeClass('d-none alert-success alert-danger alert-warning alert-info');
        bandeau.addClass('alert-danger');
        bandeau.text('Erreur lors de la communication avec le serveur.');
      }
    });

    return false;
  });
});
