<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            [
                'name' => 'Sarah Mitchell',
                'email' => 'sarah.mitchell@email.com',
                'subject' => 'Product Inquiry',
                'message' => 'Hello, I would like to know more about your wireless headphones. What is the warranty period and do you offer international shipping?',
            ],
            [
                'name' => 'Michael Chen',
                'email' => 'm.chen@company.com',
                'subject' => 'Order Status',
                'message' => 'I placed an order last week (ORD-123456) and haven\'t received any shipping confirmation yet. Could you please check the status?',
            ],
            [
                'name' => 'Emily Johnson',
                'email' => 'emily.j@gmail.com',
                'subject' => 'Return Request',
                'message' => 'I need to return a product I purchased. The item arrived damaged and I would like to request a full refund or replacement.',
            ],
            [
                'name' => 'David Williams',
                'email' => 'd.williams@business.org',
                'subject' => 'Wholesale Inquiry',
                'message' => 'We are interested in bulk purchasing your products for our retail stores. Please send us your wholesale catalog and pricing.',
            ],
            [
                'name' => 'Lisa Anderson',
                'email' => 'lisa.anderson@mail.com',
                'subject' => 'Technical Support',
                'message' => 'I purchased a smart watch and having trouble syncing it with my phone. The app keeps crashing. Can you help?',
            ],
        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }

        $this->command->info('Contacts seeded successfully.');
    }
}