wp.blocks.registerBlockType("card-rectangular-b/block", {
  title: "Card Rectangular Tipo B",
  icon: "beer",
  category: "theme",
  attributes: {
    fecha: {
      type: "string",
    },
    lugar: {
      type: "string",
    },
    titulo: {
      type: "string",
    },
    textoEnlace: {
      type: "string",
    },
    enlace: {
      type: "string",
    },
  },
  edit: (props) => {
    return wp.element.createElement(
      "div",
      { className: "rectangular-card-container" },
      wp.element.createElement(
        "div",
        { className: "rectangular-card" },

        wp.element.createElement(
          "div",
          { className: "rectangular-card-body" },
          wp.element.createElement(
            "p",
            { className: "card-text" },
            wp.element.createElement(wp.blockEditor.RichText, {
              tagName: "small",
              placeholder: "Fecha...",
              className: "text-muted",
              onChange: (fecha) => props.setAttributes({ fecha }),
              value: props.attributes.fecha,
            }),
            wp.element.createElement(
              "small",
              { className: "text-muted" },
              " | "
            ),
            wp.element.createElement(wp.blockEditor.RichText, {
              tagName: "small",
              placeholder: "Lugar...",
              className: "text-muted",
              onChange: (lugar) => props.setAttributes({ lugar }),
              value: props.attributes.lugar,
            })
          ),
          wp.element.createElement(wp.blockEditor.RichText, {
            tagName: "h1",
            placeholder: "Título...",
            className: "rectangular-card-title",
            onChange: (titulo) => props.setAttributes({ titulo }),
            value: props.attributes.titulo,
          }),
          wp.element.createElement(
            "div",
            { className: "link-selector card-footer bg-transparent " },
            wp.element.createElement(
              "a",
              null,
              wp.element.createElement(wp.blockEditor.RichText, {
                tagName: "p",
                placeholder: "Texto enlace...",
                className: "text-lg-end",
                onChange: (textoEnlace) => props.setAttributes({ textoEnlace }),
                value: props.attributes.textoEnlace,
              })
            ),
            wp.element.createElement(wp.blockEditor.URLInput, {
              placeholder: "Selecciona o introduce una URL...",
              onChange: (enlace) => props.setAttributes({ enlace }),
              value: props.attributes.enlace,
            })
          )
        )
      )
    );
  },
  save: (props) => {
    return wp.element.createElement(
      "div",
      { className: "rectangular-card-container" }, // Contenedor del card
      wp.element.createElement(
        "div",
        { className: "rectangular-card" },
        wp.element.createElement(
          "div",
          { className: "rectangular-card-body" },
          wp.element.createElement(
            "p",
            { className: "card-text" },
            wp.element.createElement(wp.blockEditor.RichText.Content, {
              tagName: "small",
              placeholder: "Fecha...",
              class: "text-muted",
              value: props.attributes.fecha,
            }),
            wp.element.createElement(
              "small",
              { className: "text-muted" },
              " | "
            ),
            wp.element.createElement(wp.blockEditor.RichText.Content, {
              tagName: "small",
              placeholder: "Lugar...",
              class: "text-muted",
              value: props.attributes.lugar,
            })
          ),
          wp.element.createElement(wp.blockEditor.RichText.Content, {
            tagName: "h5",
            className: "rectangular-card-title",
            value: props.attributes.titulo,
          }),
          wp.element.createElement(
            "div",
            {
              className: "link-selector card-footer bg-transparent ",
              style: "border: none;",
            },
            wp.element.createElement(
              "a",
              {
                href: props.attributes.enlace,
                target: "_blank",
                rel: "noopener",
              },
              wp.element.createElement(
                "p",
                {
                  class: "text-lg-end",
                },
                props.attributes.textoEnlace,
                wp.element.createElement("i", {
                  className: "bi bi-arrow-right ps-2",
                })
              )
            )
          )
        )
      )
    );
  },
});
