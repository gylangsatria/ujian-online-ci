<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    protected $auth;
    protected $db;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->auth = service('auth');
        $this->db   = db_connect();
        helper(['my_helper', 'form', 'url']);
    }

    /**
     * Hapus banyak baris; baris yang gagal (FK) dihitung, tidak membatalkan sisanya.
     */
    protected function bulkHapus(callable $hapus, string $redirect, string $label)
    {
        $ids = $this->request->getPost('ids');
        if (! is_array($ids) || $ids === []) {
            return redirect()->to($redirect)->with('error', 'Pilih data yang akan dihapus.');
        }

        $berhasil = 0;
        $gagal    = 0;
        $seen     = [];
        foreach ($ids as $id) {
            if (! is_scalar($id)) {
                continue;
            }
            $id = (int) $id;
            if ($id < 1 || isset($seen[$id])) {
                continue;
            }
            $seen[$id] = true;
            try {
                if ($hapus($id)) {
                    $berhasil++;
                } else {
                    $gagal++;
                }
            } catch (DatabaseException) {
                $gagal++;
            }
        }

        $pesan = $berhasil . ' ' . $label . ' dihapus.';
        if ($gagal > 0) {
            $pesan .= ' ' . $gagal . ' gagal (masih dipakai data lain).';
        }

        return redirect()->to($redirect)->with($berhasil > 0 ? 'success' : 'error', $pesan);
    }

    /**
     * Hapus data; kalau terhalang foreign key, kembali dengan pesan error
     * alih-alih 500.
     */
    protected function hapus(callable $hapus, string $redirect, string $label)
    {
        try {
            $hapus();
        } catch (DatabaseException) {
            return redirect()->to($redirect)->with('error', $label . ' tidak bisa dihapus karena masih dipakai data lain.');
        }

        return redirect()->to($redirect)->with('success', $label . ' berhasil dihapus.');
    }
}
