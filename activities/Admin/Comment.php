<?php

namespace Admin;

use database\DataBase;

class Comment extends Admin{

    public function index(){
        $db = new DataBase();
        $comments = $db->select("SELECT comments.*, users.email AS user_email, posts.title AS post_title 
        FROM comments 
        LEFT JOIN users ON comments.user_id = users.id
        LEFT JOIN posts ON comments.post_id = posts.id
        ORDER BY comments.id DESC");
        require_once BASE_PATH . "/template/admin/comments/index.php";
    }

    public function approved($id){
        $db = new DataBase();
        $comment = $db->select("SELECT * FROM comments WHERE id = ? ;", [$id])->fetch();
        if (empty($comment)) {
            $this->redirectBack();
        }
        if ($comment['status'] != 'approved') {
            $db->update('comments', $id, ['status'], ['approved']);
            $this->redirectBack();
        } elseif ($comment['status'] == 'approved') {
            $db->update('comments', $id, ['status'], ['seen']);
            $this->redirectBack();
        }
        else{
            $this->redirectBack();
        }
    }




}