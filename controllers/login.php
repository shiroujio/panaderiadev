<?php 
session_start();
date_default_timezone_set('America/Managua'); // Zona horaria de Managua

header('Content-Type: application/json');

require_once '../models/UsuarioModels.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreUsuario = $_POST['nombre_usuario'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    $usuarioModel = new UsuarioModel();
    $usuario = $usuarioModel->obtenerUsuarioPorNombre($nombreUsuario);

    if ($usuario) {
        $ahora = new DateTime();

        if ($usuario['Estado'] === 'bloqueado') {
            if (empty($usuario['HoraConexion'])) {
                // Sin fecha de bloqueo, desbloquear para evitar bloqueo indefinido
                $usuarioModel->resetearIntentosYEstado($usuario['Id_Usuario']);
                $usuario = $usuarioModel->obtenerUsuarioPorNombre($nombreUsuario);
            } else {
                try {
                    $horaBloqueo = new DateTime($usuario['HoraConexion']);
                } catch (Exception $e) {
                    // Fecha inválida => desbloquear para seguridad
                    $usuarioModel->resetearIntentosYEstado($usuario['Id_Usuario']);
                    $usuario = $usuarioModel->obtenerUsuarioPorNombre($nombreUsuario);
                }

                if (isset($horaBloqueo)) {
                    $minutosBloqueo = match ((int)$usuario['Id_Rol']) {
                        1 => 5,
                        2, 3 => 10,
                        4 => 15,
                        default => 10
                    };

                    $horaDesbloqueo = clone $horaBloqueo;
                    $horaDesbloqueo->modify("+$minutosBloqueo minutes");

                    if ($ahora < $horaDesbloqueo) {
                        $segundosRestantes = $horaDesbloqueo->getTimestamp() - $ahora->getTimestamp();
                        $minutosRestantes = ceil($segundosRestantes / 60);

                        echo json_encode([
                            'success' => false,
                            'bloqueado' => true,
                            'message' => "Usuario bloqueado. Intente de nuevo en aproximadamente $minutosRestantes minuto(s).",
                            'tiempo_restante' => $minutosRestantes
                        ]);
                        exit();
                    } else {
                        // Tiempo bloqueo expiró, desbloquear e ir a validar contraseña
                        $usuarioModel->resetearIntentosYEstado($usuario['Id_Usuario']);
                        $usuario = $usuarioModel->obtenerUsuarioPorNombre($nombreUsuario);
                    }
                }
            }
        }

        // Validar contraseña
        if (password_verify($contrasena, $usuario['contrasena'])) {
            $usuarioModel->resetearIntentosYEstado($usuario['Id_Usuario']);
            $_SESSION['Id_Usuario'] = $usuario['Id_Usuario'];
            $_SESSION['Nombre_Usuario'] = $usuario['Nombre_Usuario'];
            $_SESSION['Id_Rol'] = $usuario['Id_Rol'];

            echo json_encode([
                'success' => true,
                'message' => 'Inicio de sesión exitoso',
                'usuario' => [
                    'Id_Usuario' => $usuario['Id_Usuario'],
                    'Nombre_Usuario' => $usuario['Nombre_Usuario'],
                    'Id_Rol' => $usuario['Id_Rol']
                ]
            ]);
        } else {
            $usuarioModel->incrementarIntentos($usuario['Id_Usuario']);

            // Re-obtener usuario para tener los intentos actualizados
            $usuarioActualizado = $usuarioModel->obtenerUsuarioPorNombre($nombreUsuario);

            if ($usuarioActualizado['IntentosFallidos'] >= 3) {
                $usuarioModel->bloquearUsuario($usuario['Id_Usuario']);

                $minutosBloqueo = match ((int)$usuario['Id_Rol']) {
                    1 => 5,
                    2, 3 => 10,
                    4 => 15,
                    default => 10
                };

                echo json_encode([
                    'success' => false,
                    'bloqueado' => true,
                    'message' => "Usuario bloqueado por 3 intentos fallidos. Intente de nuevo en $minutosBloqueo minuto(s).",
                    'tiempo_restante' => $minutosBloqueo
                ]);
                exit();
            }

            echo json_encode([
                'success' => false,
                'message' => 'Usuario o contraseña incorrectos'
            ]);
        }
    } else {
        // Usuario no existe (mensaje genérico)
        echo json_encode([
            'success' => false,
            'message' => 'Usuario o contraseña incorrectos'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Error: Método de solicitud incorrecto'
    ]);
}
exit();
