<?php

namespace Admin;

use database\DataBase;

class WebSetting extends Admin
{

    public function index()
    {
        $db = new DataBase();
        $webSetting = $db->select("SELECT * FROM setting")->fetch();
        require_once BASE_PATH . "/template/admin/web-setting/index.php";
    }

    public function edit()
    {
        $db = new DataBase();
        $webSetting = $db->select("SELECT * FROM setting")->fetch();
        require_once BASE_PATH . "/template/admin/web-setting/edit.php";
    }

    public function update($request)
    {
        $db = new DataBase();
        $setting = $db->select("SELECT * FROM setting")->fetch();
        if ($request['logo']['tmp_name'] != null) {
            $request['logo'] = $this->saveImage($request['logo'], 'setting');
        } else {
            unset($request['logo']);
        }
        if ($request['icon']['tmp_name'] != null) {
            $request['icon'] = $this->saveImage($request['icon'], 'setting');
        } else {
            unset($request['icon']);
        }
        if (!empty($setting)) {
            $db->update('setting', $setting['id'], array_keys($request), $request);
        } else {
            $db->insert('setting', array_keys($request), $request);
        }
        $this->redirect('admin/webSetting');
    }
}
