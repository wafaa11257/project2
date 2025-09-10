<?php
if(isset($_GET['id'])){
$blog= findblog($_GET['id']);
}
?>
<div class="container mt-5">
    <div class="d-flex justify-content-center align-items-center">
        <h1 class="mb-4">edit Blog</h1>
    </div>
    <form method="POST" action="index.php?page=update-blog&action=update"  enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $blog['id'] ?>">
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" name="title" id="title" placeholder="Enter title" value="<?= $blog['title'] ?>">
        </div>
    <?php
    $imagepath = "http://".$_SERVER["HTTP_HOST"].dirname($_SERVER["PHP_SELF"]).$blog['image'];
    ?>
    <img src="<?= $imagepath ?>" width="100">
        <div class="mb-3">
            <label for="title" class="form-label">Images</label>
            <input type="file" class="form-control" name="image" id="image">
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <textarea class="form-control" name="content" id="content" placeholder="Enter content" ><?= $blog['content'] ?>"</textarea>
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>