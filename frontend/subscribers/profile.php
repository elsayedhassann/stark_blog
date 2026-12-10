<title>profile</title>
<?php
require_once('header.php');
$mypost = $user->my_posts($user->id);
?>
<section class="w-100 px-2 py-3" style="background-color: #9de2ff; border-radius: .5rem .5rem 0 0;">
    <div class="row d-flex justify-content-center ">
        <?php
        if (isset($_GET["msg"]) && $_GET["msg"] == "sucupdate") {
        ?>
            <div class="alert alert-success" role="alert" style="text-align: center;">
                <strong>Done</strong> Image Updated
            </div>
        <?php
        } ?>
        <div class="col col-xl-5">
            <div class="card" style="border-radius: 15px; width: auto;">
                <div class="card-body ">
                    <div class="d-flex col-2 offset-0">
                        <div class="col ">
                            <img src="<?php if (!empty($user->image)) echo $user->image;
                                        else echo "https://placehold.co/600x400/orange/white" ?>" alt="Generic placeholder image" class="img-fluid" style="width: 150px; border-radius: 40%; padding: 6px;">
                            <form action="store_user_image.php" method="post" enctype="multipart/form-data">
                                <input type="file" name="image">
                                <button type="submit" class="btn btn-primary">save</button>
                            </form>
                        </div>
                        <div class="col-14 offset-0">
                            <h5 class="mb-1" style="text-transform: capitalize;"><?= e($user->name) ?></h5>
                            <p class="mb-2 pb-1"><?= e($user->role) ?></p>
                            <div class="d-flex justify-content-start rounded-3 p-2 mb-2 bg-body-tertiary offset-0">
                                <div>
                                    <p class="small text-muted mb-1">posts</p>
                                    <p class="mb-0">41</p>
                                </div>
                                <div class="px-3">
                                    <p class="small text-muted mb-1">comments</p>
                                    <p class="mb-0">976</p>
                                </div>
                                <div class="px-3">
                                    <p class="small text-muted mb-1">follwers</p>
                                    <p class="mb-0">8.5</p>
                                </div>
                                <div>
                                    <p class="small text-muted mb-1">follwers</p>
                                    <p class="mb-0">8.5</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="contianer">
    <div class="row">
        <div class="col-6 offset-3 mt-5 rounded-3">
            <h1>Add your posts</h1>
        </div>
        <div class="col-6 offset-3 bg-info-subtle mt-5 rounded-3 p-3">
            <form action="storepost.php" method="post" enctype="multipart/form-data">
                <?php
                if (isset($_GET["msg"]) && $_GET["msg"] == "done") {
                ?>
                    <div class="alert alert-success" role="alert" style="text-align: center;">
                        <strong>Done</strong> Post Added
                    </div>
                <?php
                } ?>
                <?php
                if (isset($_GET["msg"]) && $_GET["msg"] == "required_fields") {
                ?>
                    <div class="alert alert-danger" role="alert" style="text-align: center;">
                        <strong>Empty!!</strong>
                    </div>
                <?php
                } ?>

                <div class="mb-3">
                    <label for="" class="form-label">Title</label>
                    <input
                        type="text"
                        name="title"
                        id=""
                        class="form-control"
                        placeholder=""
                        aria-describedby="helpId" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Content</label>
                    <textarea
                        type="text"
                        name="content"
                        id=""
                        class="form-control"
                        placeholder=""
                        aria-describedby="helpId"></textarea>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Image</label>
                    <input
                        type="file"
                        name="image"
                        id=""
                        class="form-control"
                        placeholder=""
                        aria-describedby="helpId" />
                </div>
                <button
                    type="submit"
                    class="btn btn-primary my-2">
                    Submit
                </button>
            </form>
        </div>
        <?php
        foreach ($mypost as $post) {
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
                                                <p class="small mb-0 ms-2" style="text-transform: capitalize;"><?= e($comment["name"]) ?></p>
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
</div>

<?php
require_once('footer.php');
?>