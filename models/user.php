<?php
class User
{
  private $conn;
  private $table_name = "usuarios";

  public $id_usuario;
  public $nombre_completo;
  public $email;
  public $password_hash;
  public $activo;
  public $creado_en;
  public $roles; // <- AGREGAR ESTA LÍNEA

  public function __construct($db)
  {
    $this->conn = $db;
  }

  // Login de usuario
  public function login($email, $password)
  {
    $query = "SELECT u.id_usuario, u.nombre_completo, u.email, u.password_hash, u.activo,
                         GROUP_CONCAT(r.nombre) as roles
                  FROM " . $this->table_name . " u
                  LEFT JOIN usuarios_roles ur ON u.id_usuario = ur.id_usuario
                  LEFT JOIN roles r ON ur.id_rol = r.id_rol
                  WHERE u.email = :email AND u.activo = 1
                  GROUP BY u.id_usuario";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":email", $email);
    $stmt->execute();

    if ($stmt->rowCount() == 1) {
      $row = $stmt->fetch(PDO::FETCH_ASSOC);

      // Verificar contraseña
      if (password_verify($password, $row['password_hash'])) {
        $this->id_usuario = $row['id_usuario'];
        $this->nombre_completo = $row['nombre_completo'];
        $this->email = $row['email'];
        $this->roles = $row['roles'] ? explode(',', $row['roles']) : []; 
        return true;
      }
    }
    return false;
  }

  // Obtener usuario por ID
  public function getById($id)
  {
    $query = "SELECT * FROM " . $this->table_name . " WHERE id_usuario = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(1, $id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  // Verificar si usuario tiene un rol específico
  public function hasRole($roleName)
  {
    return in_array($roleName, $this->roles);
  }
}
