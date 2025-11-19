<?php

namespace Admin;

use database\DataBase;

class Banner extends Admin
{
    public function index()
    {
        $db = new DataBase();
        $posts =
            $banners = $db->select("SELECT * FROM banners ORDER BY banners.id DESC");
        require_once BASE_PATH . "/template/banners/index.php";
    }

    public function create()
    {
        $db = new DataBase();
        require_once BASE_PATH . "/template/banners/create.php";
    }

    public function store($request)
    {
        $db = new DataBase();
        if ($request['url'] != null) {
            if ($request['image']['tmp_name'] != null) {
                $request['image'] = $this->saveImage($request['image'], 'banners');
                $db->insert('banners', array_keys($request), array_values($request));
                $this->redirect('admin/banner');
            } else {
                $this->redirectBack();
            }
        } else {
            $this->redirectBack();
        }
    }

     public function edit($id)
    {
        $db = new DataBase();
        $banner = $db->select("SELECT * FROM banners WHERE id = ? ;", [$id])->fetch();
        require_once BASE_PATH . "/template/banners/edit.php";
    }


     public function update($request, $id)
    {
        $db = new DataBase();
        if($request['url'] != null)
            {
                if($request['image']['tmp_name'] != null){
                 $banner = $db->select("SELECT * FROM banners WHERE id = ? ;", [$id])->fetch();
                 $this->removeImage($banner['image']);
                 $request['image'] = $this->saveImage($request['image'], 'banners');


                }else{
                    unset($request['image']);
                }

                $db->update('banners', $id,array_keys($request), array_values($request));
                $this->redirect('admin/banner');

            }else{
                $this->redirectBack();
            }
        
    }

     public function delete($id)
    {
        $db = new DataBase();
        $banner = $db->select("SELECT * FROM banners WHERE id = ? ;", [$id])->fetch();
        if(!empty($banner['image'])){
             $this->removeImage($banner['image']);
        }
        $db->delete("banners", $id);
        $this->redirectBack();
    }


}
