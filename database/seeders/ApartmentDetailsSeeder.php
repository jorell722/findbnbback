<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ApartmentDetail;

class ApartmentDetailsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ApartmentDetail::create([
            'id' => 1,
            'apartments_id' => 1,
            'description' => 'A beautiful apartment located in the heart of the city with stunning views.',
            'amenities' => 'Pool, Gym, Wi-Fi',
            'image_url_1' => 'public/pexels-jonathanborba-5570224.jpg',
            'image_url_2' => 'public/pexels-lisa-anna-901356985-19878518.jpg',
            'image_url_3' => 'public/pexels-mographe-19239905.jpg'
        ]);
        ApartmentDetail::create([
            'id' => 2,
            'apartments_id' => 2,
            'description' => 'A modern apartment with all the latest amenities and a great location.',
            'amenities' => 'Parking, Air Conditioning, Wi-Fi',
            'image_url_1' => 'public/pexels-the-7-hotel-lisbon-1817831-10890710.jpg',
            'image_url_2' => 'public/pexels-rdne-6004128.jpg',
            'image_url_3' => 'public/pexels-robert-gutierrez-415021055-15034529.jpg'
        ]);
        ApartmentDetail::create([
            'id' => 3,
            'apartments_id' => 3,
            'description' => 'A cozy apartment perfect for couples, with a romantic ambiance.',
            'amenities' => 'Wi-Fi, Kitchen, Balcony',
            'image_url_1' => 'public/pexels-brett-sayles-33624512.jpg',
            'image_url_2' => 'public/pexels-ekrulila-19050708.jpg',
            'image_url_3' => 'public/pexels-falling4utah-2724749.jpg'
        ]);
        ApartmentDetail::create([
            'id' => 4,
            'apartments_id' => 4,
            'description' => 'A spacious apartment ideal for families, with a large living area.',
            'amenities' => 'Garden, Garage, Wi-Fi',
            'image_url_1' => 'public/pexels-heyho-5998120.jpg',
            'image_url_2' => 'public/pexels-heyho-6527069.jpg',
            'image_url_3' => 'public/pexels-heyho-6585598.jpg'
        ]);
        ApartmentDetail::create([
            'id' => 5,
            'apartments_id' => 5,
            'description' => 'A luxurious apartment with top-notch amenities and a stunning view.',
            'amenities' => 'Pool, Spa, Gym',
            'image_url_1' => 'public/pexels-heyho-5998120.jpg',
            'image_url_2' => 'public/pexels-heyho-6527069.jpg',
            'image_url_3' => 'public/pexels-heyho-6585598.jpg'
        ]);
        ApartmentDetail::create([
            'id' => 6,
            'apartments_id' => 6,
            'description' => 'A stylish apartment with modern decor and a vibrant atmosphere.',
            'amenities' => 'Wi-Fi, Smart TV, Coffee Maker',
            'image_url_1' => 'public/pexels-heyho-7511693.jpg',
            'image_url_2' => 'public/pexels-heyho-7511694.jpg',
            'image_url_3' => 'public/pexels-heyho-8146148.jpg'
        ]);
    }
}
