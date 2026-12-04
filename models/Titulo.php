<?php
/**
 * Modelo Titulo: acceso a datos de la tabla `titulos` (libros).
 * Todas las consultas usan sentencias preparadas (PDO).
 */
class Titulo
{
    public const CAMPOS = ['id_titulo', 'titulo', 'tipo', 'id_pub', 'precio', 'avance', 'total_ventas', 'notas', 'fecha_pub', 'contrato'];
    public const TIPOS  = [
        'business'     => 'Negocios',
        'mod_cook'     => 'Cocina moderna',
        'trad_cook'    => 'Cocina tradicional',
        'popular_comp' => 'Computación popular',
        'psychology'   => 'Psicología',
        'UNDECIDED'    => 'Sin definir',
    ];

    private PDO $db;

    private string $id_titulo    = '';
    private string $titulo       = '';
    private string $tipo         = '';
    private string $id_pub       = '';
    private string $precio       = '';
    private string $avance       = '';
    private string $total_ventas = '';
    private string $notas        = '';
    private string $fecha_pub    = '';
    private string $contrato     = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Toma solo los campos conocidos de un array (ej. $_POST) y les quita espacios. */
    public static function limpiar(array $entrada): array
    {
        $datos = [];
        foreach (self::CAMPOS as $campo) {
            $valor = $entrada[$campo] ?? '';
            $datos[$campo] = is_string($valor) ? trim($valor) : '';
        }
        return $datos;
    }

    private function setDatos(array $datos): void
    {
        foreach (self::CAMPOS as $campo) {
            $this->$campo = $datos[$campo];
        }
    }

    /** Valida los datos. Devuelve [campo => mensaje]; vacío si todo está bien. */
    public function validar(array $d, bool $esNuevo = true): array
    {
        $e = [];

        if ($esNuevo) {
            if (!preg_match('/^[A-Za-z0-9]{1,6}$/', $d['id_titulo'])) {
                $e['id_titulo'] = 'El ID es obligatorio: 1 a 6 letras o números.';
            } elseif ($this->existe($d['id_titulo'])) {
                $e['id_titulo'] = 'Ya existe un título con ese ID.';
            }
        }

        if ($d['titulo'] === '') {
            $e['titulo'] = 'El título no puede estar vacío.';
        } elseif (mb_strlen($d['titulo']) > 80) {
            $e['titulo'] = 'El título admite máximo 80 caracteres.';
        }

        if (!array_key_exists($d['tipo'], self::TIPOS)) {
            $e['tipo'] = 'Selecciona un tipo válido.';
        }

        if ($d['id_pub'] === '' || !$this->publicadorExiste($d['id_pub'])) {
            $e['id_pub'] = 'Selecciona una editorial.';
        }

        // Campos numéricos opcionales: vacío = sin dato (NULL)
        $numericos = ['precio' => ['El precio', 999999.99], 'avance' => ['El avance', 99999999.99]];
        foreach ($numericos as $campo => [$etiqueta, $max]) {
            if ($d[$campo] === '') {
                continue;
            }
            if (!is_numeric($d[$campo])) {
                $e[$campo] = "$etiqueta debe ser un número.";
            } elseif ((float) $d[$campo] < 0) {
                $e[$campo] = "$etiqueta no puede ser negativo.";
            } elseif ((float) $d[$campo] > $max) {
                $e[$campo] = "$etiqueta es demasiado grande.";
            }
        }

        if ($d['total_ventas'] !== '' && !preg_match('/^\d{1,9}$/', $d['total_ventas'])) {
            $e['total_ventas'] = 'Las ventas deben ser un entero igual o mayor a 0.';
        }

        $fecha = DateTime::createFromFormat('Y-m-d', $d['fecha_pub']);
        if (!$fecha || $fecha->format('Y-m-d') !== $d['fecha_pub']) {
            $e['fecha_pub'] = 'Ingresa una fecha de publicación válida.';
        }

        if (!in_array($d['contrato'], ['0', '1'], true)) {
            $e['contrato'] = 'Selecciona una opción de contrato.';
        }

        if (mb_strlen($d['notas']) > 255) {
            $e['notas'] = 'Las notas admiten máximo 255 caracteres.';
        }

        return $e;
    }

    /** Lista de títulos con el nombre de su editorial. */
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, p.nombre_pub
             FROM titulos t
             JOIN publicadores p ON p.id_pub = t.id_pub
             ORDER BY t.titulo'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Devuelve la fila como array, o false si no existe. */
    public function getById(string $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Editoriales para el <select> del formulario. */
    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);
        return (bool) $stmt->fetchColumn();
    }

    private function publicadorExiste(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM publicadores WHERE id_pub = :id');
        $stmt->execute([':id' => $id]);
        return (bool) $stmt->fetchColumn();
    }

    public function create(array $datos): bool
    {
        $this->setDatos($datos);
        $sql = 'INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)';
        return $this->db->prepare($sql)->execute($this->parametros());
    }

    public function update(string $id, array $datos): bool
    {
        $datos['id_titulo'] = $id; // el ID no se modifica
        $this->setDatos($datos);
        $sql = 'UPDATE titulos SET titulo = :titulo, tipo = :tipo, id_pub = :id_pub, precio = :precio, avance = :avance,
                       total_ventas = :total_ventas, notas = :notas, fecha_pub = :fecha_pub, contrato = :contrato
                WHERE id_titulo = :id_titulo';
        return $this->db->prepare($sql)->execute($this->parametros());
    }

    /** Elimina el título; la base de datos borra en cascada sus detalles de venta, autores y derechos. */
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /** Cuenta los registros que se borrarían en cascada junto con el título. */
    public function contarDependencias(string $id): array
    {
        $consultas = [
            'detalles' => 'SELECT COUNT(*) FROM detalle_venta WHERE id_titulo = :id',
            'autores'  => 'SELECT COUNT(*) FROM titulo_autor WHERE id_titulo = :id',
            'derechos' => 'SELECT COUNT(*) FROM derechos WHERE id_titulo = :id',
        ];
        $conteo = [];
        foreach ($consultas as $clave => $sql) {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            $conteo[$clave] = (int) $stmt->fetchColumn();
        }
        return $conteo;
    }

    /** Parámetros para INSERT/UPDATE: los campos numéricos vacíos se guardan como NULL. */
    private function parametros(): array
    {
        return [
            ':id_titulo'    => $this->id_titulo,
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->id_pub,
            ':precio'       => $this->precio === '' ? null : $this->precio,
            ':avance'       => $this->avance === '' ? null : $this->avance,
            ':total_ventas' => $this->total_ventas === '' ? null : $this->total_ventas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fecha_pub . ' 00:00:00',
            ':contrato'     => $this->contrato,
        ];
    }
}
