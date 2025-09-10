<?php

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $errors = validatelogin($email,$password);

    if(!empty($errors)){
        setMessages("danger",$errors);
        header ("location: index.php?page=login");
        exit;
    }

    if(loginUser($email,$password)){
        setMessages("success","user login successfuly");
        header ("location: index.php?page=home");
        exit;
    }else{
        setMessages("danger","fail login user");
        header ("location: index.php?page=login");
        exit;
    }
}