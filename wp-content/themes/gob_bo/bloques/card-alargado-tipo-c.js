wp.blocks.registerBlockType("card-alargado-tipo-c/block", {
    title: "Card Alargado tipo C",
    icon: "grid-view",
    category: "theme",
    attributes: {
      titulo: { type: "string" },
      descripcion: { type: "string"},
      enlace: { type: "string"},
      imagen: { type: "string" }, 
      button_text: { type: "string"},
    },
  
    edit: (props) => {
      return wp.element.createElement(
        "div",
        { className: "c-alargado-container p-3 border rounded" },
        
  
        wp.element.createElement(
          "div",
          { className: "d-flex align-items-center" },
  
          wp.element.createElement(
            wp.blockEditor.MediaUpload,
            {
              onSelect: (media) => props.setAttributes({ imagen: media.url }),
              allowedTypes: ["image"],
              render: ({ open }) =>
                wp.element.createElement(
                  "button",
                  { onClick: open, className: "btn btn-light me-3" },
                  props.attributes.imagen
                    ? wp.element.createElement("img", {
                        src: props.attributes.imagen,
                        alt: "Ícono",
                        style: { width: "50px", height: "50px", objectFit: "cover", borderRadius: "5px" },
                      })
                    : "Subir ícono"
                ),
            }
          ),
  
          wp.element.createElement(
            "div",
            { className: "flex-grow-1" },
  
            wp.element.createElement(wp.blockEditor.RichText, {
              tagName: "h5",
              placeholder: "Título principal...",
              className: "mb-1 fw-bold",
              onChange: (titulo) => props.setAttributes({ titulo }),
              value: props.attributes.titulo,
            }),
  
            wp.element.createElement(wp.blockEditor.RichText, {
              tagName: "p",
              placeholder: "Descripción breve...",
              className: "mb-0 text-muted",
              onChange: (descripcion) => props.setAttributes({ descripcion }),
              value: props.attributes.descripcion,
            }),

          ),
  
          wp.element.createElement(
            "div",
            { className: "ms-3" },
             // Campo para el enlace
         
            wp.element.createElement(wp.blockEditor.RichText, {
              tagName: "p",
              placeholder: "Texto del botón...",
              className: "mb-0 text-muted",
              onChange: (button_text) => props.setAttributes({ button_text }),
              value: props.attributes.button_text,
            }),
          )
        )
      );
    },
  
    save: (props) => {
      return wp.element.createElement(
        "div",
        { className: "c-alargado-container p-3 border rounded d-flex align-items-center" },
  
        props.attributes.imagen &&
          wp.element.createElement("img", {
            src: props.attributes.imagen,
            alt: "Ícono",
            style: { width: "50px", height: "50px", objectFit: "cover", borderRadius: "5px" },
            className: "me-3",
          }),
  
        wp.element.createElement(
          "div",
          { className: "flex-grow-1" },
  
          wp.element.createElement(wp.blockEditor.RichText.Content, {
            tagName: "h5",
            className: "mb-1 fw-bold",
            value: props.attributes.titulo,
          }),
  
          wp.element.createElement(wp.blockEditor.RichText.Content, {
            tagName: "p",
            className: "mb-0 text-muted",
            value: props.attributes.descripcion,
          })
        ),
  
        wp.element.createElement(
          "div",
          { className: "ms-3" },
          wp.element.createElement("a",{
            href: props.attributes.enlace,
            target: "_blank",
            rel: "noopener noreferrer",
            style: "margin:20px"
            },
            wp.element.createElement(wp.blockEditor.RichText.Content, {
              tagName: "span",
              className: "btn a-alargado-btn-custom  btn-secondary",
              value: props.attributes.button_text,
            },
          ),
          ),
        )
      );
    },
  });
  