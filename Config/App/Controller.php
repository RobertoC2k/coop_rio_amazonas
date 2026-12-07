<?php

class Controller{
    protected $views, $model;
    public function __construct()
    {
        $this->views = new Views();
        $this->cargarModel();
        $this->cargarNotificaciones();
    }
    public function cargarModel()
    {
        $model = get_class($this)."Model";
        $ruta = "Models/".$model.".php";
        if (file_exists($ruta)) {
            require_once $ruta;
            $this->model = new $model();
        }
    }
    // Reservas pendientes (estado 0) que se muestran en la campana del panel del personal.
    private function cargarNotificaciones()
    {
        if (isset($_SESSION['tipo']) && $_SESSION['tipo'] == 1) {
            require_once 'Models/ReservasModel.php';
            $reservas = new ReservasModel();
            $this->views->notificaciones = $reservas->getNuevasReservas();
        }
    }
}

?>
