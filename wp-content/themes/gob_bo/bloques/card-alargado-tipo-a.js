wp.blocks.registerBlockType("card-alargado-tipo-a/block", {
  title: "Card Alargado tipo A",
  icon: "beer",
  category: "theme",
  attributes: {
    titulo: {
      type: "string",
      default: "Modalidades",
    },
    nombre_tramite: {
      type: "string",
    },
    datos_adicionales: {
      type: "string",
    },
    enlace: {
      type: "string",
    },
    modalidad: {
      type: "string",
      default: "virtual", // "virtual" o "presencial"
    },
    text_button:{
      type:"string"
    }
  },

  edit: (props) => {
    return wp.element.createElement(
      "div",
      { className: "a-alargado-container" },

      // Campo para el enlace
      wp.element.createElement(wp.blockEditor.URLInput, {
        placeholder: "Introduce una URL para 'Ver detalles'...",
        onChange: (enlace) => props.setAttributes({ enlace }),
        value: props.attributes.enlace,
      }),

      // Card contenedor principal
      wp.element.createElement(
        "div",
        { className: "card a-alargado-custom shadow-sm" },

        // Control de Radio para seleccionar modalidad
        wp.element.createElement(wp.components.RadioControl, {
          label: "Selecciona la modalidad",
          selected: props.attributes.modalidad,
          options: [
            { label: "Virtual", value: "virtual" },
            { label: "Presencial", value: "presencial" },
          ],
          onChange: (modalidad) => props.setAttributes({ modalidad }),
        }),
        wp.element.createElement("br"),
        
        wp.element.createElement(
          "div",
          { className: "d-flex justify-content-between align-items-center mb-2" },
          wp.element.createElement(
            "div",
            { className: "a-alargado-modalities" },
            wp.element.createElement("span", { className: "fw-bold" }, props.attributes.titulo),
            " | ",
            props.attributes.modalidad === "virtual"
              ? wp.element.createElement("span", {},
                  wp.element.createElement("i", { className: "bi bi-laptop me-1" }),
                  "Virtual"
                )
              : wp.element.createElement("span", {},
                  wp.element.createElement("i", { className: "bi bi-people me-1" }),
                  "Presencial"
                )
          )
        ),

        // Contenido del título y datos adicionales
        wp.element.createElement(
          "div",
          { className: "d-flex justify-content-between align-items-center" },
          wp.element.createElement(
            "div",
            {},
            // Nombre del Trámite
            wp.element.createElement("br"),
            wp.element.createElement(wp.blockEditor.RichText, {
              tagName: "h5",
              placeholder: "Nombre del Trámite",
              className: "a-alargado-title",
              onChange: (nombre_tramite) => props.setAttributes({ nombre_tramite }),
              value: props.attributes.nombre_tramite,
            }),
            wp.element.createElement("br"),
            // Datos adicionales
            wp.element.createElement(wp.blockEditor.RichText, {
              tagName: "div",
              placeholder: "Datos adicionales",
              className: "a-alargado-additional-info",
              onChange: (datos_adicionales) => props.setAttributes({ datos_adicionales }),
              value: props.attributes.datos_adicionales,
            }),
            wp.element.createElement("br"),

            //texto del boton
            wp.element.createElement(wp.blockEditor.RichText, {
              tagName: "p",
              placeholder: "Texto del botón",
              className: "a-alargado-title",
              onChange: (text_button) => props.setAttributes({ text_button }),
              value: props.attributes.text_button,
            }),
          ),

        )
      )
    );
  },

  save: (props) => {
    return wp.element.createElement(
      "div",
      {
              className: "a-alargado-container",
              style: "margin:20px;"
      },
      wp.element.createElement(
        "div",
        { className: "card a-alargado-custom shadow-sm",
          style:"border-color: var(--texto-default);"
         },

        // Modalidades (Save: Mostrar solo la modalidad seleccionada)
        wp.element.createElement(
          "div",
          { className: "d-flex justify-content-between align-items-center mb-2" },
          wp.element.createElement(
            "div",
            { className: "a-alargado-modalities",
              style: "padding:5px"
            },
            wp.element.createElement("span", { className: "fw-bold" }, props.attributes.titulo),
            " | ",
            props.attributes.modalidad === "virtual"
              ? wp.element.createElement("span", {},
                  wp.element.createElement("i", { className: "bi bi-laptop me-1" }),
                  "Virtual"
                )
              : wp.element.createElement("span", {},
                  wp.element.createElement("i", { className: "bi bi-people me-1" }),
                  "Presencial"
                )
          )
        ),

        // Contenido del título y datos adicionales
        wp.element.createElement(
          "div",
          { className: "d-flex justify-content-between align-items-center",
            style: "padding:10px"

           },
          wp.element.createElement(
            "div",
            {},
            wp.element.createElement(wp.blockEditor.RichText.Content, {
              tagName: "h5",
              className: "a-alargado-title",
              value: props.attributes.nombre_tramite,
            }),
            wp.element.createElement("br"),
            wp.element.createElement(wp.blockEditor.RichText.Content, {
              tagName: "p",
              className: "a-alargado-additional-info",
              value: props.attributes.datos_adicionales,
            })
          ),

          // Botón de "Ver detalles"
          wp.element.createElement("a",{
          href: props.attributes.enlace,
          target: "_blank",
          rel: "noopener noreferrer",
          style: "margin:20px"
          },
          wp.element.createElement(wp.blockEditor.RichText.Content, {
            tagName: "span",
            className: "btn a-alargado-btn-custom  btn-secondary",
            value: props.attributes.text_button,
          },
        ),
        ),
          
        )
      )
    );
  },
});
