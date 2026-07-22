<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardSetting extends Model
{
    protected $fillable = ['key', 'enabled'];

    protected $casts = [
        'enabled' => 'boolean',
    ];

    /**
     * Get all settings as key => enabled array
     */
    public static function getAll(): array
    {
        return static::pluck('enabled', 'key')->toArray();
    }

    /**
     * Check if a setting is enabled
     */
    public static function isEnabled(string $key): bool
    {
        $setting = static::where('key', $key)->first();
        return $setting?->enabled ?? true;
    }

    /**
     * Get default settings that should exist
     */
    public static function getDefaultKeys(): array
    {
        return [
            // Staff sections (admin/operator/dosen)
            'staff_stat_mahasiswa'      => 'Stat Card: Mahasiswa',
            'staff_stat_dosen'          => 'Stat Card: Dosen',
            'staff_stat_mata_kuliah'    => 'Stat Card: Mata Kuliah',
            'staff_stat_prodi'          => 'Stat Card: Program Studi',
            'staff_stat_ruang'          => 'Stat Card: Ruang',
            'staff_stat_users'          => 'Stat Card: Pengguna',
            'staff_kehadiran_minggu'    => 'Section: Kehadiran Minggu Ini',
            'staff_chart_prodi'         => 'Chart: Mahasiswa per Prodi',
            'staff_chart_status'        => 'Chart: Status Mahasiswa',
            'staff_chart_nilai'         => 'Chart: Distribusi Nilai',
            'staff_list_mahasiswa'      => 'List: Mahasiswa Terbaru',
            'staff_list_kelas'          => 'List: Kelas Aktif Terbaru',
            'staff_list_tugas'          => 'List: Deadline Terdekat',

            // Mahasiswa sections
            'mhs_stat_krs'              => 'Stat Card: KRS Saya',
            'mhs_stat_kelas'            => 'Stat Card: Kelas Saya',
            'mhs_stat_kehadiran'        => 'Stat Card: Kehadiran Saya',
            'mhs_stat_tugas'            => 'Stat Card: Tugas Saya',
            'mhs_stat_semester'         => 'Stat Card: Status Semester Depan',
            'mhs_stat_nilai'            => 'Stat Card: Nilai Saya',
            'mhs_kehadiran_minggu'      => 'Section: Kehadiran Saya Minggu Ini',
            'mhs_deadline_tugas'        => 'Section: Deadline Tugas Saya',
            'mhs_statistik_nilai'       => 'Section: Statistik Nilai Saya',
            'mhs_quick_access'          => 'Section: Panel Akses Cepat',
        ];
    }
}
