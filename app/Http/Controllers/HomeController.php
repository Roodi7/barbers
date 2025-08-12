<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barber;
use App\Models\Service;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $barbers = Barber::where('status', true)->take(3)->get();
        $services = Service::where('status', true)->take(6)->get();
        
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
        
        return view('home', compact('barbers', 'services', 'settings'));
    }
}
