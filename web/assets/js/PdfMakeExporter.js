/**
 * @file Archivo: PdfMakeExporter.js
 * @description Clase reutilizable para exportar un PDF usando pdfmake.
 * @version 1.2 - Corregida la definición de fuentes para pdfmake y manejo de tablas vacías.
 */
class PdfMakeExporter {
    // ... constructor, _generateTimestamp, y _scrapeDataFromDOM no cambian ...
    constructor(config) {
        if (!config || !config.sourceElementId) {
            throw new Error(
                "La configuración debe incluir el 'sourceElementId' de donde leer los datos."
            );
        }
        this.sourceElement = document.getElementById(config.sourceElementId);
        if (!this.sourceElement) {
            throw new Error(
                `No se encontró ningún elemento con el ID: "${config.sourceElementId}"`
            );
        }
        this.config = {
            filename: "documento",
            ...config,
        };
    }

    _generateTimestamp() {
        const d = new Date();
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, "0");
        const day = String(d.getDate()).padStart(2, "0");
        const hours = String(d.getHours()).padStart(2, "0");
        const minutes = String(d.getMinutes()).padStart(2, "0");
        const seconds = String(d.getSeconds()).padStart(2, "0");
        return `${year}${month}${day}_${hours}${minutes}${seconds}`;
    }

    _scrapeDataFromDOM() {
        const data = {
            headerInfo: [],
            mainTable: { header: [], body: [] },
            totalsTable: [],
            summaryTable: [],
        };

        const headerRows = this.sourceElement.querySelectorAll(
            "#tablaDetalleimpini tbody tr"
        );
        headerRows.forEach((row) => {
            data.headerInfo.push(
                Array.from(row.querySelectorAll("td")).map((td) =>
                    td.textContent.trim()
                )
            );
        });

        const mainTableEl =
            this.sourceElement.querySelector("#tablaDetalleimp");
        if (mainTableEl) {
            const mainHeader = mainTableEl.querySelectorAll("thead th");
            data.mainTable.header = Array.from(mainHeader).map((th) => ({
                text: th.textContent.trim(),
                style: "tableHeader",
            }));
            const mainBodyRows = mainTableEl.querySelectorAll("tbody tr");
            mainBodyRows.forEach((row) => {
                data.mainTable.body.push(
                    Array.from(row.querySelectorAll("td")).map((td) =>
                        td.textContent.trim()
                    )
                );
            });
        }

        const totalsTableEl =
            this.sourceElement.querySelector("#tablaDetalleimp2");
        if (totalsTableEl) {
            const totalsRows = totalsTableEl.querySelectorAll("tbody tr");
            totalsRows.forEach((row) => {
                data.totalsTable.push(
                    Array.from(row.querySelectorAll("td")).map((td) =>
                        td.textContent.trim()
                    )
                );
            });
        }

        const summaryTableEl =
            this.sourceElement.querySelector("#tablaDetalleimp3");
        if (summaryTableEl) {
            const summaryRows = summaryTableEl.querySelectorAll("tbody tr");
            summaryRows.forEach((row) => {
                data.summaryTable.push(
                    Array.from(row.querySelectorAll("td")).map((td) => ({
                        text: td.textContent.trim(),
                        style: td.classList.contains("fw-bold")
                            ? "boldText"
                            : "normalText",
                    }))
                );
            });
        }

        return data;
    }

    generate() {
        console.log("Iniciando generación de PDF con pdfmake...");

        try {
            const data = this._scrapeDataFromDOM();
            const finalFilename = `${
                this.config.filename
            }_${this._generateTimestamp()}.pdf`;

            const cab = this.cabeceraData || {
                exportador: "",
                nave: "",
                viaje: "",
                factura: "",
                fechaZarpe: "",
                tc: "",
            };
            const filas = this.filasDetalle || [];
            const tot = this.totales || { honorarios: "", iva: "", total: "" };

            const content = [
                {
                    text: "DETALLE DE HONORARIOS",
                    style: "header",
                    alignment: "center",
                },
            ];

            if (data.headerInfo.length > 0) {
                content.push({
                    style: "infoTable",
                    table: { widths: ["*", "*"], body: data.headerInfo },
                    layout: "noBorders",
                });
            }

            if (data.mainTable.body.length > 0) {
                content.push({
                    style: "mainTable",
                    table: {
                        headerRows: 1,
                        widths: [
                            "*",
                            "*",
                            "*",
                            "*",
                            "auto",
                            "auto",
                            "auto",
                            "auto",
                            "auto",
                        ],
                        body: [data.mainTable.header, ...data.mainTable.body],
                    },
                });
            }

            if (data.totalsTable.length > 0) {
                content.push({
                    style: "totalsTable",
                    table: {
                        widths: ["*", "*", "*", "*", "*", "*"],
                        body: data.totalsTable,
                    },
                    alignment: "right",
                });
            }

            if (data.summaryTable.length > 0) {
                content.push({
                    style: "summaryTable",
                    table: {
                        widths: ["*", "auto"],
                        body: data.summaryTable,
                    },
                    layout: "noBorders",
                    alignment: "right",
                });
            }

            const docDefinition = {
                pageSize: "LETTER",
                pageMargins: [30, 30, 30, 30],
                content: [
                    {
                        text: "DETALLE DE HONORARIOS",
                        style: "header",
                        alignment: "center",
                        margin: [0, 0, 0, 20],
                    },
                    {
                        columns: [
                            [
                                { text: "EXPORTADOR", bold: true },
                                { text: "NAVE", bold: true },
                                { text: "Viaje Interno", bold: true },
                                {
                                    text: `Factura N°: ${cab.factura}`,
                                    bold: true,
                                },
                            ],
                            [
                                { text: cab.exportador },
                                { text: cab.nave },
                                { text: cab.viaje },
                                {
                                    text: `Fec.Zarpe: ${cab.fechaZarpe}   T/C: ${cab.tc}`,
                                    alignment: "right",
                                },
                            ],
                        ],
                        columnGap: 20,
                        margin: [0, 0, 0, 10],
                    },
                    {
                        table: {
                            headerRows: 1,
                            widths: [
                                "*",
                                "*",
                                "*",
                                "*",
                                "auto",
                                "auto",
                                "auto",
                                "auto",
                                "auto",
                            ],
                            body: [
                                [
                                    "Pto.Embarque",
                                    "Ref.Exportador",
                                    "Especie",
                                    "Tarifa",
                                    "Cajas",
                                    "Pallets",
                                    "Agente",
                                    "Honorarios",
                                ],
                                ...filas,
                            ],
                        },
                        layout: "lightHorizontalLines",
                        margin: [0, 0, 0, 10],
                    },
                    {
                        table: {
                            widths: ["*", "auto"],
                            body: [
                                ["Total Honorarios", tot.honorarios],
                                ["I.V.A.", tot.iva],
                                [
                                    { text: "TOTAL", bold: true },
                                    { text: tot.total, bold: true },
                                ],
                            ],
                        },
                        layout: "noBorders",
                        alignment: "right",
                    },
                ],
                styles: {
                    header: { fontSize: 18, bold: true },
                },
            };

            if (data && data[0]) {
                pdfMake.createPdf(docDefinition).open();
                console.log("PDF generado y abierto en una nueva pestaña.");
            }
        } catch (error) {
            console.error("Error al generar el PDF con pdfmake:", error);
            // Opcional: Mostrar un mensaje de error al usuario.
            alert(
                "Ocurrió un error al generar el PDF. Revise la consola para más detalles."
            );
        }
    }

    setCabeceraData(datos) {
        this.cabeceraData = datos;
    }
    setFilasDetalle(filas) {
        this.filasDetalle = filas;
    }
    setTotales(totales) {
        this.totales = totales;
    }
}

const datosCabecera = {
    exportador: document.getElementById("nombrepuerto").textContent.trim(),
    nave: document.getElementById("nombrenave").textContent.trim(),
    viaje: document.getElementById("indice").value,
    factura: "20320",
    fechaZarpe: "05-06-2025",
    tc: "936,89",
};

const filasDetalle = [
    ["LIRQUEN", "M-670", "MANZANAS", "2600", "1.176", "21", "8.400", "46.200"],
    // ...más filas
];

const totales = {
    honorarios: "46.200",
    iva: "8.778",
    total: "54.978",
};

miExportador.setCabeceraData(datosCabecera);
miExportador.setFilasDetalle(filasDetalle);
miExportador.setTotales(totales);
miExportador.generate();
