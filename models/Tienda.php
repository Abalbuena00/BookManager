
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

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM tiendas";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM tiendas 
                WHERE id_tienda = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function create($datos)
    {
        $sql = "INSERT INTO tiendas (
                    id_tienda,
                    nombre_tienda,
                    direcc_tienda,
                    ciudad,
                    estado,
                    pais,
                    cod_postal,
                    terminos
                ) VALUES (
                    :id_tienda,
                    :nombre_tienda,
                    :direcc_tienda,
                    :ciudad,
                    :estado,
                    :pais,
                    :cod_postal,
                    :terminos
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_tienda' => $datos['id_tienda'],
            ':nombre_tienda' => $datos['nombre_tienda'],
            ':direcc_tienda' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':cod_postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos']
        ]);
    }


    public function update($id, $datos)
    {
        $sql = "UPDATE tiendas SET
                    nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad = :ciudad,
                    estado = :estado,
                    pais = :pais,
                    cod_postal = :cod_postal,
                    terminos = :terminos
                WHERE id_tienda = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nombre_tienda' => $datos['nombre_tienda'],
            ':direcc_tienda' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':cod_postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos'],
            ':id' => $id
        ]);
    }


    public function delete($id)
    {
        $sql = "DELETE FROM tiendas
                WHERE id_tienda = :id
                AND NOT EXISTS (
                    SELECT 1 FROM ventas
                    WHERE ventas.id_tienda = tiendas.id_tienda
                )
                AND NOT EXISTS (
                    SELECT 1 FROM detalle_venta
                    WHERE detalle_venta.id_tienda = tiendas.id_tienda
                )
                AND NOT EXISTS (
                    SELECT 1 FROM descuento
                    WHERE descuento.id_tienda = tiendas.id_tienda
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':id', $id);

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }


    public function countAll()
    {
        $sql = "SELECT COUNT(*) FROM tiendas";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchColumn();
    }




}

?>
