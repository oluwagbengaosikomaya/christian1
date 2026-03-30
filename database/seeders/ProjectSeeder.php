<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Clean Water Initiative - Rural Africa',
                'description' => 'Providing access to clean and safe drinking water for rural communities in Africa. This project aims to build sustainable water wells and sanitation facilities in remote villages where access to clean water is limited. We work with local communities to ensure long-term maintenance and sustainability of water sources. The project includes training local residents on water management, hygiene practices, and well maintenance. Through this initiative, we aim to reduce waterborne diseases and improve the overall health and quality of life for thousands of families.',
                'amount' => 500000,
                'location' => 'Kenya, Tanzania, Uganda',
                'manager' => 'Dr. Sarah Johnson',
                'cover_picture' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Education for All - School Building Program',
                'description' => 'Building schools and providing educational resources for underprivileged children in developing countries. This comprehensive program focuses on constructing modern, safe school buildings equipped with proper facilities including classrooms, libraries, computer labs, and playgrounds. We also provide teacher training, educational materials, and scholarship programs for deserving students. The project emphasizes quality education that empowers children to break the cycle of poverty and build better futures for themselves and their communities.',
                'amount' => 750000,
                'location' => 'Nigeria, Ghana, Senegal',
                'manager' => 'Prof. Michael Okonkwo',
                'cover_picture' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Healthcare Access - Mobile Clinics',
                'description' => 'Deploying mobile medical clinics to reach remote communities with limited healthcare access. Our mobile clinics are fully equipped with modern medical equipment and staffed by qualified healthcare professionals including doctors, nurses, and pharmacists. We provide free medical consultations, vaccinations, maternal health services, and treatment for common diseases. The project also includes health education programs focusing on preventive care, nutrition, and disease prevention. Each mobile clinic serves multiple villages on a rotating schedule, ensuring regular healthcare access for thousands of people.',
                'amount' => 1000000,
                'location' => 'India, Bangladesh, Nepal',
                'manager' => 'Dr. Priya Sharma',
                'cover_picture' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Food Security - Agricultural Training',
                'description' => 'Training farmers in sustainable agricultural practices to improve food security and income. This project provides comprehensive training in modern farming techniques, crop rotation, organic farming, pest management, and post-harvest handling. We supply farmers with quality seeds, tools, and equipment to boost productivity. The program includes establishing demonstration farms, organizing farmer cooperatives, and connecting farmers to markets. By improving agricultural yields and practices, we help families achieve food security and generate sustainable income.',
                'amount' => 350000,
                'location' => 'Ethiopia, Somalia, South Sudan',
                'manager' => 'John Kamau',
                'cover_picture' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Women Empowerment - Skills Training',
                'description' => 'Providing vocational training and microfinance support for women entrepreneurs. This empowerment program offers training in various skills including tailoring, hairdressing, baking, crafts, and small business management. We provide startup capital through microloans, business mentorship, and market linkages. The project includes literacy classes, financial management training, and leadership development. By empowering women economically, we help them gain independence, support their families, and contribute to community development.',
                'amount' => 250000,
                'location' => 'Pakistan, Afghanistan, Bangladesh',
                'manager' => 'Fatima Ahmed',
                'cover_picture' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Emergency Relief - Disaster Response',
                'description' => 'Rapid response team providing emergency aid to disaster-affected communities worldwide. Our emergency relief program provides immediate assistance including food, water, shelter, medical care, and essential supplies to communities affected by natural disasters, conflicts, or humanitarian crises. We maintain pre-positioned emergency supplies and trained response teams ready for rapid deployment. The program also includes psychosocial support, family reunification services, and early recovery assistance to help communities rebuild their lives.',
                'amount' => 2000000,
                'location' => 'Global Response',
                'manager' => 'David Martinez',
                'cover_picture' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Child Protection - Safe Spaces',
                'description' => 'Creating safe spaces and support systems for vulnerable children in conflict zones. This project establishes child-friendly spaces where children can play, learn, and receive psychosocial support in safe environments. We provide education, recreational activities, counseling, and protection services. The program includes family tracing and reunification, case management for at-risk children, and community awareness on child rights and protection. We work to ensure every child grows up in a safe, nurturing environment.',
                'amount' => 450000,
                'location' => 'Syria, Yemen, Myanmar',
                'manager' => 'Lisa Chen',
                'cover_picture' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Renewable Energy - Solar Power',
                'description' => 'Installing solar power systems in off-grid communities to provide sustainable electricity. This innovative project brings clean, renewable energy to remote communities without access to the electrical grid. We install solar panels, batteries, and distribution systems to power homes, schools, health centers, and community facilities. The project includes training local technicians for maintenance and repair, creating green jobs in the community. Access to electricity enables children to study at night, health facilities to operate effectively, and businesses to thrive.',
                'amount' => 800000,
                'location' => 'Rural Philippines, Indonesia, Cambodia',
                'manager' => 'Robert Santos',
                'cover_picture' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Livelihood Support - Fishing Communities',
                'description' => 'Supporting coastal fishing communities with equipment, training, and market access. This project provides fishing communities with modern equipment, boats, nets, and safety gear. We offer training in sustainable fishing practices, fish processing, preservation, and value addition. The program includes establishing fish markets, cold storage facilities, and connecting fishermen to buyers. We also provide alternative livelihood options during closed fishing seasons and promote environmental conservation of marine resources.',
                'amount' => 400000,
                'location' => 'Coastal West Africa',
                'manager' => 'Emmanuel Mensah',
                'cover_picture' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mental Health - Community Support',
                'description' => 'Establishing community-based mental health support services in underserved areas. This groundbreaking project addresses the often-overlooked mental health needs of communities facing poverty, trauma, and stress. We train community health workers in basic counseling and mental health first aid, establish support groups, and provide access to professional mental health services. The program includes awareness campaigns to reduce stigma, stress management workshops, and crisis intervention services. Mental health is essential for overall wellbeing and community development.',
                'amount' => 300000,
                'location' => 'Haiti, Honduras, Guatemala',
                'manager' => 'Dr. Maria Rodriguez',
                'cover_picture' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Youth Development - Leadership Program',
                'description' => 'Mentoring and training young leaders to drive positive change in their communities. This comprehensive youth program provides leadership training, life skills education, career guidance, and mentorship opportunities. We organize youth forums, community service projects, and entrepreneurship training. The program includes scholarships for higher education, internship placements, and networking opportunities. By investing in youth, we build the next generation of leaders who will continue the work of community development and social change.',
                'amount' => 350000,
                'location' => 'South Africa, Zimbabwe, Zambia',
                'manager' => 'Nelson Mandela Jr.',
                'cover_picture' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Elderly Care - Support Services',
                'description' => 'Providing care and support services for elderly people living in poverty. This compassionate project ensures that elderly community members receive the care and dignity they deserve. We provide home-based care, medical support, nutritious meals, and social activities. The program includes regular health check-ups, medication assistance, and mobility aids. We also organize intergenerational activities that connect elderly people with youth, preserving cultural knowledge and reducing isolation. Every elderly person deserves to age with dignity and care.',
                'amount' => 200000,
                'location' => 'Rural China, Vietnam, Thailand',
                'manager' => 'Wei Zhang',
                'cover_picture' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }

        $this->command->info('✅ 12 projects created successfully!');
    }
}
