<?php
declare(strict_types=1);

/**
 * ============================================================
 * HELPER DE PLANTILLAS DE CORREO
 * Proyecto: Patch_BolsaTrabajo
 * Archivo: public_html/backend/modulo/Patch_BolsaTrabajo/includes/plantillas_helper.php
 * ============================================================
 */

/**
 * Claves oficiales permitidas para las plantillas de correo.
 */
function obtenerClavesPlantillasPermitidas(): array
{
    return [
        'positivo',
        'examen_medico',
        'estudio_socioeconomico',
        'aceptado',
        'negativo',
    ];
}

/**
 * Etiqueta legible para mostrar el tipo de plantilla en registros y UI.
 */
function obtenerEtiquetaPlantillaCorreo(string $clave): string
{
    return match ($clave) {
        'positivo'               => 'Positivo / Cita de Entrevista',
        'examen_medico'          => 'Examen Médico',
        'estudio_socioeconomico' => 'Estudio Socioeconómico',
        'aceptado'               => 'Aceptado / Alta y Papelería',
        'negativo'               => 'Negativo / Descarte',
        default                  => ucwords(str_replace('_', ' ', $clave)),
    };
}

/**
 * Estados oficiales permitidos para patch_postulaciones.
 */
function obtenerEstadosPostulacionPermitidos(): array
{
    return [
        'nueva',
        'en_proceso',
        'entrevista',
        'examen_medico',
        'estudio_socioeconomico',
        'aceptado',
        'descartado',
    ];
}

/**
 * Asegura que la tabla de plantillas de correo y las columnas necesarias existan en la BD.
 */
function asegurarEstructuraPlantillas(mysqli $conn): void
{
    // 1. Tabla de plantillas de correo
    $sqlTabla = "
        CREATE TABLE IF NOT EXISTS patch_plantillas_correo (
            id INT AUTO_INCREMENT PRIMARY KEY,
            clave VARCHAR(50) NOT NULL UNIQUE,
            nombre VARCHAR(100) NOT NULL,
            asunto VARCHAR(255) NOT NULL,
            cuerpo TEXT NOT NULL,
            requiere_fecha TINYINT(1) NOT NULL DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    @$conn->query($sqlTabla);

    // Asegurar columna requiere_fecha en tablas existentes
    $resReqFecha = @$conn->query("SHOW COLUMNS FROM patch_plantillas_correo LIKE 'requiere_fecha'");
    if ($resReqFecha && $resReqFecha->num_rows === 0) {
        @$conn->query("ALTER TABLE patch_plantillas_correo ADD COLUMN requiere_fecha TINYINT(1) NOT NULL DEFAULT 0 AFTER cuerpo");
        @$conn->query("UPDATE patch_plantillas_correo SET requiere_fecha = 1 WHERE clave IN ('positivo', 'aceptado')");
    }

    // 2. Insertar plantillas predeterminadas si no existen
    $plantillasDefault = [
        'positivo' => [
            'nombre' => 'Correo Positivo / Cita de Entrevista',
            'requiere_fecha' => 1,
            'asunto' => 'Seguimiento a tu postulación en Kombitec - Entrevista laboral',
            'cuerpo' => "Estimado/a {nombre},

Agradecemos tu interés en formar parte de nuestro equipo para la vacante de {vacante} en {empresa}.

Conforme a lo acordado previamente por llamada telefónica, te confirmamos la fecha y hora de tu entrevista de trabajo:

📅 Cita de entrevista: {fecha_entrevista}

Por favor, responde a este correo confirmando de recibido y tu asistencia a la cita programada. En caso de requerir algún ajuste de horario o tener alguna duda previa, no dudes en responder a este mensaje.

Te deseamos el mayor de los éxitos en este proceso.

Atentamente,
Equipo de Recursos Humanos
{empresa}"
        ],
        'examen_medico' => [
            'nombre' => 'Examen Médico',
            'requiere_fecha' => 0,
            'asunto' => 'Siguiente etapa en tu proceso - Examen médico | {vacante} - {empresa}',
            'cuerpo' => "Estimado/a {nombre},

Nos complace informarte que avanzas a la siguiente etapa del proceso de selección para la vacante de {vacante} en {empresa}.

El siguiente paso consiste en realizar tu examen médico laboral. Puedes acudir de lunes a viernes en el horario indicado por nuestro equipo de Recursos Humanos, presentando tu identificación oficial vigente (INE/IFE).

Te recomendamos acudir descansado/a y seguir las indicaciones previas que te proporcionamos por teléfono.

Por favor, responde a este correo confirmando de recibido. Si tienes alguna duda sobre la ubicación u horario, quedamos a tus órdenes.

Atentamente,
Equipo de Recursos Humanos
{empresa}"
        ],
        'estudio_socioeconomico' => [
            'nombre' => 'Estudio Socioeconómico',
            'requiere_fecha' => 0,
            'asunto' => 'Siguiente etapa en tu proceso - Estudio socioeconómico | {vacante} - {empresa}',
            'cuerpo' => "Estimado/a {nombre},

Continuamos avanzando con mucho gusto en tu proceso de selección para la vacante de {vacante} en {empresa}.

La siguiente etapa consiste en realizar tu estudio socioeconómico. Por tal motivo, te informamos que compartiremos tus datos de contacto con una empresa externa especializada, quien se pondrá en contacto contigo próximamente para coordinar los detalles.

Te pedimos estar pendiente de tus llamadas y tener a la mano tu identificación oficial, comprobante de domicilio reciente y la documentación de referencias laborales que se te solicite.

Por favor, responde a este correo confirmando de recibido. En caso de cualquier duda, quedamos a tus órdenes.

Atentamente,
Equipo de Recursos Humanos
{empresa}"
        ],
        'aceptado' => [
            'nombre' => 'Aceptado / Alta y Firma de Contrato',
            'requiere_fecha' => 1,
            'asunto' => '¡Felicidades! Has sido seleccionado/a para {vacante} en {empresa}',
            'cuerpo' => "Estimado/a {nombre},

¡Muchas felicidades! Nos da mucho gusto informarte que has concluido satisfactoriamente el proceso de selección y has sido seleccionado/a para integrarte a {empresa} en la posición de {vacante}.

Conforme a lo acordado telefónicamente, te esperamos para tu alta y firma de contrato en la siguiente fecha y horario:

📅 Cita para firma de contrato: {fecha_entrevista}

Para agilizar tu ingreso, por favor preséntate con la siguiente papelería en copia (y original para cotejo):
• Acta de nacimiento
• Identificación oficial vigente (INE/IFE)
• CURP (formato actualizado)
• Constancia de Situación Fiscal (RFC) reciente
• Número de Seguridad Social (NSS / IMSS)
• Comprobante de domicilio reciente (no mayor a 3 meses)
• Comprobante del último grado de estudios
• 2 cartas de recomendación laboral o personal
• Carátula bancaria con CLABE interbancaria (para depósito de nómina)
• Fotografías tamaño infantil (según se te haya indicado)

Por favor, responde a este correo confirmando de recibido y tu asistencia para tu incorporación.

¡Bienvenido/a al equipo de {empresa}!

Atentamente,
Equipo de Recursos Humanos
{empresa}"
        ],
        'negativo' => [
            'nombre' => 'Correo Negativo / Agradecimiento y Descarte',
            'requiere_fecha' => 0,
            'asunto' => 'Agradecimiento por tu interés en Kombitec - Vacante de {vacante}',
            'cuerpo' => "Estimado/a {nombre},

Agradecemos sinceramente el tiempo y entusiasmo que dedicaste al postularte para la posición de {vacante} en {empresa}.

Queremos informarte que en esta ocasión hemos decidido continuar el proceso de selección con perfiles que se alinean más estrechamente a los requerimientos técnicos y operativos inmediatos de la vacante.

Conservaremos tu currículum vitae en nuestra base de talento para futuras convocatorias que se adecúen a tu perfil y competencias.

Te deseamos el mejor de los éxitos en tus metas profesionales y personales.

Atentamente,
Equipo de Recursos Humanos
{empresa}"
        ]
    ];

    foreach ($plantillasDefault as $clave => $item) {
        $checkSql = "SELECT id FROM patch_plantillas_correo WHERE clave = ? LIMIT 1";
        if ($stmt = $conn->prepare($checkSql)) {
            $stmt->bind_param('s', $clave);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows === 0) {
                $reqFecha = (int)($item['requiere_fecha'] ?? 0);
                $insertSql = "INSERT INTO patch_plantillas_correo (clave, nombre, asunto, cuerpo, requiere_fecha) VALUES (?, ?, ?, ?, ?)";
                if ($stmtInsert = $conn->prepare($insertSql)) {
                    $stmtInsert->bind_param('ssssi', $clave, $item['nombre'], $item['asunto'], $item['cuerpo'], $reqFecha);
                    @$stmtInsert->execute();
                    $stmtInsert->close();
                }
            }
            $stmt->close();
        }
    }

    // 3. Asegurar columnas de fecha de entrevista y seguimiento en patch_postulaciones
    $columnasDeseadas = [
        'fecha_entrevista'    => 'DATETIME NULL DEFAULT NULL AFTER estado',
        'fecha_ultimo_correo' => 'DATETIME NULL DEFAULT NULL AFTER fecha_entrevista',
        'tipo_ultimo_correo'  => 'VARCHAR(50) NULL DEFAULT NULL AFTER fecha_ultimo_correo'
    ];

    foreach ($columnasDeseadas as $columna => $definicion) {
        $res = @$conn->query("SHOW COLUMNS FROM patch_postulaciones LIKE '{$columna}'");
        if ($res && $res->num_rows === 0) {
            @$conn->query("ALTER TABLE patch_postulaciones ADD COLUMN {$columna} {$definicion}");
        }
    }

    // 4. Asegurar que la columna estado soporte 'examen_medico' y 'estudio_socioeconomico' si es ENUM
    $resEstadoCol = @$conn->query("SHOW COLUMNS FROM patch_postulaciones LIKE 'estado'");
    if ($resEstadoCol && ($colRow = $resEstadoCol->fetch_assoc())) {
        $tipoCol = strtolower((string)($colRow['Type'] ?? ''));
        if (
            str_contains($tipoCol, 'enum') &&
            (!str_contains($tipoCol, 'examen_medico') || !str_contains($tipoCol, 'estudio_socioeconomico'))
        ) {
            @$conn->query(
                "ALTER TABLE patch_postulaciones MODIFY COLUMN estado " .
                "ENUM('nueva','en_proceso','entrevista','examen_medico','estudio_socioeconomico','aceptado','descartado') " .
                "NOT NULL DEFAULT 'nueva'"
            );
        }
    }
}

/**
 * Obtiene todas las plantillas registradas indexadas por clave.
 */
function obtenerPlantillasCorreo(mysqli $conn): array
{
    asegurarEstructuraPlantillas($conn);

    $sql = "SELECT id, clave, nombre, asunto, cuerpo, requiere_fecha, updated_at FROM patch_plantillas_correo ORDER BY id ASC";
    $result = $conn->query($sql);
    $plantillas = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $row['requiere_fecha'] = (int)($row['requiere_fecha'] ?? 0);
            $plantillas[$row['clave']] = $row;
        }
        $result->free();
    }

    return $plantillas;
}

/**
 * Guarda o actualiza una plantilla de correo.
 */
function guardarPlantillaCorreo(mysqli $conn, string $clave, string $asunto, string $cuerpo, int $requiereFecha = 0): bool
{
    asegurarEstructuraPlantillas($conn);

    $requiereFechaInt = $requiereFecha === 1 ? 1 : 0;
    $sql = "UPDATE patch_plantillas_correo SET asunto = ?, cuerpo = ?, requiere_fecha = ?, updated_at = NOW() WHERE clave = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }

    $stmt->bind_param('ssis', $asunto, $cuerpo, $requiereFechaInt, $clave);
    $ok = $stmt->execute();
    $stmt->close();

    return $ok;
}
