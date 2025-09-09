wp.blocks.registerBlockType("card-alargado-tipo-d/block", {
    title: "Card Alargado Tipo D",
    icon: "location-alt",
    category: "theme",
    attributes: {
        fecha: { type: "string" },
        lugar: { type: "string" },
        titulo: { type: "string" },
        resumen: { type: "string" },
        descarga: { type: "string" },
        detalles: { type: "string" },
        texto_enlace:{type: "string"}
    },
    edit: (props) => {
        const { RichText, MediaUpload, URLInput } = wp.blockEditor;
        const { Button } = wp.components;

        return wp.element.createElement(
            "div", { className: "card-alargado-container container m-2 p-2 b-alargado-container" },
            wp.element.createElement("div", { className: "card-alargado row m-2" },
                wp.element.createElement("div", { className: "row" },
                     wp.element.createElement(RichText, {
                         tagName: "p",
                         placeholder: "Ingrese fecha...",
                         className: "rectangular-card-text",
                         onChange: (fecha) => props.setAttributes({ fecha }),
                         value: props.attributes.fecha,
                     }),
                 ),
                 wp.element.createElement("div", { className: "row" },
                     wp.element.createElement(RichText, {
                         tagName: "p",
                         placeholder: "Ingrese lugar...",
                         className: "rectangular-card-text",
                         onChange: (lugar) => props.setAttributes({ lugar }),
                         value: props.attributes.lugar,
                     }),
                 ),
                wp.element.createElement("div", { className: "row" },
                    wp.element.createElement(RichText, {
                        tagName: "p",
                        placeholder: "Titulo...",
                        className: "rectangular-card-title mb-1",
                        onChange: (titulo) => props.setAttributes({ titulo }),
                        value: props.attributes.titulo,
                    }),
                ),
                wp.element.createElement("div", { className: "row" },
                    wp.element.createElement(RichText, {
                        tagName: "p",
                        placeholder: "Resumen...",
                        className: "rectangular-card-text",
                        onChange: (resumen) => props.setAttributes({ resumen }),
                        value: props.attributes.resumen
                    })
                ),
                wp.element.createElement("div", { className: "row link-selector card-footer bg-transparent " },
                    wp.element.createElement("div", { className: "col col-4" },
                        wp.element.createElement("div", null,
                            wp.element.createElement(RichText, {
                                tagName: "p",
                                className: "text-lg-end"
                            }),
                            wp.element.createElement(MediaUpload, {
                                onSelect: (media) => props.setAttributes({ descarga: media.url }),
                                allowedTypes: ["application/pdf", "application/msword", "application/vnd.openxmlformats-officedocument.wordprocessingml.document"],
                                render: ({ open }) => wp.element.createElement(Button, {
                                    onClick: open,
                                    value: "Descargar",
                                    className: "button button-primary",
                                }, "Seleccionar archivo")
                            }),
                            props.attributes.descarga && wp.element.createElement("a", {
                                href: props.attributes.descarga,
                                download: true,
                                className: "text-lg-end",
                            }, )
                        )
                    ),
                    wp.element.createElement("div", { className: "col col-4" },
                        wp.element.createElement("div", { className: "row" },
                            wp.element.createElement(RichText, {
                                tagName: "p",
                                placeholder: "Texto para enlace...",
                                className: "rectangular-card-text",
                                onChange: (texto_enlace) => props.setAttributes({ texto_enlace }),
                                value: props.attributes.texto_enlace
                            })
                        ),
                        wp.element.createElement(URLInput, {
                            placeholder: "Introduce una URL...",
                            onChange: (detalles) => props.setAttributes({ detalles }),
                            value: props.attributes.detalles
                        })
                    )
                )
            )
        );
    },
    save: (props) => {
        const { fecha, lugar, titulo, resumen, descarga, detalles, texto_enlace } = props.attributes;
    
        return wp.element.createElement(
            "div", { className: "card-alargado-container container" },
            wp.element.createElement("div", { className: "card-alargado row b-alargado-container p-1" },
                wp.element.createElement("div", { className: "col" },
                    wp.element.createElement("p", { className: "card-text" },
                        wp.element.createElement("small", { className: "text-muted" }, fecha),
                        wp.element.createElement("small", { className: "text-muted" }, " | "),
                        wp.element.createElement("small", { className: "text-muted" }, lugar)
                    )
                ),
                wp.element.createElement("div", { className: "row" },
                    wp.element.createElement("h1", { className: "rectangular-card-title" }, titulo)
                ),
                wp.element.createElement("div", { className: "row" },
                    wp.element.createElement("h4", { className: "rectangular-card-text" }, resumen)
                ),
                wp.element.createElement("div", { className: "row link-selector card-footer bg-transparent" },
                    // Descarga de PDF
                    wp.element.createElement("div", { className: "col col-4" }),
                    wp.element.createElement("div", { className: "col col-4 text-lg-end" },
                        descarga && wp.element.createElement("a", {
                            href: descarga,
                            download: true,
                            className: "text-lg-end",
                        }, "Descargar PDF", wp.element.createElement("span", { className: "bi bi-download ms-2" }))
                    ),
                    // Ver Comunicado           
                    wp.element.createElement("div", { className: "col col-4 text-lg-end" },
                        detalles && wp.element.createElement("a", {
                            href: detalles,
                            target: "_blank",
                            rel: "noopener noreferrer",
                            className: "text-lg-end",
                        }, texto_enlace, wp.element.createElement("span", { className: "bi bi-arrow-right ms-2" }))
                    )
                )
            )
        );
    }
    
});
