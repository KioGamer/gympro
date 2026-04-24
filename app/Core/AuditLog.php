<?php

namespace App\Core;

/**
 * Registro de auditoría de acciones.
 */
class AuditLog
{
    public static function log(
        string $accion,
        ?string $tabla = null,
        ?int $registroId = null,
        ?array $datosAnteriores = null,
        ?array $datosNuevos = null
    ): void {
        $db = Database::getInstance();

        $db->execute(
            "INSERT INTO audit_log (empresa_id, sede_id, usuario_id, accion, tabla_afectada, registro_id, datos_anteriores, datos_nuevos, ip, user_agent)
             VALUES (:empresa_id, :sede_id, :usuario_id, :accion, :tabla, :registro_id, :datos_ant, :datos_new, :ip, :ua)",
            [
                'empresa_id'  => Auth::empresaId(),
                'sede_id'     => Auth::sedeId(),
                'usuario_id'  => Auth::id(),
                'accion'      => $accion,
                'tabla'       => $tabla,
                'registro_id' => $registroId,
                'datos_ant'   => $datosAnteriores ? json_encode($datosAnteriores, JSON_UNESCAPED_UNICODE) : null,
                'datos_new'   => $datosNuevos ? json_encode($datosNuevos, JSON_UNESCAPED_UNICODE) : null,
                'ip'          => $_SERVER['REMOTE_ADDR'] ?? null,
                'ua'          => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            ]
        );
    }
}
