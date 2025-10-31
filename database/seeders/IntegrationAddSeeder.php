<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IntegrationAddSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payment_methods = [
            [
                'int_name' => 'AnnounceKit',
                'int_image' => 'https://media.licdn.com/dms/image/v2/C4D0BAQHiMkvguB4XmA/company-logo_200_200/company-logo_200_200/0/1630580516549/announcekit_logo?e=2147483647&v=beta&t=p-NZ78DNl3654mcnKFv7RqqUHJglYdS28BJzZLpAIJU',
                'int_desc' => 'Announce your product updates and company news with notification widgets, email notifications and feedback collection',
                'code' => 'announce_kit'
            ],
            [
                'int_name' => 'Crisp',
                'int_image' => 'https://x5h8w2v3.delivery.rocketcdn.me/wp-content/uploads/2022/07/crispchat-logo.png',
                'int_desc' => 'The all-in-one multichannel messaging platform that connects companies & customers',
                'code' => 'crisp'
            ],
            [
                'int_name' => 'Beamer',
                'int_image' => 'https://bulkfollows.in/img/integrations/Beamer.svg',
                'int_desc' => 'Announce updates and get feedback with an in-app notification center, widgets and changelog',
                'code' => 'beamer'
            ],
            [
                'int_name' => 'Facebook chat',
                'int_image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkGpCLEt9PmdMwXSh1YEhv7UVivK9cHlrZ9A&s',
                'int_desc' => 'Support your customers with Facebook Messenger directly from your website.',
                'code' => 'facebook_chat'
            ],
            [
                'int_name' => 'GetButton',
                'int_image' => 'https://bulkfollows.in/img/integrations/Announcekit.svg',
                'int_desc' => 'Takes the website visitors directly to the messaging app on desktop or mobile',
                'code' => 'getbutton'
            ],
            [
                'int_name' => 'Getsitecontrol',
                'int_image' => 'https://images.crunchbase.com/image/upload/c_pad,f_auto,q_auto:eco,dpr_1/zqoapxrpunhy1bhpvfed',
                'int_desc' => 'Build eye-catching popups to increase your panel conversion rates',
                'code' => 'getsitecontrol'
            ],
            [
                'int_name' => 'Google Analytics',
                'int_image' => 'https://images.icon-icons.com/2699/PNG/512/google_analytics_logo_icon_171061.png',
                'int_desc' => 'Statistics & basic analytical tools for search engine optimization (SEO) and marketing purposes',
                'code' => 'google_analytics'
            ],
            [
                'int_name' => 'Google Tag manager',
                'int_image' => 'https://w7.pngwing.com/pngs/191/91/png-transparent-google-tag-manager-hd-logo-thumbnail.png',
                'int_desc' => 'Manage all your website tags without editing code using simple tag management solutions',
                'code' => 'google_tag_manager'
            ],
            [
                'int_name' => 'JivoChat',
                'int_image' => 'https://play-lh.googleusercontent.com/fg_l-PL6ZZ0FtiNMI4AuxiTwc6D5b8SpjdLUjlbnu-56B0Z3n7H0a3p0JLMZQuZbmzA',
                'int_desc' => 'An all-in-one business messenger to talk to customers: live chat, phone, email, and social',
                'code' => 'jivoChat'
            ],
            [
                'int_name' => 'Onesignal',
                'int_image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRRlib9fIhjsmf3A_PxPzvzivnimIpWdG8LwQ&s',
                'int_desc' => 'Leader in customer engagement, powering mobile push, web push, email, in-app messages',
                'code' => 'onesignal'
            ],
            [
                'int_name' => 'Push alert',
                'int_image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTHX01wLe91XPAXtcsfbC0UFW5WMsIdYv2k_A&s',
                'int_desc' => 'Increase reach, revenue, re-target users with Push Notifications on desktop and mobile',
                'code' => 'push_alert'
            ],
            [
                'int_name' => 'Smartsupp',
                'int_image' => 'https://docs.smartsupp.com/assets/img/hero.png',
                'int_desc' => 'A live chat, email inbox and Facebook Messenger in one customer messaging platform',
                'code' => 'smartsupp'
            ],
            [
                'int_name' => 'Telegram button',
                'int_image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRzNkGoPIcO35bLkJmje0jq1TFT46GIiFNMJg&s',
                'int_desc' => 'Set up a button linking to your Telegram channel, bot or support chat.',
                'code' => 'telegram_button'
            ],
            [
                'int_name' => 'Tidio',
                'int_image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQdZTgSh-Ql-89EUd6AyiHWFVcN32plkz0ibg&s',
                'int_desc' => 'Communicator for businesses that keeps live chat, chatbots, Messenger, e-mail in one place',
                'code' => 'tidio'
            ],
            [
                'int_name' => 'Zendesk Chat',
                'int_image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR8jQomxBWrek_s8l1HrEvd9k6ESEd-C3TtGg&s',
                'int_desc' => 'Helps quickly respond to customer inquiries, reduce wait times, and increase sales',
                'code' => 'zendesk_chat'
            ]
        ];

        foreach($payment_methods as $method){
            $already = DB::connection('primary')->table('integrations')->where('int_name', $method['int_name'])->first();
            if($already == null){
                DB::connection('primary')->table('integrations')->insert([
                    'int_name' => $method['int_name'],
                    'int_image' => $method['int_image'],
                    'int_desc' => $method['int_desc'],
                    'code' => $method['code'],
                ]);
            }
        }
    }
}
