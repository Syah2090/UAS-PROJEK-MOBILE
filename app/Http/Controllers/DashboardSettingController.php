<?php

namespace App\Http\Controllers;

use App\Models\DashboardSetting;
use Illuminate\Http\Request;

class DashboardSettingController extends Controller
{
    public function index()
    {
        $settings = DashboardSetting::getAll();
        $defaults = DashboardSetting::getDefaultKeys();

        // Group settings by section
        $staffSettings = [];
        $mahasiswaSettings = [];

        foreach ($defaults as $key => $label) {
            $item = [
                'key'     => $key,
                'label'   => $label,
                'enabled' => $settings[$key] ?? true,
            ];

            if (str_starts_with($key, 'staff_')) {
                $staffSettings[] = $item;
            } else {
                $mahasiswaSettings[] = $item;
            }
        }

        return view('dashboard-settings', compact('staffSettings', 'mahasiswaSettings'));
    }

    public function update(Request $request)
    {
        $defaults = DashboardSetting::getDefaultKeys();

        foreach ($defaults as $key => $label) {
            DashboardSetting::updateOrCreate(
                ['key' => $key],
                ['enabled' => $request->boolean($key)]
            );
        }

        return redirect()->route('dashboard.settings')->with('success', 'Pengaturan dashboard berhasil disimpan.');
    }
}
