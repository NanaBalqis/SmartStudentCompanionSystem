<?php

namespace App\Controllers;

class SupportController extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to access Support Services.');
        }

        $services = [
            [
                'category' => 'University Counselling',
                'icon' => '🎓',
                'name' => 'UiTM Career & Counselling Centre',
                'description' => 'Provides counselling and psychology support for UiTM students.',
                'contact' => 'Counselling Management Unit: 03-5544 3211 | Psychological Management Unit: 03-5544 2379',
                'location' => 'Level 5, Budisiswa Complex, UiTM Shah Alam, 40450 Shah Alam, Selangor',
                'hours' => 'Monday - Friday, 8.00 AM - 5.00 PM',
                'website' => 'https://counselling.uitm.edu.my/'
            ],
            [
                'category' => 'National Mental Health Helpline',
                'icon' => '☎️',
                'name' => 'Talian HEAL 15555',
                'description' => 'Psychosocial support helpline by Malaysia health authorities for individuals facing mental health concerns.',
                'contact' => 'Call: 15555',
                'location' => 'Malaysia',
                'hours' => 'Refer to official service announcement / latest MOH information',
                'website' => 'https://jknselangor.moh.gov.my/htar/en/pengumuman-awam/661-talian-heal-15555'
            ],
            [
                'category' => 'Emotional Support',
                'icon' => '💙',
                'name' => 'Befrienders Kuala Lumpur',
                'description' => 'Provides emotional support for people who feel distressed, lonely, depressed, or suicidal.',
                'contact' => 'Call: 03-7627 2929 | Email: sam@befrienders.org.my',
                'location' => 'Malaysia',
                'hours' => '24 hours',
                'website' => 'https://www.befrienders.org.my/'
            ],
            [
                'category' => 'Community Mental Health Service',
                'icon' => '🏥',
                'name' => 'MENTARI Malaysia',
                'description' => 'Community mental health service under the Ministry of Health Malaysia that supports outreach and reintegration for people with mental health concerns.',
                'contact' => 'Refer to official MENTARI portal for nearest branch/contact',
                'location' => 'Multiple MENTARI centres in Malaysia',
                'hours' => 'Depends on selected MENTARI centre',
                'website' => 'https://mentari.moh.gov.my/'
            ],
            [
                'category' => 'Hospital / Clinic Support',
                'icon' => '🚑',
                'name' => 'Nearest Government Hospital or Health Clinic',
                'description' => 'Students who feel unsafe, overwhelmed, or need immediate professional assessment should go to the nearest hospital or clinic.',
                'contact' => 'Emergency: 999',
                'location' => 'Nearest hospital / clinic',
                'hours' => 'Emergency services available at hospitals',
                'website' => 'https://www.moh.gov.my/'
            ],
            [
                'category' => 'KKM Counselling Directory',
                'icon' => '🏥',
                'name' => 'KKM Psychology Counselling Officers Directory',
                'description' => 'Official directory of psychology counselling officers under Kementerian Kesihatan Malaysia at Klinik Kesihatan and related health offices.',
                'contact' => 'Refer to the official directory to find officers and clinic locations by state.',
                'location' => 'Klinik Kesihatan and health offices across Malaysia',
                'hours' => 'Depends on selected Klinik Kesihatan / health office',
                'website' => 'https://sites.google.com/moh.gov.my/ncemh/direktori/senarai-pegawai-psikologi-kaunseling'
            ],
        ];

        return view('support_services', [
            'services' => $services
        ]);
    }
}