<?php

namespace App\Controllers;

use App\Models\ModelSetting;
use Config\Database;

class Admin extends BaseController
{
    protected $ModelSetting;

    public function __construct()
    {
        $this->ModelSetting = new ModelSetting();
    }

    public function index()
    {
        helper('form');

        $db = Database::connect();
        $countTable = static function (string $table) use ($db): int {
            try {
                return (int) $db->table($table)->countAllResults();
            } catch (\Throwable $e) {
                return 0;
            }
        };

        $umkmTerbaru = [];
        try {
            if ($db->tableExists('tbl_umkm')) {
                $umkmTerbaru = $db->table('tbl_umkm')->limit(5)->get()->getResultArray();
            }
        } catch (\Throwable $e) {
            $umkmTerbaru = [];
        }

        $data = [
            'judul'          => 'Dashboard',
            'menu'           => 'dashboard',
            'page'           => 'v_dashboard',
            'total_umkm'     => $countTable('tbl_umkm'),
            'total_wilayah'  => $countTable('tbl_wilayah'),
            'total_kategori' => $countTable('tbl_skala_usaha'),
            'total_user'     => $countTable('tbl_user'),
            'umkm_terbaru'   => $umkmTerbaru,
        ];

        return view('v_template_back_end', $data);
    }

    public function Setting()
    {
        helper('form');
        session();

        $data = [
            'judul' => 'Setting',
            'menu'  => 'setting',
            'page'  => 'v_setting',
            'web'   => $this->ModelSetting->Dataweb(),
        ];

        return view('v_template_back_end', $data);
    }

    public function updatesetting()
    {
        $data = [
            'id'                => 1,
            'nama_web'          => $this->request->getPost('nama_web'),
            'coordinat_wilayah' => $this->request->getPost('coordinat_wilayah'),
            'zoom_view'         => $this->request->getPost('zoom_view'),
        ];

        $this->ModelSetting->UpdateData($data);
        session()->setFlashdata('pesan', 'Settingan Web Telah Diupdate !!!');

        return redirect()->to(base_url('admin/setting'));
    }
}
