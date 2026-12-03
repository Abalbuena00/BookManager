
<?php

class Titulo
{
    private $db;
    private $id_titulo;
    private $titulo;
    private $tipo;
    private $id_pub;
    private $precio;
    private $avance;
    private $total_ventas;
    private $notas;
    private $fecha_pub;
    private $contrato;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p
                    ON t.id_pub = p.id_pub
                ORDER BY t.titulo";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM titulos
                WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPublicadores()
    {
        $sql = "SELECT id_pub, nombre_pub
                FROM publicadores
                ORDER BY nombre_pub";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function validar($datos)
    {
        $campos = [
            'id_titulo' => 6,
            'titulo' => 60,
            'tipo' => 15,
            'id_pub' => 4,
            'notas' => 255
        ];

        foreach ($campos as $campo => $longitud) {

            if (trim($datos[$campo]) === '') {
                return 'El campo ' . $campo . ' es obligatorio.';
            }

            if (mb_strlen($datos[$campo]) > $longitud) {
                return 'Longitud incorrecta en ' . $campo;
            }
        }

        foreach (['precio', 'avance'] as $campo) {

            if ($datos[$campo] !== null &&
                (!is_numeric($datos[$campo]) ||
                !is_finite((float) $datos[$campo]) ||
                $datos[$campo] < 0)) {

                return 'El campo ' . $campo . ' debe ser un número válido y no negativo.';
            }
        }

        if ($datos['total_ventas'] !== null &&
            filter_var($datos['total_ventas'], FILTER_VALIDATE_INT, [
                'options' => [
                    'min_range' => 0,
                    'max_range' => 2147483647
                ]
            ]) === false) {

            return 'Las ventas deben ser un número entero válido.';
        }

        $fecha = DateTime::createFromFormat('!Y-m-d', $datos['fecha_pub']);

        if (!$fecha || $fecha->format('Y-m-d') !== $datos['fecha_pub']) {
            return 'La fecha de publicación no es válida.';
        }

        if (!in_array($datos['contrato'], ['0', '1'], true)) {
            return 'Seleccione un contrato válido.';
        }

        $publicadores = $this->getPublicadores();

        $ids = array_column($publicadores, 'id_pub');

        if (!in_array($datos['id_pub'], $ids, true)) {
            return 'Seleccione una editorial válida.';
        }

        return '';
    }


    public function create($datos)
    {
        $sql = "INSERT INTO titulos (
                    id_titulo,
                    titulo,
                    tipo,
                    id_pub,
                    precio,
                    avance,
                    total_ventas,
                    notas,
                    fecha_pub,
                    contrato
                ) VALUES (
                    :id_titulo,
                    :titulo,
                    :tipo,
                    :id_pub,
                    :precio,
                    :avance,
                    :total_ventas,
                    :notas,
                    :fecha_pub,
                    :contrato
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_titulo' => $datos['id_titulo'],
            ':titulo' => $datos['titulo'],
            ':tipo' => $datos['tipo'],
            ':id_pub' => $datos['id_pub'],
            ':precio' => $datos['precio'],
            ':avance' => $datos['avance'],
            ':total_ventas' => $datos['total_ventas'],
            ':notas' => $datos['notas'],
            ':fecha_pub' => $datos['fecha_pub'],
            ':contrato' => $datos['contrato']
        ]);
    }


    public function update($id, $datos)
    {
        $sql = "UPDATE titulos SET
                    titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    avance = :avance,
                    total_ventas = :total_ventas,
                    notas = :notas,
                    fecha_pub = :fecha_pub,
                    contrato = :contrato
                WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':titulo' => $datos['titulo'],
            ':tipo' => $datos['tipo'],
            ':id_pub' => $datos['id_pub'],
            ':precio' => $datos['precio'],
            ':avance' => $datos['avance'],
            ':total_ventas' => $datos['total_ventas'],
            ':notas' => $datos['notas'],
            ':fecha_pub' => $datos['fecha_pub'],
            ':contrato' => $datos['contrato'],
            ':id' => $id
        ]);
    }


    public function delete($id)
    {
        $sql = "DELETE FROM titulos
                WHERE id_titulo = :id
                AND NOT EXISTS (
                    SELECT 1 FROM detalle_venta
                    WHERE detalle_venta.id_titulo = titulos.id_titulo
                )
                AND NOT EXISTS (
                    SELECT 1 FROM titulo_autor
                    WHERE titulo_autor.id_titulo = titulos.id_titulo
                )
                AND NOT EXISTS (
                    SELECT 1 FROM derechos
                    WHERE derechos.id_titulo = titulos.id_titulo
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':id', $id);

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }


    public function countAll()
    {
        $sql = "SELECT COUNT(*) FROM titulos";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    public function countPublicadores()
    {
        $sql = "SELECT COUNT(*) FROM publicadores";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchColumn();
    }


}
