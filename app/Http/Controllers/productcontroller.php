<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [

            [
                "id" => 1,
                "title" => "Laravel for Beginners",
                "author" => "John Doe",
                "price" => 25,
                "image" => "https://picsum.photos/200?1"
            ],

            [
                "id" => 2,
                "title" => "PHP Master Guide",
                "author" => "Jane Smith",
                "price" => 30,
                "image" => "https://picsum.photos/200?2"
            ],

            [
                "id" => 3,
                "title" => "Web Design Basics",
                "author" => "David Lee",
                "price" => 20,
                "image" => "https://picsum.photos/200?3"
            ],

            [
                "id" => 4,
                "title" => "JavaScript Essentials",
                "author" => "Michael Kim",
                "price" => 28,
                "image" => "https://picsum.photos/200?4"
            ],

            [
                "id" => 5,
                "title" => "Python Programming",
                "author" => "Sophia Brown",
                "price" => 35,
                "image" => "https://picsum.photos/200?5"
            ],

            [
                "id" => 6,
                "title" => "Database Design",
                "author" => "Chris Evans",
                "price" => 27,
                "image" => "https://picsum.photos/200?6"
            ],

            [
                "id" => 7,
                "title" => "Cybersecurity Basics",
                "author" => "Robert Fox",
                "price" => 40,
                "image" => "https://picsum.photos/200?7"
            ],

            [
                "id" => 8,
                "title" => "Machine Learning Intro",
                "author" => "Emma Watson",
                "price" => 45,
                "image" => "https://picsum.photos/200?8"
            ],

            [
                "id" => 9,
                "title" => "UI UX Design",
                "author" => "Lisa Taylor",
                "price" => 22,
                "image" => "https://picsum.photos/200?9"
            ],

            [
                "id" => 10,
                "title" => "Advanced Laravel",
                "author" => "Daniel Scott",
                "price" => 50,
                "image" => "https://picsum.photos/200?10"
            ]

        ];

        return view('product', compact('products'));
    }
}