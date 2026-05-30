<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $profile = CompanyProfile::firstOrCreate([], [
            'name' => 'CV Anugerah Sukses Sejahtera',
            'brand_name' => 'Bengkel Seal Surabaya',
        ]);

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'brand_name' => ['nullable', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'maps_url' => ['nullable', 'url', 'max:500'],
            'business_hours' => ['nullable', 'string', 'max:200'],
            'founded_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ]);

        CompanyProfile::first()->update($data);

        return back()->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
