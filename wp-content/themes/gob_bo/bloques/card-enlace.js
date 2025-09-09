wp.blocks.registerBlockType('card-enlace/block', {
    title: 'Card de enlace',
    icon: 'beer',
    category: 'theme',
    attributes: {
        enlace: {
            type: 'string',
            // source: 'html',
            // attribute: 'href',
            // selector: 'a',
            // source: 'html',
            // // attribute: 'href',
            // selector: 'a',
        },
        textoEnlace: {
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
        // style:'border-radius: 20px;background-color: #ffffff;border: 1px solid #424740;' ,
        return wp.element.createElement('div', { id: 'enlaces-interes' },
            wp.element.createElement(
                'div', { className: props.className + ' card' },

                wp.element.createElement('div', { className: 'card-body text-center' },
                    wp.element.createElement('img', { className: 'card-img-top mx-auto', src: props.attributes.image }),
                    wp.element.createElement(
                        wp.blockEditor.MediaUpload,
                        {
                            onSelect: (media) => props.setAttributes({ image: media.url }),
                            allowedTypes: 'image',
                            render: ({ open }) => wp.element.createElement('button', { onClick: open, className: 'btn btn-secondary' },
                                'Imagen', wp.element.createElement('i', { className: 'bi bi-upload ps-2' }))
                        },
                    ),
                ),


                wp.element.createElement('div', { className: 'link-selector card-footer bg-transparent ' },
                    wp.element.createElement('div', { className: 'text-center ' },
                        wp.element.createElement('a', null,

                            wp.element.createElement(
                                wp.blockEditor.RichText,
                                {
                                    tagName: 'p',
                                    placeholder: 'Texto enlace...',
                                    className: '',
                                    onChange: (textoEnlace) => props.setAttributes({ textoEnlace }),
                                    value: props.attributes.textoEnlace,
                                },
                            )
                        ),
                    ),

                    // wp.element.createElement('i', { className: 'bi bi-arrow-right' })

                    wp.element.createElement(
                        wp.blockEditor.URLInput,
                        {
                            // tagName: 'a',
                            placeholder: 'Selecciona o introduce una URL...',
                            onChange: (enlace) => props.setAttributes({ enlace }),
                            value: props.attributes.enlace,
                        }
                    ),
                ),
            ),
        )
    },

    save: (props) => {
        return wp.element.createElement('div', { id: 'enlaces-interes' },
            wp.element.createElement(
                'div', { className: props.className + ' card' },

                wp.element.createElement('div', { className: 'card-body text-center' },
                    wp.element.createElement('img', { className: 'card-img-top mx-auto', src: props.attributes.image, height: '216', style: 'object-fit: contain;' }),

                ),
                wp.element.createElement('div', { className: 'link-selector card-footer bg-transparent ', style: 'border: none;' },
                    wp.element.createElement('div', { className: 'text-center ' },
                        wp.element.createElement('a', {
                            href: props.attributes.enlace,
                            target: '_blank',

                            rel:"noopener"
                        },
                            wp.element.createElement(
                                wp.blockEditor.RichText.Content,
                                {
                                    tagName: 'p',
                                    
                                },
                            ),
                            props.attributes.textoEnlace,
                            wp.element.createElement('i', { className: 'bi bi-arrow-right ps-2' })

                        ),
                    ),
                    // wp.element.createElement('i', { className: 'bi bi-arrow-right' })
                ),
            ),
        )
    },
});

