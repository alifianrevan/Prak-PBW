<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $countTable = static function (string $table) use ($db): int {
            return $db->tableExists($table) ? $db->table($table)->countAll() : 0;
        };

        $data = [
            'title' => 'Sistem Akademik',
            'cards' => [
                ['label' => 'Mahasiswa',   'jumlah' => $countTable('mahasiswa')],
                ['label' => 'Dosen',       'jumlah' => $countTable('dosen')],
                ['label' => 'Mata Kuliah', 'jumlah' => $countTable('mata_kuliah')],
                ['label' => 'KRS',         'jumlah' => $countTable('krs')],
            ],
        ];

        return view('dashboard', $data);
    }
}
