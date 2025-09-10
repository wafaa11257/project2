<?php
 
if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image = $_FILES['image'];

if ($_GET['action']=="store"){
    
    $errors = validateStoreBlog($title,$content,$image);

    if(!empty($errors)){
        setMessages("danger",$errors);
        header ("location: index.php?page=add-blog");
        exit;
    }

    if(storeblog($title,$content,$image)){
        setMessages("success","blogs stored  successfuly");
        header ("location: index.php?page=blogs");
        exit;
    }else{
        setMessages("danger","fail store blog user");
        header ("location: index.php?page=add-blog");
        exit;
    }
}elseif ($_GET['action'] =="delete" && isset($_GET['id'])){
        $idblog = $_POST['id'];

        if(findblog($idblog)==false){
        setMessages("danger",$errors);
        header ("location: index.php?page=add-blog");
        exit;
    }
    if(deleteblog($idblog)){
        setMessages("success","blogs deleted successfuly");
        header ("location: index.php?page=blogs");
        exit;
    }else{
        setMessages("danger","fail delete blog");
        header ("location: index.php?page=blogs");
        exit;
    }
}elseif ($_GET['action'] =="update" && isset($_POST['id'])){
    if(updateblog($_POST['id'],$title,$content,$image)){
        setMessages("success","blogs stored  successfuly");
        header ("location: index.php?page=blogs");
        exit;
    }else{
        setMessages("danger","fail store blog user");
        header ("location: index.php?page=add-blog");
        exit;
    }
}
}
