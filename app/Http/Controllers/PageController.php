<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function menu()
    {
        $menuItems = [
            'Coffee & Espresso' => [
                ['name' => 'Cappuccino', 'description' => 'Rich espresso with steamed milk and velvety foam', 'price' => '$4.50'],
                ['name' => 'Latte', 'description' => 'Smooth espresso with steamed milk and light foam', 'price' => '$4.75'],
                ['name' => 'Americano', 'description' => 'Bold espresso with hot water', 'price' => '$3.50'],
                ['name' => 'Espresso', 'description' => 'Pure, concentrated coffee perfection', 'price' => '$2.75'],
                ['name' => 'Mocha', 'description' => 'Espresso with chocolate and steamed milk', 'price' => '$5.25'],
                ['name' => 'Macchiato', 'description' => 'Espresso marked with foamed milk', 'price' => '$3.75'],
            ],
            'Pastries' => [
                ['name' => 'Butter Croissant', 'description' => 'Flaky, buttery French pastry', 'price' => '$4.25'],
                ['name' => 'Almond Croissant', 'description' => 'Croissant filled with almond cream', 'price' => '$5.50'],
                ['name' => 'Blueberry Muffin', 'description' => 'Fresh baked with plump blueberries', 'price' => '$4.00'],
                ['name' => 'Chocolate Scone', 'description' => 'Rich chocolate chip scone', 'price' => '$4.50'],
                ['name' => 'Apple Tart', 'description' => 'Classic French apple tart', 'price' => '$6.00'],
                ['name' => 'Cinnamon Roll', 'description' => 'Warm, gooey cinnamon perfection', 'price' => '$5.25'],
            ],
            'Breakfast' => [
                ['name' => 'Avocado Toast', 'description' => 'Smashed avocado on artisan sourdough', 'price' => '$9.50'],
                ['name' => 'Eggs Benedict', 'description' => 'Poached eggs with hollandaise sauce', 'price' => '$12.00'],
                ['name' => 'French Toast', 'description' => 'Brioche with maple syrup and berries', 'price' => '$10.50'],
                ['name' => 'Breakfast Burrito', 'description' => 'Eggs, cheese, and vegetables wrapped', 'price' => '$11.00'],
                ['name' => 'Yogurt Parfait', 'description' => 'Greek yogurt with granola and fresh fruit', 'price' => '$7.50'],
            ],
            'Lunch' => [
                ['name' => 'Caprese Sandwich', 'description' => 'Fresh mozzarella, tomato, and basil', 'price' => '$10.50'],
                ['name' => 'Chicken Caesar Salad', 'description' => 'Grilled chicken with romaine and parmesan', 'price' => '$11.50'],
                ['name' => 'Tomato Basil Soup', 'description' => 'Creamy tomato soup with fresh basil', 'price' => '$8.00'],
                ['name' => 'Turkey Club', 'description' => 'Triple-decker with turkey, bacon, and avocado', 'price' => '$12.50'],
                ['name' => 'Quinoa Bowl', 'description' => 'Roasted vegetables with quinoa and tahini', 'price' => '$11.00'],
            ],
        ];

        return view('pages.menu', compact('menuItems'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function location()
    {
        return view('pages.location');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
