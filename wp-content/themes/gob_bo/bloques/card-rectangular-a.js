wp.blocks.registerBlockType('card-rectangular-a/block', {
    title: 'Card Rectangular Tipo A',
    icon: 'grid-view',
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
      enlace:{
        type: 'string'
      },
    },
  
    edit: (props) => {
      return wp.element.createElement(
      'div',{ className: 'rectangular-card-container' }, // Contenedor del card
          
        wp.element.createElement(
          'div',
          { className: 'rectangular-card' },
     
          wp.element.createElement(
            'div',
            { className: 'rectangular-card-body' },
            
            wp.element.createElement(wp.blockEditor.RichText, {
              tagName: 'h5',
              placeholder: 'Título...',
              className: 'rectangular-card-title',
              onChange: (titulo) => props.setAttributes({ titulo }),
              value: props.attributes.titulo,
            }),
            wp.element.createElement(wp.blockEditor.RichText, {
              tagName: 'p',
              placeholder: 'Descripción...',
              className: 'rectangular-card-text',
              onChange: (descripcion) => props.setAttributes({ descripcion }),
              value: props.attributes.descripcion,
            }),
            wp.element.createElement(wp.blockEditor.URLInput, {
              placeholder: "Ingresa una URL...",
              onChange: (enlace) => props.setAttributes({ enlace }),
              value: props.attributes.enlace,
            }),
          ),
          // Agregar un MediaUpload para seleccionar un icono (o usar un ícono predeterminado)
          wp.element.createElement(wp.blockEditor.MediaUpload, {
            onSelect: (media) => props.setAttributes({ icono: media.url }),  // Selección del ícono
            allowedTypes: ['image'],
            render: ({ open }) => wp.element.createElement(
              wp.components.Button,
              { className: 'icono-selector-button', onClick: open },
              'Seleccionar Icono'
            )
          },
          
        ),
          // Mostrar el ícono seleccionado o un ícono predeterminado
          props.attributes.icono
          ? wp.element.createElement("img", { src: props.attributes.icono, className: "rectangular-card-icon" })
          : wp.element.createElement("i", { className: "bi bi-image rectangular-card-icon" }) // Icono predeterminado
      
        )
      );
    },
  
    save: (props) => {
      return wp.element.createElement(
        'a', { class:'card border-0', href: props.attributes.enlace, target: "_blank", rel: "noopener" },// Contenedor del card
        wp.element.createElement(
          'div',
          { className: 'rectangular-card' },
            wp.element.createElement(
              'div',
               { className: 'rectangular-card-body' },
              wp.element.createElement(wp.blockEditor.RichText.Content, {
                tagName: 'h5',
                className: 'rectangular-card-title',
                value: props.attributes.titulo,
              }),
              wp.element.createElement(wp.blockEditor.RichText.Content, {
                tagName: 'p',
                className: 'rectangular-card-text',
                value: props.attributes.descripcion,
              })
            ),
          // Mostrar el ícono guardado o el ícono predeterminado
          props.attributes.icono
          ? wp.element.createElement("img", { src: props.attributes.icono, className: "rectangular-card-icon" })
          : wp.element.createElement("i", { className: "bi bi-image rectangular-card-icon" }) // Icono predeterminado
      
        )
      );
    },
  });
  