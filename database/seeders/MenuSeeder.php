<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::create([
            'name' => 'Main Menu',
            'slug' => 'main-menu',
            'location' => 'header',
            'is_active' => true,
            'sort_order' => 1,
            'items' => [
                [
                    'label' => 'Home',
                    'url' => '/',
                    'icon' => 'home',
                    'target' => '_self',
                    'sort_order' => 0,
                    'children' => [],
                ],
                [
                    'label' => 'Blog',
                    'url' => '/blog',
                    'icon' => 'article',
                    'target' => '_self',
                    'sort_order' => 1,
                    'children' => [],
                ],
                [
                    'label' => 'About',
                    'url' => '/about-us',
                    'icon' => 'info',
                    'target' => '_self',
                    'sort_order' => 2,
                    'children' => [],
                ],
                [
                    'label' => 'Contact',
                    'url' => '/contact',
                    'icon' => 'mail',
                    'target' => '_self',
                    'sort_order' => 3,
                    'children' => [],
                ],
            ],
        ]);

        Menu::create([
            'name' => 'Footer Menu',
            'slug' => 'footer-menu',
            'location' => 'footer',
            'is_active' => true,
            'sort_order' => 2,
            'items' => [
                [
                    'label' => 'Home',
                    'url' => '/',
                    'icon' => '',
                    'target' => '_self',
                    'sort_order' => 0,
                    'children' => [],
                ],
                [
                    'label' => 'Blog',
                    'url' => '/blog',
                    'icon' => '',
                    'target' => '_self',
                    'sort_order' => 1,
                    'children' => [],
                ],
                [
                    'label' => 'About Us',
                    'url' => '/about-us',
                    'icon' => '',
                    'target' => '_self',
                    'sort_order' => 2,
                    'children' => [],
                ],
                [
                    'label' => 'Contact',
                    'url' => '/contact',
                    'icon' => '',
                    'target' => '_self',
                    'sort_order' => 3,
                    'children' => [],
                ],
            ],
        ]);
    }
}