
wp.blocks.registerBlockType('card-tramites/block', {
    title: 'Card de trámites',
    icon: 'beer',
    category: 'theme',
    attributes: {
        codigo: {
            type: 'string',
            // source: 'text',
            // selector: 'b',
        },
        titulo: {
            type: 'string',
            // source: 'text',
            // selector: 'h4',
        },
        descripcion: {
            type: 'string',
            // source: 'html',
            // selector: 'p',
        },
        enlace: {
            type: 'string',
            // source: 'html',
            // attribute: 'href',
            // selector: 'a',
        },
        textoEnlace: {
            type: 'string',
            // source: 'html',
            // selector: 'p',
        }
    },

    edit: (props) => {

        return wp.element.createElement('div', { id: 'tramites',className: props.className },
            wp.element.createElement(
                'div', { className: 'card card h-100 p-2 texto-default' },

                wp.element.createElement('div', { className: 'card-body' },

                    wp.element.createElement('p', { className: 'card-text' },
                        wp.element.createElement(
                            wp.blockEditor.RichText,
                            {
                                tagName: 'b',
                                className: 'card-text',
                                placeholder: 'Código...',
                                onChange: (codigo) => props.setAttributes({ codigo }),
                                value: props.attributes.codigo,
                            }
                        ),
                    ),
                    wp.element.createElement(
                        wp.blockEditor.RichText,
                        {
                            tagName: 'h4',
                            className: 'card-title text-white',
                            placeholder: 'Título...',
                            onChange: (titulo) => props.setAttributes({ titulo }),
                            value: props.attributes.titulo,
                        }
                    ),

                    wp.element.createElement(
                        wp.blockEditor.RichText,
                        {
                            tagName: 'p',
                            placeholder: 'Descripción...',
                            className: 'card-text',
                            onChange: (descripcion) => props.setAttributes({ descripcion }),
                            value: props.attributes.descripcion,
                        }
                    ),

                ),
                wp.element.createElement('div', { className: 'link-selector card-footer bg-transparent text-end' },
                    wp.element.createElement(
                        wp.blockEditor.RichText,
                        {
                            tagName: 'a',
                            placeholder: 'Texto enlace...',
                            className: 'btn btn-sm boton-tramite',
                            onChange: (textoEnlace) => props.setAttributes({ textoEnlace }),
                            value: props.attributes.textoEnlace,
                            rel:"noopener"
                        }
                    ),
                    wp.element.createElement(
                        'input',
                        {
                            // tagName: 'a',
                            className:'form-control',
                            placeholder: 'Selecciona o introduce una URL...',
                            onChange: (event) => props.setAttributes({ enlace: event.target.value}),
                            value: props.attributes.enlace,
                            
                        }
                    ),
                ),

            ))
    },

    save: (props) => {
        return wp.element.createElement('div', { id: 'tramites' },
            wp.element.createElement(
                'div', { className: 'card card h-100 p-2 ' },

                wp.element.createElement('div', { className: 'card-body' },

                    wp.element.createElement('p', { className: 'card-text' },
                        wp.element.createElement(
                            wp.blockEditor.RichText.Content,
                            {
                                tagName: 'b',
                                class: 'card-text',
                                value: props.attributes.codigo,
                            }
                        ),
                    ),

                    wp.element.createElement(
                        wp.blockEditor.RichText.Content,
                        {
                            tagName: 'h4',
                            class: 'card-title text-white',
                            value: props.attributes.titulo,
                        }
                    ),

                    wp.element.createElement(
                        wp.blockEditor.RichText.Content,
                        {
                            tagName: 'p',
                            class: 'card-text',
                            value: props.attributes.descripcion,
                        }
                    ),

                ),
                wp.element.createElement('div', { className: 'card-footer bg-transparent text-end', style: 'border: none;' },
                    wp.element.createElement(
                        'a',
                        {
                            // tagName: 'a',
                            className: 'btn btn-sm boton-tramite',
                            href: props.attributes.enlace,
                            target: '_blank',
                            rel:"noopener"
                        },
                        props.attributes.textoEnlace
                    ),
                ),

            ))
    },
});

