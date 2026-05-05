<?php
    header('Content-Type: application/json');
    include('config/db.php');
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {
        $name =  htmlspecialchars($_POST['nombre']); 
        $lastname = htmlspecialchars($_POST['apellido']); 
        $correo = htmlspecialchars($_POST['email']); 
        $phone = htmlspecialchars($_POST['telefono']); 
        $asunt = htmlspecialchars($_POST['asunto']); 
        $desc = htmlspecialchars($_POST['descripcion']);

        if (empty($name) || empty($lastname) || empty($correo) || empty($phone) || empty($asunt) || empty($desc)) 
        {
            echo json_encode(['status' => 'error', 'msg' => 'Faltan algunos datos']);
            exit;
        } 

        $sqlEmail = "SELECT * FROM cuenta WHERE correo LIKE '%" . $correo . "%'";
        $resultado = $conn->query($sqlEmail);

        if ($resultado->num_rows > 0) 
        {
            echo json_encode(['status' => 'error', 'msg' => 'Ya existe ese correo']);
            exit;
        }
        else
        {
            $sqlTelefono = "SELECT * FROM cuenta WHERE telefono LIKE '%" . $phone . "%'";
            $result = $conn->query($sqlTelefono);

            if ($result->num_rows > 0) 
            {
                echo json_encode(['status' => 'error', 'msg' => 'Ya existe ese telefono']);
                exit;
            }
            else 
            {
                $sql = "INSERT INTO cuenta (nombre, apellido, correo, telefono, asunto, descripcion) VALUES (?,?,?,?,?,?)";

                if ($stmt = $conn->prepare($sql))
                {
                    $stmt->bind_param("ssssss", $name, $lastname, $correo, $phone, $asunt, $desc);
                    $stmt->execute();
                    echo json_encode(['status' => 'ok', 'msg' => 'Datos recibidos correctamente']);
                    $stmt->close();
                } 
                else 
                {
                    echo json_encode(['status' => 'error', 'msg' => $conn->error]);
                }
            }
        }

        $conn->close();
    }
?>
