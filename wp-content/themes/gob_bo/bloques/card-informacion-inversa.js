wp.blocks.registerBlockType("card-informacion-inversa/block", {
    title: "Card de Información Inversa",
    icon: "embed-post",
    category: "theme",
    attributes: {
      titulo: { type: "string" },
      resumen: { type: "string" },
      image: { type: "string" },
      fecha_inicio: { type: "string" },
      fecha_fin: { type: "string" },
      enlace: { type: "string" },
      textoEnlace: { type: "string" },
    },
  
    // Edit mode: Editor view of the block
    edit: (props) => {
      return wp.element.createElement(
        "div",
        { className: "card", style: { width: "18rem" } },
  
        // Imagen
        wp.element.createElement(
          wp.blockEditor.MediaUpload,
          {
            onSelect: (media) => props.setAttributes({ image: media.url }),
            allowedTypes: "image",
            render: ({ open }) =>
              wp.element.createElement(
                "button",
                { onClick: open, className: "btn btn-secondary" },
                "Seleccionar Imagen",
                wp.element.createElement("i", { className: "bi bi-upload ps-2" })
              ),
          }
        ),
  
        // Contenido del card
        wp.element.createElement(
          "div",
          { className: "card-body" },
  
          // Título
          wp.element.createElement(wp.blockEditor.RichText, {
            tagName: "h5",
            placeholder: "Título...",
            className: "card-title",
            onChange: (titulo) => props.setAttributes({ titulo }),
            value: props.attributes.titulo,
          }),
  
          // Resumen
          wp.element.createElement(wp.blockEditor.RichText, {
            tagName: "p",
            placeholder: "Resumen...",
            className: "card-text",
            onChange: (resumen) => props.setAttributes({ resumen }),
            value: props.attributes.resumen,
          }),
  
          // Fechas
          wp.element.createElement("p", { className: "text-muted mb-1" }, "Inicio:"),
          wp.element.createElement(wp.blockEditor.RichText, {
            tagName: "small",
            placeholder: "Fecha de inicio",
            className: "text-muted",
            onChange: (fecha_inicio) => props.setAttributes({ fecha_inicio }),
            value: props.attributes.fecha_inicio,
          }),
          wp.element.createElement("p", { className: "text-muted mb-1" }, "Finalización:"),
          wp.element.createElement(wp.blockEditor.RichText, {
            tagName: "small",
            placeholder: "Fecha de finalización",
            className: "text-muted",
            onChange: (fecha_fin) => props.setAttributes({ fecha_fin }),
            value: props.attributes.fecha_fin,
          })
        ),
  
        // URLInput y texto del enlace en el editor
        wp.element.createElement(
          "div",
          { className: "link-selector card-footer bg-transparent text-end" },
          wp.element.createElement(wp.blockEditor.RichText, {
            tagName: "span",
            placeholder: "Texto enlace...",
            onChange: (textoEnlace) => props.setAttributes({ textoEnlace }),
            value: props.attributes.textoEnlace,
            className: "me-2",
          }),
          wp.element.createElement(wp.blockEditor.URLInput, {
            placeholder: "Selecciona o introduce una URL...",
            onChange: (enlace) => props.setAttributes({ enlace }),
            value: props.attributes.enlace,
          })
        )
      );
    },
  
    // Save mode: How the block is rendered in the frontend
    save: (props) => {
      return wp.element.createElement(
      "div",
    { 
        className: "card p-2 m-2", 
        style: { 
            width: "18rem", 
            border: "1px solid var(--texto-default)", 
            backgroundColor: "var(--background-paper)" 
        } 
    },
  
        // Título
        wp.element.createElement(wp.blockEditor.RichText.Content, {
          tagName: "h5",
          className: "card-title",
          value: props.attributes.titulo,
        }),
  
        // Resumen
        wp.element.createElement(wp.blockEditor.RichText.Content, {
          tagName: "p",
          className: "card-text",
          value: props.attributes.resumen,
          style: { 
            backgroundColor: "var(--background-paper)" 
        } 
        }),
  
        // Imagen
        props.attributes.image &&
          wp.element.createElement("img", {
            src: props.attributes.image,
            alt: "Imagen del card",
            className: "card-img-top",
          }),
  
        // Fechas
        wp.element.createElement(
          "div",
          { className: "text-muted mt-2" },
          wp.element.createElement("p", { className: "mb-1" }, "Inicio:"),
          wp.element.createElement(wp.blockEditor.RichText.Content, {
            tagName: "small",
            value: props.attributes.fecha_inicio,
          }),
          wp.element.createElement("p", { className: "mb-1" }, "Finalización:"),
          wp.element.createElement(wp.blockEditor.RichText.Content, {
            tagName: "small",
            value: props.attributes.fecha_fin,
          })
        ),
  
        // Enlace en la esquina inferior derecha tipo_contratacion
        props.attributes.enlace &&
          wp.element.createElement(
            "div",
            { className: "card-footer bg-transparent text-end" },
            wp.element.createElement(
              "a",
              {
                href: props.attributes.enlace,
                target: "_blank",
                rel: "noopener noreferrer",
                className: "text-decoration-none",
              },
              props.attributes.textoEnlace || "Ver más"
            )
          )
      );
    },
  });
  