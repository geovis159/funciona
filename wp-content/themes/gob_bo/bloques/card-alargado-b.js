wp.blocks.registerBlockType("card-alargado-b/block", {
    title: "Card Alargado B",
    icon: "location-alt",
    category: "theme",
    attributes: {
        titulo: {type: "string"},
        direccion: { type: "string" },
        telefono: { type: "string" },
        horario: { type: "string" },
        latitud: { type: "number", default: -16.5 }, // Latitud para La Paz
        longitud: { type: "number", default: -68.15 } // Longitud para La Paz
    },
    
    edit: (props) => {
        //datos para la inicializacion del mapa y cargado de recursos
        const { RichText } = wp.blockEditor;
        const { titulo, direccion, telefono, horario, latitud, longitud } = props.attributes;
        const mapId = `map-${props.clientId}`; // ID único para el mapa

        React.useEffect(() => {
            if (typeof L === "undefined") return; 

            const map = L.map(mapId).setView([latitud, longitud], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
            }).addTo(map);

            const marker = L.marker([latitud, longitud], { draggable: true }).addTo(map);

            marker.on('dragend', function (e) {
                const { lat, lng } = e.target.getLatLng();
                props.setAttributes({ latitud: lat, longitud: lng });
            });

            return () => {
                map.off();
                map.remove();
            };
        }, [latitud, longitud, mapId]); // Dependencias para actualizar la vista

        return wp.element.createElement(
            "div", { className: "card-alargado-container container" },
            wp.element.createElement("div", {className: "row"},
                wp.element.createElement("div", { className: "col col-4" },
                    wp.element.createElement("div", { className: "row" },
                        wp.element.createElement(RichText, {
                            tagName: "h5",
                            placeholder: "Ingrese un Título",
                            className: "text-muted",
                            onChange: (titulo) => props.setAttributes({ titulo }),
                            value: titulo,
                        })
                    ),
                   
                    wp.element.createElement("div", { className: "row" },
                        wp.element.createElement("p", null,
                            wp.element.createElement("i", { className: "bi bi-geo-alt-fill" }),
                            " Dirección:"
                        ),
                        wp.element.createElement(RichText, {
                            tagName: "p",
                            placeholder: "Ingrese dirección",
                            className: "text-muted",
                            onChange: (direccion) => props.setAttributes({ direccion }),
                            value: direccion,
                        })
                    ),
                    wp.element.createElement("div", { className: "row" },
                        wp.element.createElement("p", null,
                            wp.element.createElement("i", { className: "bi bi-telephone-fill" }),
                            " Teléfonos:"
                        ),
                        wp.element.createElement(RichText, {
                            tagName: "p",
                            placeholder: "Ingrese un número telefónico...",
                            className: "text-muted",
                            onChange: (telefono) => props.setAttributes({ telefono }),
                            value: telefono,
                        })
                    ),
                    wp.element.createElement("div", { className: "row" },
                        wp.element.createElement("p", null,
                            wp.element.createElement("i", { className: "bi bi-clock" }),
                            " Horarios de atención:"
                        ),
                       
                        wp.element.createElement(wp.components.TextareaControl, {
                            tagNmae:"p",
                            placeholder: "Ingrese horario de atención",
                            className: "text-muted",
                            onChange: (horario) => props.setAttributes({ horario }),
                            value: horario, 
                            rows: 5, 
                          }),
                          
                    )
                ),
                wp.element.createElement("div", { className: "col col-8" },
                    wp.element.createElement("div", {
                        id: mapId,  // ID único
                        style: { width: "100%", height: "300px" }
                    })
                )
            )
        );
    },
    
   /* save: (props) => {
        const { direccion, telefono, horario, latitud, longitud, titulo } = props.attributes;

        return wp.element.createElement(
            "div", { className: "container b-alargado-container",
                
             },
            wp.element.createElement("div", { className: "row" },
                wp.element.createElement("div", { className: "col col-4" },
                

                    wp.element.createElement("div", { className: "row" },
                        
                        wp.element.createElement("h5", { className: "text-muted" }, titulo)

                    ),
                    wp.element.createElement("div", { className: "row" },
                        wp.element.createElement("p", null,
                            wp.element.createElement("i", { className: "bi bi-geo-alt-fill" }),
                            " Dirección:"
                        ),
                        wp.element.createElement("p", { className: "text-muted" }, direccion)
                    ),
                    wp.element.createElement("div", { className: "row" },
                        wp.element.createElement("p", null,
                            wp.element.createElement("i", { className: "bi bi-telephone-fill" }),
                            " Teléfonos:"
                        ),
                        wp.element.createElement("p", { className: "text-muted" }, telefono)
                    ),
                    wp.element.createElement("div", { className: "row" },
                        wp.element.createElement("p", null,
                            wp.element.createElement("i", { className: "bi bi-clock" }),
                            " Horarios de atención:"
                        ),
                        wp.element.createElement("p", { className: "text-muted" }, horario)
                    )
                ),
                wp.element.createElement("div", { className: "col col-8" },
                    wp.element.createElement("div", {
                        id: "map",
                        style: { width: "100%", height: "300px" }
                    }),
                    wp.element.createElement("script", {
                        dangerouslySetInnerHTML: {
                            __html: `
                                document.addEventListener("DOMContentLoaded", function() {
                                    const map = L.map("map").setView([${latitud}, ${longitud}], 13);
                                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                        maxZoom: 19,
                                    }).addTo(map);
                                    L.marker([${latitud}, ${longitud}]).addTo(map);
                                });
                            `,
                        },
                    })
                )
            )
        );
    },*/

    save: (props) => {
        const { direccion, telefono, horario, latitud, longitud, titulo } = props.attributes;
    
        return wp.element.createElement(
            "div", { className: "container b-alargado-container" },
            wp.element.createElement("div", { className: "row" },
                // Columna de datos (4 columnas)
                wp.element.createElement("div", { className: "col-5" },
                    wp.element.createElement("div", { className: "row mt-3" },
                        wp.element.createElement("h5", { className: "text-muted" }, titulo)
                    ),
                    wp.element.createElement("div", { className: "row mb-3" },
                        wp.element.createElement("p", null,
                            wp.element.createElement("i", { className: "bi bi-geo-alt-fill me-2" }),
                            "Dirección:"
                        ),
                        wp.element.createElement("p", { className: "text-muted" }, direccion)
                    ),
                    wp.element.createElement("div", { className: "row mb-3" },
                        wp.element.createElement("p", null,
                            wp.element.createElement("i", { className: "bi bi-telephone-fill me-2" }),
                            "Teléfonos:"
                        ),
                        wp.element.createElement("p", { className: "text-muted" }, telefono)
                    ),
                    wp.element.createElement("div", { className: "row" },
                        wp.element.createElement("p", null,
                            wp.element.createElement("i", { className: "bi bi-clock me-2" }),
                            "Horarios de atención:"
                        ),
                        wp.element.createElement("p", { className: "text-muted" }, horario)
                    )
                ),
                // Columna del mapa (8 columnas)
                wp.element.createElement("div", { className: "col-7 mt-2" },
                    wp.element.createElement("div", {
                        id: "map",
                        style: { width: "100%", height: "300px" }
                    }),
                    wp.element.createElement("script", {
                        dangerouslySetInnerHTML: {
                            __html: `
                                document.addEventListener("DOMContentLoaded", function() {
                                    const map = L.map("map").setView([${latitud}, ${longitud}], 13);
                                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                        maxZoom: 19,
                                    }).addTo(map);
                                    L.marker([${latitud}, ${longitud}]).addTo(map);
                                });
                            `,
                        },
                    })
                )
            )
        );
    },
    
    
});
