/**
 * ============================================================
 * JAVASCRIPT - MODAL DE ENVÍO DE CORREO A POSTULANTES
 * Proyecto: Patch_BolsaTrabajo
 * Archivo: public_html/backend/modulo/Patch_BolsaTrabajo/js/correo-postulacion.js
 * ============================================================
 */

(function (window, document) {
    'use strict';

    let cachePlantillas = null;
    let tipoActual = 'positivo';
    let modoFechaActual = 'ninguna'; // 'ninguna' | 'puntual' | 'intervalo'
    let edicionManualActivada = false;

    const EMPRESA_NOMBRE = 'Kombitec';

    const CONFIG_TIPOS = {
        positivo: {
            badgeClass: 'patch-pill-tipo positive',
            badgeHtml: '<i class="fa fa-calendar-check"></i> Cita de Entrevista',
            etiquetaBanner: 'Positivo / Cita de Entrevista',
            usaFecha: true,
            labelFecha: '<i class="fa fa-calendar-check" style="color: #16a34a;"></i> Fecha y hora de la entrevista acordada:',
            tipFecha: 'Ingresa la fecha y hora que acordaste con el candidato en la llamada telefónica. Se insertará automáticamente en el cuerpo del correo.',
            asuntoDefault: 'Seguimiento a tu postulación en Kombitec - Entrevista laboral',
            cuerpoDefault: 'Estimado/a {nombre},\n\nConforme a lo acordado telefónicamente, confirmamos tu entrevista el {fecha_entrevista}.\n\nAtentamente,\nEquipo de Recursos Humanos\n{empresa}'
        },
        examen_medico: {
            badgeClass: 'patch-pill-tipo positive',
            badgeHtml: '<i class="fa fa-stethoscope"></i> Examen Médico',
            etiquetaBanner: 'Examen Médico',
            usaFecha: false,
            labelFecha: '<i class="fa fa-stethoscope" style="color: #0d9488;"></i> Fecha y hora del examen médico:',
            tipFecha: 'Selecciona la fecha y hora programadas para el examen médico laboral.',
            asuntoDefault: 'Siguiente etapa en tu proceso - Examen médico | {vacante} - {empresa}',
            cuerpoDefault: 'Estimado/a {nombre},\n\nAvanzas a la etapa de examen médico para la vacante de {vacante}.\n\nPuedes acudir de lunes a viernes en el horario indicado por nuestro equipo.\n\nAtentamente,\nEquipo de Recursos Humanos\n{empresa}'
        },
        estudio_socioeconomico: {
            badgeClass: 'patch-pill-tipo positive',
            badgeHtml: '<i class="fa fa-house-user"></i> Estudio Socioeconómico',
            etiquetaBanner: 'Estudio Socioeconómico',
            usaFecha: false,
            labelFecha: '<i class="fa fa-house-user" style="color: #0284c7;"></i> Fecha y hora del estudio socioeconómico:',
            tipFecha: 'Selecciona la fecha y hora acordadas para realizar el estudio socioeconómico.',
            asuntoDefault: 'Siguiente etapa en tu proceso - Estudio socioeconómico | {vacante} - {empresa}',
            cuerpoDefault: 'Estimado/a {nombre},\n\nAvanzas a la etapa de estudio socioeconómico para la vacante de {vacante}.\n\nCompartiremos tus datos con una empresa externa especializada, quien te contactará próximamente.\n\nAtentamente,\nEquipo de Recursos Humanos\n{empresa}'
        },
        aceptado: {
            badgeClass: 'patch-pill-tipo positive',
            badgeHtml: '<i class="fa fa-user-check"></i> Aceptado / Contratación y Papelería',
            etiquetaBanner: 'Aceptado / Alta y Papelería',
            usaFecha: true,
            labelFecha: '<i class="fa fa-file-signature" style="color: #15803d;"></i> Fecha y hora para firma de contrato y alta:',
            tipFecha: 'Indica la fecha y hora en la que el candidato debe presentarse con su papelería para firmar contrato.',
            asuntoDefault: '¡Felicidades! Has sido seleccionado/a para {vacante} en {empresa}',
            cuerpoDefault: 'Estimado/a {nombre},\n\n¡Muchas felicidades! Has sido seleccionado/a para {vacante} en {empresa}.\n\n📅 Cita para firma de contrato: {fecha_entrevista}\n\nPor favor preséntate con tu papelería completa.\n\nAtentamente,\nEquipo de Recursos Humanos\n{empresa}'
        },
        negativo: {
            badgeClass: 'patch-pill-tipo negative',
            badgeHtml: '<i class="fa fa-circle-xmark"></i> Plantilla Negativa / Descarte',
            etiquetaBanner: 'Negativo / Descarte',
            usaFecha: false,
            labelFecha: '',
            tipFecha: '',
            asuntoDefault: 'Agradecimiento por tu interés en Kombitec - Vacante de {vacante}',
            cuerpoDefault: 'Estimado/a {nombre},\n\nAgradecemos tu interés en {vacante} en {empresa}.\n\nAtentamente,\nEquipo de Recursos Humanos\n{empresa}'
        }
    };

    function obtenerElemento(id) {
        return document.getElementById(id);
    }

    function obtenerEtiquetaTipoCorreo(tipo) {
        return (CONFIG_TIPOS[tipo] && CONFIG_TIPOS[tipo].etiquetaBanner) || tipo;
    }

    function formatearFechaHoraLegible(valorDatetime) {
        if (!valorDatetime) return '[Fecha y hora por definir]';

        try {
            const fechaObj = new Date(valorDatetime);
            if (isNaN(fechaObj.getTime())) return valorDatetime;

            const dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
            const meses = [
                'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
            ];

            const diaSemana = dias[fechaObj.getDay()];
            const diaMes = fechaObj.getDate();
            const mes = meses[fechaObj.getMonth()];
            const anio = fechaObj.getFullYear();

            const horas = fechaObj.getHours();
            const minutos = fechaObj.getMinutes();
            const horasStr = horas < 10 ? '0' + horas : horas;
            const minutosStr = minutos < 10 ? '0' + minutos : minutos;

            return diaSemana + ', ' + diaMes + ' de ' + mes + ' de ' + anio + ' a las ' + horasStr + ':' + minutosStr + ' hrs';
        } catch (e) {
            return valorDatetime;
        }
    }

    function formatearSoloFechaLegible(valorFecha) {
        if (!valorFecha) return '';
        const partes = String(valorFecha).split('-');
        if (partes.length !== 3) return valorFecha;
        const meses = [
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ];
        const anio = partes[0];
        const mesIdx = parseInt(partes[1], 10) - 1;
        const dia = parseInt(partes[2], 10);
        if (isNaN(mesIdx) || isNaN(dia) || !meses[mesIdx]) return valorFecha;
        return dia + ' de ' + meses[mesIdx] + ' de ' + anio;
    }

    function construirTextoIntervalo() {
        const fInicio = (obtenerElemento('intervaloFechaInicio') || {}).value || '';
        const fFin = (obtenerElemento('intervaloFechaFin') || {}).value || '';
        const hLVInicio = (obtenerElemento('intervaloHoraLVInicio') || {}).value || '08:00';
        const hLVFin = (obtenerElemento('intervaloHoraLVFin') || {}).value || '16:00';
        const checkFS = obtenerElemento('checkHorarioFinSemana');
        const incluyeFS = Boolean(checkFS && checkFS.checked);
        const hFSInicio = (obtenerElemento('intervaloHoraFSInicio') || {}).value || '09:00';
        const hFSFin = (obtenerElemento('intervaloHoraFSFin') || {}).value || '13:00';

        if (!fInicio && !fFin) {
            return '[Periodo y horarios por definir]';
        }

        let rango = '';
        if (fInicio && fFin) {
            rango = 'Del ' + formatearSoloFechaLegible(fInicio) + ' al ' + formatearSoloFechaLegible(fFin);
        } else if (fInicio) {
            rango = 'A partir del ' + formatearSoloFechaLegible(fInicio);
        } else {
            rango = 'Hasta el ' + formatearSoloFechaLegible(fFin);
        }

        let horario = 'Lunes a Viernes de ' + hLVInicio + ' a ' + hLVFin + ' hrs';
        if (incluyeFS) {
            horario += ' | Sábado y Domingo de ' + hFSInicio + ' a ' + hFSFin + ' hrs';
        }

        return rango + ' (' + horario + ')';
    }

    function obtenerTextoProgramacionActual() {
        if (modoFechaActual === 'puntual') {
            const selectorFecha = obtenerElemento('selectorFechaEntrevista');
            return (selectorFecha && selectorFecha.value) ? formatearFechaHoraLegible(selectorFecha.value) : '';
        }
        if (modoFechaActual === 'intervalo') {
            return construirTextoIntervalo();
        }
        return '';
    }

    async function cargarPlantillas() {
        if (cachePlantillas) return cachePlantillas;

        try {
            const res = await fetch('api/plantillas_correo.php', {
                method: 'GET',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data && data.ok && data.datos) {
                cachePlantillas = data.datos;
                return cachePlantillas;
            }
        } catch (e) {
            console.error('Error al cargar plantillas de correo:', e);
        }

        return null;
    }

    function construirMensaje(textoBase, postulacion, fechaEntrevistaTexto) {
        const nombre = (postulacion.nombre_completo || 'Candidato').trim();
        const vacanteObj = postulacion.vacante || {};
        const vacante = (vacanteObj.titulo || postulacion.vacante_titulo || 'Bolsa de Trabajo / CV General').trim();
        const fechaCita = fechaEntrevistaTexto || '[Fecha y hora por definir en el selector]';

        return String(textoBase || '')
            .replace(/\{nombre\}/g, nombre)
            .replace(/\{vacante\}/g, vacante)
            .replace(/\{fecha_entrevista\}/g, fechaCita)
            .replace(/\{empresa\}/g, EMPRESA_NOMBRE);
    }

    async function abrirModalEnviarCorreo(tipo) {
        const modal = obtenerElemento('modalEnviarCorreo');
        if (!modal) return;

        tipoActual = CONFIG_TIPOS[tipo] ? tipo : 'positivo';
        const cfg = CONFIG_TIPOS[tipoActual];
        edicionManualActivada = false;

        const postulacion = typeof window.obtenerPostulacionActual === 'function'
            ? window.obtenerPostulacionActual()
            : null;

        if (!postulacion) {
            if (typeof window.mostrarToast === 'function') {
                window.mostrarToast('Por favor selecciona primero un postulante.', true);
            }
            return;
        }

        const plantillas = await cargarPlantillas();
        const plantillaActual = (plantillas && plantillas[tipoActual]) ? plantillas[tipoActual] : {
            asunto: cfg.asuntoDefault,
            cuerpo: cfg.cuerpoDefault
        };

        const nombreCandidato = postulacion.nombre_completo || 'Sin nombre';
        const correoCandidato = postulacion.correo || 'Sin correo registrado';
        const vacanteObj = postulacion.vacante || {};
        const vacanteTitulo = vacanteObj.titulo || postulacion.vacante_titulo || 'CV General';

        const elAvatar = obtenerElemento('correoAvatar');
        if (elAvatar) {
            elAvatar.textContent = typeof window.obtenerIniciales === 'function'
                ? window.obtenerIniciales(nombreCandidato)
                : '?';
        }

        const elNombre = obtenerElemento('correoNombreCandidato');
        if (elNombre) elNombre.textContent = nombreCandidato;

        const elEmail = obtenerElemento('correoEmailDestino');
        if (elEmail) elEmail.textContent = correoCandidato;

        const elVacante = obtenerElemento('correoVacanteCandidato');
        if (elVacante) elVacante.textContent = vacanteTitulo;

        const badgeTipo = obtenerElemento('badgeTipoCorreo');
        const seccionCita = obtenerElemento('seccionCitaEntrevista');
        const seccionIntervalo = obtenerElemento('seccionIntervaloFechas');
        const labelFecha = obtenerElemento('labelFechaCitaCorreo');
        const tipFecha = obtenerElemento('tipFechaCitaCorreo');
        const selectorFecha = obtenerElemento('selectorFechaEntrevista');
        const checkFS = obtenerElemento('checkHorarioFinSemana');
        const grupoFS = obtenerElemento('grupoHorarioFinSemana');

        if (badgeTipo) {
            badgeTipo.className = cfg.badgeClass;
            badgeTipo.innerHTML = cfg.badgeHtml;
        }

        // Determinar modo de fecha desde BD ('ninguna' | 'puntual' | 'intervalo')
        if (plantillaActual && plantillaActual.modo_fecha) {
            modoFechaActual = plantillaActual.modo_fecha;
        } else if (plantillaActual && plantillaActual.requiere_fecha !== undefined) {
            modoFechaActual = Number(plantillaActual.requiere_fecha) === 1 ? 'puntual' : 'ninguna';
        } else {
            modoFechaActual = cfg.usaFecha ? 'puntual' : 'ninguna';
        }

        if (modoFechaActual === 'puntual') {
            if (seccionCita) seccionCita.style.display = 'block';
            if (seccionIntervalo) seccionIntervalo.style.display = 'none';
            if (labelFecha) labelFecha.innerHTML = cfg.labelFecha || '<i class="fa fa-calendar-check" style="color: #16a34a;"></i> Fecha y hora de la cita:';
            if (tipFecha) tipFecha.textContent = cfg.tipFecha || 'Selecciona la fecha y hora acordadas con el candidato.';

            if (selectorFecha) {
                if (postulacion.fecha_entrevista && tipoActual === 'positivo') {
                    try {
                        const d = new Date(postulacion.fecha_entrevista);
                        if (!isNaN(d.getTime())) {
                            const anio = d.getFullYear();
                            const mes = String(d.getMonth() + 1).padStart(2, '0');
                            const dia = String(d.getDate()).padStart(2, '0');
                            const hora = String(d.getHours()).padStart(2, '0');
                            const min = String(d.getMinutes()).padStart(2, '0');
                            selectorFecha.value = `${anio}-${mes}-${dia}T${hora}:${min}`;
                        } else {
                            selectorFecha.value = '';
                        }
                    } catch (e) {
                        selectorFecha.value = '';
                    }
                } else {
                    selectorFecha.value = '';
                }
            }
        } else if (modoFechaActual === 'intervalo') {
            if (seccionCita) seccionCita.style.display = 'none';
            if (seccionIntervalo) seccionIntervalo.style.display = 'block';
            if (selectorFecha) selectorFecha.value = '';

            // Limpiar fechas para que el usuario elija el intervalo actual
            const fIni = obtenerElemento('intervaloFechaInicio');
            const fFin = obtenerElemento('intervaloFechaFin');
            if (fIni) fIni.value = '';
            if (fFin) fFin.value = '';
            if (checkFS) checkFS.checked = false;
            if (grupoFS) grupoFS.style.display = 'none';
        } else {
            if (seccionCita) seccionCita.style.display = 'none';
            if (seccionIntervalo) seccionIntervalo.style.display = 'none';
            if (selectorFecha) selectorFecha.value = '';
        }

        const fechaTextoInicial = obtenerTextoProgramacionActual();

        const campoAsunto = obtenerElemento('campoAsuntoCorreo');
        if (campoAsunto) {
            campoAsunto.value = construirMensaje(plantillaActual.asunto, postulacion, fechaTextoInicial);
        }

        const campoCuerpo = obtenerElemento('campoCuerpoCorreo');
        if (campoCuerpo) {
            campoCuerpo.value = construirMensaje(plantillaActual.cuerpo, postulacion, fechaTextoInicial);
            campoCuerpo.readOnly = true;
            campoCuerpo.classList.add('readonly');
        }

        actualizarEstadoBloqueoVisual(true);

        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function cerrarModalEnviarCorreo() {
        const modal = obtenerElemento('modalEnviarCorreo');
        if (!modal) return;

        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
    }

    function actualizarEstadoBloqueoVisual(estaBloqueado) {
        const badge = obtenerElemento('badgeEstadoBloqueo');
        const boton = obtenerElemento('btnToggleEditarCorreo');
        const textarea = obtenerElemento('campoCuerpoCorreo');
        const aviso = obtenerElemento('avisoEdicionCorreo');

        if (estaBloqueado) {
            if (badge) {
                badge.className = 'patch-badge-lock locked';
                badge.innerHTML = '<i class="fa fa-lock"></i> Bloqueado (Plantilla oficial)';
            }
            if (boton) {
                boton.className = 'patch-btn-edit-email';
                boton.innerHTML = '<i class="fa fa-pen-to-square"></i> <span>Editar correo</span>';
                boton.title = 'Habilitar edición para personalizar este mensaje únicamente para este postulante';
            }
            if (textarea) {
                textarea.readOnly = true;
                textarea.classList.add('readonly');
            }
            if (aviso) {
                aviso.innerHTML = '<i class="fa fa-circle-info"></i> <span>Por seguridad, el texto está protegido con la plantilla oficial. Si deseas agregar notas o requerimientos adicionales, pulsa <strong>"Editar correo"</strong>.</span>';
            }
        } else {
            if (badge) {
                badge.className = 'patch-badge-lock unlocked';
                badge.innerHTML = '<i class="fa fa-lock-open"></i> Edición personalizada activa';
            }
            if (boton) {
                boton.className = 'patch-btn-edit-email active';
                boton.innerHTML = '<i class="fa fa-rotate-left"></i> <span>Restablecer plantilla</span>';
                boton.title = 'Descartar cambios personalizados y volver a la plantilla predeterminada';
            }
            if (textarea) {
                textarea.readOnly = false;
                textarea.classList.remove('readonly');
                textarea.focus();
            }
            if (aviso) {
                aviso.innerHTML = '<i class="fa fa-pen" style="color: #2563eb;"></i> <span><strong>Modo de edición activado:</strong> Los cambios que realices aquí se enviarán únicamente a este candidato sin modificar la plantilla general.</span>';
            }
        }
    }

    function toggleEdicionCorreo() {
        const textarea = obtenerElemento('campoCuerpoCorreo');
        if (!textarea) return;

        if (textarea.readOnly) {
            edicionManualActivada = true;
            actualizarEstadoBloqueoVisual(false);
        } else {
            const postulacion = typeof window.obtenerPostulacionActual === 'function'
                ? window.obtenerPostulacionActual()
                : null;
            if (!postulacion) return;

            const fechaTexto = obtenerTextoProgramacionActual();

            const plantillaActual = (cachePlantillas && cachePlantillas[tipoActual]) ? cachePlantillas[tipoActual] : null;
            if (plantillaActual) {
                textarea.value = construirMensaje(plantillaActual.cuerpo, postulacion, fechaTexto);
            }

            edicionManualActivada = false;
            actualizarEstadoBloqueoVisual(true);
        }
    }

    function aplicarProgramacionEnTextarea() {
        const postulacion = typeof window.obtenerPostulacionActual === 'function'
            ? window.obtenerPostulacionActual()
            : null;
        if (!postulacion) return;

        const textarea = obtenerElemento('campoCuerpoCorreo');
        if (!textarea) return;

        const fechaLegible = obtenerTextoProgramacionActual();

        if (!edicionManualActivada && cachePlantillas && cachePlantillas[tipoActual]) {
            textarea.value = construirMensaje(cachePlantillas[tipoActual].cuerpo, postulacion, fechaLegible);
        } else {
            const regexCita = /(📅\s*(?:Cita de entrevista|Cita de examen médico|Cita de estudio socioeconómico|Cita para firma de contrato|Periodo y horario|Horario y vigencia):\s*)([^\n\r]+)/i;
            if (regexCita.test(textarea.value)) {
                textarea.value = textarea.value.replace(regexCita, '$1' + fechaLegible);
            }
        }
    }

    function initSelectorFecha() {
        const selectorFecha = obtenerElemento('selectorFechaEntrevista');
        if (selectorFecha) {
            selectorFecha.addEventListener('change', aplicarProgramacionEnTextarea);
        }

        // Controles del modo intervalo
        const idsIntervalo = [
            'intervaloFechaInicio',
            'intervaloFechaFin',
            'intervaloHoraLVInicio',
            'intervaloHoraLVFin',
            'intervaloHoraFSInicio',
            'intervaloHoraFSFin'
        ];
        idsIntervalo.forEach(function (id) {
            const el = obtenerElemento(id);
            if (el) {
                el.addEventListener('change', aplicarProgramacionEnTextarea);
            }
        });

        const checkFS = obtenerElemento('checkHorarioFinSemana');
        const grupoFS = obtenerElemento('grupoHorarioFinSemana');
        if (checkFS) {
            checkFS.addEventListener('change', function () {
                if (grupoFS) {
                    grupoFS.style.display = this.checked ? 'grid' : 'none';
                }
                aplicarProgramacionEnTextarea();
            });
        }
    }

    async function enviarCorreoCandidato() {
        const postulacion = typeof window.obtenerPostulacionActual === 'function'
            ? window.obtenerPostulacionActual()
            : null;

        if (!postulacion || !postulacion.id) {
            if (typeof window.mostrarToast === 'function') {
                window.mostrarToast('No se encontró la postulación activa.', true);
            }
            return;
        }

        const cfg = CONFIG_TIPOS[tipoActual] || CONFIG_TIPOS.positivo;
        const campoAsunto = obtenerElemento('campoAsuntoCorreo');
        const campoCuerpo = obtenerElemento('campoCuerpoCorreo');
        const selectorFecha = obtenerElemento('selectorFechaEntrevista');
        const btnEnviar = obtenerElemento('btnEnviarCorreoConfirmar');

        const asunto = campoAsunto ? campoAsunto.value.trim() : '';
        const cuerpo = campoCuerpo ? campoCuerpo.value.trim() : '';
        let fechaEntrevista = '';
        let fechaDetalle = '';

        if (modoFechaActual === 'puntual' && selectorFecha) {
            fechaEntrevista = selectorFecha.value;
        } else if (modoFechaActual === 'intervalo') {
            const fInicio = (obtenerElemento('intervaloFechaInicio') || {}).value || '';
            const hLVInicio = (obtenerElemento('intervaloHoraLVInicio') || {}).value || '08:00';
            if (fInicio) {
                fechaEntrevista = fInicio + 'T' + hLVInicio;
                fechaDetalle = construirTextoIntervalo();
            }
        }

        if (!asunto) {
            if (typeof window.mostrarToast === 'function') {
                window.mostrarToast('El asunto del correo no puede estar vacío.', true);
            }
            if (campoAsunto) campoAsunto.focus();
            return;
        }

        if (!cuerpo) {
            if (typeof window.mostrarToast === 'function') {
                window.mostrarToast('El contenido del mensaje no puede estar vacío.', true);
            }
            if (campoCuerpo) campoCuerpo.focus();
            return;
        }

        if (modoFechaActual === 'puntual' && !fechaEntrevista) {
            const continuar = confirm('No has seleccionado fecha y hora en el selector de la cita. ¿Deseas enviar el correo de todas formas?');
            if (!continuar) {
                if (selectorFecha) selectorFecha.focus();
                return;
            }
        } else if (modoFechaActual === 'intervalo' && !fechaEntrevista) {
            const continuar = confirm('No has seleccionado la fecha de inicio del intervalo. ¿Deseas enviar el correo de todas formas?');
            if (!continuar) {
                const fIni = obtenerElemento('intervaloFechaInicio');
                if (fIni) fIni.focus();
                return;
            }
        }

        if (btnEnviar) {
            btnEnviar.disabled = true;
            btnEnviar.innerHTML = '<i class="fa fa-spinner fa-spin"></i> <span>Enviando correo...</span>';
        }

        try {
            const formData = new FormData();
            formData.append('id_postulacion', postulacion.id);
            formData.append('tipo_correo', tipoActual);
            formData.append('asunto', asunto);
            formData.append('cuerpo', cuerpo);
            formData.append('fecha_entrevista', fechaEntrevista);
            if (fechaDetalle) {
                formData.append('fecha_detalle', fechaDetalle);
            }

            const res = await fetch('api/enviar_correo_postulacion.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' }
            });

            const data = await res.json();

            if (data && data.ok) {
                cerrarModalEnviarCorreo();

                if (typeof window.mostrarToast === 'function') {
                    window.mostrarToast(data.mensaje || 'Correo enviado exitosamente.', false);
                }

                if (data.datos) {
                    postulacion.tipo_ultimo_correo = tipoActual;
                    postulacion.fecha_ultimo_correo = data.datos.fecha_ultimo_correo || new Date().toISOString();

                    if (data.datos.comentario_seguimiento) {
                        postulacion.comentario_seguimiento = data.datos.comentario_seguimiento;
                        const campoComentario = obtenerElemento('comentarioSeguimiento');
                        if (campoComentario) {
                            campoComentario.value = data.datos.comentario_seguimiento;
                        }
                    }

                    const bannerUltimo = obtenerElemento('bannerUltimoCorreo');
                    const textoUltimo = obtenerElemento('textoUltimoCorreo');
                    if (bannerUltimo && textoUltimo) {
                        const tipoTexto = data.datos.etiqueta_correo || obtenerEtiquetaTipoCorreo(tipoActual);
                        textoUltimo.textContent = 'Último correo enviado: ' + tipoTexto + ' (Ahora mismo)';
                        bannerUltimo.className = 'patch-mail-status-banner has-email';
                        bannerUltimo.style.display = 'flex';
                    }
                }
            } else {
                throw new Error((data && data.mensaje) ? data.mensaje : 'No se pudo enviar el correo.');
            }

        } catch (error) {
            console.error('Error al enviar correo:', error);
            if (typeof window.mostrarToast === 'function') {
                window.mostrarToast('Error: ' + error.message, true);
            }
        } finally {
            if (btnEnviar) {
                btnEnviar.disabled = false;
                btnEnviar.innerHTML = '<i class="fa fa-paper-plane"></i> <span>Enviar correo</span>';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        initSelectorFecha();

        const modal = obtenerElemento('modalEnviarCorreo');
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    cerrarModalEnviarCorreo();
                }
            });
        }
    });

    window.abrirModalEnviarCorreo = abrirModalEnviarCorreo;
    window.cerrarModalEnviarCorreo = cerrarModalEnviarCorreo;
    window.toggleEdicionCorreo = toggleEdicionCorreo;
    window.enviarCorreoCandidato = enviarCorreoCandidato;
    window.obtenerEtiquetaTipoCorreo = obtenerEtiquetaTipoCorreo;

})(window, document);
