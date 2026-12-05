<?php
class Tienda
{
    private $db;
    private $id_tienda;
    private $nombre_tienda;
    private $direcc_tienda;
    private $ciudad;
    private $estado;
    private $pais;
    private $cod_postal;
    private $terminos;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM tiendas ORDER BY id_tienda");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM tiendas WHERE id_tienda = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($datos)
    {
        if (empty(trim($datos['nombre_tienda']))) {
            throw new Exception("El nombre de la tienda no puede estar vacío.");
        }
        if (empty(trim($datos['id_tienda']))) {
            throw new Exception("El ID de la tienda es obligatorio.");
        }

        $sql = "INSERT INTO tiendas 
                (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES (:id, :nombre, :direcc, :ciudad, :estado, :pais, :cp, :terminos)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'       => $datos['id_tienda'],
            ':nombre'   => $datos['nombre_tienda'],
            ':direcc'   => $datos['direcc_tienda'],
            ':ciudad'   => $datos['ciudad'],
            ':estado'   => $datos['estado'],
            ':pais'     => $datos['pais'],
            ':cp'       => $datos['cod_postal'],
            ':terminos' => $datos['terminos'],
        ]);
    }

    public function update($id, $datos)
    {
        if (empty(trim($datos['nombre_tienda']))) {
            throw new Exception("El nombre de la tienda no puede estar vacío.");
        }

        $sql = "UPDATE tiendas SET 
                    nombre_tienda  = :nombre,
                    direcc_tienda  = :direcc,
                    ciudad         = :ciudad,
                    estado         = :estado,
                    pais           = :pais,
                    cod_postal     = :cp,
                    terminos       = :terminos
                WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre'   => $datos['nombre_tienda'],
            ':direcc'   => $datos['direcc_tienda'],
            ':ciudad'   => $datos['ciudad'],
            ':estado'   => $datos['estado'],
            ':pais'     => $datos['pais'],
            ':cp'       => $datos['cod_postal'],
            ':terminos' => $datos['terminos'],
            ':id'       => $id,
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM tiendas WHERE id_tienda = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }
    
    public function tieneVentas($id)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM ventas WHERE id_tienda = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return (int) $stmt->fetchColumn() > 0;
    }
}