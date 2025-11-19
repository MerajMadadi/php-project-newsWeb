<?php

require_once(BASE_PATH . '/template/admin/layouts/header.php');

?>

<section class="pt-3 pb-1 mb-2 border-bottom">
    <h1 class="h5">Edit Menu</h1>
</section>

<section class="row my-3">
    <section class="col-12">
        <form method="post" action="<?= url('admin/menu/update/' . $menu['id']) ?>">
            
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= $menu['name'] ?>" required>
            </div>

            <div class="form-group">
                <label for="url">url</label>
                <input type="text" class="form-control" id="url" name="url" value="<?= $menu['url'] ?>" required>
            </div>

            <div class="form-group">
                <label for="parent_id">parent ID</label>
                <select name="parent_id" id="parent_id" class="form-control" autofocus>
                    <option value="" <?= $menu['parent_id'] == null ? 'selected' : '' ?>>منو اصلی</option>
                    <?php foreach($allMenus as $allMenu){ ?>
                        <?php if($menu['id'] != $allMenu['id']){ ?>
                    <option value="<?= $allMenu['id'] ?>" <?= $allMenu['id'] == $menu['parent_id'] ? 'selected' : '' ?>>
                        <?= $allMenu['name'] ?>
                    </option>
                    <?php } } ?>

                </select>
            </div>

            <button type="submit" class="btn btn-primary btn-sm">update</button>
        </form>
    </section>
</section>



</main>
</div>
</div>

<?php

require_once(BASE_PATH . '/template/admin/layouts/footer.php');

?>