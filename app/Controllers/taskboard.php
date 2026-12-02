<?php

namespace App\Controllers;

class taskboard extends BaseController
{
    public function getindex()
    {
        echo view('welcome_message');
    }

    public function gettable_stat()
    {
        $data['title'] = 'Statische Tabelle';
        echo view ('header');
        echo view('taskboard/table_stat', $data);
        echo view ('footer');
    }

}