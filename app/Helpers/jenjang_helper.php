<?php

use Config\Jenjang;

if (! function_exists('jenjang_aktif')) {
    /**
     * Kode jenis pendidikan yang dipilih admin (app_settings.jenjang).
     */
    function jenjang_aktif(): string
    {
        static $kode = null;
        if ($kode !== null) {
            return $kode;
        }

        $kode = 'SMP';
        $db   = db_connect();
        if ($db->tableExists('app_settings')) {
            $row = $db->table('app_settings')->where('key', 'jenjang')->get()->getRow();
            if ($row && isset(config(Jenjang::class)->profiles[$row->value])) {
                $kode = $row->value;
            }
        }

        return $kode;
    }
}

if (! function_exists('jenjang')) {
    /**
     * Label istilah sesuai jenis pendidikan aktif, mis. jenjang('guru') => Guru.
     */
    function jenjang(string $key): string
    {
        $profiles = config(Jenjang::class)->profiles;

        return $profiles[jenjang_aktif()][$key] ?? $profiles['SMP'][$key] ?? $key;
    }
}
