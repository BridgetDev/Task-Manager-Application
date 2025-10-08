<?php 
if (isset($_POST['action']) && $_POST['action'] == 'register')
    {
       //register
       $name = $_POST['name'] ;
       $email = $_POST['email'] ;
       $password = $_POST['password'] ;
       $role = $_POST['role'] ;

       $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
       $stmt ->bind_param("ssss", $name, $email, $password, $role);

       if ($stmt-> execute())
       {
        echo "Registered Successfully. Go to login";
       }else
       {
        echo "Error : " .$stmt->error;
       }

    }
    ?>