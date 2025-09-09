wp.blocks.registerBlockType('card-imagen/block', {
  title: 'Card de Imagen',
  icon: 'embed-photo',
  category: 'theme',
  attributes: {
    titulo: {
      type: 'string',
    },
    descripcion: {
      type: 'string',
    },
    icono: {
      type: 'string',
    },
    enlace: {
      type: 'string',
    },
  },

  edit: (props) => {
    return wp.element.createElement(
      'div',
      { className: 'simple-card-container d-flex flex-column' },

      // Campo para el enlace
      wp.element.createElement(wp.blockEditor.URLInput, {
        placeholder: "Introduce una URL...",
        onChange: (enlace) => props.setAttributes({ enlace }),
        value: props.attributes.enlace,
        className: 'mb-3', // Margen inferior
      }),

      wp.element.createElement(
        'div',
        { className: 'simple-card d-flex flex-row' },

        // Columna izquierda para la imagen
        wp.element.createElement('div', { className: 'col-md-4' },
          wp.element.createElement(wp.blockEditor.MediaUpload, {
            onSelect: (media) => props.setAttributes({ icono: media.url }),
            allowedTypes: ["image"],
            render: ({ open }) =>
              wp.element.createElement(
                wp.components.Button,
                { className: "icono-selector-button", onClick: open },
                "Seleccionar Imagen"
              )
          }),

          // Mostrar la imagen seleccionada con la clase ajustada
          props.attributes.icono
            ? wp.element.createElement("img", {
                src: props.attributes.icono,
                className: "simple-card-icon img-fluid", // Aseguramos que se ajuste al contenedor
              })
            : wp.element.createElement("i", {
                className: "bi bi-image simple-card-icon",
              })
        ),

        // Columna derecha para el contenido del card
        wp.element.createElement(
          'div',
          { className: 'col-md-8 imagen-card-body' },

          // Título del card
          wp.element.createElement(wp.blockEditor.RichText, {
            tagName: 'h5',
            placeholder: 'Título...',
            className: 'imagen-card-title',
            onChange: (titulo) => props.setAttributes({ titulo }),
            value: props.attributes.titulo,
          }),

          // Descripción del card
          wp.element.createElement(wp.blockEditor.RichText, {
            tagName: 'p',
            placeholder: 'Descripción...',
            className: 'imagen-card-text',
            onChange: (descripcion) => props.setAttributes({ descripcion }),
            value: props.attributes.descripcion,
          })
        )
      )
    );
  },

  save: (props) => {
    return wp.element.createElement(
      'div',
      { className: 'imagen-card-container d-flex flex-column p-3 m-2', style: { 
         border: "1px solid var(--texto-default)", 
         backgroundColor: "var(--background-paper)"
    }  },

      wp.element.createElement(
        'a',
        {
          className: 'card border-0',
          href: props.attributes.enlace,
          target: "_blank",
          rel: "noopener",
        },
        wp.element.createElement(
          'div',
          { className: 'imagen-card d-flex flex-row' },

          // Columna izquierda para la imagen
          wp.element.createElement(
            'div',
            { className: 'col-md-4' },
            props.attributes.icono
              ? wp.element.createElement("img", {
                  src: props.attributes.icono,
                  className: "imagen-card-icon img-fluid", // Ajuste de la imagen
                })
              : wp.element.createElement("i", {
                  className: "bi bi-image imagen-card-icon",
                })
          ),

          // Columna derecha para el contenido del card
          wp.element.createElement(
            'div',
            { className: 'col-md-8 imagen-card-body' },

            // Título del card
            wp.element.createElement(wp.blockEditor.RichText.Content, {
              tagName: 'h5',
              className: 'imagen-card-title',
              value: props.attributes.titulo,
            }),

            // Descripción del card
            wp.element.createElement(wp.blockEditor.RichText.Content, {
              tagName: 'p',
              className: 'imagen-card-text',
              value: props.attributes.descripcion,
            })
          )
        )
      )
    );
  },
});
