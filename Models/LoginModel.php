<?php
class LoginModel extends Query{
    public function __construct()
    {
        parent::__construct();
    }
    public function autenticar($usuario, $clave)
    {
        // 1. Validar campos obligatorios
        if (empty($usuario) || empty($clave)) {
            return array('msg' => 'Todos los campos son requeridos', 'icono' => 'error', 'sesion' => null);
        }

        $data = null;
        foreach (hashesClave($clave) as $hash) {
            $tipo = 1;
            $data = $this->verificarUsuario($usuario, $hash);
            if (empty($data)) {
                $tipo = 2;
                $data = $this->verificarCliente($usuario, $hash);
            }
            if (!empty($data)) {
                break;
            }
        }

        if (empty($data)) {
            return array('msg' => 'Usuario o contraseña incorrecta', 'icono' => 'error', 'sesion' => null);
        }

        $sesion = array(
            'id_usuario' => $data['id'],
            'nombre'     => $data['nombre'],
            'correo'     => $data['correo'],
            'tipo'       => $tipo,
            'perfil'     => ($tipo == 1) ? $data['perfil'] : 'default.png'
        );
        return array('msg' => 'Iniciando sesion', 'icono' => 'success', 'sesion' => $sesion);
    }

    private function verificarUsuario($usuario, $hash)
    {
        $sql = "SELECT * FROM usuarios WHERE (usuario = ? OR correo = ?) AND clave = ? AND estado = 1";
        return $this->select($sql, array($usuario, $usuario, $hash));
    }

    private function verificarCliente($correo, $hash)
    {
        $sql = "SELECT * FROM clientes WHERE correo = ? AND clave = ? AND estado = 1";
        return $this->select($sql, array($correo, $hash));
    }
}

?>
