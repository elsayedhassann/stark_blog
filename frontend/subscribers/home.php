<?php
require_once('header.php');
$homePosts=$user->home_posts();
?>
  <main>

    <section class="py-5 text-center container">
      <div class="row py-lg-5">
        <div class="col-lg-6 col-md-8 mx-auto">
          <h1 class="fw-light" style="text-transform: capitalize; color: red;">Welcome <?= e($user->name) ?></h1>
        </div>
    </section>

    <div class="album py-5 bg-body-tertiary">
      <div class="container">
        <div class="row">
        <?php
        foreach ($homePosts as $post) {
        ?>
            <div class="col-6 offset-3 mt-5 rounded-3">
                <div class="card">
                    <h4 class="card-title" style="background-color: #9de2ff; padding: 7px; text-align: center;"><?= e($post["title"]) ?></h4>
                    <img class="card-img-top" src="<?= e($post["pimage"]) ?>" alt="" />
                    <div class="card-body">
                        <p class="card-text"><?= e($post["content"]) ?></p>
                    </div>
                </div>
                <div class="row d-flex justify-content-center">
                    <div class="col">
                        <div class="card shadow-0 border" style="background-color: #f0f2f5;">
                            <div class="card-body p-4">
                                <form action="store_comment.php" method="post">
                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <input type="text" id="addANote" name="comment" class="form-control" placeholder="Type comment..." />
                                        <input type="hidden" name="post_id" value="<?= (int) $post["id"] ?>" />
                                        <button type="submit" class="btn mt-2 ms-2 " style="background-color: #9de2ff;" for="addANote">+ Add Comment</button>
                                    </div>
                                </form>
                                <?php
                                $comment=$user->get_comments($post["id"]);
                                foreach ($comment as $comment) {
                                    ?>
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <p><?= e($comment["comment"]) ?></p>

                                        <div class="d-flex justify-content-between">
                                            <div class="d-flex flex-row align-items-center">
                                                <img src="<?php if (!empty($comment["image"])) echo e($comment["image"]);
                                        else echo "https://placehold.co/600x400/orange/white" ?>" alt="" width="25"
                                                    height="25" />
                                                <p class="small mb-0 ms-2"><?= e($comment["name"]) ?></p>
                                            </div>
                                            <div class="d-flex flex-row align-items-center">
                                                <p class="small text-muted mb-0"><?= e($comment["created_at"]) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        <?php
        }
        ?>
    </div>
  </main>

  <?php
  require_once('footer.php');
  ?>