wp.blocks.registerBlockType('widget-servicios/servicios-widget-bloque', {
    title: 'Bloque Lista servicios',
    icon: 'airplane',
    category: 'widgets',
    attributes: {
        titulo: { type: 'string', default:'Servicios' },
        mensaje_boton: { type: 'string', default:'Ver todos los servicios'  },
        cantidad: { type: 'number', default: 5 },

        etiqueta: { type: 'string', default: '-1' }
        // Añade más atributos según tus necesidades
    },
    edit: function (props) {

        function updateTitulo(event) {
            props.setAttributes({ titulo: event.target.value });
        }
        function updateMensaje(event) {
            props.setAttributes({ mensaje_boton: event.target.value });
        }
        function updateCantidad(event) {
            props.setAttributes({ cantidad: parseInt(event.target.value) });
        }
        function updateEtiqueta(event) {
            props.setAttributes({ etiqueta: event.target.value });
        }
        var opcionesEtiqueta =  miBloqueOpciones.opciones.map(element => {
            return wp.element.createElement('option', {value :element.value }, element.label)
        })
        return wp.element.createElement('div', {className:'card w-100 mw-100 p-4'},
            wp.element.createElement('h5', {className:'card-title'}, 'Servicios Widget'),

            wp.element.createElement('div' ,{ className:'input-group  pb-2'},
                wp.element.createElement('span', {className:'input-group-text ', id:'servicios-inputGroup-titulo'}, 'Título:')
                ,wp.element.createElement(
                    'input',
                    {
                        placeholder: 'Título...',
                        className:'form-control',
                        onChange: (titulo) => updateTitulo( titulo ),
                        value: props.attributes.titulo,
                        'aria-describedby':'servicios-inputGroup-titulo'
                    },
            
                ),
            ),

            wp.element.createElement('div' ,{ className:'input-group  pb-2'},
                wp.element.createElement('span', {className:'input-group-text ', id:'servicios-inputGroup-mensaje'}, 'Mensaje de enlace:')
                , wp.element.createElement(
                    'input',
                    {
                        placeholder: 'Ver todos lo servicios...',
                        className:'form-control',
                        onChange: (mensaje_boton) => updateMensaje( mensaje_boton ),
                        value: props.attributes.mensaje_boton,
                        'aria-describedby':'servicios-inputGroup-mensaje'
                    },
            
                ),
            ),


            wp.element.createElement('div' ,{ className:'input-group  pb-2'},
                wp.element.createElement('span', {className:'input-group-text ', id:'servicios-inputGroup-cantidad'}, 'Cantidad:')
                , wp.element.createElement(
                    'input',
                    {
                        placeholder: 'Cantidad...',
                        className:'form-control',
                        type:'number',
                        onChange: (cantidad) => updateCantidad(cantidad),
                        value: props.attributes.cantidad,
                        'aria-describedby':'servicios-inputGroup-cantidad'
                    },
            
                ),
            ),

            wp.element.createElement('div' ,{ className:'input-group input-group-sm pb-2'},
                wp.element.createElement('span', {className:'input-group-text ', id:'servicios-inputGroup-etiqueta'}, 'Etiqueta:')
                ,  wp.element.createElement(
                    'select',
                    {
                        className:'form-select form-select-sm',
                        onChange: (etiqueta) =>  updateEtiqueta(etiqueta),
                        value: props.attributes.etiqueta,
                        'aria-describedby':'servicios-inputGroup-etiqueta'
                    },
                    wp.element.createElement('option', {value :-1 }, 'Todos'),
                    ...opcionesEtiqueta
                   
                ),
            ),

        )
    

    },
    save: function (props) {
        return null; // Se guardará en el backend a través de PHP
    }
});
