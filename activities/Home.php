<?php

namespace App;

use database\DataBase;

class Home
{
    private function redirectBack()
    {
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    protected function saveImage($image, $imagePath, $imageName = null)
    {
        if ($imageName) {
            $extension = explode('/', $image['type'])[1];
            $imageName = $imageName . '.' . $extension;
        } else {
            $extension = explode('/', $image['type'])[1];
            $imageName = date("Y-m-d-H-i-s") . '.' . $extension;
        }

        $imageTemp = $image['tmp_name'];
        $imagePath = 'public/' . $imagePath . '/';

        if (is_uploaded_file($imageTemp)) {
            if (move_uploaded_file($imageTemp, $imagePath . $imageName)) {
                return $imagePath . $imageName;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    protected function removeImage($path)
    {
        $path = trim($path, '/ ');
        if (file_exists($path)) {
            unlink($path);
        }
    }

    public function index()
    {
        $db = new DataBase();
        $setting = $db->select("SELECT * FROM setting")->fetch();
        $menus = $db->select("SELECT * FROM menus WHERE parent_id IS NULL");
        $topSelectedPosts = $db->select("SELECT posts.*,
         (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id AND comments.status = 'approved') 
         AS comments_count,
          (SELECT username FROM users WHERE users.id = posts.user_id) AS username,
         (SELECT name FROM categories WHERE categories.id = posts.category_id) AS category
         FROM posts WHERE posts.selected = 2 ORDER BY posts.created_at DESC LIMIT 0,3")->fetchAll();
        $breakingNews = $db->select("SELECT * FROM posts WHERE breaking_news = 2 ORDER BY created_at DESC LIMIT 0,1")->fetch();
        $lastPosts = $db->select("SELECT posts.*,
         (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id AND comments.status = 'approved') 
         AS comments_count,
          (SELECT username FROM users WHERE users.id = posts.user_id) AS username,
         (SELECT name FROM categories WHERE categories.id = posts.category_id) AS category
         FROM posts ORDER BY posts.created_at DESC LIMIT 0,6")->fetchAll();
        $mostCommentPosts = $db->select("SELECT posts.*,
         (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id AND comments.status = 'approved') 
         AS comments_count FROM posts ORDER BY comments_count DESC LIMIT 0,4")->fetchAll();

        $popularPosts = $db->select("SELECT posts.*,
         (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id AND comments.status = 'approved') 
         AS comments_count,
          (SELECT username FROM users WHERE users.id = posts.user_id) AS username,
         (SELECT name FROM categories WHERE categories.id = posts.category_id) AS category
         FROM posts ORDER BY posts.view DESC LIMIT 0,3")->fetchAll();
        // for footer
        $popularPostsForFooter = $db->select("SELECT * FROM posts ORDER BY view DESC LIMIT 0,4")->fetchAll();
        $categories = $db->select("SELECT * FROM categories")->fetchAll();


        $bodyBanner = $db->select("SELECT * FROM banners LIMIT 0,1")->fetch();
        $sidbarBanner = $db->select("SELECT * FROM banners LIMIT 0,1")->fetch();

        require_once BASE_PATH . "/template/app/index.php";
    }

    public function category($id)
    {
        if (!isset($id)) {
            $this->redirectBack();
        }
        $db = new DataBase();
        // دسته بندی فعلی
        $category = $db->select("SELECT * FROM categories WHERE id = ?", [$id])->fetch();
        $categoryPosts = $db->select("SELECT posts.* ,(SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id)
         AS comments_count, (SELECT username FROM users WHERE users.id = posts.user_id) AS username,
         (SELECT categories.name FROM categories WHERE categories.id = posts.category_id) AS category
         FROM posts WHERE category_id = ? ORDER BY created_at DESC", [$id])->fetchAll();
        $setting = $db->select("SELECT * FROM setting")->fetch();
        $menus = $db->select("SELECT * FROM menus WHERE parent_id IS NULL");
        $topSelectedPosts = $db->select("SELECT posts.*,
         (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id AND comments.status = 'approved') 
         AS comments_count,
          (SELECT username FROM users WHERE users.id = posts.user_id) AS username,
         (SELECT name FROM categories WHERE categories.id = posts.category_id) AS category
         FROM posts WHERE posts.selected = 2 ORDER BY posts.created_at DESC LIMIT 0,3")->fetchAll();
        $breakingNews = $db->select("SELECT * FROM posts WHERE breaking_news = 2 ORDER BY created_at DESC LIMIT 0,1")->fetch();
        $mostCommentPosts = $db->select("SELECT posts.*,
         (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id AND comments.status = 'approved') 
         AS comments_count FROM posts ORDER BY comments_count DESC LIMIT 0,4")->fetchAll();

        $popularPosts = $db->select("SELECT posts.*,
         (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id AND comments.status = 'approved') 
         AS comments_count,
          (SELECT username FROM users WHERE users.id = posts.user_id) AS username,
         (SELECT categories.name FROM categories WHERE categories.id = posts.category_id) AS category
         FROM posts ORDER BY posts.view DESC LIMIT 0,3")->fetchAll();
        $bodyBanner = $db->select("SELECT * FROM banners LIMIT 0,1")->fetch();
        $sidbarBanner = $db->select("SELECT * FROM banners LIMIT 0,1")->fetch();
        // for footer
        $popularPostsForFooter = $db->select("SELECT * FROM posts ORDER BY view DESC LIMIT 0,4")->fetchAll();
        $categories = $db->select("SELECT * FROM categories")->fetchAll();




        require_once BASE_PATH . "/template/app/category.php";
    }

    public function show($id)
    {
        if (!isset($id)) {
            $this->redirectBack();
        }
        $db = new DataBase();
        $setting = $db->select("SELECT * FROM setting")->fetch();
        $menus = $db->select("SELECT * FROM menus WHERE parent_id IS NULL");
        $topSelectedPosts = $db->select("SELECT posts.*,
         (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id AND comments.status = 'approved') 
         AS comments_count,
          (SELECT username FROM users WHERE users.id = posts.user_id) AS username,
         (SELECT name FROM categories WHERE categories.id = posts.category_id) AS category
         FROM posts WHERE posts.selected = 2 ORDER BY posts.created_at DESC LIMIT 0,3")->fetchAll();
        $mostCommentPosts = $db->select("SELECT posts.*,
         (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id AND comments.status = 'approved') 
         AS comments_count FROM posts ORDER BY comments_count DESC LIMIT 0,4")->fetchAll();
        $categories = $db->select("SELECT * FROM categories")->fetchAll();
        $sidbarBanner = $db->select("SELECT * FROM banners LIMIT 0,1")->fetch();
        $popularPostsForFooter = $db->select("SELECT posts.*,
         (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id AND comments.status = 'approved') 
         AS comments_count,
          (SELECT username FROM users WHERE users.id = posts.user_id) AS username,
         (SELECT name FROM categories WHERE categories.id = posts.category_id) AS category
         FROM posts ORDER BY posts.view DESC LIMIT 0,3")->fetchAll();

        $post = $db->select("SELECT posts.*,
         (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id AND comments.status = 'approved') 
         AS comments_count,
          (SELECT username FROM users WHERE users.id = posts.user_id) AS username,
         (SELECT name FROM categories WHERE categories.id = posts.category_id) AS category
         FROM posts WHERE posts.id = ?", [$id])->fetch();
        $postComments = $db->select("SELECT comments.*, (SELECT username FROM users WHERE users.id = comments.user_id) AS username
        FROM comments WHERE comments.post_id = ? AND comments.status = 'approved' ORDER BY comments.id DESC", [$id])->fetchAll();

        require_once BASE_PATH . "/template/app/show.php";
    }

    public function commentStore($request, $post_id)
    {
        if ($_SESSION['user'] != null) {
            $db = new DataBase();
            $db->insert('comments', ['user_id', 'post_id', 'comment'], [$_SESSION['user'], $post_id, $request['comment']]);
            $this->redirectBack();
        } else {
            $this->redirectBack();
        }
    }
}
