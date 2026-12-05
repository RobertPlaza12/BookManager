<?php
class Titulo
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        $sql = "SELECT t.*, p.nombre_pub 
                FROM titulos t 
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.id_titulo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM titulos WHERE id_titulo = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getPublicadores()
    {
        $stmt = $this->db->prepare("SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($datos)
    {
        if (empty(trim($datos['id_titulo']))) {
            throw new Exception("El ID del título es obligatorio.");
        }
        if (empty(trim($datos['titulo']))) {
            throw new Exception("El título del libro no puede estar vacío.");
        }
        if ($datos['precio'] !== '' && $datos['precio'] < 0) {
            throw new Exception("El precio no puede ser negativo.");
        }

        $sql = "INSERT INTO titulos 
                (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES (:id, :titulo, :tipo, :id_pub, :precio, :avance, :ventas, :notas, :fecha, :contrato)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'       => $datos['id_titulo'],
            ':titulo'   => $datos['titulo'],
            ':tipo'     => $datos['tipo'],
            ':id_pub'   => $datos['id_pub'],
            ':precio'   => $datos['precio'] !== '' ? $datos['precio'] : null,
            ':avance'   => $datos['avance'] !== '' ? $datos['avance'] : null,
            ':ventas'   => $datos['total_ventas'] !== '' ? $datos['total_ventas'] : null,
            ':notas'    => $datos['notas'],
            ':fecha'    => $datos['fecha_pub'],
            ':contrato' => $datos['contrato'],
        ]);
    }

    public function update($id, $datos)
    {
        if (empty(trim($datos['titulo']))) {
            throw new Exception("El título del libro no puede estar vacío.");
        }
        if ($datos['precio'] !== '' && $datos['precio'] < 0) {
            throw new Exception("El precio no puede ser negativo.");
        }

        $sql = "UPDATE titulos SET 
                    titulo       = :titulo,
                    tipo         = :tipo,
                    id_pub       = :id_pub,
                    precio       = :precio,
                    avance       = :avance,
                    total_ventas = :ventas,
                    notas        = :notas,
                    fecha_pub    = :fecha,
                    contrato     = :contrato
                WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'   => $datos['titulo'],
            ':tipo'     => $datos['tipo'],
            ':id_pub'   => $datos['id_pub'],
            ':precio'   => $datos['precio'] !== '' ? $datos['precio'] : null,
            ':avance'   => $datos['avance'] !== '' ? $datos['avance'] : null,
            ':ventas'   => $datos['total_ventas'] !== '' ? $datos['total_ventas'] : null,
            ':notas'    => $datos['notas'],
            ':fecha'    => $datos['fecha_pub'],
            ':contrato' => $datos['contrato'],
            ':id'       => $id,
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM titulos WHERE id_titulo = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }
    
    // Verifica si el título tiene ventas asociadas
    public function tieneVentas($id)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM detalle_venta WHERE id_titulo = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return (int) $stmt->fetchColumn() > 0;
    }

    // Cuenta autores vinculados al título (tabla titulo_autor)
    public function tieneAutores($id)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM titulo_autor WHERE id_titulo = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return (int) $stmt->fetchColumn() > 0;
    }
}