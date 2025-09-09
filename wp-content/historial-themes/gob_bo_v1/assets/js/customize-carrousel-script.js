
function carrusel_setting(newval){
    var setting = new wp.customize.Setting('titulo_carrusel_' + (newval), {
        transport: 'postMessage',
        capability: 'edit_theme_options',
        sanitize_callback: 'sanitize_text_field',
        default:"123",
    });
    wp.customize.add(setting);
    return setting;
}
function agregarControlYAjuste(newval) {
    //var setting = carrusel_setting(newval);

    wp.customize.control.add(new wp.customize.Control('titulo_carrusel_' + newval, {
        label: 'Título para la imagen ' + newval,
        type: 'number',
        section: 'mi_carrusel_section',
        setting: new wp.customize.Setting('titulo_carrusel_' + newval, {
            capability: 'edit_theme_options',
            sanitize_callback: 'sanitize_text_field',
        }),
    }));
}
function onCustomizerReady() {
    wp.customize.control('mi_carrusel_imagenes_count', function(control_img) {
        var newval = parseInt(control_img.setting.get())+1;
        if (!wp.customize.control.has('titulo_carrusel_' + newval)) {
            agregarControlYAjuste(newval);
        }
        control_img.setting.set(newval);
        wp.customize.previewer.send('changeset_update');

    });
}



