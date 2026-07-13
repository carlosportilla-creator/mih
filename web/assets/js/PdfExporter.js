/**
 *  Archivo: PdfExporter.js
 *
 * Clase reutilizable para exportar un elemento HTML a un archivo PDF.
 * Genera nombres de archivo únicos basados en un timestamp.
 *
 * Dependencias: jsPDF, html2canvas
 */
class PdfExporter {
    /**
     * @param {object} config - Objeto de configuración.
     * @param {string} config.elementId - El ID del elemento HTML que se va a exportar.
     * @param {string} [config.filename='documento'] - El nombre base para el archivo PDF.
     */
    constructor(config) {
        if (!config || !config.elementId) {
            throw new Error(
                "La configuración debe incluir el 'elementId' del elemento a exportar."
            );
        }

        this.element = document.getElementById(config.elementId);
        if (!this.element) {
            throw new Error(
                `No se encontró ningún elemento con el ID: "${config.elementId}"`
            );
        }

        this.config = {
            filename: "documento",
            ...config,
        };
    }

    /**
     * Genera una cadena de texto con el timestamp actual, segura para nombres de archivo.
     * @returns {string} Timestamp en formato YYYYMMDD_HHMMSS.
     * @private
     */
    _generateTimestamp() {
        const d = new Date();
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, "0"); // Meses son 0-indexados
        const day = String(d.getDate()).padStart(2, "0");
        const hours = String(d.getHours()).padStart(2, "0");
        const minutes = String(d.getMinutes()).padStart(2, "0");
        const seconds = String(d.getSeconds()).padStart(2, "0");
        return `${year}${month}${day}_${hours}${minutes}${seconds}`;
    }

    /**
     * Inicia la descarga del PDF.
     * @param {string} [metodo='directo'] - 'directo' (texto seleccionable) o 'captura' (imagen fiel).
     */
    download(metodo = "directo") {
        const originalDisplay = this.element.style.display;
        this.element.style.display = "block";

        console.log(`Iniciando exportación a PDF con método: ${metodo}`);

        try {
            if (metodo === "directo") {
                this._exportarDirecto();
            } else if (metodo === "captura") {
                this._exportarCaptura();
            } else {
                console.error(
                    `Método "${metodo}" no reconocido. Use 'directo' o 'captura'.`
                );
                this.element.style.display = originalDisplay;
            }
        } catch (error) {
            console.error(
                "Ocurrió un error inesperado durante la exportación:",
                error
            );
            this.element.style.display = originalDisplay;
        }
    }

    _exportarDirecto() {
        const jsPDFClass = (window.jspdf && window.jspdf.jsPDF) ? window.jspdf.jsPDF : (window.jsPDF || null);
        
        if (!jsPDFClass) {
            console.error("La librería jsPDF no fue encontrada.");
            return;
        }

        const doc = new jsPDFClass("p", "mm", "letter");
        const originalDisplay = this.element.style.display;

        // Generar el nombre de archivo único AHORA
        const finalFilename = `${
            this.config.filename
        }_${this._generateTimestamp()}.pdf`;

        doc.html(this.element, {
            callback: (doc) => {
                doc.save(finalFilename);
                this.element.style.display = originalDisplay;
                console.log(`PDF generado como: ${finalFilename}`);
            },
            x: 10,
            y: 10,
            width: 190,
            windowWidth: this.element.offsetWidth,
        });
    }

    _exportarCaptura() {
        const jsPDFClass = (window.jspdf && window.jspdf.jsPDF) ? window.jspdf.jsPDF : (window.jsPDF || null);
        
        if (!jsPDFClass) {
            console.error("La librería jsPDF no fue encontrada. Asegúrese de que esté cargada correctamente.");
            return;
        }

        const pdfFormat = (this.config.html2pdfOptions && this.config.html2pdfOptions.jsPDF && this.config.html2pdfOptions.jsPDF.format) 
                          ? this.config.html2pdfOptions.jsPDF.format 
                          : "letter";
        const doc = new jsPDFClass("p", "mm", pdfFormat);
        const originalDisplay = this.element.style.display;

        // Generar el nombre de archivo único AHORA
        const finalFilename = `${
            this.config.filename
        }_${this._generateTimestamp()}.pdf`;

        html2canvas(this.element, { scale: 2, useCORS: true, allowTaint: true })
            .then((canvas) => {
                // ... (el resto de la lógica de paginación es idéntica)
                const imgData = canvas.toDataURL("image/jpeg", 1.0);
                const imgWidth = doc.internal.pageSize.getWidth() - 20;
                const pageHeight = doc.internal.pageSize.getHeight();
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                let heightLeft = imgHeight;
                let position = 10;
                doc.addImage(imgData, "JPEG", 10, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;
                while (heightLeft >= 0) {
                    position = heightLeft - imgHeight;
                    doc.addPage();
                    doc.addImage(
                        imgData,
                        "JPEG",
                        10,
                        position,
                        imgWidth,
                        imgHeight
                    );
                    heightLeft -= pageHeight;
                }

                doc.save(finalFilename);
                console.log(`PDF generado como: ${finalFilename}`);
            })
            .catch((err) => {
                console.error(
                    "Error durante la exportación con html2canvas:",
                    err
                );
            })
            .finally(() => {
                this.element.style.display = originalDisplay;
            });
    }
}
// Uso de la funcion
/* <script>
// Espera a que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function() {

        // Crea la instancia con el nombre BASE que desees para los archivos.
        const miExportador = new PdfExporter({
            elementId: 'imprimir2',
            filename: 'liquidacion' // <-- Este es ahora el PREFIJO del archivo
        });

        document.getElementById('btn-exportar-directo').addEventListener('click', () => {
            miExportador.download();
        });

        document.getElementById('btn-exportar-captura').addEventListener('click', () => {
            miExportador.download('captura');
        });

    });
</script> */
