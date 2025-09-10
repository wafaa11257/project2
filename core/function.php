<?php
session_start();

function setMessages($type,$message){
    $_SESSION['message'] = [
        "type" => $type,
        "message" =>$message,
    ];
}
function showMessages(){
    if(isset($_SESSION['message'])){
        $type = $_SESSION['message']['type'];
        $message = $_SESSION['message']['message'];

        echo "<div class='alert alert-$type'>$message</div>";
        unset($_SESSION['message']);
    }
}

//register//
function registerUser($name,$email,$password){
    $conn = $GLOBALS['conn'];
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users(`name`,`email`,`password`) values ('$name','$email','$hashPassword')";

    try {
        $res = mysqli_query($conn,$sql);

        if($res){
            $user_id = mysqli_insert_id($conn);
            $_SESSION['user']=[
                "id" =>$user_id,
                "name" =>$name,
                "email"=>$email,
            ];
            return true;
        }else {
                return false;
            }
        }
    catch (\Throwable $th) {
        return false;
    }
}

//login//

function loginUser($email,$password){
    $conn = $GLOBALS['conn'];
    
    $sql = "SELECT * FROM users where email = '$email'";

    try {
        $res = mysqli_query($conn,$sql);
        if (mysqli_num_rows($res) ==0){
            return false;
        }
    $user= mysqli_fetch_assoc($res);

        if(password_verify($password,trim($user['password']))){
            $_SESSION['user']=[
                "id" =>$user['id'],
                "name" =>$user['name'],
                "email"=>$user['email'],
            ];
            return true;
        }
        return false;
        
    }catch (\Throwable $th) {
        return false;
    }
}

//blogs//

function storeblog($title,$content,$image){
    $conn = $GLOBALS['conn'];
    
    $realname = pathinfo ($image['name'], PATHINFO_FILENAME);
    $extension = pathinfo ($image['name'], PATHINFO_EXTENSION);
    $filename = $realname . "." . uniqid() . "." . $extension;

    $pathname = realpath(__DIR__ . "/../assets/img/blogs") . "/" . $filename;

    if(!move_uploaded_file($image['tmp_name'], $pathname)){
        die("Fail to upload Image");
    }

    $path = "/assets/img/blogs/" . $filename;
    $user_id = $_SESSION['user']['id'];

    $sql = "INSERT INTO posts (`title`,`content`,`image`,`create_at`,`user_id`)
                        values ('$title','$content','$path',Now(),'$user_id')";
    $res = mysqli_query($conn,$sql);

    if($res){
        return true;
    }else{
        return false;
    }
}
function getBlogs(){

       $conn = $GLOBALS['conn'];

       $user_id = $_SESSION['user']['id'];
       $sql = "SELECT * FROM posts where user_id = '$user_id'";

       $res = mysqli_query(mysql: $conn,query: $sql);
       return mysqli_fetch_all(result: $res, mode: MYSQLI_ASSOC);
}
function findblog($idblog){
       $conn = $GLOBALS['conn'];
       $sql = "SELECT * FROM posts where id = '$idblog'";

       $res = mysqli_query(mysql: $conn,query: $sql);

        if (mysqli_num_rows($res) == 0){
            return false;
        }
        return mysqli_fetch_assoc($res);
}
function deleteblog($idblog){
       $conn = $GLOBALS['conn'];
       if(findblog($idblog)==false){
        return false;
       }
       $sql = "DELETE FROM posts WHERE id = $idblog";
       $res = mysqli_query(mysql: $conn,query: $sql);

       if ($res){
            return true;
        }else{
        return false;
        }
}
function updateblog($idblog,$title,$content,$newimage){
       $conn = $GLOBALS['conn'];

       $blog=findblog($idblog);
       if($blog == false){

        return false;
       }
       $imagepath = realpath(__DIR__."/.." . $blog['image']);
       if($imagepath && $newimage['error'] ==0 && file_exists($imagepath)){
        unlink ($imagepath);
       }
       
       if($newimage['error'] ==0){
        $realname = pathinfo ($newimage['name'], PATHINFO_FILENAME);
        $extension = pathinfo ($newimage['name'], PATHINFO_EXTENSION);
        $filename = $realname . "." . uniqid() . "." . $extension;

        $pathname = realpath(__DIR__ . "/../assets/img/blogs") . "/" . $filename;

       if(!move_uploaded_file($newimage['tmp_name'], $pathname)){
        die("Fail to upload Image");
       }

       $newpath = "/assets/img/blogs/" . $filename;
       }else{
        $newpath =$blog['image'];
       }

       $sql="UPDATE posts SET title='$title', content='$content', image='$newpath' where id=$idblog";
       $res = mysqli_query($conn,$sql);

       if ($res){
            return true;
        }else{
        return false;
        }
}