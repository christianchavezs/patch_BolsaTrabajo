<!-- MODAL DE ENVÍO DE CORREO AL POSTULANTE -->
<div class="patch-modal" id="modalEnviarCorreo" aria-hidden="true">
    <div class="patch-modal-container patch-modal-correo" role="dialog" aria-modal="true" aria-labelledby="modalTituloEnviarCorreo">

        <!-- CABECERA DEL MODAL -->
        <div class="patch-modal-header">
            <div class="patch-modal-header-info">
                <div class="patch-modal-badge-wrapper">
                    <h2 id="modalTituloEnviarCorreo">
                        <i class="fa fa-envelope" aria-hidden="true"></i>
                        <span>Enviar Correo al Postulante</span>
                    </h2>
                    <span id="badgeTipoCorreo" class="patch-pill-tipo positive">
                        <i class="fa fa-circle-check"></i> Plantilla Positiva
                    </span>
                </div>
                <p id="modalSubtituloEnviarCorreo">
                    Confirma o personaliza el mensaje institucional antes de enviarlo.
                </p>
            </div>

            <button
                type="button"
                class="patch-modal-close"
                onclick="cerrarModalEnviarCorreo()"
                aria-label="Cerrar ventana de envío de correo"
            >
                <i class="fa fa-xmark"></i>
            </button>
        </div>

        <!-- CUERPO DEL MODAL -->
        <div class="patch-modal-body">

            <!-- RESUMEN DEL CANDIDATO -->
            <div class="patch-correo-candidate-card">
                <div class="patch-correo-candidate-avatar" id="correoAvatar">
                    ?
                </div>
                <div class="patch-correo-candidate-info">
                    <strong id="correoNombreCandidato">Nombre del Candidato</strong>
                    <div class="patch-correo-candidate-details">
                        <span>
                            <i class="fa fa-envelope"></i>
                            <span id="correoEmailDestino">correo@ejemplo.com</span>
                        </span>
                        <span>
                            <i class="fa fa-briefcase"></i>
                            <span id="correoVacanteCandidato">Vacante</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN EXCLUSIVA DE PLANTILLAS CON CITA PUNTUAL: FECHA Y HORA -->
            <div class="patch-modal-section" id="seccionCitaEntrevista" style="display: none;">
                <label class="patch-form-label" for="selectorFechaEntrevista" id="labelFechaCitaCorreo">
                    <i class="fa fa-calendar-check" style="color: #16a34a;"></i>
                    Fecha y hora de la cita acordada:
                </label>
                <p class="patch-form-tip" id="tipFechaCitaCorreo">
                    Ingresa la fecha y hora que acordaste con el candidato en la llamada telefónica. Se insertará automáticamente en el cuerpo del correo.
                </p>
                <div class="patch-date-input-wrapper">
                    <input
                        type="datetime-local"
                        id="selectorFechaEntrevista"
                        class="patch-input patch-date-input"
                    >
                </div>
            </div>

            <!-- SECCIÓN EXCLUSIVA DE PLANTILLAS CON INTERVALO DE DÍAS Y HORARIOS -->
            <div class="patch-modal-section" id="seccionIntervaloFechas" style="display: none;">
                <label class="patch-form-label" id="labelIntervaloCorreo">
                    <i class="fa fa-calendar-week" style="color: #159a5b;"></i>
                    Periodo y horarios de atención:
                </label>
                <p class="patch-form-tip">
                    Selecciona el rango de días disponible y el horario de lunes a viernes. Si también hay atención en sábado y domingo con otro horario, activa la casilla opcional.
                </p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 12px;">
                    <div>
                        <span style="display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px;">Fecha inicio</span>
                        <input type="date" id="intervaloFechaInicio" class="patch-input">
                    </div>
                    <div>
                        <span style="display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px;">Fecha fin</span>
                        <input type="date" id="intervaloFechaFin" class="patch-input">
                    </div>
                </div>

                <div style="background: #f4fcf7; border: 1px solid #d1fae5; border-radius: 8px; padding: 12px;">
                    <div style="font-size: 12.5px; font-weight: 700; color: #0b3b27; margin-bottom: 6px;">
                        <i class="fa fa-clock" style="color: #159a5b;"></i> Horario de Lunes a Viernes
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <span style="display: block; font-size: 11.5px; color: #475569; margin-bottom: 3px;">Desde</span>
                            <input type="time" id="intervaloHoraLVInicio" class="patch-input" value="08:00">
                        </div>
                        <div>
                            <span style="display: block; font-size: 11.5px; color: #475569; margin-bottom: 3px;">Hasta</span>
                            <input type="time" id="intervaloHoraLVFin" class="patch-input" value="16:00">
                        </div>
                    </div>

                    <div style="margin-top: 12px; padding-top: 10px; border-top: 1px dashed #bbf7d0;">
                        <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-size: 12.5px; font-weight: 600; color: #0b3b27; margin: 0;">
                            <input type="checkbox" id="checkHorarioFinSemana" style="width: 16px; height: 16px; accent-color: #159a5b;">
                            <span>Incluir horario diferente de Sábado y Domingo</span>
                        </label>
                        <div id="grupoHorarioFinSemana" style="display: none; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 8px;">
                            <div>
                                <span style="display: block; font-size: 11.5px; color: #475569; margin-bottom: 3px;">Desde</span>
                                <input type="time" id="intervaloHoraFSInicio" class="patch-input" value="09:00">
                            </div>
                            <div>
                                <span style="display: block; font-size: 11.5px; color: #475569; margin-bottom: 3px;">Hasta</span>
                                <input type="time" id="intervaloHoraFSFin" class="patch-input" value="13:00">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ASUNTO DEL CORREO -->
            <div class="patch-modal-section">
                <label class="patch-form-label" for="campoAsuntoCorreo">
                    Asunto del correo:
                </label>
                <input
                    type="text"
                    id="campoAsuntoCorreo"
                    class="patch-input"
                    placeholder="Asunto del correo"
                >
            </div>

            <!-- CUERPO DEL CORREO (BLOQUEADO POR DEFECTO + BOTÓN PARA EDITAR) -->
            <div class="patch-modal-section">
                <div class="patch-toolbar-mensaje">
                    <label class="patch-form-label" for="campoCuerpoCorreo" style="margin-bottom: 0;">
                        Mensaje a enviar:
                    </label>
                    <div class="patch-toolbar-actions">
                        <span id="badgeEstadoBloqueo" class="patch-badge-lock locked">
                            <i class="fa fa-lock"></i> Bloqueado (Plantilla estándar)
                        </span>
                        <button
                            type="button"
                            id="btnToggleEditarCorreo"
                            class="patch-btn-edit-email"
                            onclick="toggleEdicionCorreo()"
                            title="Habilitar edición para personalizar este mensaje"
                        >
                            <i class="fa fa-pen-to-square"></i>
                            <span>Editar correo</span>
                        </button>
                    </div>
                </div>

                <div class="patch-textarea-wrapper">
                    <textarea
                        id="campoCuerpoCorreo"
                        class="patch-textarea patch-textarea-email readonly"
                        rows="12"
                        readonly
                    ></textarea>
                </div>

                <div class="patch-email-notice" id="avisoEdicionCorreo">
                    <i class="fa fa-circle-info"></i>
                    <span>
                        Por seguridad, el texto está protegido con la plantilla oficial. Si deseas agregar notas o requerimientos adicionales para esta persona, pulsa <strong>"Editar correo"</strong>.
                    </span>
                </div>
            </div>

            <!-- AVISO: EL ESTATUS SE ACTUALIZA MANUALMENTE -->
            <div class="patch-modal-section" style="padding-top: 5px;">
                <div class="patch-email-notice">
                    <i class="fa fa-circle-info"></i>
                    <span>
                        El envío de este correo <strong>no cambia el estatus automáticamente</strong>. Recuerda seleccionar el estatus deseado y pulsar <strong>"Guardar cambios"</strong> en la ficha del postulante para hacerlo efectivo.
                    </span>
                </div>
            </div>

        </div>

        <!-- PIE DEL MODAL -->
        <div class="patch-modal-footer">
            <button
                type="button"
                class="patch-modal-footer-button secondary"
                onclick="cerrarModalEnviarCorreo()"
            >
                <i class="fa fa-xmark"></i>
                Cancelar
            </button>

            <button
                type="button"
                id="btnEnviarCorreoConfirmar"
                class="patch-modal-footer-button primary"
                onclick="enviarCorreoCandidato()"
            >
                <i class="fa fa-paper-plane"></i>
                <span>Enviar correo</span>
            </button>
        </div>

    </div>
</div>
