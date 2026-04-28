<?php

namespace App\Filters; // Pastikan tulisannya begini

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Paksa sistem berhenti di sini untuk tes
        // Jika saat buka /produk layar tidak putih dan tidak muncul tulisan ini, 
        // berarti filter memang TIDAK dipanggil.
        // die("FILTER AUTH BERHASIL DIPANGGIL!"); 

        if (!session()->get('logged_in')) {
            return redirect()->to(site_url('login'));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}