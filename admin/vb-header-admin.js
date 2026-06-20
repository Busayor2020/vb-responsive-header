jQuery(function ($) {
    // Activate WordPress colour pickers
    $('.vbh-color-picker').wpColorPicker();

    // Live breakpoint preview label
    var $bp      = $('#breakpoint');
    var $preview = $('#vbh-bp-preview');

    function updateBpPreview() {
        var val = parseInt($bp.val(), 10) || 0;
        var label;
        if (val >= 1280)      label = '💻 Covers phones + tablets + small laptops';
        else if (val >= 1024) label = '📱 Covers phones + tablets / iPad';
        else if (val >= 768)  label = '📱 Covers phones only';
        else                  label = '📱 Custom';
        $preview.text(label);
    }

    $bp.on('input change', updateBpPreview);
});
