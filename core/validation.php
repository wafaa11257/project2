<?php
function validateRequired($value,$fieldName){
    return empty($value) ? "$fieldName is required" : NULL;
}

function validateEmail($email){
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? NULL : "Invalid Email";
}

function uniqueEmail($email){
    $conn = $GLOBALS['conn'];
    $sql = "SELECT email FROM users where email = '$email'";
    $res = mysqli_query($conn,$sql);
     if (!mysqli_num_rows($res) == 0){
            return "Email is already taken";
        }
}

function validatePassword($password){
    if(strlen($password) <6){
        return "password must be 6 char";
    }
    if(!preg_match ("/[A-Z]/",$password)){
        return "password must contain Uppercase";
    }
    if(!preg_match ("/[a-z]/",$password)){
        return "password must contain Lowercase";
    }
    if(!preg_match ("/[0-9]/",$password)){
        return "password must contain number";
    }
    return null;
}
//register//

function validateRegister($name,$email,$password){
    $fields =[
        "name" =>$name,
        "email" =>$email,
        "password" =>$password,
    ];

foreach($fields as $fieldName => $value){
    if($errors = validateRequired($value,$fieldName)){
        return $errors;
    }
}

if($errors = uniqueEmail($email)){
        return $errors;
    }

if($errors = validateEmail($email)){
        return $errors;
    }

if($errors = validatePassword($password)){
        return $errors;
    }

} 
//login//

function validatelogin($email,$password){
    $fields =[
        "email" =>$email,
        "password" =>$password,
    ];

foreach($fields as $fieldName => $value){
    if($errors = validateRequired($value,$fieldName)){
        return $errors;
    }
}

if($errors = validateEmail($email)){
        return $errors;
    }
}

//blogs//

function validateStoreBlog($title,$content,$image){
    $fields =[
        "title" =>$title,
        "image" =>$image,
        "content" =>$content,
    ];

foreach($fields as $fieldName => $value){
    if($errors = validateRequired($value,$fieldName)){
        return $errors;
    }
}
}
