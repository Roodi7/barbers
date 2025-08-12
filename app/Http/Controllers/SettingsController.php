<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'site_name' => Setting::get('site_name', 'Elite Cuts'),
            'site_description' => Setting::get('site_description', 'Premium Barbershop Experience'),
            'phone' => Setting::get('phone', '(555) 123-CUTS'),
            'email' => Setting::get('email', 'hello@elitecuts.com'),
            'address' => Setting::get('address', '123 Elite Street, Downtown, NY 10001'),
            'facebook' => Setting::get('facebook', ''),
            'instagram' => Setting::get('instagram', ''),
            'twitter' => Setting::get('twitter', ''),
            'working_hours' => Setting::get('working_hours', 'Mon-Fri: 9AM-8PM, Sat: 8AM-7PM, Sun: 10AM-5PM'),
            'hero_image' => Setting::get('hero_image', ''),
            'gallery_images' => json_decode(Setting::get('gallery_images', '[]'), true),
            'show_gallery' => Setting::get('show_gallery', true),
            'booking_enabled' => Setting::get('booking_enabled', true),
            'about_text' => Setting::get('about_text', 'Where tradition meets innovation. Experience the finest cuts, premium grooming, and unmatched service.')
        ];
        
        return view('settings.index', compact('settings'));
    }
    
    public function update(Request $request)
    {
        $settings = $request->except('_token', '_method', 'hero_image_file', 'gallery_images');
        
        // Handle checkboxes (they don't get sent if unchecked)
        $settings['show_gallery'] = $request->has('show_gallery') ? 1 : 0;
        $settings['booking_enabled'] = $request->has('booking_enabled') ? 1 : 0;
        
        // Handle hero image upload
        if ($request->hasFile('hero_image_file')) {
            $heroImage = $request->file('hero_image_file');
            $heroImageName = time() . '_hero.' . $heroImage->getClientOriginalExtension();
            $heroImage->move(public_path('uploads'), $heroImageName);
            Setting::set('hero_image', '/uploads/' . $heroImageName);
        }
        
        // Handle gallery images upload
        if ($request->hasFile('gallery_images')) {
            $galleryImages = json_decode(Setting::get('gallery_images', '[]'), true);
            foreach ($request->file('gallery_images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/gallery'), $imageName);
                $galleryImages[] = '/uploads/gallery/' . $imageName;
            }
            Setting::set('gallery_images', json_encode($galleryImages));
        }
        
        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
        
        return redirect()->route('settings.index')->with('success', 'Settings updated successfully!');
    }
    
    public function deleteGalleryImage(Request $request)
    {
        $galleryImages = json_decode(Setting::get('gallery_images', '[]'), true);
        $imageToDelete = $request->image;
        
        if (($key = array_search($imageToDelete, $galleryImages)) !== false) {
            unset($galleryImages[$key]);
            $galleryImages = array_values($galleryImages);
            Setting::set('gallery_images', json_encode($galleryImages));
            
            // Delete physical file
            if (file_exists(public_path($imageToDelete))) {
                unlink(public_path($imageToDelete));
            }
        }
        
        return response()->json(['success' => true]);
    }
}
