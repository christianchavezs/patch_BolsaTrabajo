<?php
require_once __DIR__ . "/../../../../includes/auth.php";
requerirAdminApi();

error_reporting(E_ERROR | E_PARSE);

require_once __DIR__ . "/../../../../includes/config.php";
require_once __DIR__ . "/../includes/plantillas_helper.php";

header('Content-Type: application/json; charset=utf-8');

function respuestaJSON(bool $ok, string $mensaje = '', $datos = []): void
{
    echo json_encode([
        'ok' => $ok,
        'mensaje' => $mensaje,
        'datos' => $datos
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respuestaJSON(false, 'Método no permitido.');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    respuestaJSON(false, 'La postulación indicada no es válida.');
}

try {

    asegurarEstructuraPlantillas($conn);

    $sql = "
        SELECT
            p.id,
            p.id_bolsa,
            p.nombre_completo,
            p.correo,
            p.telefono,
            p.cv,
            p.comentarios,
            p.comentario_seguimiento,
            p.estado,
            p.fecha_entrevista,
            p.fecha_ultimo_correo,
            p.tipo_ultimo_correo,
            p.fecha_postulacion,
            p.updated_at,

            b.token AS vacante_token,
            b.titulo AS vacante_titulo,
            b.descripcion AS vacante_descripcion,
            b.ubicacion AS vacante_ubicacion,
            b.tipo_jornada AS vacante_tipo_jornada,
            b.modalidad AS vacante_modalidad,
            b.lo_que_se_ofrece AS vacante_ofrece,
            b.requisitos AS vacante_requisitos,
            b.responsabilidades AS vacante_responsabilidades

        FROM patch_postulaciones p

        LEFT JOIN patch_BolsaTrabajo b
            ON b.id = p.id_bolsa

        WHERE p.id = ?

        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        respuestaJSON(
            false,
            'No fue posible preparar la consulta de la postulación.'
        );
    }

    $stmt->bind_param('i', $id);

    if (!$stmt->execute()) {
        $stmt->close();

        respuestaJSON(
            false,
            'No fue posible consultar la postulación.'
        );
    }

    $resultado = $stmt->get_result();

    if (!$resultado || $resultado->num_rows === 0) {
        $stmt->close();

        respuestaJSON(
            false,
            'La postulación no fue encontrada.'
        );
    }

    $fila = $resultado->fetch_assoc();

    $stmt->close();

    $esPostulacionVacante = !empty($fila['id_bolsa']);

    $vacante = null;

    if ($esPostulacionVacante) {

        $vacante = [
            'id' => (int)$fila['id_bolsa'],
            'token' => (string)($fila['vacante_token'] ?? ''),
            'titulo' => (string)($fila['vacante_titulo'] ?? ''),
            'descripcion' => (string)($fila['vacante_descripcion'] ?? ''),
            'ubicacion' => (string)($fila['vacante_ubicacion'] ?? ''),
            'tipo_jornada' => (string)($fila['vacante_tipo_jornada'] ?? ''),
            'modalidad' => (string)($fila['vacante_modalidad'] ?? ''),
            'lo_que_se_ofrece' => (string)($fila['vacante_ofrece'] ?? ''),
            'requisitos' => (string)($fila['vacante_requisitos'] ?? ''),
            'responsabilidades' => (string)($fila['vacante_responsabilidades'] ?? '')
        ];

    } else {

        $vacante = [
            'id' => null,
            'token' => '',
            'titulo' => 'CV General',
            'descripcion' => '',
            'ubicacion' => '',
            'tipo_jornada' => '',
            'modalidad' => '',
            'lo_que_se_ofrece' => '',
            'requisitos' => '',
            'responsabilidades' => ''
        ];
    }

    $postulacion = [
        'id' => (int)$fila['id'],
        'id_bolsa' => $fila['id_bolsa'] !== null
            ? (int)$fila['id_bolsa']
            : null,

        'tipo' => $esPostulacionVacante
            ? 'vacante'
            : 'general',

        'nombre_completo' => (string)$fila['nombre_completo'],
        'correo' => (string)$fila['correo'],
        'telefono' => (string)$fila['telefono'],
        'cv' => (string)$fila['cv'],
        'comentarios' => (string)($fila['comentarios'] ?? ''),
        'comentario_seguimiento' => (string)($fila['comentario_seguimiento'] ?? ''),
        'estado' => (string)$fila['estado'],
        'fecha_entrevista' => $fila['fecha_entrevista'] ?? null,
        'fecha_ultimo_correo' => $fila['fecha_ultimo_correo'] ?? null,
        'tipo_ultimo_correo' => $fila['tipo_ultimo_correo'] ?? null,
        'fecha_postulacion' => $fila['fecha_postulacion'],
        'updated_at' => $fila['updated_at'],

        'vacante' => $vacante
    ];

    // =========================================================
    // CONSULTAR OTRAS POSTULACIONES DEL CANDIDATO (HISTORIAL)
    // =========================================================
    $otrasPostulaciones = [];
    $correoPostulante = trim((string)$fila['correo']);
    $nombrePostulante = trim((string)$fila['nombre_completo']);
    $idActual = (int)$fila['id'];

    if ($correoPostulante !== '') {
        $sqlOtras = "
            SELECT
                p2.id,
                p2.id_bolsa,
                p2.estado,
                p2.fecha_postulacion,
                p2.fecha_entrevista,
                p2.fecha_ultimo_correo,
                p2.tipo_ultimo_correo,
                COALESCE(b2.titulo, 'CV General (Postulación espontánea)') AS vacante_titulo,
                COALESCE(b2.modalidad, 'No especificada') AS vacante_modalidad,
                COALESCE(b2.ubicacion, 'N/A') AS vacante_ubicacion
            FROM patch_postulaciones p2
            LEFT JOIN patch_BolsaTrabajo b2 ON b2.id = p2.id_bolsa
            WHERE (LOWER(TRIM(p2.correo)) = LOWER(TRIM(?)) OR LOWER(TRIM(p2.nombre_completo)) = LOWER(TRIM(?)))
              AND p2.id != ?
            ORDER BY p2.fecha_postulacion DESC
        ";

        $stmtOtras = $conn->prepare($sqlOtras);
        if ($stmtOtras) {
            $stmtOtras->bind_param('ssi', $correoPostulante, $nombrePostulante, $idActual);
            $stmtOtras->execute();
            $resOtras = $stmtOtras->get_result();

            if ($resOtras) {
                while ($rowO = $resOtras->fetch_assoc()) {
                    $otrasPostulaciones[] = [
                        'id' => (int)$rowO['id'],
                        'id_bolsa' => $rowO['id_bolsa'] !== null ? (int)$rowO['id_bolsa'] : null,
                        'vacante_titulo' => (string)$rowO['vacante_titulo'],
                        'vacante_modalidad' => (string)$rowO['vacante_modalidad'],
                        'vacante_ubicacion' => (string)$rowO['vacante_ubicacion'],
                        'estado' => (string)$rowO['estado'],
                        'fecha_postulacion' => $rowO['fecha_postulacion'],
                        'fecha_entrevista' => $rowO['fecha_entrevista'],
                        'fecha_ultimo_correo' => $rowO['fecha_ultimo_correo'],
                        'tipo_ultimo_correo' => $rowO['tipo_ultimo_correo']
                    ];
                }
            }
            $stmtOtras->close();
        }
    }

    $postulacion['otras_postulaciones'] = $otrasPostulaciones;
    $postulacion['total_otras_postulaciones'] = count($otrasPostulaciones);

    respuestaJSON(
        true,
        'Postulación obtenida correctamente.',
        $postulacion
    );

} catch (Throwable $e) {

    respuestaJSON(
        false,
        'Ocurrió un error al consultar la postulación.'
    );
}
