var datosCache = null;


 

function toggleNavPanel(opc) {
    const navs = ["#nav1", "#nav2", "#nav3", "#nav4",];
    const ps = ["#p1", "#p2", "#p3", "#p4"];

    // Obtén la opción seleccionada desde el almacenamiento local (si existe).
    var storedOpc = localStorage.getItem("selectedOpc");

    // Si no se pasa una opción o no existe ninguna en localStorage, usa "1" por defecto.
    opc = opc || storedOpc || "1";

    // Si opc no es un valor numérico válido o está fuera de los límites, se asigna "1" por defecto.
    if (isNaN(opc) || parseInt(opc) < 1 || parseInt(opc) > navs.length) { opc = "1"; }

    // Itera sobre todos los paneles y enlaces de navegación.
    for (var i = 0; i < navs.length; i++) {
        // Si la opción seleccionada corresponde a este índice, muestra el panel y marca el enlace como activo.
        if ((i + 1).toString() === opc) {
            $(navs[i]).show();
            $(ps[i]).addClass("active");
        } else {
            // Si la opción seleccionada no corresponde a este índice, oculta el panel y marca el enlace como inactivo.
            $(navs[i]).hide();
            $(ps[i]).removeClass("active");
        }
    }

    // Guarda la opción seleccionada en el almacenamiento local para mantener la selección entre recargas de página.
    localStorage.setItem("selectedOpc", opc);

    // Ajustar tablas DataTable en el panel activo
    ajustarTablasEnPanel(`#nav${opc}`);
}

// Llama a la función al cargar la página
document.addEventListener("DOMContentLoaded", () => { toggleNavPanel(null); });


function correo() {

    matriz = new Array(1);
    matriz[0] = "cargaEnvio";
    matriz[1] = "codigo";
    matriz[2] = "1";

    respuesta = callAjax(matriz, "app/ajax/cargas.ajax.php");


}

async function btncargamanualddc() {
    const loadingScreen = document.getElementById("loadingScreen");
    const boton = document.getElementById("btnproceso");

    // Variables para el resumen final
    let archivosDescargados = 0;
    let archivosProcesados = 0;
    let logsFinales = [];

    // Bloquear UI
    loadingScreen.style.display = "block";
    if (boton) boton.disabled = true;

    try {
        // --- PASO 1: DESCARGA DE ARCHIVOS DESDE FTP ---
        console.log("Iniciando descarga desde FTP...");
        const responseDescarga = await fetch('cron/ddc_carga_online.php');

        if (!responseDescarga.ok) throw new Error("Error en el servidor FTP (HTTP " + responseDescarga.status + ")");

        const resultDescarga = await responseDescarga.json();

        if (resultDescarga.status !== "success") {
            throw new Error("Error FTP: " + resultDescarga.message);
        }

        archivosDescargados = resultDescarga.files.length;
        logsFinales.push(...resultDescarga.logs);

        if (archivosDescargados === 0) {
            console.log("No había archivos nuevos en el FTP remoto para descargar.");
            // Decidimos si continuar o no. Si quieres procesar lo que ya estaba localmente, quita el 'return'.
            // return; 
        }

        // --- PASO 2: PROCESAR LOS ARCHIVOS (LECTURA E INSERCIÓN) ---
        console.log("Iniciando procesamiento de archivos locales...");

        // Llamada inicial para obtener el contenido de los archivos descargados
        const matrizProceso = ["proceso"];
        const respuestaContenido = callAjax(matrizProceso, "app/ajax/ddc_proceso_online.php");

        if (respuestaContenido.status !== "success") {
            throw new Error("Error al leer archivos para procesar: " + respuestaContenido.message);
        }

        const mappedData = (arr) => Object.fromEntries(arr);

        // Recorrer cada archivo obtenido
        respuestaContenido.data.forEach((item, index) => {
            const nombreArchivo = item.archivo;
            console.log(`Procesando [${index + 1}]: ${nombreArchivo}`);

            // 1. PROCESAR ENCABEZADO
            let matrizEncabezado = ["nuevoencabezado"];
            item.encabezado.forEach((par) => {
                matrizEncabezado.push(par[0]);
                let valor = (par[1] === null || par[1] === undefined || String(par[1]).trim() === "") ? "S/I" : par[1];
                matrizEncabezado.push(valor);
            });
            // >>> AGREGAMOS EL NOMBRE DEL ARCHIVO AL ENCABEZADO <<<
            matrizEncabezado.push("archivo", nombreArchivo || "S/I");
            const respuestaEncabezado = callAjax(matrizEncabezado, "app/ajax/ddc_proceso_online.php");

            // Validamos que se generó un ID
            if (!respuestaEncabezado.detalle || !respuestaEncabezado.detalle[0]) {
                logsFinales.push(`Error: No se pudo generar ID para ${nombreArchivo}`);
                return; // Salta al siguiente archivo
            }

            const idCapturada = respuestaEncabezado.detalle[0].id;

            // 2. PROCESAR ANEXOS (MASIVO)
            if (item.anexos && item.anexos.length > 0) {
                const payloadMasivo = item.anexos.map(anexoPairs => {
                    let obj = { idcab: idCapturada };
                    anexoPairs.forEach(par => {
                        let valor = (par[1] === null || par[1] === undefined || String(par[1]).trim() === "") ? "S/I" : par[1];
                        obj[par[0]] = valor;
                    });
                    return obj;
                });
                let matrizMasiva = ["nuevoanexo_masivo", "payload", JSON.stringify(payloadMasivo)];
                callAjax(matrizMasiva, "app/ajax/ddc_proceso_online.php");
            }

            // 3. PROCESAR SAG
            if (item.sag && item.sag.length > 0) {
                item.sag.forEach((bloqueSag) => {
                    let listasagprocesada = ["nuevosag", "idcab", idCapturada];
                    bloqueSag.forEach((par) => {
                        let valor = (par[1] === null || par[1] === undefined || String(par[1]).trim() === "") ? "S/I" : par[1];
                        listasagprocesada.push(par[0], valor);
                    });
                    callAjax(listasagprocesada, "app/ajax/ddc_proceso_online.php");
                });
            }

            // 4. PROCESAR TOTALES
            if (item.totales && item.totales.length > 0) {
                let listatotalprocesada = ["nuevototal", "idcab", idCapturada];
                item.totales.forEach((par) => {
                    let valor = (par[1] === null || par[1] === undefined || String(par[1]).trim() === "") ? "S/I" : par[1];
                    listatotalprocesada.push(par[0], valor);
                });
                callAjax(listatotalprocesada, "app/ajax/ddc_proceso_online.php");
            }

            archivosProcesados++;
            logsFinales.push(`Archivo procesado con éxito: ${nombreArchivo} (ID: ${idCapturada})`);
        });

        // --- MENSAJE FINAL INTEGRADO ---
        console.log(`PROCESO FINALIZADO:\n\n` +
            `- Archivos descargados de FTP: ${archivosDescargados}\n` +
            `- Archivos procesados e insertados: ${archivosProcesados}\n\n` +
            `Revise la consola para el detalle técnico.`);

        console.log("Resumen de Logs:", logsFinales);

    } catch (error) {
        console.error("Error crítico en el proceso:", error);
        alert("Ocurrió un error: " + error.message);
    } finally {
        loadingScreen.style.display = "none";
        if (boton) boton.disabled = false;
        window.location = "https://mihsystem.cl/cargas";
    }
}

async function btncargamanualfrusan() {
    const loadingScreen = document.getElementById("loadingScreen");
    const boton = document.getElementById("btnfrusan");

    // Variables para el resumen final
    let archivosDescargados = 0;
    let archivosProcesados = 0;
    let logsFinales = [];

    // Bloquear UI
    loadingScreen.style.display = "block";
    if (boton) boton.disabled = true;

    try {
        // --- PASO 1: DESCARGA DE ARCHIVOS DESDE FTP ---
        console.log("Iniciando descarga desde FTP...");
        const responseDescarga = await fetch('cron/pruebacon.php');

        if (!responseDescarga.ok) throw new Error("Error en el servidor FTP (HTTP " + responseDescarga.status + ")");

        const htmlResult = await responseDescarga.text();

        // Analizar la respuesta HTML para registrar logs y contar archivos descargados
        const parser = new DOMParser();
        const doc = parser.parseFromString(htmlResult, 'text/html');
        
        const listItems = doc.querySelectorAll('li');
        listItems.forEach(li => {
            const text = li.textContent.trim();
            logsFinales.push(text);
            if (text.includes("✅ OK") || text.includes("descargado")) {
                archivosDescargados++;
            }
        });

        // Validar si ocurrió un error general o de credenciales sin descargas exitosas
        if (htmlResult.includes("❌ Error:") && archivosDescargados === 0) {
            const errorLine = Array.from(doc.body.childNodes)
                .map(node => node.textContent.trim())
                .find(line => line.includes("❌ Error:")) || "Error al conectar o iniciar sesión en el servidor FTP.";
            throw new Error(errorLine);
        }

        if (archivosDescargados === 0) {
            console.log("No había archivos nuevos en el FTP remoto para descargar.");
            // Decidimos si continuar o no. Si quieres procesar lo que ya estaba localmente, quita el 'return'.
            // return; 
        }

        // --- PASO 2: PROCESAR LOS ARCHIVOS (LECTURA E INSERCIÓN) ---
        console.log("Iniciando procesamiento de archivos locales...");

        // Llamada inicial para obtener el contenido de los archivos descargados
        const matrizProceso = ["proceso"];
        const respuestaContenido = callAjax(matrizProceso, "app/ajax/frusan_proceso_online.php");

        if (respuestaContenido.status !== "success") {
            throw new Error("Error al leer archivos para procesar: " + respuestaContenido.message);
        }

        const mappedData = (arr) => Object.fromEntries(arr);

        // Recorrer cada archivo obtenido
        let idsProcesadas = ejecutarInsercionDeArchivos(respuestaContenido.data, logsFinales);
        archivosProcesados = idsProcesadas.length;

        // --- MENSAJE FINAL INTEGRADO ---
        alert(`PROCESO FINALIZADO:\n\n` +
            `- Archivos descargados de FTP: ${archivosDescargados}\n` +
            `- Archivos procesados e insertados: ${archivosProcesados}\n\n` +
            `Revise la consola para el detalle técnico.`);

        console.log("Resumen de Logs:", logsFinales);

    } catch (error) {
        console.error("Error crítico en el proceso:", error);
        alert("Ocurrió un error: " + error.message);
    } finally {
        loadingScreen.style.display = "none";
        if (boton) boton.disabled = false;
        window.location = "https://mihsystem.cl/cargas";
    }
}
/**
 * Función reutilizable para procesar e insertar datos de archivos parseados
 */
function ejecutarInsercionDeArchivos(data, logsFinales) {
    let idsProcesadas = [];
    data.forEach((item, index) => {
        const nombreArchivo = item.archivo;
        console.log(`Procesando [${index + 1}]: ${nombreArchivo}`);

        // 1. PROCESAR ENCABEZADO
        let matrizEncabezado = ["nuevoencabezado"];
        item.encabezado.forEach((par) => {
            matrizEncabezado.push(par[0]);
            let valor = (par[1] === null || par[1] === undefined || String(par[1]).trim() === "") ? "S/I" : par[1];
            matrizEncabezado.push(valor);
        });
        // >>> AGREGAMOS EL NOMBRE DEL ARCHIVO AL ENCABEZADO <<<
        matrizEncabezado.push("archivo", nombreArchivo || "S/I");

        const respuestaEncabezado = callAjax(matrizEncabezado, "app/ajax/frusan_proceso_online.php");

        // Validamos que se generó un ID
        if (!respuestaEncabezado.detalle || !respuestaEncabezado.detalle[0]) {
            logsFinales.push(`Error: No se pudo generar ID para ${nombreArchivo}`);
            return; // Salta al siguiente archivo
        }

        const idCapturada = respuestaEncabezado.detalle[0].id;
        idsProcesadas.push(idCapturada);

        // 2. PROCESAR ANEXOS (MASIVO)
        if (item.anexos && item.anexos.length > 0) {
            let anexosMasivos = [];
            item.anexos.forEach((anexoPairs) => {
                let anexoObj = { idcab: idCapturada };
                anexoPairs.forEach((par) => {
                    let llave = par[0];
                    let valor = (par[1] === null || par[1] === undefined || String(par[1]).trim() === "") ? "S/I" : par[1];
                    anexoObj[llave] = valor;
                });
                anexosMasivos.push(anexoObj);
            });
            
            let matrizMasiva = ["nuevoanexo_masivo", "lote", JSON.stringify(anexosMasivos)];
            callAjax(matrizMasiva, "app/ajax/frusan_proceso_online.php");
        }

        // 3. PROCESAR SAG
        if (item.sag && item.sag.length > 0) {
            item.sag.forEach((bloqueSag) => {
                let listasagprocesada = ["nuevosag", "idcab", idCapturada];
                bloqueSag.forEach((par) => {
                    let valor = (par[1] === null || par[1] === undefined || String(par[1]).trim() === "") ? "S/I" : par[1];
                    listasagprocesada.push(par[0], valor);
                });
                callAjax(listasagprocesada, "app/ajax/frusan_proceso_online.php");
            });
        }

        // 4. PROCESAR TOTALES
        if (item.totales && item.totales.length > 0) {
            let listatotalprocesada = ["nuevototal", "idcab", idCapturada];
            item.totales.forEach((par) => {
                let valor = (par[1] === null || par[1] === undefined || String(par[1]).trim() === "") ? "S/I" : par[1];
                listatotalprocesada.push(par[0], valor);
            });
            callAjax(listatotalprocesada, "app/ajax/frusan_proceso_online.php");
        }

        logsFinales.push(`Archivo procesado con éxito: ${nombreArchivo} (ID: ${idCapturada})`);
    });
    return idsProcesadas;
}

async function btnprocesomanual() {
    const loadingScreen = document.getElementById("loadingScreen");
    loadingScreen.style.display = "block";

    try {
        matriz = new Array(1);
        matriz[0] = "proceso";


        respuesta = callAjax(matriz, "app/ajax/ddc_proceso_online.php");

    } catch (error) {
        console.error("Error:", error);
        alert("Error crítico en el proceso: " + error.message);
    } finally {
        // Desbloquear UI
        loadingScreen.style.display = "none";
        if (boton) boton.disabled = false;
    }
}

async function procesarTodoElRepositorio() {
    try {
        // 1. Llamar a PHP para saber qué archivos hay
        console.log("Obteniendo lista de archivos...");
        const formDataListar = new FormData();
        formDataListar.append('listarArchivos', '1');

        const respLista = await fetch('app/ajax/ddc_proceso_online.php', { method: 'POST', body: formDataListar });
        const dataLista = await respLista.json();

        if (dataLista.archivos.length === 0) {
            console.log("No hay archivos pendientes.");
            return;
        }

        // 2. Por cada archivo, pedir su contenido procesado
        for (const nombreArchivo of dataLista.archivos) {
            console.log(`Solicitando datos de: ${nombreArchivo}`);

            const formDataProcesar = new FormData();
            formDataProcesar.append('obtenerDatosArchivo', '1');
            formDataProcesar.append('nombre_archivo', nombreArchivo);

            const respDatos = await fetch('tu_script.php', { method: 'POST', body: formDataProcesar });
            const dataArchivo = await respDatos.json();

            if (dataArchivo.status === 'success') {
                // AQUÍ TIENES EL CONTENIDO EN JS
                console.log("Datos recibidos de PHP:", dataArchivo.datos);

                // Ejemplo: Acceder a las guías
                const guias = dataArchivo.datos.guias;
                console.log(`El archivo tiene ${guias.length} guías.`);

                // Aquí podrías hacer el fetch a la API final desde JS o 
                // mandar a otra función de PHP para que guarde en la DB.
            }
        }

    } catch (error) {
        console.error("Error en la comunicación:", error);
    }
}


async function procesarTodo() {


    matriz = new Array(1);
    matriz[0] = "proceso";

    respuesta = callAjax(matriz, "app/ajax/ddc_proceso_online.php");

    console.log(respuesta);

    // 1. Validar estado de la respuesta
    if (respuesta.status !== "success") {
        console.error("Error en la respuesta del servidor");
        return;
    }

    // 2. Recorrer cada archivo en el array 'data'
    respuesta.data.forEach((item, index) => {
        const nombreArchivo = item.archivo;
        console.log(`--- Procesando Archivo [${index + 1}]: ${nombreArchivo} ---`);

        // Función auxiliar para convertir [[llave, valor]...] en {llave: valor}
        const mappedData = (arr) => Object.fromEntries(arr);

        // --- ESPACIO PARA PROCESAR ENCABEZADO ---
        const encabezado = mappedData(item.encabezado);
        console.log("Encabezado detectado:", encabezado.numero_guia);


        // const nombreArchivo = item.encabezado;
        let matrizEncabezado = ["nuevoencabezado"];



        item.encabezado.forEach((par) => {
            matrizEncabezado.push(par[0]);
            let valor = par[1];
            // Si el valor es null, undefined o un string vacío (incluyendo puros espacios)
            if (valor === null || valor === undefined || String(valor).trim() === "") { valor = "S/I"; }

            matrizEncabezado.push(valor);
        });
        // >>> AGREGAMOS EL NOMBRE DEL ARCHIVO AL ENCABEZADO <<<
        matrizEncabezado.push("archivo", nombreArchivo || "S/I");

        respuestaEncabezado = callAjax(matrizEncabezado, "app/ajax/ddc_proceso_online.php");

        idCapturada = respuestaEncabezado.detalle[0].id;


        // --- ESPACIO PARA PROCESAR ANEXOS ---
        if (item.anexos && item.anexos.length > 0) {

            console.log(`--- Iniciando proceso de ${item.anexos.length} anexos ---`);

            item.anexos.forEach((anexoPairs, index) => {
                // 1. Iniciamos el arreglo individual para este anexo específico
                // Usamos el formato que requiere tu controlador: ["comando", "campo", "valor", ...]
                let matrizIndividual = ["nuevoanexo"];

                // 2. Insertamos el ID de cabecera obligatoriamente en cada uno
                matrizIndividual.push("idcab");
                matrizIndividual.push(idCapturada);

                // 3. Recorremos los pares [llave, valor] de este anexo
                anexoPairs.forEach((par) => {
                    let llave = par[0];
                    let valor = par[1];

                    // Validar si el valor está vacío o es nulo para poner "S/I"
                    if (valor === null || valor === undefined || String(valor).trim() === "") {
                        valor = "S/I";
                    }

                    // Agregamos la llave y el valor a la matriz actual
                    matrizIndividual.push(llave);
                    matrizIndividual.push(valor);
                });

                // --- AQUÍ DESPLEGAS O PROCESAS EL ANEXO INDIVIDUAL ---
                console.log(`Anexo N° ${index + 1} procesado:`, matrizIndividual);
                respuestaanexo = callAjax(matrizIndividual, "app/ajax/ddc_proceso_online.php");
                // Ejemplo de cómo podrías enviarlo a tu función de carga (Ajax/Guzzle):
                // this.enviar_a_api(matrizIndividual); 
            });

        } else {
            console.log("No se encontraron anexos para este archivo.");
        }





        // --- ESPACIO PARA PROCESAR SAG ---
        // --- ESPACIO PARA PROCESAR SAG ---
        let listasagprocesada = ["nuevosag"];
        listasagprocesada.push("idcab");
        listasagprocesada.push(idCapturada);

        if (item.sag && item.sag.length > 0) {
            // 1. Recorremos cada bloque de datos SAG (usualmente hay uno solo por item)
            item.sag.forEach((bloqueSag) => {

                // 2. Recorremos cada par [llave, valor] dentro de ese bloque
                bloqueSag.forEach((par) => {
                    let llave = par[0]; // Ejemplo: "guia"
                    let valor = par[1]; // Ejemplo: "118490"


                    // Validar si el valor está vacío o es nulo para poner "S/I"
                    if (valor === null || valor === undefined || String(valor).trim() === "") {
                        valor = "S/I";
                    }



                    listasagprocesada.push(llave);
                    listasagprocesada.push(valor);
                });

            });

            respuestasag = callAjax(listasagprocesada, "app/ajax/ddc_proceso_online.php");
        }




        // --- ESPACIO PARA PROCESAR TOTALES ---
        let listatotalprocesada = ["nuevototal"];
        listatotalprocesada.push("idcab");
        listatotalprocesada.push(idCapturada);

        if (item.totales && item.totales.length > 0) {
            // En 'totales' solo necesitamos un forEach porque viene directo como [[k,v], [k,v]]
            item.totales.forEach((par) => {
                let llave = par[0];  // Ejemplo: "guias"
                let valor = par[1];  // Ejemplo: "1"

                // Validar si el valor está vacío o es nulo para poner "S/I"
                if (valor === null || valor === undefined || String(valor).trim() === "") {
                    valor = "S/I";
                }
                // Agregamos la llave y el valor secuencialmente
                listatotalprocesada.push(llave);
                listatotalprocesada.push(valor);
            });

            // Enviamos los datos de totales
            respuestatotal = callAjax(listatotalprocesada, "app/ajax/ddc_proceso_online.php");

            console.log("SEG TOTALES");
            console.log(listatotalprocesada);

        }



    });

}

async function procesoManual() {


    btnprocesomanual();

}
function reprocesar() {



    swproceso = 0;
    // validar DUS 
    dus = $("#dus").val();
    guia = $("#numero_guia").val();

    matriz = new Array(1);
    matriz[0] = "eliminarcarga";
    matriz[1] = "dus";
    matriz[2] = dus;
    matriz[3] = "guia";
    matriz[4] = guia;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");


    indice = $("#indice").val();
    matriz = new Array(1);
    matriz[0] = "obtDus";
    matriz[1] = "dus";
    matriz[2] = dus;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    if (respuesta.detalle.length > 0) {
        var auxdeclarado = respuesta.detalle[0].declaracion;
    } else {
        mnsActOk("ERROR", "DUS  NO ENCONTRADO. MODIFICAR DUS", "");
        return;
    }

    declarado = respuesta.detalle[0].declaracion;


    var columnas = Object.keys(datosCache[0]);

    columnas.forEach(function (col) {

        var titulo = col.replace(/_/g, " ").toUpperCase();
        console.log(titulo);
    });

    datosCache.forEach(function (fila) {
        columnas.forEach(function (col) {

            if (fila['contenedor'] != "") {
                //  auxcontenedor=fila['contenedor'];
            }
        });
        console.log("///////");

    });


    // Inicialización de acumuladores



    /********************* */
    // 1. Inicializamos acumuladores y variables
    let totalUnidades = 0;
    let totalKilosNetos = 0;
    let totalKilosBrutos = 0;
    let auxcontenedor = "";
    let auxvariedad = "S/I";
    let auxvariedadcodigo = "";
    let auxespeciecodigo = "";

    // Array auxiliar para ir guardando los termógrafos únicos que encontremos
    let encontrados = [];

    datosCache.forEach(function (fila) {

        if (auxvariedad == "S/I") { 
            auxvariedad = fila['nombre_variedad']; 
            auxvariedadcodigo = fila['codigo_variedad'];
            auxespeciecodigo = fila['codigo_especie'];
        }
        // --- A. SUMAS (Se ejecutan una vez por fila) ---
        // Usamos Number() para evitar que sume texto ("10"+"10" = "1010")
        totalUnidades += Number(fila['unidades']) || 0;
        totalKilosNetos += Number(fila['kilos_netos_caja']) || 0;
        totalKilosBrutos += Number(fila['kilos_brutos_caja']) || 0;

        // --- B. LÓGICA TERMÓGRAFOS (Únicos y máximo 3) ---
        let valTermo = fila['termografo']; // Obtenemos el valor actual

        // Solo procesamos si hay un valor y si aún no tenemos 3 guardados
        if (valTermo && valTermo.toString().trim() !== "" && encontrados.length < 3) {

            // REQUISITO NUEVO: Verificar si ya existe en nuestro arreglo
            // .some() devuelve true si encuentra el elemento
            let yaExiste = encontrados.some(function (item) {
                return item.termografo === valTermo;
            });

            // Si NO existe, lo guardamos junto con su pallet
            if (!yaExiste) {
                encontrados.push({
                    termografo: valTermo,
                    pallet: fila['numero_pallet']
                });
            }
        }

        // --- C. TU BUCLE DE COLUMNAS ORIGINAL ---
        columnas.forEach(function (col) {
            // console.log( "=>" +  fila[col] + "-" + col); 

            // Lógica del contenedor (mantenida de tu código)
            if (col === 'contenedor' && fila['contenedor'] !== "") { auxcontenedor = fila['contenedor']; }
        });

    });

    // --- D. ASIGNAR A VARIABLES INDIVIDUALES ---
    // Extraemos los datos del array 'encontrados' a tus variables separadas

    // Termógrafo 1
    let termografo1 = encontrados[0] ? encontrados[0].termografo : "";
    let pallet_termo1 = encontrados[0] ? encontrados[0].pallet : "";

    // Termógrafo 2
    let termografo2 = encontrados[1] ? encontrados[1].termografo : "";
    let pallet_termo2 = encontrados[1] ? encontrados[1].pallet : "";

    // Termógrafo 3
    let termografo3 = encontrados[2] ? encontrados[2].termografo : "";
    let pallet_termo3 = encontrados[2] ? encontrados[2].pallet : "";


    // --- E. RESULTADOS ---
    console.log("--- TOTALES ---");
    console.log("Unidades:", totalUnidades);
    console.log("Kilos Netos:", totalKilosNetos.toFixed(2));
    console.log("Kilos Brutos:", totalKilosBrutos.toFixed(2));

    console.log("--- TERMÓGRAFOS ---");
    console.log(`1: ${termografo1} (Pallet: ${pallet_termo1})`);
    console.log(`2: ${termografo2} (Pallet: ${pallet_termo2})`);
    console.log(`3: ${termografo3} (Pallet: ${pallet_termo3})`);
    /********************* */
    // 1. Objeto auxiliar (diccionario) para agrupar
    let mapaAgrupacion = {};

    datosCache.forEach(function (fila) {

        // --- A. Generar Clave Única ---
        // Concatenamos los campos por los que quieres agrupar
        let clave = fila['codigo_especie'] + '|' +
            fila['nombre_especie'] + '|' +
            fila['codigo_variedad'] + '|' +
            fila['nombre_variedad'];

        // --- B. Inicializar si es la primera vez que vemos esta combinación ---
        if (!mapaAgrupacion[clave]) {
            mapaAgrupacion[clave] = {
                // Datos de la agrupación
                cod_especie: fila['codigo_especie'],
                nombre_especie: fila['nombre_especie'],
                cod_variedad: fila['codigo_variedad'],
                nombre_variedad: fila['nombre_variedad'],

                // Acumuladores iniciados en 0
                total_unidades: 0,
                total_kilos_netos: 0,
                total_kilos_brutos: 0
            };
        }

        // --- C. Sumar Valores ---
        // Usamos Number() para asegurar que tratamos con números.
        mapaAgrupacion[clave].total_unidades += Number(fila['unidades']) || 0;
        mapaAgrupacion[clave].total_kilos_netos += Number(fila['kilos_netos_caja']) || 0;
        mapaAgrupacion[clave].total_kilos_brutos += Number(fila['kilos_brutos_caja']) || 0;

        // --- TU LÓGICA EXISTENTE (Columnas) ---
        // Se mantiene aquí si la necesitas para imprimir o para 'auxcontenedor'
        columnas.forEach(function (col) {
            if (col === 'contenedor' && fila['contenedor'] !== "") { auxcontenedor = fila['contenedor']; }
        });

    });

    // --- D. Generar Arreglo Final y Ajustar Decimales ---
    // Convertimos el mapa a un array y aplicamos el formato de 2 decimales
    let arregloResumen = Object.values(mapaAgrupacion).map(function (item) {

        // OPCIÓN 1: Si quieres que siga siendo NÚMERO (pero redondeado a 2 decimales)
        item.total_kilos_netos = parseFloat(item.total_kilos_netos.toFixed(2));
        item.total_kilos_brutos = parseFloat(item.total_kilos_brutos.toFixed(2));

        // OPCIÓN 2 (Alternativa): Si prefieres que quede como TEXTO fijo (ej: "10.00")
        // item.total_kilos_netos = item.total_kilos_netos.toFixed(2);
        // item.total_kilos_brutos = item.total_kilos_brutos.toFixed(2);

        return item;
    });

    //VALIDAR HOMOLOGACION              
    clienteftp = $("#clienteftp").val();
    var mapaAranceles = {};
    for (let i = 0; i < arregloResumen.length; i++) {
        let fila = arregloResumen[i];
        auxcodigo = fila.cod_especie + fila.cod_variedad;
        console.log(clienteftp + " validar codigo Homologacion =>" + auxcodigo + " " + fila.nombre_variedad);
        //validar homologacion codigos

        matriz = new Array(1);
        matriz[0] = "validarHomologacion";
        matriz[1] = "cliente";
        matriz[2] = clienteftp;
        matriz[3] = "codigo";
        matriz[4] = auxcodigo;
        respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");
        if (respuesta.status == "404") {
            arancel = "S/I";
            let guiaActual = $("#numero_guia").val();
            mnsActOk("ERROR", "GUÍA " + guiaActual + " | CÓDIGO " + auxcodigo + " NO HOMOLOGADO. Informar a JUAN ESQUIVEL", "");
            //alert("CODIGO " +auxcodigo+ " NO HOMOLOGADO");
            return;
        } else {
            arancel = respuesta.detalle[0].arancel;
        }

        mapaAranceles[auxcodigo] = arancel;
    }


    // VALIDAR HOMOLOGACIÓN DE CONSIGNATARIO
    let nombreconsignatario_raw = $("#nombre_consignatario").val();
    let codigoconsignatario_raw = $("#codigo_consignatario").val();
    let id_consignatario_final = codigoconsignatario_raw; // Fallback al valor original

    let codigo_a_validar = "";
    let esFrusan = (clienteftp && clienteftp.toUpperCase().indexOf("FRUSAN") !== -1);
    if (esFrusan) {
        codigo_a_validar = nombreconsignatario_raw;
    } else {
        codigo_a_validar = codigoconsignatario_raw;
    }

    if (clienteftp && codigo_a_validar) {
        let matrizConsignatario = new Array(1);
        matrizConsignatario[0] = "validarHomologacionConsignatario";
        matrizConsignatario[1] = "cliente";
        matrizConsignatario[2] = clienteftp;
        matrizConsignatario[3] = "codigo";
        matrizConsignatario[4] = codigo_a_validar;
        let respuestaConsignatario = callAjax(matrizConsignatario, "app/ajax/controlembarque.ajax.php");
        
        if (respuestaConsignatario.status == "404") {
            if (esFrusan) {
                let guiaActual = $("#numero_guia").val();
                mnsActOk("ERROR", "GUÍA " + guiaActual + " | CONSIGNATARIO " + codigo_a_validar + " NO HOMOLOGADO. Informar a JUAN ESQUIVEL", "");
                return;
            }
        } else {
            if (respuestaConsignatario.detalle && respuestaConsignatario.detalle.length > 0 && respuestaConsignatario.detalle[0].id) {
                id_consignatario_final = respuestaConsignatario.detalle[0].id;
            }
        }
    }

    /********************* */
    auxtipocarga = "2";
    if ($("#tipo_carga").val() == "C") {
        auxtipocarga = "2";
    } else {
        auxtipocarga = "1";
    }


    patentedecarro = $("#patente_carro").val();
    patente = $("#patente").val();
    celularchofer = $("#celular_chofer").val();
    rutchofer = $("#rut_chofer").val();
    nombrechofer = $("#nombre_chofer").val();
    totalkb = totalKilosBrutos.toFixed(2);
    totalkn = totalKilosNetos.toFixed(2);
    cajas = $("#cajas").val();
    pallets = $("#pallets").val();
    horaguia = "";
    fechaguia = $("#fecha_emision_guia").val();

    codigodeinspeccion = $("#codigo_inspeccion").val();
    descripcioninspeccion = $("#descripcion_inspeccion").val();
    codigoconsignatario = id_consignatario_final;
    nombreconsignatario = $("#nombre_consignatario").val();
    especie = auxespeciecodigo;
    nombredeplanta = $("#nombre_planta").val();
    vgm = $("#vgm").val();
    foliosag = $("#folio_sag").val();
    nroaocs = "0";
    selloasdasag = "0";
    sellocia = "0";
    contenedor = auxcontenedor;
    tipocarga = auxtipocarga;
    condicion = "0";
    variedadcodigo = auxvariedadcodigo;
    variedadnombre = auxvariedad;
    declarado = auxdeclarado;
    transmision = indice;


    matriz = new Array(1);
    matriz[0] = "nuevoControlembarque_cabproceso";
    matriz[1] = "patentedecarro";
    matriz[2] = patentedecarro;
    matriz[3] = "patente";
    matriz[4] = patente;
    matriz[5] = "celularchofer";
    matriz[6] = celularchofer;
    matriz[7] = "rutchofer";
    matriz[8] = rutchofer;
    matriz[9] = "nombrechofer";
    matriz[10] = nombrechofer;
    matriz[11] = "totalkb";
    matriz[12] = totalkb;
    matriz[13] = "totalkn";
    matriz[14] = totalkn;
    matriz[15] = "cajas";
    matriz[16] = cajas;
    matriz[17] = "pallets";
    matriz[18] = pallets;
    matriz[19] = "horaguia";
    matriz[20] = horaguia;
    matriz[21] = "fechaguia";
    matriz[22] = fechaguia;
    matriz[23] = "guia";
    matriz[24] = guia;
    matriz[25] = "codigodeinspeccion";
    matriz[26] = codigodeinspeccion;
    matriz[27] = "descripcioninspeccion";
    matriz[28] = descripcioninspeccion;
    matriz[29] = "codigoconsignatario";
    matriz[30] = codigoconsignatario;
    matriz[31] = "nombreconsignatario";
    matriz[32] = nombreconsignatario;
    matriz[33] = "especie";
    matriz[34] = especie;
    matriz[35] = "nombredeplanta";
    matriz[36] = nombredeplanta;
    matriz[37] = "vgm";
    matriz[38] = vgm;
    matriz[39] = "foliosag";
    matriz[40] = foliosag;
    matriz[41] = "nroaocs";
    matriz[42] = nroaocs;
    matriz[43] = "selloasdasag";
    matriz[44] = selloasdasag;
    matriz[45] = "sellocia";
    matriz[46] = sellocia;
    matriz[47] = "contenedor";
    matriz[48] = contenedor;
    matriz[49] = "tipocarga";
    matriz[50] = tipocarga;
    matriz[51] = "condicion";
    matriz[52] = condicion;
    matriz[53] = "dus";
    matriz[54] = dus;
    matriz[55] = "variedadcodigo";
    matriz[56] = variedadcodigo;
    matriz[57] = "variedadnombre";
    matriz[58] = variedadnombre;
    matriz[59] = "declarado";
    matriz[60] = declarado;
    matriz[61] = "pallet1";
    matriz[62] = pallet_termo1;
    matriz[63] = "pallet2";
    matriz[64] = pallet_termo2;
    matriz[65] = "pallet3";
    matriz[66] = pallet_termo3;
    matriz[67] = "termografo1";
    matriz[68] = termografo1;
    matriz[69] = "termografo2";
    matriz[70] = termografo2;
    matriz[71] = "termografo3";
    matriz[72] = termografo3;
    matriz[73] = "transmision";
    matriz[74] = transmision;
    matriz[75] = "declarado";
    matriz[76] = declarado;


    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    if (respuesta && respuesta.status == 200 && respuesta.detalle && respuesta.detalle.length > 0) {
        auxidcabecera = respuesta["detalle"][0].id;
    } else {
        let errDesc = (respuesta && respuesta.detalle) ? respuesta.detalle : "Respuesta inválida del servidor";
        mnsActOk("ERROR", "Error al crear cabecera: " + errDesc, "");
        return;
    }


    // Ver resultado
    console.log(arregloResumen);

    arregloResumen.forEach(function (fila) {
        // Aquí 'fila' representa cada objeto {cod_especie: "MA", ...}

        console.log("-----------------------------");
        console.log("Especie: " + fila.nombre_especie + " (" + fila.cod_especie + ")");
        console.log("Variedad: " + fila.nombre_variedad);
        console.log("Unidades: " + fila.total_unidades);

        auxcodigo = fila.cod_especie + fila.cod_variedad;

        // Recuerda usar toFixed(2) si quieres asegurar los decimales al mostrarlo
        console.log("Kilos Netos: " + Number(fila.total_kilos_netos).toFixed(2));
        console.log("Kilos Brutos: " + Number(fila.total_kilos_brutos).toFixed(2));

        matriz = new Array(1);
        matriz[0] = "nuevoDetallevariedad";
        matriz[1] = "indice";
        matriz[2] = auxidcabecera;
        matriz[3] = "variedad";
        matriz[4] = fila.nombre_variedad;
        matriz[5] = "cajasdet";
        matriz[6] = fila.total_unidades;
        matriz[7] = "totalkndet";
        matriz[8] = Number(fila.total_kilos_netos).toFixed(2);
        matriz[9] = "totalkbdet";
        matriz[10] = Number(fila.total_kilos_brutos).toFixed(2);
        matriz[11] = "especie";
        matriz[12] = fila.nombre_especie;
        matriz[13] = "codigo";
        matriz[14] = mapaAranceles[auxcodigo];
        matriz[15] = "cabecera";
        matriz[16] = auxidcabecera;

        respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

        swproceso++;


    });

    if (swproceso > 0) {

        mnsActOk("OK", "REPROCESADO CON EXITO", "");

        matriz = new Array(1);
        matriz[0] = "actcabproceso";
        matriz[1] = "id";
        matriz[2] = indice;

        respuesta = callAjax(matriz, "app/ajax/cargas.ajax.php");

        console.log(respuesta);

        //   window.location = "cargas-update-" + respuesta;
    }

}
function procesar() {
    swproceso = 0;
    // validar DUS 
    dus = $("#dus").val();
    indice = $("#indice").val();
    matriz = new Array(1);
    matriz[0] = "obtDus";
    matriz[1] = "dus";
    matriz[2] = dus;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    if (respuesta.detalle.length > 0) {
        var auxdeclarado = respuesta.detalle[0].declaracion;
    } else {
        mnsActOk("ERROR", "DUS  NO ENCONTRADO. MODIFICAR DUS", "");
        return;
    }

    declarado = respuesta.detalle[0].declaracion;

    /*
             const cantidadDeclarada = Number(respuesta.detalle[0].cantidaddeclarado);
             const unidades = Number(respuesta.detalle[0].unidades);
    
             if (cantidadDeclarada >= unidades) {
                    mnsActOk("ERROR", "CANTIDAD RECEPCIONADA, SUPERA O IGUALA LA DECLARADA. CONTACTAR EJECUTIVO COMERCIAL", ""); 
                    return;
             }
             */
    /*
    
             if ( respuesta.detalle[0].cantidaddeclarado >=  respuesta.detalle[0].unidades  ) {
                     mnsActOk("ERROR","CANTIDAD RECEPCIONADA, SUPERA O IGUALA LA DECLARADA. CONTACTAR EJECUTIVO COMERCIAL",""); 
                     return;
                } 
       */
    var columnas = Object.keys(datosCache[0]);

    columnas.forEach(function (col) {

        var titulo = col.replace(/_/g, " ").toUpperCase();
        console.log(titulo);
    });

    datosCache.forEach(function (fila) {
        columnas.forEach(function (col) {

            if (fila['contenedor'] != "") {
                //  auxcontenedor=fila['contenedor'];
            }
        });
        console.log("///////");

    });


    // Inicialización de acumuladores



    /********************* */
    // 1. Inicializamos acumuladores y variables
    let totalUnidades = 0;
    let totalKilosNetos = 0;
    let totalKilosBrutos = 0;
    let auxcontenedor = "";
    let auxvariedad = "S/I";
    let auxvariedadcodigo = "";
    let auxespeciecodigo = "";

    // Array auxiliar para ir guardando los termógrafos únicos que encontremos
    let encontrados = [];

    datosCache.forEach(function (fila) {

        if (auxvariedad == "S/I") { 
            auxvariedad = fila['nombre_variedad']; 
            auxvariedadcodigo = fila['codigo_variedad'];
            auxespeciecodigo = fila['codigo_especie'];
        }
        // --- A. SUMAS (Se ejecutan una vez por fila) ---
        // Usamos Number() para evitar que sume texto ("10"+"10" = "1010")
        totalUnidades += Number(fila['unidades']) || 0;
        totalKilosNetos += Number(fila['kilos_netos_caja']) || 0;
        totalKilosBrutos += Number(fila['kilos_brutos_caja']) || 0;

        // --- B. LÓGICA TERMÓGRAFOS (Únicos y máximo 3) ---
        let valTermo = fila['termografo']; // Obtenemos el valor actual

        // Solo procesamos si hay un valor y si aún no tenemos 3 guardados
        if (valTermo && valTermo.toString().trim() !== "" && encontrados.length < 3) {

            // REQUISITO NUEVO: Verificar si ya existe en nuestro arreglo
            // .some() devuelve true si encuentra el elemento
            let yaExiste = encontrados.some(function (item) {
                return item.termografo === valTermo;
            });

            // Si NO existe, lo guardamos junto con su pallet
            if (!yaExiste) {
                encontrados.push({
                    termografo: valTermo,
                    pallet: fila['numero_pallet']
                });
            }
        }

        // --- C. TU BUCLE DE COLUMNAS ORIGINAL ---
        columnas.forEach(function (col) {
            // console.log( "=>" +  fila[col] + "-" + col); 

            // Lógica del contenedor (mantenida de tu código)
            if (col === 'contenedor' && fila['contenedor'] !== "") { auxcontenedor = fila['contenedor']; }
        });

    });

    // --- D. ASIGNAR A VARIABLES INDIVIDUALES ---
    // Extraemos los datos del array 'encontrados' a tus variables separadas

    // Termógrafo 1
    let termografo1 = encontrados[0] ? encontrados[0].termografo : "";
    let pallet_termo1 = encontrados[0] ? encontrados[0].pallet : "";

    // Termógrafo 2
    let termografo2 = encontrados[1] ? encontrados[1].termografo : "";
    let pallet_termo2 = encontrados[1] ? encontrados[1].pallet : "";

    // Termógrafo 3
    let termografo3 = encontrados[2] ? encontrados[2].termografo : "";
    let pallet_termo3 = encontrados[2] ? encontrados[2].pallet : "";


    // --- E. RESULTADOS ---
    console.log("--- TOTALES ---");
    console.log("Unidades:", totalUnidades);
    console.log("Kilos Netos:", totalKilosNetos.toFixed(2));
    console.log("Kilos Brutos:", totalKilosBrutos.toFixed(2));

    console.log("--- TERMÓGRAFOS ---");
    console.log(`1: ${termografo1} (Pallet: ${pallet_termo1})`);
    console.log(`2: ${termografo2} (Pallet: ${pallet_termo2})`);
    console.log(`3: ${termografo3} (Pallet: ${pallet_termo3})`);
    /********************* */
    // 1. Objeto auxiliar (diccionario) para agrupar
    let mapaAgrupacion = {};

    datosCache.forEach(function (fila) {

        // --- A. Generar Clave Única ---
        // Concatenamos los campos por los que quieres agrupar
        let clave = fila['codigo_especie'] + '|' +
            fila['nombre_especie'] + '|' +
            fila['codigo_variedad'] + '|' +
            fila['nombre_variedad'];

        // --- B. Inicializar si es la primera vez que vemos esta combinación ---
        if (!mapaAgrupacion[clave]) {
            mapaAgrupacion[clave] = {
                // Datos de la agrupación
                cod_especie: fila['codigo_especie'],
                nombre_especie: fila['nombre_especie'],
                cod_variedad: fila['codigo_variedad'],
                nombre_variedad: fila['nombre_variedad'],

                // Acumuladores iniciados en 0
                total_unidades: 0,
                total_kilos_netos: 0,
                total_kilos_brutos: 0
            };
        }

        // --- C. Sumar Valores ---
        // Usamos Number() para asegurar que tratamos con números.
        mapaAgrupacion[clave].total_unidades += Number(fila['unidades']) || 0;
        mapaAgrupacion[clave].total_kilos_netos += Number(fila['kilos_netos_caja']) || 0;
        mapaAgrupacion[clave].total_kilos_brutos += Number(fila['kilos_brutos_caja']) || 0;

        // --- TU LÓGICA EXISTENTE (Columnas) ---
        // Se mantiene aquí si la necesitas para imprimir o para 'auxcontenedor'
        columnas.forEach(function (col) {
            if (col === 'contenedor' && fila['contenedor'] !== "") { auxcontenedor = fila['contenedor']; }
        });

    });

    // --- D. Generar Arreglo Final y Ajustar Decimales ---
    // Convertimos el mapa a un array y aplicamos el formato de 2 decimales
    let arregloResumen = Object.values(mapaAgrupacion).map(function (item) {

        // OPCIÓN 1: Si quieres que siga siendo NÚMERO (pero redondeado a 2 decimales)
        item.total_kilos_netos = parseFloat(item.total_kilos_netos.toFixed(2));
        item.total_kilos_brutos = parseFloat(item.total_kilos_brutos.toFixed(2));

        // OPCIÓN 2 (Alternativa): Si prefieres que quede como TEXTO fijo (ej: "10.00")
        // item.total_kilos_netos = item.total_kilos_netos.toFixed(2);
        // item.total_kilos_brutos = item.total_kilos_brutos.toFixed(2);

        return item;
    });

    //VALIDAR HOMOLOGACION              
    clienteftp = $("#clienteftp").val();
    var mapaAranceles = {};
    for (let i = 0; i < arregloResumen.length; i++) {
        let fila = arregloResumen[i];
        auxcodigo = fila.cod_especie + fila.cod_variedad;
        console.log(clienteftp + " validar codigo Homologacion =>" + auxcodigo + " " + fila.nombre_variedad);
        //validar homologacion codigos

        matriz = new Array(1);
        matriz[0] = "validarHomologacion";
        matriz[1] = "cliente";
        matriz[2] = clienteftp;
        matriz[3] = "codigo";
        matriz[4] = auxcodigo;
        respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");
        if (respuesta.status == "404") {
            arancel = "S/I";
            let guiaActual = $("#numero_guia").val();
            mnsActOk("ERROR", "GUÍA " + guiaActual + " | CÓDIGO " + auxcodigo + " NO HOMOLOGADO. Informar a JUAN ESQUIVEL", "");
            //alert("CODIGO " +auxcodigo+ " NO HOMOLOGADO");
            return;
        } else {
            arancel = respuesta.detalle[0].arancel;
        }

        mapaAranceles[auxcodigo] = arancel;
    }

    // VALIDAR HOMOLOGACIÓN DE CONSIGNATARIO
    let nombreconsignatario_raw = $("#nombre_consignatario").val();
    let codigoconsignatario_raw = $("#codigo_consignatario").val();
    let id_consignatario_final = codigoconsignatario_raw; // Fallback al valor original

    let codigo_a_validar = "";
    let esFrusan = (clienteftp && clienteftp.toUpperCase().indexOf("FRUSAN") !== -1);
    if (esFrusan) {
        codigo_a_validar = nombreconsignatario_raw;
    } else {
        codigo_a_validar = codigoconsignatario_raw;
    }

    if (clienteftp && codigo_a_validar) {
        let matrizConsignatario = new Array(1);
        matrizConsignatario[0] = "validarHomologacionConsignatario";
        matrizConsignatario[1] = "cliente";
        matrizConsignatario[2] = clienteftp;
        matrizConsignatario[3] = "codigo";
        matrizConsignatario[4] = codigo_a_validar;
        let respuestaConsignatario = callAjax(matrizConsignatario, "app/ajax/controlembarque.ajax.php");
        
        if (respuestaConsignatario.status == "404") {
            if (esFrusan) {
                let guiaActual = $("#numero_guia").val();
                mnsActOk("ERROR", "GUÍA " + guiaActual + " | CONSIGNATARIO " + codigo_a_validar + " NO HOMOLOGADO. Informar a JUAN ESQUIVEL", "");
                return;
            }
        } else {
            if (respuestaConsignatario.detalle && respuestaConsignatario.detalle.length > 0 && respuestaConsignatario.detalle[0].id) {
                id_consignatario_final = respuestaConsignatario.detalle[0].id;
            }
        }
    }

    /********************* */
    auxtipocarga = "2";
    if ($("#tipo_carga").val() == "C") {
        auxtipocarga = "2";
    } else {
        auxtipocarga = "1";
    }


    patentedecarro = $("#patente_carro").val();
    patente = $("#patente").val();
    celularchofer = $("#celular_chofer").val();
    rutchofer = $("#rut_chofer").val();
    nombrechofer = $("#nombre_chofer").val();
    totalkb = totalKilosBrutos.toFixed(2);
    totalkn = totalKilosNetos.toFixed(2);
    cajas = $("#cajas").val();
    pallets = $("#pallets").val();
    horaguia = "";
    fechaguia = $("#fecha_emision_guia").val();
    guia = $("#numero_guia").val();
    codigodeinspeccion = $("#codigo_inspeccion").val();
    descripcioninspeccion = $("#descripcion_inspeccion").val();
    codigoconsignatario = id_consignatario_final;
    nombreconsignatario = $("#nombre_consignatario").val();
    especie = auxespeciecodigo;
    nombredeplanta = $("#nombre_planta").val();
    vgm = $("#vgm").val();
    foliosag = $("#folio_sag").val();
    nroaocs = "0";
    selloasdasag = "0";
    sellocia = "0";
    contenedor = auxcontenedor;
    tipocarga = auxtipocarga;
    condicion = "0";
    variedadcodigo = auxvariedadcodigo;
    variedadnombre = auxvariedad;
    declarado = auxdeclarado;
    transmision = indice;


    matriz = new Array(1);
    matriz[0] = "nuevoControlembarque_cabproceso";
    matriz[1] = "patentedecarro";
    matriz[2] = patentedecarro;
    matriz[3] = "patente";
    matriz[4] = patente;
    matriz[5] = "celularchofer";
    matriz[6] = celularchofer;
    matriz[7] = "rutchofer";
    matriz[8] = rutchofer;
    matriz[9] = "nombrechofer";
    matriz[10] = nombrechofer;
    matriz[11] = "totalkb";
    matriz[12] = totalkb;
    matriz[13] = "totalkn";
    matriz[14] = totalkn;
    matriz[15] = "cajas";
    matriz[16] = cajas;
    matriz[17] = "pallets";
    matriz[18] = pallets;
    matriz[19] = "horaguia";
    matriz[20] = horaguia;
    matriz[21] = "fechaguia";
    matriz[22] = fechaguia;
    matriz[23] = "guia";
    matriz[24] = guia;
    matriz[25] = "codigodeinspeccion";
    matriz[26] = codigodeinspeccion;
    matriz[27] = "descripcioninspeccion";
    matriz[28] = descripcioninspeccion;
    matriz[29] = "codigoconsignatario";
    matriz[30] = codigoconsignatario;
    matriz[31] = "nombreconsignatario";
    matriz[32] = nombreconsignatario;
    matriz[33] = "especie";
    matriz[34] = especie;
    matriz[35] = "nombredeplanta";
    matriz[36] = nombredeplanta;
    matriz[37] = "vgm";
    matriz[38] = vgm;
    matriz[39] = "foliosag";
    matriz[40] = foliosag;
    matriz[41] = "nroaocs";
    matriz[42] = nroaocs;
    matriz[43] = "selloasdasag";
    matriz[44] = selloasdasag;
    matriz[45] = "sellocia";
    matriz[46] = sellocia;
    matriz[47] = "contenedor";
    matriz[48] = contenedor;
    matriz[49] = "tipocarga";
    matriz[50] = tipocarga;
    matriz[51] = "condicion";
    matriz[52] = condicion;
    matriz[53] = "dus";
    matriz[54] = dus;
    matriz[55] = "variedadcodigo";
    matriz[56] = variedadcodigo;
    matriz[57] = "variedadnombre";
    matriz[58] = variedadnombre;
    matriz[59] = "declarado";
    matriz[60] = declarado;
    matriz[61] = "pallet1";
    matriz[62] = pallet_termo1;
    matriz[63] = "pallet2";
    matriz[64] = pallet_termo2;
    matriz[65] = "pallet3";
    matriz[66] = pallet_termo3;
    matriz[67] = "termografo1";
    matriz[68] = termografo1;
    matriz[69] = "termografo2";
    matriz[70] = termografo2;
    matriz[71] = "termografo3";
    matriz[72] = termografo3;
    matriz[73] = "transmision";
    matriz[74] = transmision;
    matriz[75] = "declarado";
    matriz[76] = declarado;


    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    if (respuesta && respuesta.status == 200 && respuesta.detalle && respuesta.detalle.length > 0) {
        auxidcabecera = respuesta["detalle"][0].id;
    } else {
        let errDesc = (respuesta && respuesta.detalle) ? respuesta.detalle : "Respuesta inválida del servidor";
        mnsActOk("ERROR", "Error al crear cabecera: " + errDesc, "");
        return;
    }

    // Ver resultado
    console.log(arregloResumen);

    arregloResumen.forEach(function (fila) {
        // Aquí 'fila' representa cada objeto {cod_especie: "MA", ...}

        console.log("-----------------------------");
        console.log("Especie: " + fila.nombre_especie + " (" + fila.cod_especie + ")");
        console.log("Variedad: " + fila.nombre_variedad);
        console.log("Unidades: " + fila.total_unidades);

        auxcodigo = fila.cod_especie + fila.cod_variedad;

        // Recuerda usar toFixed(2) si quieres asegurar los decimales al mostrarlo
        console.log("Kilos Netos: " + Number(fila.total_kilos_netos).toFixed(2));
        console.log("Kilos Brutos: " + Number(fila.total_kilos_brutos).toFixed(2));

        matriz = new Array(1);
        matriz[0] = "nuevoDetallevariedad";
        matriz[1] = "indice";
        matriz[2] = auxidcabecera;
        matriz[3] = "variedad";
        matriz[4] = fila.nombre_variedad;
        matriz[5] = "cajasdet";
        matriz[6] = fila.total_unidades;
        matriz[7] = "totalkndet";
        matriz[8] = Number(fila.total_kilos_netos).toFixed(2);
        matriz[9] = "totalkbdet";
        matriz[10] = Number(fila.total_kilos_brutos).toFixed(2);
        matriz[11] = "especie";
        matriz[12] = fila.nombre_especie;
        matriz[13] = "codigo";
        matriz[14] = mapaAranceles[auxcodigo];
        matriz[15] = "cabecera";
        matriz[16] = auxidcabecera;

        respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

        swproceso++;


    });

    if (swproceso > 0) {

        mnsActOk("OK", "PROCESADO CON EXITO", "");

        matriz = new Array(1);
        matriz[0] = "actcabproceso";
        matriz[1] = "id";
        matriz[2] = indice;

        respuesta = callAjax(matriz, "app/ajax/cargas.ajax.php");

        console.log(respuesta);

        //   window.location = "cargas-update-" + respuesta;
    }


}

function cargaupdate() {

    indice = $("#indice").val();
    //OBTENER ENCABEZADO

    let matriz = new Array(1);
    matriz[0] = "obtCargaCab";
    matriz[1] = "id";
    matriz[2] = indice;

    // Llamar a la función AJAX y almacenar la respuesta.
    let respuesta = callAjax(matriz, "app/ajax/cargas.ajax.php");

    $("#clienteftp").val(respuesta["detalle"][0].cliente);
    
    // Obtener ID de cliente para el botón Homologar directamente de la cabecera
    if (respuesta["detalle"][0].id_cliente && $("#btnHomologar").length) {
        $("#btnHomologar").attr("href", "clientes-update-" + respuesta["detalle"][0].id_cliente).removeClass("d-none");
    }


    $("#tipo_envio").val(respuesta["detalle"][0].tipo_envio);
    $("#tipo_carga").val(respuesta["detalle"][0].tipo_carga);
    $("#dus").val(respuesta["detalle"][0].dus);
    $("#numero_guia").val(respuesta["detalle"][0].numero_guia);

    $("#archivocarga").val(respuesta["detalle"][0].archivo);

    // Supongamos que esta es tu variable original
    let fechaOriginal = respuesta["detalle"][0].fecha_emision_guia;

    // Extraemos las partes: 20, 04, 2026
    let dia = fechaOriginal.substring(0, 2);
    let mes = fechaOriginal.substring(2, 4);
    let anio = fechaOriginal.substring(4, 8);

    // Armamos el formato requerido: YYYY-MM-DD
    let fechaFormateada = anio + "-" + mes + "-" + dia;

    // Ahora sí, lo asignamos al input
    $("#fecha_emision_guia").val(fechaFormateada);

    //  $("#fecha_emision_guia").val(respuesta["detalle"][0].fecha_emision_guia);
    $("#referencia_exportador").val(respuesta["detalle"][0].referencia_exportador);
    $("#moto_nave").val(respuesta["detalle"][0].moto_nave);
    $("#codigo_puerto_embarque").val(respuesta["detalle"][0].codigo_puerto_embarque);
    $("#puerto_embarque").val(respuesta["detalle"][0].puerto_embarque);
    $("#codigo_puerto_destino").val(respuesta["detalle"][0].codigo_puerto_destino);
    $("#puerto_destino").val(respuesta["detalle"][0].puerto_destino);
    $("#patente").val(respuesta["detalle"][0].patente);
    $("#codigo_inspeccion").val(respuesta["detalle"][0].codigo_inspeccion);
    $("#descripcion_inspeccion").val(respuesta["detalle"][0].descripcion_inspeccion);
    $("#folio_sag").val(respuesta["detalle"][0].folio_sag);
    $("#nombre_planta").val(respuesta["detalle"][0].nombre_planta);
    $("#codigo_consignatario").val(respuesta["detalle"][0].codigo_consignatario);
    $("#nombre_consignatario").val(respuesta["detalle"][0].nombre_consignatario);
    $("#rut_chofer").val(respuesta["detalle"][0].rut_chofer);
    $("#nombre_chofer").val(respuesta["detalle"][0].nombre_chofer);
    $("#celular_chofer").val(respuesta["detalle"][0].celular_chofer);
    $("#vgm").val(respuesta["detalle"][0].vgm);
    $("#patente_carro").val(respuesta["detalle"][0].patente_carro);
    $("#estado").val(respuesta["detalle"][0].estado);

    if (respuesta["detalle"][0].estado == "2") {
        $("#btnprocesar").prop("disabled", true);
        $("#btnreprocesar").prop("disabled", false);
    } else {
        $("#btnreprocesar").prop("disabled", true);
    }



    let matriz2 = new Array(1);
    matriz2[0] = "obtCargaDet";
    matriz2[1] = "id";
    matriz2[2] = indice;

    // Llamar a la función AJAX y almacenar la respuesta.
    let respuesta2 = callAjax(matriz2, "app/ajax/cargas.ajax.php");

    var lista = respuesta2.detalle;
    datosCache = respuesta2.detalle;
    // Validar si hay datos
    if (lista.length === 0) {
        $("#div_tabla_resultados").html('<div class="alert alert-warning">No se encontraron registros.</div>');
        return;
    }

    // 1. Crear cabecera de la tabla dinámicamente basada en las llaves del primer objeto
    var html = '<table class="table table-bordered table-striped small text-truncate">';
    html += '<thead><tr>';

    // Obtenemos las llaves (nombres de campos) del primer registro para hacer los TH
    var columnas = Object.keys(lista[0]);

    columnas.forEach(function (col) {
        // Opcional: Convertir "kilos_netos_caja" a "Kilos Netos Caja" para que se vea mejor
        var titulo = col.replace(/_/g, " ").toUpperCase();
        html += '<th>' + titulo + '</th>';
    });

    html += '</tr></thead>';

    // 2. Crear el cuerpo de la tabla
    html += '<tbody>';

    lista.forEach(function (fila) {
        html += '<tr>';
        columnas.forEach(function (col) {
            html += '<td>' + fila[col] + '</td>';
        });
        html += '</tr>';
    });

    html += '</tbody></table>';

    // 3. Inyectar el HTML en el DIV
    $("#div_tabla_resultados").html(html);



    let matriz3 = new Array(1);
    matriz3[0] = "obtCargaSag";
    matriz3[1] = "id";
    matriz3[2] = indice;

    // Llamar a la función AJAX y almacenar la respuesta.
    let respuesta3 = callAjax(matriz3, "app/ajax/cargas.ajax.php");

    $("#folio_origen").val(respuesta3["detalle"][0].folio_origen);
    $("#codigo_fda_planta").val(respuesta3["detalle"][0].codigo_fda_planta);
    $("#patente_camion").val(respuesta3["detalle"][0].patente_camion);
    $("#codigo_reg_prov_comuna").val(respuesta3["detalle"][0].codigo_reg_prov_comuna);
    $("#nombre_comuna").val(respuesta3["detalle"][0].nombre_comuna);
    $("#guia").val(respuesta3["detalle"][0].guia);
    $("#codigo_especie").val(respuesta3["detalle"][0].codigo_especie);
    $("#nombre_especie").val(respuesta3["detalle"][0].nombre_especie);
    $("#cantidad").val(respuesta3["detalle"][0].cantidad);
    $("#total_kilos_netos").val(respuesta3["detalle"][0].total_kilos_netos);
    $("#tratamiento").val(respuesta3["detalle"][0].tratamiento);
    $("#codigo_planta").val(respuesta3["detalle"][0].codigo_planta);

    let matriz4 = new Array(1);
    matriz4[0] = "obtCargaTot";
    matriz4[1] = "id";
    matriz4[2] = indice;

    // Llamar a la función AJAX y almacenar la respuesta.
    let respuesta4 = callAjax(matriz4, "app/ajax/cargas.ajax.php");

    $("#guias").val(respuesta4["detalle"][0].guias);
    $("#pallets").val(respuesta4["detalle"][0].pallets);
    $("#cajas").val(respuesta4["detalle"][0].cajas);



}

function recargar() {

     console.log("Evento recargar iniciado");
     

     nombreArchivo =  $("#archivocarga").val();

     // Intentar sugerir un nombre de archivo basado en el número de guía
     let sugerencia = "";
     const nGuia = $("#numero_guia").val();
     if (nGuia) {   sugerencia = "FRUSAN_GUIAS_" + nGuia + ".txt";   }

    if (nombreArchivo == ""){
            console.log("NO es posible Recarga, consulte a sistemas. ");
            return;
    }
    /*
    const nombreArchivo = prompt("Ingrese el nombre del archivo a recargar:", sugerencia);
    if (!nombreArchivo) {
        console.log("Recarga cancelada");
        return;
    }
   */
    const loadingScreen = document.getElementById("loadingScreen");
    if (loadingScreen) loadingScreen.style.display = "block";
    $("#btnrecargar").prop("disabled", true);

    try {
        console.log("Solicitando recarga para:", nombreArchivo);
        const matrizRecarga = ["recargar", "archivo", nombreArchivo];
        const respuesta = callAjax(matrizRecarga, "app/ajax/frusan_proceso_online.php");

        if (!respuesta || respuesta.status !== "success") {
            const msg = (respuesta && respuesta.message) ? respuesta.message : "Archivo no encontrado o error en el servidor.";
            alert("Error: " + msg);
            return;
        }

        console.log("Datos del archivo recibidos, iniciando procesamiento...");
        let logsFinales = [];
        let ids = ejecutarInsercionDeArchivos(respuesta.data, logsFinales);

        if (ids.length > 0) {
            alert("Archivo recargado y procesado correctamente.");
            // Si solo hay un archivo, podemos redirigir a su vista de edición
            if (ids.length === 1) {
                window.location = "cargas-update-" + ids[0];
            } else {
                location.reload();
            }
        } else {
            alert("El archivo se leyó pero no se pudo procesar. Ver consola.");
            console.log("Detalle de errores:", logsFinales);
        }

    } catch (error) {
        console.error("Error en recarga:", error);
        alert("Ocurrió un error crítico: " + error.message);
    } finally {
        if (loadingScreen) loadingScreen.style.display = "none";
        $("#btnrecargar").prop("disabled", false);
    }
}
function carga() {

    let fechaInicio = $("#fechaInicio").val();
    let fechaFin = $("#fechaFin").val();

    if (!fechaInicio || !fechaFin) {
        const hoy = new Date();
        const haceUnMes = new Date(hoy);
        haceUnMes.setMonth(hoy.getMonth() - 1);

        const año = haceUnMes.getFullYear();
        const mes = String(haceUnMes.getMonth() + 1).padStart(2, "0");
        const dia = String(haceUnMes.getDate()).padStart(2, "0");

        fechaInicio = `${año}-${mes}-${dia}`;
        
        const añoFin = hoy.getFullYear();
        const mesFin = String(hoy.getMonth() + 1).padStart(2, "0");
        const diaFin = String(hoy.getDate()).padStart(2, "0");
        fechaFin = `${añoFin}-${mesFin}-${diaFin}`;

        $("#fechaInicio").val(fechaInicio);
        $("#fechaFin").val(fechaFin);
    }

    let rol = $("#rol").val();

    let tabladsp = initDataTable("#tablaDetalle");

    matriz = new Array(3);
    matriz[0] = "obtftpcarga";
    matriz[1] = ["fechaInicio", fechaInicio];
    matriz[2] = ["fechaFin", fechaFin];
    
    // El helper callAjax espera matriz donde cada elemento sea [llave, valor] si es params,
    // o el primer elemento es el metodo, revisando callAjax (usualmente el indice 0 es el POST name)
    // Para simplificar, el callAjax normalmente procesa:
    // [0]="obtftpcarga", [1]="fechaInicio", [2]=valor, [3]="fechaFin", [4]=valor
    // Reconstruimos:
    matriz = ["obtftpcarga", "fechaInicio", fechaInicio, "fechaFin", fechaFin];
    
    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    if (respuesta.status == "404") { return; }
    let claves = Object.keys(respuesta);
    tabladsp.clear();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        var esValido = (respuesta[clave].aduanadespacho != null && respuesta[clave].aduanadespacho !== "");


        actualizar = '<button class="btn btn-blue btn-xs" type="button" onclick="btnAct(' + respuesta[clave].id + ')">EDITAR</button>';
        actualizar += '<button class="btn btn-danger btn-xs ms-1" type="button" onclick="btnEli(' + respuesta[clave].id + ')">ELIMINAR</button>';

        dspestado = "";

        dspdus = "";
        if (esValido) {
            textoEstado = '<span style="color: green ;">' + respuesta[clave].dus + '</span>';
        } else {
            textoEstado = '<span style="color: red;">' + respuesta[clave].dus + '</span>';
        }
        proceso = "";
        if (respuesta[clave].estado == "1") { proceso = "<span class='badge bg-danger'>SIN PROCESAR</span>"; }
        if (respuesta[clave].estado == "2") { proceso = "<span class='badge bg-success'>PROCESADO</span>" }

        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].cliente,
                respuesta[clave].moto_nave,
                respuesta[clave].puerto_embarque,
                textoEstado,
                respuesta[clave].numero_guia,
                proceso,
                (respuesta[clave].fecha ? respuesta[clave].fecha.split(' ')[0] : ''),
                actualizar
            ]);
        clienteftp = respuesta[clave].cliente;
    }
    
    // Ordenado estado sin procesar (descendente en columna 6 agrupa SIN PROCESAR arriba)
    tabladsp.order([[6, 'desc'], [0, 'desc']]).draw(false);
    
    feather.replace();
}

function btnAct(id) {

    window.location = "cargas-update-" + id;

}

function btnEli(id) {
    modalEliminar("Eliminar Carga", "¿Está seguro de eliminar esta carga y todo su detalle?", "eliminarCarga", id);
}

function eliminarCarga(id) {
    let matriz = ["eliminarcontrolembarqueftp", "id", id];
    let respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    if (respuesta == "SI" || respuesta.status == "success") {
        mnsActOk("ÉXITO", "Carga eliminada correctamente", "");
        carga(); // Recargar la tabla
    } else {
        mnsActOk("ERROR", "No se pudo eliminar la carga: " + (respuesta.message || respuesta), "");
    }
}