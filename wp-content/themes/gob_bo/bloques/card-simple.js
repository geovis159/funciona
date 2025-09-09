wp.blocks.registerBlockType("card-simple/block", {
  title: "Card Simple",
  icon: "embed-generic",
  category: "theme",
  attributes: {
    titulo: {
      type: "string",
    },
    enlace: {
      type: "string",
    },
    icono: {
      type: "string",
    },
  },

  // Edit mode: Editor view of the block
  edit: (props) => {
    return wp.element.createElement(
      "div",
      { className: "simple-card-container" },

      // URLInput para capturar la URL del enlace
      wp.element.createElement(wp.blockEditor.URLInput, {
        placeholder: "Introduce una URL...",
        onChange: (enlace) => props.setAttributes({ enlace }),
        value: props.attributes.enlace,
      }),

      wp.element.createElement(
        "div",
        { className: "simple-card" },
        wp.element.createElement(
          "div",
          { className: "simple-card-body" },

          // Cargar el icono
          wp.element.createElement(wp.blockEditor.MediaUpload, {
            onSelect: (media) => props.setAttributes({ icono: media.url }),
            allowedTypes: ["image"],
            render: ({ open }) =>
              wp.element.createElement(
                wp.components.Button,
                { className: "icono-selector-button", onClick: open },
                "Seleccionar Icono"
              )
          }),

          // Mostrar el ícono seleccionado o un ícono predeterminado
          props.attributes.icono
            ? wp.element.createElement("img", { src: props.attributes.icono, className: "simple-card-icon" })
            : wp.element.createElement("i", { className: "fas fa-hand-pointer simple-card-icon" }),

          // Campo para el título
          wp.element.createElement(wp.blockEditor.RichText, {
            tagName: "h5",
            placeholder: "simple Virtual",
            className: "simple-card-title",
            onChange: (titulo) => props.setAttributes({ titulo }),
            value: props.attributes.titulo,
          })
        )
      )
    );
  },

  // Save mode: Rendered view of the block
  save: (props) => {
    return wp.element.createElement(
      "a", 
      {
        href: props.attributes.enlace, 
        target: "_blank", 
        rel: "noopener noreferrer", // Agrega "noreferrer" por seguridad adicional
        className: "simple-card-container"
      },
      wp.element.createElement(
        "div",
        { className: "simple-card" },

        wp.element.createElement(
          "div",
          { className: "simple-card-body" },

          // Mostrar el ícono guardado o el ícono predeterminado
          props.attributes.icono
            ? wp.element.createElement("img", { src: props.attributes.icono, className: "simple-card-icon" })
            : wp.element.createElement("i", { className: "fas fa-hand-pointer simple-card-icon" }),

          // Mostrar el título guardado
          wp.element.createElement(wp.blockEditor.RichText.Content, {
            tagName: "h5",
            className: "simple-card-title",
            value: props.attributes.titulo,
          })
        )
      )
    );
  },
});
