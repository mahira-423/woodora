<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $featuredProducts = [
            [
                'id' => 1,
                'name' => 'Oak Dining Table',
                'price' => 599.99,
                'image' => 'https://www.bentleydesigns.com/images/products/large/4043_22814.jpg',
                'description' => 'Handcrafted solid oak dining table with elegant design.'
            ],
            [
                'id' => 2,
                'name' => 'Leather Armchair',
                'price' => 349.99,
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRJ-V8HqH8DM-Gufkd2LBvKBKvCyukzdq941g&s',
                'description' => 'Comfortable leather armchair with wooden legs.'
            ],
            [
                'id' => 3,
                'name' => 'Walnut Bookshelf',
                'price' => 449.99,
                'image' => 'https://image.made-in-china.com/202f0j00OluGSDBJAfqP/America-Style-Modern-Square-Walnut-Bookshelf-Corner-Bookshelf.webp',
                'description' => 'Elegant walnut bookshelf with multiple compartments.'
            ]
        ];

        return view('pages.home', compact('featuredProducts'));
    }

    public function products(Request $request)
    {
        $allProducts = [
            // Dining Room Category - EXACT CUSTOM IMAGES
            [
                'id' => 1,
                'name' => 'Oak Dining Table',
                'price' => 599.99,
                'image' => 'https://www.bentleydesigns.com/images/products/large/4043_22814.jpg',
                'description' => 'Handcrafted solid oak dining table with elegant design. Perfect for family gatherings and dinner parties.',
                'category' => 'Dining Room',
                'features' => ['Solid Oak Wood', 'Seats 6-8 People', 'Natural Finish']
            ],
            [
                'id' => 2,
                'name' => 'Dining Chairs Set',
                'price' => 399.99,
                'image' => 'https://www.weltew.pk/cdn/shop/products/floraya_789914ec-558a-455b-aa76-b4d41fa42944.jpg?v=1623931049',
                'description' => 'Set of 4 modern dining chairs with comfortable cushioning. Perfect match for any dining table.',
                'category' => 'Dining Room',
                'features' => ['Set of 4', 'Comfortable Cushion', 'Modern Style']
            ],
            [
                'id' => 3,
                'name' => 'Bar Stools Set',
                'price' => 279.99,
                'image' => 'https://theruralgallery.pk/cdn/shop/files/WhatsAppImage2023-05-06at19.03.16.jpg?v=1683382219',
                'description' => 'Set of 2 modern bar stools. Perfect for kitchen islands and breakfast bars.',
                'category' => 'Dining Room',
                'features' => ['Set of 2', 'Adjustable Height', 'Modern Style']
            ],

            // Living Room Category - EXACT MATCHES
            [
                'id' => 4,
                'name' => 'Leather Armchair',
                'price' => 349.99,
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRJ-V8HqH8DM-Gufkd2LBvKBKvCyukzdq941g&s',
                'description' => 'Comfortable leather armchair with wooden legs. Ideal for reading corners and living rooms.',
                'category' => 'Living Room',
                'features' => ['Genuine Leather', 'Solid Wood Frame', 'High Comfort']
            ],
            [
                'id' => 5,
                'name' => 'Sofa Set',
                'price' => 1299.99,
                'image' => 'https://images.unsplash.com/photo-1540574163026-643ea20ade25?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1740&q=80',
                'description' => '3-seater sofa set with comfortable cushions and modern design. Perfect for family living room.',
                'category' => 'Living Room',
                'features' => ['3-Seater', 'Premium Fabric', 'Comfortable']
            ],
            [
                'id' => 6,
                'name' => 'Coffee Table',
                'price' => 299.99,
                'image' => 'https://finewoods.pk/wp-content/uploads/2024/07/1000114341.jpg',
                'description' => 'Modern coffee table with glass top and wooden legs. Perfect centerpiece for your living room.',
                'category' => 'Living Room',
                'features' => ['Tempered Glass', 'Wooden Legs', 'Modern Design']
            ],
            [
                'id' => 7,
                'name' => 'TV Stand',
                'price' => 379.99,
                'image' => 'https://m.media-amazon.com/images/I/81dQm-u5Z+L.jpg',
                'description' => 'Modern TV stand with storage shelves and cable management.',
                'category' => 'Living Room',
                'features' => ['Cable Management', 'Multiple Shelves', 'Modern Design']
            ],

            // Bedroom Category - EXACT MATCHES
            [
                'id' => 8,
                'name' => 'King Size Bed',
                'price' => 899.99,
                'image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1740&q=80',
                'description' => 'Solid wood king size bed with storage drawers. Provides ample space and storage solution.',
                'category' => 'Bedroom',
                'features' => ['Solid Wood', 'Storage Drawers', 'King Size']
            ],
            [
                'id' => 9,
                'name' => 'Wardrobe Cabinet',
                'price' => 799.99,
                'image' => 'https://paktameer.com/wp-content/uploads/2025/05/HoschtonArmoire-4-500x500.jpg',
                'description' => 'Large wardrobe cabinet with mirror and multiple compartments. Organized storage solution.',
                'category' => 'Bedroom',
                'features' => ['Full-length Mirror', 'Multiple Shelves', 'Spacious']
            ],
            [
                'id' => 10,
                'name' => 'Night Stand',
                'price' => 149.99,
                'image' => 'https://www.nilkamalhomes.com/cdn/shop/files/ALBURYNIGHTSTAND.jpg?v=1710303381&width=1214',
                'description' => 'Bedside night stand with drawer. Convenient storage for bedtime essentials.',
                'category' => 'Bedroom',
                'features' => ['Single Drawer', 'Compact', 'Bedside Design']
            ],
            [
                'id' => 11,
                'name' => 'Dresser',
                'price' => 599.99,
                'image' => 'https://habitt.com/cdn/shop/files/HENDRICK.jpg?v=1758113118',
                'description' => '6-drawer dresser with mirror. Perfect for bedroom organization.',
                'category' => 'Bedroom',
                'features' => ['6 Drawers', 'Includes Mirror', 'Spacious']
            ],

            // Office Category - EXACT MATCHES
            [
                'id' => 12,
                'name' => 'Office Desk',
                'price' => 499.99,
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSpQW8bk1sj3RVUWp9OMEfCmaYrX7j_2Ve6sg&s',
                'description' => 'Spacious office desk with cable management. Ergonomic design for comfortable working.',
                'category' => 'Office',
                'features' => ['Cable Management', 'Spacious', 'Ergonomic']
            ],
            [
                'id' => 13,
                'name' => 'Study Table',
                'price' => 249.99,
                'image' => 'https://apricot.com.pk/cdn/shop/files/Nordic-Modern-Computer-Study-Table-White-Apricot-4386.jpg?v=1727601501',
                'description' => 'Compact study table with bookshelf. Ideal for students and home offices.',
                'category' => 'Office',
                'features' => ['Compact Design', 'Built-in Bookshelf', 'Study Lamp Included']
            ],
            [
                'id' => 14,
                'name' => 'Walnut Bookshelf',
                'price' => 449.99,
                'image' => 'https://image.made-in-china.com/202f0j00OluGSDBJAfqP/America-Style-Modern-Square-Walnut-Bookshelf-Corner-Bookshelf.webp',
                'description' => 'Elegant walnut bookshelf with multiple compartments. Great for organizing books and decor items.',
                'category' => 'Office',
                'features' => ['Solid Walnut', '6 Shelves', 'Adjustable Height']
            ],
            [
                'id' => 15,
                'name' => 'Office Chair',
                'price' => 199.99,
                'image' => 'https://interwood.pk/cdn/shop/files/fg050000905_6c48aae8-51fa-4da4-90b7-9994eaf34ce2.jpg?v=1757335291',
                'description' => 'Ergonomic office chair with lumbar support and adjustable height.',
                'category' => 'Office',
                'features' => ['Ergonomic Design', 'Lumbar Support', 'Adjustable Height']
            ]
        ];

        $categories = ['All Categories', 'Living Room', 'Bedroom', 'Dining Room', 'Office'];

        // Search functionality
        $search = $request->get('search');
        $category = $request->get('category', 'All Categories');

        $filteredProducts = collect($allProducts);

        if ($search) {
            $filteredProducts = $filteredProducts->filter(function ($product) use ($search) {
                return stripos($product['name'], $search) !== false || 
                       stripos($product['description'], $search) !== false;
            });
        }

        if ($category !== 'All Categories') {
            $filteredProducts = $filteredProducts->where('category', $category);
        }

        return view('pages.products', compact('filteredProducts', 'categories', 'search', 'category'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
}