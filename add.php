<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <main>
        <?php

            require_once './crud.php';
            require_once './validate.php';

            $crud = new crud();
            $valid = new validate();

            if(isset($_POST['Submit'])) {

                // Use CRUD class to sanitize the user input
                $name = $crud->escape_string($_POST['name']);
                $email = $crud->escape_string($_POST['email']);
                $age = $crud->escape_string($_POST['age']);

                // Use Validate class to validate user input
                $msg = $valid->check_empty($_POST, array('name', 'email', 'age'));
                
                $checkAge = $valid->validAge($_POST['age']);
                $checkEmail = $valid->validEmail($_POST['email']);

                if($msg !== null) {
                    echo "<p>$msg</p>";
                    echo "<a href='javascript:self.history.back();'>Go Back</a>";
                } else if (!$checkAge) {
                    echo "<p>Must provide a valid age</p>";
                    echo "<a href='javascript:self.history.back();'>Go Back</a>";
                } else if (!$checkEmail) {
                    echo "<p>Must provide a valid email</p>";
                    echo "<a href='javascript:self.history.back();'>Go Back</a>";
                } else {
                    $result = $crud->execute("INSERT INTO week8phpusers(name, age, email) VALUES('$name', '$age', '$email')");
                    echo "<p>Data added successfully</p>";
                    echo "<a href='index.php'>Go Back</a>";
                }
            
            }

        ?>
    </main>
</body>
</html>