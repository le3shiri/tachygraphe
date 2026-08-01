<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }

    public function update(Request $request)
    {
        $keys = [
            // Global
            'site_name', 'logo_height', 'meta_title', 'meta_description',
            'nav_rdv_text',
            'footer_about', 'footer_copyright',
            'social_facebook', 'social_linkedin',
            // Contact Info
            'contact_email', 'contact_phone', 'contact_whatsapp',
            'contact_address', 'contact_hours', 'contact_map_iframe',
            // Home Hero
            'hero_badge', 'hero_title', 'hero_title_highlight', 'hero_description',
            // Home Services Section
            'services_badge', 'services_title', 'services_desc',
            // Home Why Us
            'why_badge', 'why_title', 'why_desc',
            'why_item1_title', 'why_item1_desc',
            'why_item2_title', 'why_item2_desc',
            'why_item3_title', 'why_item3_desc',
            'why_item4_title', 'why_item4_desc',
            'why_stat1_num', 'why_stat1_label',
            'why_stat2_num', 'why_stat2_label',
            'why_stat3_num', 'why_stat3_label',
            'why_stat4_num', 'why_stat4_label',
            'why_iso_title', 'why_iso_sub', 'why_iso_desc',
            // Home CTA
            'cta_title', 'cta_desc', 'cta_btn_text',
            // About Page
            'about_hero_badge', 'about_hero_title', 'about_hero_desc',
            'about_mission_badge', 'about_mission_title',
            'about_mission_text1', 'about_mission_text2',
            'about_values_title',
            'about_value1', 'about_value2', 'about_value3',
            'about_value4', 'about_value5', 'about_value6',
            'about_cta_title', 'about_cta_desc', 'about_cta_btn',
            // Services Page
            'services_hero_badge', 'services_hero_title', 'services_hero_desc',
            'services_cta_title', 'services_cta_desc', 'services_cta_btn',
            // ISO 17020 Page
            'iso_hero_title', 'iso_hero_desc',
            'iso_badge', 'iso_section_title', 'iso_body_text',
            'iso_point1', 'iso_point2', 'iso_point3',
            'iso_point4', 'iso_point5', 'iso_point6',
            // Contact Page
            'contact_hero_badge', 'contact_hero_title', 'contact_hero_desc',
            'contact_card_title', 'contact_card_subtitle',
            'contact_form_title', 'contact_form_subtitle',
            // Appointment Page
            'appt_hero_badge', 'appt_hero_title', 'appt_hero_desc',
            'appt_form_title', 'appt_form_subtitle',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }

        // Handle logo file upload
        if ($request->hasFile('site_logo')) {
            $request->validate([
                'site_logo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $file = $request->file('site_logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('branding', $filename, 'public');
            
            // Set the logo setting value to the storage URL path
            Setting::set('site_logo', 'storage/' . $path);
        }

        return redirect()->back()->with('success', 'Paramètres mis à jour avec succès.');
    }
}
