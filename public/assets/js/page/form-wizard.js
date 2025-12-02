'use strict';
$(function () {
    var form = $('#wizard_with_validation').show();

    form.steps({
        headerTag: 'h3',
        bodyTag: 'fieldset',
        transitionEffect: 'slideLeft',
        onInit: function (event, currentIndex) {
            var $tab = $(event.currentTarget).find('ul[role="tablist"] li');
            $tab.css('width', (100 / $tab.length) + '%');
            setButtonWavesEffect(event);
        },
        onStepChanging: function (event, currentIndex, newIndex) {
            if (currentIndex > newIndex) return true;

            if (currentIndex < newIndex) {
                form.find('.body:eq(' + newIndex + ') label.error').remove();
                form.find('.body:eq(' + newIndex + ') .error').removeClass('error');
            }

            form.validate().settings.ignore = ':disabled,:hidden';
            return form.valid();
        },
        onStepChanged: function (event, currentIndex, priorIndex) {
            setButtonWavesEffect(event);
        },
        onFinishing: function (event, currentIndex) {
            form.validate().settings.ignore = ':disabled';
            return form.valid();
        },
        onFinished: function (event, currentIndex) {
            event.preventDefault(); // on bloque jQuery Steps
            $('#confirmModal').modal('show');
        }
    });

    form.validate({
        highlight: function (input) {
            $(input).parents('.form-line').addClass('error');
        },
        unhighlight: function (input) {
            $(input).parents('.form-line').removeClass('error');
        },
        errorPlacement: function (error, element) {
            $(element).parents('.form-group').append(error);
        },
        rules: {
            'confirm': {
                equalTo: '#password'
            }
        }
    });

});

// ✔️ Vrai submit natif quand on clique sur “D’accord”
$('#confirmSubmit').on('click', function () {
    console.log("CLICK OK");

    // 🔥 Ce bouton bypass totalement Steps
    document.getElementById('realSubmit').click();
});



function setButtonWavesEffect(event) {
    $(event.currentTarget)
        .find('[role="menu"] li a')
        .removeClass('waves-effect')
        .not('.disabled')
        .addClass('waves-effect');
}
