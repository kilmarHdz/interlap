<?php
class Menu
{
    public function ObtenerMenu($conx, $id_rol)
    {
        $query = "SELECT a.id as id_menu, a.nombre as nombre_menu, a.url as url_menu, a.id_parent as id_parent FROM menu_items a INNER JOIN privilegios b ON a.id = b.id_menu WHERE b.id_rol = ? AND a.id_parent IS NULL";
        $consulta = $conx->prepare($query);
        $consulta->bind_param('i', $id_rol);
        $consulta->execute();
        $datosMenu = $consulta->get_result();
        return $datosMenu;
    }

    public function ObtenerSubMenus($conx, $id_rol, $id_parent)
    {
        $query = "SELECT a.id as id_menu, a.nombre as nombre_submenu, a.url as url_menu, a.id_parent as id_parent FROM menu_items a INNER JOIN privilegios b ON a.id = b.id_menu WHERE b.id_rol = ? AND a.id_parent = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param('ii', $id_rol, $id_parent);
        $consulta->execute();
        $datosSubMenu = $consulta->get_result();
        return $datosSubMenu;
    }
    //consulta de la ruta de la imagen del perfil
    public function getImagen($conx, $login)
    {
        $sql = "SELECT ruta_imagen FROM usuarios WHERE login = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $login);
        $stmt->execute();
        $res = $stmt->get_result();
        $ruta = '';
        if ($res->num_rows > 0) {
            $fila = $res->fetch_assoc();
            $ruta = $fila['ruta_imagen'];
        }
        return $ruta;
    }
}
?>
