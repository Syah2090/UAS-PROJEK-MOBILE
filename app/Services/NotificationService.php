<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    public static function send(int $userId, string $title, string $body, string $type = 'info', ?array $data = null): Notification
    {
        return Notification::create([
            'user_id' => $userId,
            'title'   => $title,
            'body'    => $body,
            'type'    => $type,
            'data'    => $data,
        ]);
    }

    public static function krsApproved(int $userId, string $namaMk): Notification
    {
        return self::send(
            $userId,
            'KRS Disetujui',
            "Pengambilan mata kuliah {$namaMk} telah disetujui.",
            'success',
            ['type' => 'krs_approved']
        );
    }

    public static function krsRejected(int $userId, string $namaMk): Notification
    {
        return self::send(
            $userId,
            'KRS Ditolak',
            "Pengambilan mata kuliah {$namaMk} ditolak.",
            'warning',
            ['type' => 'krs_rejected']
        );
    }

    public static function nilaiPosted(int $userId, string $namaMk, string $grade): Notification
    {
        return self::send(
            $userId,
            'Nilai Dipublikasikan',
            "Nilai {$grade} untuk mata kuliah {$namaMk} telah dipublikasikan.",
            'success',
            ['type' => 'nilai_posted', 'grade' => $grade]
        );
    }

    public static function tugasBaru(int $userId, string $judul, string $kelas): Notification
    {
        return self::send(
            $userId,
            'Tugas Baru',
            "Tugas baru \"{$judul}\" telah diberikan untuk kelas {$kelas}.",
            'info',
            ['type' => 'tugas_baru']
        );
    }
}
