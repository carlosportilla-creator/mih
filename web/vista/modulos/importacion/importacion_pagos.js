/**
 * importacion_pagos.js
 * Maneja la lógica de la pestaña "Solicitudes de Pago" dentro del expediente de Importación.
 */

document.addEventListener("DOMContentLoaded", function () {
    // Escuchar cuando el usuario hace click en la Pestaña 6 (Pagos) para cargar la tabla
    let tabPagos = document.getElementById("p6");
    if (tabPagos) {
        tabPagos.addEventListener("click", function () {
            cargarTablaPagosImpo();
        });
    }

    // Inicializar el formulario de nueva solicitud
    let formNuevaSolicitud = document.getElementById("formNuevaSolicitudPagoImpo");
    if (formNuevaSolicitud) {
        formNuevaSolicitud.addEventListener("submit", function (e) {
            e.preventDefault();
            guardarSolicitudPagoImpo();
        });
    }

    // Escuchar el cambio de proveedor para traer sus bancos
    let selectProveedor = document.getElementById("pagoImpoProveedor");
    if (selectProveedor) {
        selectProveedor.addEventListener("change", function () {
            let proveedorId = this.value;
            resetBancos();
            if (proveedorId) {
                cargarBancosProveedor(proveedorId);
            }
        });
    }

    // Escuchar cambio de banco para traer tipos de cuenta
    let selectBanco = document.getElementById("pagoImpoBanco");
    if (selectBanco) {
        selectBanco.addEventListener("change", function () {
            let bancoId = this.value;
            let proveedorId = document.getElementById("pagoImpoProveedor").value;
            resetTiposCuenta();
            if (bancoId && proveedorId) {
                cargarTiposCuenta(proveedorId, bancoId);
            }
        });
    }

    // Escuchar cambio de tipo de cuenta para traer la cuenta
    let selectTipoCuenta = document.getElementById("pagoImpoTipoCuenta");
    if (selectTipoCuenta) {
        selectTipoCuenta.addEventListener("change", function () {
            let tipoCuentaId = this.value;
            let bancoId = document.getElementById("pagoImpoBanco").value;
            let proveedorId = document.getElementById("pagoImpoProveedor").value;
            resetCuentas();
            if (tipoCuentaId && bancoId && proveedorId) {
                cargarCuentas(proveedorId, bancoId, tipoCuentaId);
            }
        });
    }
});

function cargarTablaPagosImpo() {
    let impoId = document.getElementById("impoId") ? document.getElementById("impoId").value : 0;
    if (impoId == 0) return;

    let tbody = document.querySelector("#tablaPagosImpo tbody");
    tbody.innerHTML = "<tr><td colspan='8' class='text-center'>Cargando pagos...</td></tr>";

    let url = domain + "/impo-pagos/expediente/" + impoId;
    fetch(url, {
        method: "GET",
        headers: {
            "Authorization": "Bearer " + localStorage.getItem("token")
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 200) {
            tbody.innerHTML = "";
            if (data.detalle.length === 0) {
                tbody.innerHTML = "<tr><td colspan='8' class='text-center'>No hay solicitudes de pago registradas.</td></tr>";
                return;
            }

            data.detalle.forEach(item => {
                let badgeEstado = '<span class="badge bg-warning">Pendiente</span>';
                if (item.estado == 4) badgeEstado = '<span class="badge bg-success">Pagado</span>';
                if (item.estado == 3) badgeEstado = '<span class="badge bg-secondary">Anulado</span>';

                let fila = `
                    <tr>
                        <td>${item.id}</td>
                        <td>${item.nombre_proveedor || 'N/A'}</td>
                        <td>${item.nombre_servicio || 'N/A'}</td>
                        <td>${item.simbolo_moneda || ''} ${Number(item.monto).toLocaleString('es-CL')}</td>
                        <td>${item.nombre_moneda || ''}</td>
                        <td>${badgeEstado}</td>
                        <td>${item.fecha_creacion ? item.fecha_creacion.substring(0, 10) : ''}</td>
                        <td>
                            ${item.estado == 1 ? `<button class="btn btn-sm btn-success py-0 px-1" onclick="cambiarEstadoPagoImpo(${item.id}, 4)" title="Marcar Pagado"><i data-feather="check-circle" style="width: 14px; height: 14px;"></i></button>` : ''}
                            ${item.estado == 1 ? `<button class="btn btn-sm btn-danger py-0 px-1" onclick="anularPagoImpo(${item.id})" title="Anular"><i data-feather="x-circle" style="width: 14px; height: 14px;"></i></button>` : ''}
                        </td>
                    </tr>
                `;
                tbody.innerHTML += fila;
            });
            feather.replace();
        } else {
            tbody.innerHTML = "<tr><td colspan='8' class='text-center text-danger'>Error cargando pagos.</td></tr>";
        }
    })
    .catch(error => {
        console.error("Error:", error);
        tbody.innerHTML = "<tr><td colspan='8' class='text-center text-danger'>Error de conexión.</td></tr>";
    });
}

function guardarSolicitudPagoImpo() {
    let impoId = document.getElementById("impoId").value;
    let usuarioId = localStorage.getItem("id");

    let form = new FormData();
    form.append("impo_expediente_id", impoId);
    form.append("proveedor_id", document.getElementById("pagoImpoProveedor").value);
    form.append("banco_id", document.getElementById("pagoImpoBanco").value);
    form.append("tipocuenta_id", document.getElementById("pagoImpoTipoCuenta").value);
    form.append("cuenta_id", document.getElementById("pagoImpoCuenta").value);
    form.append("servicio_id", document.getElementById("pagoImpoServicio").value);
    form.append("moneda_id", document.getElementById("pagoImpoMoneda").value);
    form.append("monto", document.getElementById("pagoImpoMonto").value);
    form.append("observaciones", document.getElementById("pagoImpoObservaciones").value);
    form.append("usuario", usuarioId);

    let btn = document.getElementById("btnGuardarPagoImpo");
    let originalText = btn.innerHTML;
    btn.innerHTML = "Guardando...";
    btn.disabled = true;

    fetch(domain + "/impo-pagos", {
        method: "POST",
        headers: {
            "Authorization": "Bearer " + localStorage.getItem("token")
        },
        body: form
    })
    .then(response => response.json())
    .then(data => {
        btn.innerHTML = originalText;
        btn.disabled = false;
        if (data.status === 200) {
            Swal.fire({
                icon: "success",
                title: "Éxito",
                text: "Solicitud creada y correo notificado correctamente",
                timer: 2000,
                showConfirmButton: false
            });
            // Cerrar modal
            let modalEl = document.getElementById("modalNuevaSolicitudPago");
            let modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();
            
            // Limpiar form
            document.getElementById("formNuevaSolicitudPagoImpo").reset();
            resetBancos();
            
            // Recargar tabla
            cargarTablaPagosImpo();
        } else {
            Swal.fire("Error", "No se pudo crear la solicitud", "error");
        }
    })
    .catch(error => {
        btn.innerHTML = originalText;
        btn.disabled = false;
        console.error("Error:", error);
        Swal.fire("Error", "Fallo de conexión", "error");
    });
}

function cambiarEstadoPagoImpo(id, estado) {
    Swal.fire({
        title: '¿Confirmar Pago?',
        html: `La solicitud pasará a estado Pagado y se enviará un correo de notificación.<br><br>
               <label class="form-label fw-bold small text-start w-100">Adjuntar Comprobante (Obligatorio)</label>
               <input type="file" id="swal-input-file" class="form-control form-control-sm" accept=".pdf,.png,.jpg,.jpeg">`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, confirmar',
        preConfirm: () => {
            const fileInput = document.getElementById('swal-input-file');
            if (!fileInput.files.length) {
                Swal.showValidationMessage('Debe adjuntar el comprobante de pago');
                return false;
            }
            return fileInput.files[0];
        }
    }).then((result) => {
        if (result.isConfirmed) {
            let form = new FormData();
            form.append("id", id);
            form.append("estado", estado);
            form.append("documento_1", result.value);

            fetch(domain + "/impo-pagos-estado", {
                method: "POST",
                headers: { "Authorization": "Bearer " + localStorage.getItem("token") },
                body: form
            })
            .then(response => response.json())
            .then(data => {
                if (data.status == 200) {
                    cargarTablaPagosImpo();
                    Swal.fire('¡Pagado!', 'Se ha actualizado el estado y notificado por correo.', 'success');
                } else {
                    console.log("DETALLE DEL ERROR 500:", data);
                    Swal.fire('Error', 'No se pudo actualizar', 'error');
                }
            });
        }
    });
}

function anularPagoImpo(id) {
    Swal.fire({
        title: '¿Anular Solicitud?',
        text: "Esta acción no se puede deshacer y se enviará un aviso de anulación.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, anular'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(domain + "/impo-pagos/" + id, {
                method: "DELETE",
                headers: { "Authorization": "Bearer " + localStorage.getItem("token") }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status == 200) {
                    cargarTablaPagosImpo();
                    Swal.fire('¡Anulada!', 'La solicitud fue anulada y notificada.', 'success');
                } else {
                    Swal.fire('Error', 'No se pudo anular', 'error');
                }
            });
        }
    });
}

/* =======================================
   Helpers AJAX para cascada Bancaria
   (Se reutilizan endpoints existentes del Controlador Solicitudesdepago)
   ======================================= */

function cargarBancosProveedor(proveedorId) {
    let url = domain + "/impo-pagos/bancos/" + proveedorId;
    fetch(url, {
        method: "GET",
        headers: { "Authorization": "Bearer " + localStorage.getItem("token") }
    })
    .then(response => response.json())
    .then(data => {
        let select = document.getElementById("pagoImpoBanco");
        select.innerHTML = '<option value="">Seleccione Banco</option>';
        if (data.status === 200 && data.detalle) {
            data.detalle.forEach(item => {
                select.innerHTML += `<option value="${item.id}">${item.nombrebanco}</option>`;
            });
            select.disabled = false;
        }
    });
}

function cargarTiposCuenta(proveedorId, bancoId) {
    let url = domain + `/impo-pagos/tipos-cuenta/${proveedorId}/${bancoId}`;
    fetch(url, {
        method: "GET",
        headers: { "Authorization": "Bearer " + localStorage.getItem("token") }
    })
    .then(response => response.json())
    .then(data => {
        let select = document.getElementById("pagoImpoTipoCuenta");
        select.innerHTML = '<option value="">Seleccione Tipo</option>';
        if (data.status === 200 && data.detalle) {
            data.detalle.forEach(item => {
                select.innerHTML += `<option value="${item.id}">${item.nombre}</option>`;
            });
            select.disabled = false;
        }
    });
}

function cargarCuentas(proveedorId, bancoId, tipoCuentaId) {
    let url = domain + `/impo-pagos/cuentas/${proveedorId}/${bancoId}/${tipoCuentaId}`;
    fetch(url, {
        method: "GET",
        headers: { "Authorization": "Bearer " + localStorage.getItem("token") }
    })
    .then(response => response.json())
    .then(data => {
        let select = document.getElementById("pagoImpoCuenta");
        select.innerHTML = '<option value="">Seleccione Cuenta</option>';
        if (data.status === 200 && data.detalle) {
            data.detalle.forEach(item => {
                select.innerHTML += `<option value="${item.id}">${item.numero}</option>`;
            });
            select.disabled = false;
        }
    });
}

function resetBancos() {
    let s = document.getElementById("pagoImpoBanco");
    s.innerHTML = '<option value="">Seleccione Banco</option>';
    s.disabled = true;
    resetTiposCuenta();
}
function resetTiposCuenta() {
    let s = document.getElementById("pagoImpoTipoCuenta");
    s.innerHTML = '<option value="">Seleccione Tipo</option>';
    s.disabled = true;
    resetCuentas();
}
function resetCuentas() {
    let s = document.getElementById("pagoImpoCuenta");
    s.innerHTML = '<option value="">Seleccione Cuenta</option>';
    s.disabled = true;
}
