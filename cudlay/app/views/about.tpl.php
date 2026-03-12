<?php
include('incs/header.php');
?>
<main class="main py-3">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
            <?php foreach ($recent_posts as $recent_post) : ?>
                <?= $recent_post['desc'] ?>
            <?php endforeach ?> 
            </div>
            <?php include('incs/sidebar.php') ?>
        </div>
    </div>
</main>
<?php include('incs/footer.php') ?>