<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\ContentType;
use App\Models\ContentEntry;
use App\Models\CustomField;

class HomepageSeeder extends Seeder
{
    public function run()
    {
        $pageContentType = ContentType::where('slug', 'page')->first();
        if (!$pageContentType) {
            $this->command->error('Page content type not found.');
            return;
        }

        $pageBuilderField = CustomField::where('name', 'page_builder')
            ->where('content_type_id', $pageContentType->id)
            ->first();

        if (!$pageBuilderField) {
            $this->command->error('Page Builder field not found.');
            return;
        }

        // Create Homepage entry
        $homepage = ContentEntry::firstOrCreate(
            ['slug' => 'homepage'],
            [
                'content_type_id' => $pageContentType->id,
                'title' => 'Homepage',
                'content' => '',
                'excerpt' => 'Welcome to our website',
                'status' => 'published',
                'published_at' => now(),
                'menu_order' => 0,
            ]
        );

        // Page Builder sections data
        $pageBuilderData = [
            // 1. Slider
            [
                '_layout' => 'slider',
                'autoplay' => '1',
                'dots' => '1',
                'slides' => json_encode([
                    [
                        'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1200',
                        'title' => 'Welcome to Our Platform',
                        'description' => 'Build amazing digital experiences with our powerful CMS tools.',
                        'button_text' => 'Get Started',
                        'button_url' => '/get-started',
                    ],
                    [
                        'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1200',
                        'title' => 'Manage Your Content',
                        'description' => 'Easy-to-use content management for teams of any size.',
                        'button_text' => 'Learn More',
                        'button_url' => '/about',
                    ],
                    [
                        'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=1200',
                        'title' => 'Scale With Confidence',
                        'description' => 'Enterprise-grade solutions that grow with your business.',
                        'button_text' => 'View Plans',
                        'button_url' => '/pricing',
                    ],
                ]),
            ],

            // 2. Image Left/Right (left)
            [
                '_layout' => 'image_left_right',
                'image' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?w=800',
                'title' => 'Powerful Content Management',
                'description' => 'Our platform provides everything you need to create, manage, and publish content effortlessly. With flexible page builders and custom fields, you have full control over your website\'s content architecture.',
                'position' => 'left',
                'button_text' => 'Explore Features',
                'button_url' => '/features',
            ],

            // 3. Image Left/Right (right)
            [
                '_layout' => 'image_left_right',
                'image' => 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=800',
                'title' => 'Built for Teams',
                'description' => 'Collaborate seamlessly with role-based access control, content workflows, and real-time editing. Empower your entire team to contribute to your digital presence.',
                'position' => 'right',
                'button_text' => 'Start Collaborating',
                'button_url' => '/signup',
            ],

            // 4. CTA
            [
                '_layout' => 'cta',
                'title' => 'Ready to Get Started?',
                'description' => 'Join thousands of teams already using our platform to build amazing websites. Start your free trial today — no credit card required.',
                'button_text' => 'Start Free Trial',
                'button_url' => '/signup',
                'background_color' => '#2563eb',
            ],

            // 5. Footer
            [
                '_layout' => 'footer',
                'company_name' => 'Your Company',
                'description' => 'Building the future of content management. We help teams create and manage digital experiences at scale.',
                'email' => 'hello@yourcompany.com',
                'phone' => '+1 (555) 123-4567',
                'address' => '123 Business Street, Suite 100, San Francisco, CA 94105',
                'copyright' => '© ' . date('Y') . ' Your Company. All rights reserved.',
                'facebook' => 'https://facebook.com/yourcompany',
                'instagram' => 'https://instagram.com/yourcompany',
                'twitter' => 'https://twitter.com/yourcompany',
            ],
        ];

        // Save meta directly via DB to avoid model mutator issues
        $existing = DB::table('content_meta')
            ->where('content_entry_id', $homepage->id)
            ->where('custom_field_id', $pageBuilderField->id)
            ->first();

        if ($existing) {
            DB::table('content_meta')
                ->where('id', $existing->id)
                ->update([
                    'value' => json_encode($pageBuilderData),
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('content_meta')->insert([
                'content_entry_id' => $homepage->id,
                'custom_field_id' => $pageBuilderField->id,
                'value' => json_encode($pageBuilderData),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Homepage created with ' . count($pageBuilderData) . ' sections: Slider, Image Left/Right (x2), CTA, Footer');
    }
}