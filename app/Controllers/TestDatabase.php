<?php

namespace App\Controllers;

class TestDatabase extends BaseController
{
    public function index()
    {
        try {
            $db = db_connect();

            $db->query('SELECT 1');

            echo "Koneksi database berhasil";
        } catch (\Throwable $e) {
            echo "<h3>Error Database</h3>";
            echo $e->getMessage();
        }
    }
}