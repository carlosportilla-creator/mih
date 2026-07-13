<!-- MODAL  ELIMINAR  -->
<div class="modal fade" id="modalEliminar" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDEli"></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <input type="hidden" id="eliid">
            <input type="hidden" id="elicarga">
            <div class="modal-body">
                <p id="mnsIDEli"></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" type="button" onclick="eliOK()">Confirmar</button>
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
            </div>

        </div>
    </div>
</div>

<!-- MODAL ANULAR -->
<div class="modal fade" id="modalAnularUI" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modalAnularUILabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white" id="tituloIDAnu">Anular Instructivo</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <input type="hidden" id="anu_id">
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i data-feather="alert-triangle" class="me-2"></i>
                    <strong>¡Atención!</strong> Esta acción es irreversible y anulará el DUS y todo su contenido asociado.
                </div>

                <div class="mb-3">
                    <label for="anu_resolucion" class="form-label">Resolución N°</label>
                    <input type="number" class="form-control" id="anu_resolucion" placeholder="Ingrese el número de resolución">
                </div>

                <div class="mb-3">
                    <label for="anu_motivo" class="form-label">Motivo de Anulación</label>
                    <select class="form-select" id="anu_motivo">
                        <option value="">Seleccione el motivo...</option>
                        <option value="1">FACTURABLE</option>
                        <option value="2">NO FACTURABLE</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-danger" type="button" onclick="confirmarAnularDus()">Anular Definitivamente</button>
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL  CREACION OK  -->
<div class="modal fade" id="modalUnico" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modalUnicoLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloID"></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close" onclick="actVentupd();"></button>
            </div>
            <div class="modal-body">
                <p id="mnsID"></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal" onclick="actVentupd();">Cerrar</button>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUnicoSincierre" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modalUnicoSincierreLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloID3"></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="mnsID3"></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUnico2" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloID2"></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <span id="mnsID2" style="white-space: pre-wrap; word-wrap: break-word; max-height: 600px; overflow-y: auto; margin: 0;"></span>
            </div>
            <div class="modal-footer">
                <button id="btnPrimerEnvio3" class="btn btn-blue" type="button" onclick="consultaDus(1)" style="display: none;">Consulta DUS AT </button>
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal" onclick="location.reload()">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL ERROR -->
<div class="modal fade" id="modalError" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">

                <h5 class="modal-title" id="tituloIDE"></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="mnsIDE"></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL  ACTUALIZACION OK -->
<div class="modal fade" id="modalActOk" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <input type="hidden" id="urlfinal">
                <h5 class="modal-title" id="tituloIDAct"></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="mnsIDAct"></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal" onclick="location.reload()">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL  ELIMINAR OK  -->
<div class="modal fade" id="modalEliminarolD" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDEliOk"></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p id="mnsIDEliOk"></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal" onclick="location.reload()">Cerrar</button>
            </div>
        </div>
    </div>
</div>