<?php

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $errors = validateRegister($name,$email,$password);

    if(!empty($errors)){
        setMessages("danger",$errors);
        header ("location: index.php?page=register");
        exit;
    }

    if(registerUser($name,$email,$password)){
        setMessages("success","user register successfuly");
        header ("location: index.php?page=home");
        exit;
    }else{
        setMessages("danger","fail register user");
        header ("location: index.php?page=register");
        exit;
    }
}
