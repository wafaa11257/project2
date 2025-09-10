<?php 
$blogs = getBlogs();
?>
<div class="container mt-5">
   <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-4">All Blogs</h1>
        <a href="index.php?page=add-blog&action=store" class="btn btn-primary mb-3">Add New Blog</a>
   </div>

<table class="table">
<thead>

   <tr>
    <th>#</th>
    <th>Image</th>
    <th>Title</th>
    <th>content</th>
   </tr>
</thead>

<tbody>
    <?php foreach($blogs as $blog): ?>
    <?php
    $imagepath = "http://".$_SERVER["HTTP_HOST"].dirname($_SERVER["PHP_SELF"]).$blog['image'];
    ?>
   <tr>
    <td><?= $blog['id'] ?></td>
    <td><?= $blog['title'] ?></td>
    <td><?= $blog['content'] ?></td>
    <td><img src="<?= $imagepath ?>" width="100"></td>
    <td>
        <a href="index.php?page=edit-blog&id=<?= $blog['id'] ?>">Edit</a>
        <form method="POST" action="index.php?page=delete-blog&action=delete">
            <input type="hidden" name="id" value="<?= $blog['id'] ?>">
            <button type="submit">DELETE</button>
        </form>
    </td>
   </tr>

<?php endforeach; ?>
</tbody>
</table>
</div>