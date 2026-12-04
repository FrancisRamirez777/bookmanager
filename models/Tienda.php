<?php
/**
 * Modelo Tienda: toda la lógica de acceso a datos de la tabla `tiendas`.
 * Todas las consultas usan sentencias preparadas (PDO).
 */
class Tienda
{
    public const CAMPOS   = ['id_tienda', 'nombre_tienda', 'direcc_tienda', 'ciudad', 'estado', 'pais', 'cod_postal', 'terminos'];
    public const TERMINOS = ['Net 30', 'Net 60', 'Net 90'];

    private PDO $db;

    private string $id_tienda     = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad        = '';
    private string $estado        = '';
    private string $pais          = '';
    private string $cod_postal    = '';
    private string $terminos      = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Toma solo los campos conocidos de un array (ej. $_POST), recortados y normalizados. */
    public static function limpiar(array $entrada): array
    {
        $datos = [];
        foreach (self::CAMPOS as $campo) {
            $valor = $entrada[$campo] ?? '';
            $datos[$campo] = is_string($valor) ? trim($valor) : '';
        }
        $datos['estado'] = strtoupper($datos['estado']);
        $datos['pais']   = strtoupper($datos['pais']);
        return $datos;
    }

    /** Carga los datos en las propiedades privadas. */
    private function setDatos(array $datos): void
    {
        foreach (self::CAMPOS as $campo) {
            $this->$campo = $datos[$campo];
        }
    }

    /** Valida los datos. Devuelve un array [campo => mensaje]; vacío si todo está bien. */
    public function validar(array $d, bool $esNuevo = true): array
    {
        $e = [];

        if ($esNuevo) {
            if (!preg_match('/^[A-Za-z0-9]{1,4}$/', $d['id_tienda'])) {
                $e['id_tienda'] = 'El ID es obligatorio: 1 a 4 letras o números.';
            } elseif ($this->existe($d['id_tienda'])) {
                $e['id_tienda'] = 'Ya existe una tienda con ese ID.';
            }
        }

        $limites = ['nombre_tienda' => [40, 'El nombre'], 'direcc_tienda' => [40, 'La dirección'], 'ciudad' => [15, 'La ciudad']];
        foreach ($limites as $campo => [$max, $etiqueta]) {
            if ($d[$campo] === '') {
                $e[$campo] = "$etiqueta no puede estar vacío.";
            } elseif (mb_strlen($d[$campo]) > $max) {
                $e[$campo] = "$etiqueta admite máximo $max caracteres.";
            }
        }

        if (!preg_match('/^[A-Z]{2}$/', $d['estado'])) {
            $e['estado'] = 'El estado son 2 letras (ej. CA).';
        }
        if (!preg_match('/^[A-Z]{2,3}$/', $d['pais'])) {
            $e['pais'] = 'El país son 2 o 3 letras (ej. USA).';
        }
        if (!preg_match('/^\d{5}$/', $d['cod_postal'])) {
            $e['cod_postal'] = 'El código postal son 5 dígitos.';
        }
        if (!in_array($d['terminos'], self::TERMINOS, true)) {
            $e['terminos'] = 'Selecciona unos términos válidos.';
        }

        return $e;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas ORDER BY nombre_tienda');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Devuelve la fila como array, o false si no existe. */
    public function getById(string $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        return (bool) $stmt->fetchColumn();
    }

    public function create(array $datos): bool
    {
        $this->setDatos($datos);
        $sql = 'INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)';
        return $this->db->prepare($sql)->execute($this->parametros());
    }

    public function update(string $id, array $datos): bool
    {
        $datos['id_tienda'] = $id; // el ID no se modifica
        $this->setDatos($datos);
        $sql = 'UPDATE tiendas SET nombre_tienda = :nombre_tienda, direcc_tienda = :direcc_tienda, ciudad = :ciudad,
                       estado = :estado, pais = :pais, cod_postal = :cod_postal, terminos = :terminos
                WHERE id_tienda = :id_tienda';
        return $this->db->prepare($sql)->execute($this->parametros());
    }

    /** Elimina la tienda; la base de datos borra en cascada sus ventas, detalles y descuentos. */
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /** Cuenta los registros que se borrarían en cascada junto con la tienda. */
    public function contarDependencias(string $id): array
    {
        $consultas = [
            'ventas'     => 'SELECT COUNT(*) FROM ventas WHERE id_tienda = :id',
            'detalles'   => 'SELECT COUNT(*) FROM detalle_venta WHERE id_tienda = :id',
            'descuentos' => 'SELECT COUNT(*) FROM descuento WHERE id_tienda = :id',
        ];
        $conteo = [];
        foreach ($consultas as $clave => $sql) {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            $conteo[$clave] = (int) $stmt->fetchColumn();
        }
        return $conteo;
    }

    private function parametros(): array
    {
        return [
            ':id_tienda'     => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->cod_postal,
            ':terminos'      => $this->terminos,
        ];
    }
}
