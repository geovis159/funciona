wp.blocks.registerBlockType("card-nota/block", {
  title: "Card de nota de prensa",
  icon: "beer",
  category: "theme",
  attributes: {
    titulo: {
      type: "string",
      // source: 'html',
      // selector: 'h5',
    },
    fecha: {
      type: "string",
      // source: 'html',
      // selector: 'small',
    },
    lugar: {
      type: "string",
      // source: 'html',
      // selector: 'small',
    },
    image: {
      type: "string",
      source: "attribute",
      selector: "img",
      attribute: "src",
    },
    enlace: {
      type: "string",
      // source: 'html',
      // attribute: 'href',
      // selector: 'a',
      // source: 'html',
      // // attribute: 'href',
      // selector: 'a',
    },
    textoEnlace: {
      type: "string",
      // source: 'html',
      // selector: 'p',
    },
  },
  edit: (props) => {
    // style:'border-radius: 20px;background-color: #ffffff;border: 1px solid #424740;'
    return wp.element.createElement(
      "div",
      { id: "nota-prensa" },
      wp.element.createElement(
        "div",
        { className: props.className + " card h-100" },
        wp.element.createElement("img", {
          className: "card-img-top mx-auto",
          src: props.attributes.image,
          with: "50",
          height: "270",
        }),
        wp.element.createElement(
          "div",
          { className: "card-body" },
          wp.element.createElement(wp.blockEditor.MediaUpload, {
            onSelect: (media) => props.setAttributes({ image: media.url }),
            allowedTypes: "image",
            render: ({ open }) =>
              wp.element.createElement(
                "button",
                { onClick: open, className: "btn btn-secondary" },
                "Seleccionar Imagen",
                wp.element.createElement("i", {
                  className: "bi bi-upload ps-2",
                })
              ),
          }),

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
            tagName: "h5",
            placeholder: "Título...",
            className: "card-title",
            onChange: (titulo) => props.setAttributes({ titulo }),
            value: props.attributes.titulo,
          })
        ),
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

          // wp.element.createElement('i', { className: 'bi bi-arrow-right' })

          wp.element.createElement(wp.blockEditor.URLInput, {
            // tagName: 'a',
            placeholder: "Selecciona o introduce una URL...",
            onChange: (enlace) => props.setAttributes({ enlace }),
            value: props.attributes.enlace,
          })
        )
      )
    );
  },

  save: (props) => {
    return wp.element.createElement(
      "div",
      { id: "nota-prensa" },
      wp.element.createElement(
        "div",
        { className: props.className + " card h-100" },
        wp.element.createElement("img", {
          className: "card-img-top mx-auto",
          src: props.attributes.image,
          height: "270",
          style: "object-fit: cover;",
        }),
        wp.element.createElement(
          "div",
          { className: "card-body" },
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
            placeholder: "Título...",
            class: "card-title",
            value: props.attributes.titulo,
          })
        ),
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
                // tagName: 'p',
                class: "text-lg-end",
                // value: props.attributes.textoEnlace,
              },
              props.attributes.textoEnlace,
              wp.element.createElement("i", {
                className: "bi bi-arrow-right ps-2",
              })
            )
          )
          
          // wp.element.createElement('i', { className: 'bi bi-arrow-right' })
        )
      )
    );
  },
});
