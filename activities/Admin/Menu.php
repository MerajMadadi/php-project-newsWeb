<?php

namespace Admin;

use database\DataBase;

class Menu extends Admin
{

    public function index()
    {
        $db = new DataBase();
        $menus = $db->select("SELECT m1.*, m2.name AS parent_name
        FROM menus m1 
        LEFT JOIN menus m2 ON m1.parent_id = m2.id
        ORDER BY id DESC ;");

        require_once BASE_PATH . "/template/admin/menus/index.php";
    }

    public function create()
    {
        $db = new DataBase();
        $menus = $db->select("SELECT * FROM menus WHERE parent_id IS NULL ORDER BY id DESC;");
        require_once BASE_PATH . "/template/admin/menus/create.php";
    }

    public function store($request)
    {
        if ($request['parent_id'] == "") {
            $request['parent_id'] = NULL;
        }
        $db = new DataBase();
        $db->insert('menus',  array_keys($request), array_values($request));
        $this->redirect('admin/menu');
    }

    public function edit($id)
    {
        $db = new DataBase();
        $allMenus = $db->select("SELECT * FROM menus WHERE parent_id IS NULL ORDER BY id DESC;");
        $menu = $db->select("SELECT * FROM menus WHERE id = ? ;", [$id])->fetch();
        require_once BASE_PATH . "/template/admin/menus/edit.php";
    }

    public function update($request, $id)
    {
        if ($request['parent_id'] == "") {
            $request['parent_id'] = NULL;
        }
        $db = new DataBase();
        $db->update("menus", $id, array_keys($request), $request);
        $this->redirect('admin/menu');
    }

    public function delete($id)
    {
        $db = new DataBase();
        $db->delete("menus", $id);
        $this->redirectBack();
    }
}
