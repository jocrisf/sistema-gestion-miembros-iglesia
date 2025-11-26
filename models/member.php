<?php
class Member
{
  private $conn;
  private $table_name = "miembros";

  public $id_miembro;
  public $nombre;
  public $apellido;
  public $id_pais;
  public $dui;
  public $edad;
  public $id_estado_civil;
  public $id_genero;
  public $id_tipo_persona;
  public $bautizado;
  public $id_estado_miembro;
  public $activo;
  public $creado_por;
  public $creado_en;

  public function __construct($db)
  {
    $this->conn = $db;
  }

  // Crear nuevo miembro
  public function create()
  {
    $query = "INSERT INTO " . $this->table_name . " 
                 (nombre, apellido, id_pais, dui, edad, id_estado_civil, id_genero, 
                  id_tipo_persona, bautizado, id_estado_miembro, activo, creado_por) 
                 VALUES (:nombre, :apellido, :id_pais, :dui, :edad, :id_estado_civil, 
                         :id_genero, :id_tipo_persona, :bautizado, :id_estado_miembro, 1, :creado_por)";

    $stmt = $this->conn->prepare($query);

    // Limpiar datos
    $this->nombre = htmlspecialchars(strip_tags($this->nombre));
    $this->apellido = htmlspecialchars(strip_tags($this->apellido));
    $this->dui = htmlspecialchars(strip_tags($this->dui));

    // Vincular parámetros
    $stmt->bindParam(":nombre", $this->nombre);
    $stmt->bindParam(":apellido", $this->apellido);
    $stmt->bindParam(":id_pais", $this->id_pais);
    $stmt->bindParam(":dui", $this->dui);
    $stmt->bindParam(":edad", $this->edad);
    $stmt->bindParam(":id_estado_civil", $this->id_estado_civil);
    $stmt->bindParam(":id_genero", $this->id_genero);
    $stmt->bindParam(":id_tipo_persona", $this->id_tipo_persona);
    $stmt->bindParam(":bautizado", $this->bautizado);
    $stmt->bindParam(":id_estado_miembro", $this->id_estado_miembro);
    $stmt->bindParam(":creado_por", $this->creado_por);

    if ($stmt->execute()) {
      return true;
    }
    return false;
  }

  // Leer todos los miembros
  public function read()
  {
    $query = "SELECT m.*, p.nombre as pais, ec.nombre as estado_civil, 
                         g.nombre as genero, tp.nombre as tipo_persona, 
                         em.nombre as estado_miembro
                  FROM " . $this->table_name . " m
                  LEFT JOIN paises p ON m.id_pais = p.id_pais
                  LEFT JOIN estados_civiles ec ON m.id_estado_civil = ec.id_estado_civil
                  LEFT JOIN generos g ON m.id_genero = g.id_genero
                  LEFT JOIN tipos_persona tp ON m.id_tipo_persona = tp.id_tipo_persona
                  LEFT JOIN estados_miembro em ON m.id_estado_miembro = em.id_estado_miembro
                  WHERE m.activo = 1
                  ORDER BY m.nombre, m.apellido";

    $stmt = $this->conn->prepare($query);
    $stmt->execute();

    return $stmt;
  }

  // Obtener un miembro por ID
  public function readOne()
  {
    $query = "SELECT * FROM " . $this->table_name . " WHERE id_miembro = ? LIMIT 0,1";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $this->id_miembro);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
      $this->nombre = $row['nombre'];
      $this->apellido = $row['apellido'];
      $this->id_pais = $row['id_pais'];
      $this->dui = $row['dui'];
      $this->edad = $row['edad'];
      $this->id_estado_civil = $row['id_estado_civil'];
      $this->id_genero = $row['id_genero'];
      $this->id_tipo_persona = $row['id_tipo_persona'];
      $this->bautizado = $row['bautizado'];
      $this->id_estado_miembro = $row['id_estado_miembro'];
      return true;
    }
    return false;
  }

  // Actualizar miembro
  public function update()
  {
    $query = "UPDATE " . $this->table_name . " 
                 SET nombre = :nombre, apellido = :apellido, id_pais = :id_pais, 
                     dui = :dui, edad = :edad, id_estado_civil = :id_estado_civil,
                     id_genero = :id_genero, id_tipo_persona = :id_tipo_persona,
                     bautizado = :bautizado, id_estado_miembro = :id_estado_miembro
                 WHERE id_miembro = :id_miembro";

    $stmt = $this->conn->prepare($query);

    // Limpiar datos
    $this->nombre = htmlspecialchars(strip_tags($this->nombre));
    $this->apellido = htmlspecialchars(strip_tags($this->apellido));
    $this->dui = htmlspecialchars(strip_tags($this->dui));

    // Vincular parámetros
    $stmt->bindParam(":nombre", $this->nombre);
    $stmt->bindParam(":apellido", $this->apellido);
    $stmt->bindParam(":id_pais", $this->id_pais);
    $stmt->bindParam(":dui", $this->dui);
    $stmt->bindParam(":edad", $this->edad);
    $stmt->bindParam(":id_estado_civil", $this->id_estado_civil);
    $stmt->bindParam(":id_genero", $this->id_genero);
    $stmt->bindParam(":id_tipo_persona", $this->id_tipo_persona);
    $stmt->bindParam(":bautizado", $this->bautizado);
    $stmt->bindParam(":id_estado_miembro", $this->id_estado_miembro);
    $stmt->bindParam(":id_miembro", $this->id_miembro);

    if ($stmt->execute()) {
      return true;
    }
    return false;
  }

  // Eliminar miembro (marcar como inactivo)
  public function delete()
  {
    $query = "UPDATE " . $this->table_name . " SET activo = 0 WHERE id_miembro = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $this->id_miembro);

    if ($stmt->execute()) {
      return true;
    }
    return false;
  }

  // Verificar si DUI existe
  public function duiExists()
  {
    $query = "SELECT id_miembro FROM " . $this->table_name . " 
                  WHERE dui = ? AND id_miembro != ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $this->dui);
    $stmt->bindParam(2, $this->id_miembro);
    $stmt->execute();

    return $stmt->rowCount() > 0;
  }
}
