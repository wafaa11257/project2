<?php 

require_once "config/db.php";
require_once "core/function.php";
require_once "core/validation.php";
require_once "./views/layouts/header.php";

$page = isset($_GET['page'])? $_GET['page'] : "home";

showMessages();

switch ($page) {
    case '/':
    case 'home':
        include "./views/home.php";
        break;
    case 'about-us':
        include "./views/about.php";
        break;
    case 'register':
        include "./views/auth/register.php";
        break;
    case 'login':
        include "./views/auth/login.php";
        break;
    case 'logout':
        include "./controllers/auth/logout_controllers.php";
        break;
    case 'blogs':
        include "./views/blogs/index.php";
        break;
    case 'add-blog':
        include "./views/blogs/create.php";
        break;
    case 'edit-blog':
        include "./views/blogs/edit.php";
        break;


    case 'sign-up':
        include "./controllers/auth/register_controllers.php";
        break;
    case 'sign-in':
        include "./controllers/auth/login_controllers.php";
        break;
    case 'store-blog':
        include "./controllers/blogs/blog_controllers.php";
        break;
    case 'delete-blog':
        include "./controllers/blogs/blog_controllers.php";
        break;
    case 'update-blog':
        include "./controllers/blogs/blog_controllers.php";
        break;
    default :
    include "./views/404_not_found.php";
}

require_once "./views/layouts/footer.php";