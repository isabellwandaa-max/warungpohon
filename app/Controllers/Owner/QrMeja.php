<?php

namespace App\Controllers\Owner;

class QrMeja extends BaseOwner
{
    public function index()
    {
        $this->needOwner();

        $jumlah = (int) ($this->request->getGet('jumlah') ?: 24);
        $jumlah = max(1, min(100, $jumlah));

        $defaultBase = rtrim(base_url('/'), '/');
        $customBase  = trim((string) $this->request->getGet('base'));
        $baseUrl     = $customBase !== '' ? rtrim($customBase, '/') : $defaultBase;

        return $this->render('owner/qrmeja', [
            'title'   => 'QR Code Meja',
            'active'  => 'qrmeja',
            'jumlah'  => $jumlah,
            'baseUrl' => $baseUrl,
        ]);
    }
}