<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}

    public function edit(): View
    {
        $setting = SiteSetting::firstOrFail();

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $setting = SiteSetting::firstOrFail();

        $data = $request->validate([
            'institution_name' => ['required', 'string', 'max:180'],
            'short_name' => ['required', 'string', 'max:30'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['required', 'string', 'max:220'],
            'hero_subtitle' => ['nullable', 'string'],
            'hero_image' => ['nullable', 'image', 'max:2048'],
            'rector_name' => ['required', 'string', 'max:150'],
            'rector_title' => ['required', 'string', 'max:150'],
            'rector_photo' => ['nullable', 'image', 'max:2048'],
            'welcome_message' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'address' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        if ($request->hasFile('hero_image')) {
            $this->media->delete($setting->hero_image);
            $data['hero_image'] = $this->media->store($request->file('hero_image'), 'settings');
        }

        if ($request->hasFile('rector_photo')) {
            $this->media->delete($setting->rector_photo);
            $data['rector_photo'] = $this->media->store($request->file('rector_photo'), 'settings');
        }

        $setting->update($data);

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan profil kampus berhasil diperbarui.');
    }
}
