wp.blocks.registerBlockType('card-servicios/block', {
    title: 'Card de servicios',
    icon: 'beer',
    category: 'theme',
    attributes: {
        titulo: {
            type: 'string',
            // source: 'html',
            // selector: 'p',
        },
        resumen: {
            type: 'string',
            // source: 'html',
            // selector: 'p',
        },
        image: {
            type: 'string',
            source: 'attribute',
            selector: 'img',
            attribute: 'src',
        }
    },
    edit: (props) => {


        function updateTitulo(event) {
            console.log('OSO updateTitulo:',event);
            props.setAttributes({ titulo: event});
        }
        function updateResumen(event) {
            console.log('OSO updateResumen:',event);
            props.setAttributes({ resumen: event});
        }
        // style:'border-radius: 20px;background-color: #ffffff;border: 1px solid #424740;' ,
        return wp.element.createElement('div', { id: 'servicios' },
            wp.element.createElement(
                'div', { className: props.className + ' card card h-100 p-2 texto-default' },

                wp.element.createElement('div', { className: 'card-body' },

                    wp.element.createElement(
                        'div', { className: 'row' },
                        wp.element.createElement('div', { className: 'col-12' },
                            wp.element.createElement(
                                wp.blockEditor.RichText,
                                {
                                    tagName: 'p',
                                    className: 'titulo',
                                    placeholder: 'Título...',
                                    onChange: (titulo) => updateTitulo(titulo),
                                    value: props.attributes.titulo,
                                }
                            ),
                        ),
                        wp.element.createElement('div', { className: 'col-9 col-sm-8 col-md-9' },
                            wp.element.createElement(
                                wp.blockEditor.RichText,
                                {
                                    tagName: 'p',
                                    placeholder: 'Anuncio...',
                                    className: 'anuncio',
                                    onChange: (resumen) => updateResumen(resumen),
                                    value: props.attributes.resumen,
                                }
                            ),
                        ),
                        wp.element.createElement('div', { className: 'col-3 col-sm-4 col-md-3 text-center px-0' },
                            wp.element.createElement('img', { src: props.attributes.image, width: '50', height: '50' }),
                            wp.element.createElement(
                                wp.blockEditor.MediaUpload,
                                {
                                    onSelect: (media) => props.setAttributes({ image: media.url }),
                                    allowedTypes: 'image',
                                    render: ({ open }) => wp.element.createElement('button', { onClick: open, className: 'btn' }, wp.element.createElement('i', { className: 'bi bi-upload' }))
                                },
                            ),
                        ),
                    )
                )))
    },

    save: (props) => {
        return wp.element.createElement('div', { id: 'servicios' },
            wp.element.createElement(
                'div', { className: 'card h-100 p-2 texto-default' },

                wp.element.createElement('div', { className: 'card-body' },
                    wp.element.createElement(
                        'div', { className: 'row' },
                        wp.element.createElement('div', { className: 'col-12' },
                            wp.element.createElement(
                                wp.blockEditor.RichText.Content,
                                {
                                    tagName: 'p',
                                    id:'idTituloServicio',
                                    class: 'titulo',
                                    value:  props.attributes.titulo
                                },
                               

                            ),),
                        wp.element.createElement('div', { className: 'col-9 col-sm-8 col-md-9' },
                            wp.element.createElement(
                                wp.blockEditor.RichText.Content,
                                {   
                                    tagName: 'p',
                                    id:'idAnuncioServicio',
                                    class: 'anuncio',
                                    value:props.attributes.resumen
                                },
                                
                            ),),
                        wp.element.createElement('div', { className: 'col-3 col-sm-4 col-md-3 text-center px-0' },
                            wp.element.createElement('img', { src: props.attributes.image, width: '50', height: '50', style: 'object-fit: contain;' }),
                        ),

                    ),

                )
            )
        )
    },
});

