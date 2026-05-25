<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController extends Controller
{
    private function getKategoriList()
    {
        return [
            [
                'id'          => 1,
                'nama'        => 'Programming',
                'deskripsi'   => 'Buku pemrograman dan coding',
                'jumlah_buku' => 25,
                'icon'        => 'bi-code-slash',
                'color'       => 'primary',
            ],
            [
                'id'          => 2,
                'nama'        => 'Jaringan Komputer',
                'deskripsi'   => 'Buku tentang jaringan dan infrastruktur IT',
                'jumlah_buku' => 18,
                'icon'        => 'bi-hdd-network',
                'color'       => 'success',
            ],
            [
                'id'          => 3,
                'nama'        => 'Basis Data',
                'deskripsi'   => 'Buku tentang database dan pengelolaan data',
                'jumlah_buku' => 20,
                'icon'        => 'bi-database',
                'color'       => 'warning',
            ],
            [
                'id'          => 4,
                'nama'        => 'Kecerdasan Buatan',
                'deskripsi'   => 'Buku tentang AI, Machine Learning, dan Deep Learning',
                'jumlah_buku' => 15,
                'icon'        => 'bi-robot',
                'color'       => 'danger',
            ],
            [
                'id'          => 5,
                'nama'        => 'Sistem Operasi',
                'deskripsi'   => 'Buku tentang OS Linux, Windows, dan lainnya',
                'jumlah_buku' => 12,
                'icon'        => 'bi-pc-display',
                'color'       => 'info',
            ],
        ];
    }

    private function getBukuByKategori($kategori_id)
    {
        $buku = [
            1 => [
                ['id' => 1, 'judul' => 'Laravel: Up & Running',       'pengarang' => 'Matt Stauffer',    'tahun' => 2022],
                ['id' => 2, 'judul' => 'Clean Code',                  'pengarang' => 'Robert C. Martin', 'tahun' => 2008],
                ['id' => 3, 'judul' => 'The Pragmatic Programmer',    'pengarang' => 'David Thomas',     'tahun' => 2019],
                ['id' => 4, 'judul' => 'PHP & MySQL Web Development', 'pengarang' => 'Luke Welling',     'tahun' => 2021],
            ],
            2 => [
                ['id' => 5, 'judul' => 'Computer Networking',         'pengarang' => 'James Kurose',     'tahun' => 2020],
                ['id' => 6, 'judul' => 'Network+ Guide to Networks',  'pengarang' => 'Jill West',        'tahun' => 2021],
                ['id' => 7, 'judul' => 'CCNA Routing and Switching',  'pengarang' => 'Todd Lammle',      'tahun' => 2019],
            ],
            3 => [
                ['id' => 8,  'judul' => 'Database System Concepts',   'pengarang' => 'Abraham Silberschatz', 'tahun' => 2019],
                ['id' => 9,  'judul' => 'Learning MySQL',             'pengarang' => 'Vinicius Grippa',      'tahun' => 2021],
                ['id' => 10, 'judul' => 'PostgreSQL: Up and Running', 'pengarang' => 'Regina Obe',           'tahun' => 2017],
            ],
            4 => [
                ['id' => 11, 'judul' => 'Artificial Intelligence: A Modern Approach', 'pengarang' => 'Stuart Russell', 'tahun' => 2020],
                ['id' => 12, 'judul' => 'Deep Learning',                              'pengarang' => 'Ian Goodfellow', 'tahun' => 2016],
                ['id' => 13, 'judul' => 'Hands-On Machine Learning',                  'pengarang' => 'Aurélien Géron', 'tahun' => 2022],
            ],
            5 => [
                ['id' => 14, 'judul' => 'Operating System Concepts',  'pengarang' => 'Abraham Silberschatz', 'tahun' => 2018],
                ['id' => 15, 'judul' => 'Linux Command Line',         'pengarang' => 'William Shotts',       'tahun' => 2019],
                ['id' => 16, 'judul' => 'Modern Operating Systems',   'pengarang' => 'Andrew Tanenbaum',     'tahun' => 2014],
            ],
        ];

        return $buku[$kategori_id] ?? [];
    }

    public function index()
    {
        $kategori_list = $this->getKategoriList();
        return view('kategori.index', compact('kategori_list'));
    }

    public function show($id)
    {
        $kategori_list = $this->getKategoriList();
        $kategori      = collect($kategori_list)->firstWhere('id', (int) $id);

        if (!$kategori) {
            abort(404, 'Kategori tidak ditemukan.');
        }

        $buku_list = $this->getBukuByKategori((int) $id);

        return view('kategori.show', compact('kategori', 'buku_list'));
    }

    public function search($keyword)
    {
        $kategori_list = $this->getKategoriList();

        $hasil = array_filter($kategori_list, function ($k) use ($keyword) {
            return stripos($k['nama'], $keyword) !== false
                || stripos($k['deskripsi'], $keyword) !== false;
        });

        $hasil = array_values($hasil);

        return view('kategori.search', compact('hasil', 'keyword'));
    }
}
