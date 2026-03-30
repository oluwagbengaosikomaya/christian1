<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Transforming Lives Through Clean Water: A Success Story from Kenya',
                'description' => 'In the heart of rural Kenya, a small village called Makueni has experienced a remarkable transformation. For decades, women and children walked miles every day to fetch water from contaminated sources, leading to widespread waterborne diseases and lost opportunities for education and economic activities.

Through our Clean Water Initiative, we installed a solar-powered borehole that now provides clean, safe water to over 2,000 people. The impact has been profound: school attendance has increased by 60% as children no longer spend hours fetching water, cases of waterborne diseases have dropped by 80%, and women have started small businesses with the time they\'ve saved.

Mary Wanjiku, a mother of four, shares her story: "Before the well, my daughters would miss school to help fetch water. Now they attend regularly and are top of their class. I\'ve also started a vegetable garden with the reliable water supply, and I sell the produce at the local market. Our lives have completely changed."

The project didn\'t just provide water; it provided hope, health, and opportunity. This is the power of sustainable development - addressing one need creates a ripple effect of positive change throughout the entire community.',
                'author' => 'Sarah Johnson',
                'image' => null,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'title' => 'Education Changes Everything: New School Opens in Rural Nigeria',
                'description' => 'Today marks a historic day for the community of Gboko in rural Nigeria as we officially opened a new primary school serving 500 children. The modern facility includes six classrooms, a library, computer lab, and playground - amenities that were once unimaginable for this remote community.

The journey to this moment began two years ago when community leaders approached us with a desperate need. Children were learning under trees, sharing few textbooks among many, and dropout rates were alarmingly high. Parents wanted better for their children but lacked resources.

Through generous donations and community partnership, we built not just a school, but a beacon of hope. The school features solar panels for electricity, rainwater harvesting systems, and separate sanitation facilities for boys and girls - all designed with sustainability in mind.

Ten-year-old Blessing, one of the first students, beamed with joy: "I have my own desk, new books, and our teacher says we\'ll learn computers! I want to be a doctor and help my community."

The school also employs 12 local teachers, providing quality jobs in the community. We\'ve established a school feeding program ensuring children receive nutritious meals, and we\'re offering adult literacy classes in the evenings.

Education is the most powerful tool for breaking the cycle of poverty. This school represents not just buildings and books, but dreams taking flight and futures being rewritten.',
                'author' => 'Michael Okonkwo',
                'image' => null,
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'title' => 'Mobile Clinics Bring Healthcare to Remote Villages in India',
                'description' => 'In the remote hills of Uttarakhand, India, accessing healthcare often meant a dangerous journey of several hours to the nearest hospital. For pregnant women, elderly people, and sick children, this distance could be life-threatening. Our mobile clinic program is changing this reality.

Our fully-equipped medical vans now visit 25 villages on a rotating schedule, bringing doctors, nurses, and essential medicines directly to people\'s doorsteps. Each clinic is equipped with diagnostic tools, a small pharmacy, and telemedicine capabilities to consult specialists when needed.

Dr. Priya Sharma, who leads the program, shares: "We\'ve conducted over 5,000 consultations in six months. We\'ve delivered babies, treated chronic conditions, provided vaccinations, and most importantly, we\'ve built trust. People now seek medical care early instead of waiting until conditions become critical."

The program has achieved remarkable results: maternal mortality has decreased by 70%, childhood vaccination rates have reached 95%, and we\'ve successfully managed several chronic disease cases that would have otherwise gone untreated.

Ramesh, a 65-year-old farmer with diabetes, says: "The mobile clinic saved my life. They diagnosed my condition, provided medication, and taught me how to manage it. I can now work my fields and support my family."

Healthcare is a human right, not a privilege. Our mobile clinics are proving that with innovation and commitment, we can reach even the most remote communities with quality healthcare services.',
                'author' => 'Priya Sharma',
                'image' => null,
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(7),
            ],
            [
                'title' => 'Empowering Women Entrepreneurs: Microfinance Success in Bangladesh',
                'description' => 'In a small village in Bangladesh, a quiet revolution is taking place. Women who once had no economic opportunities are now running successful businesses, supporting their families, and transforming their communities through our Women Empowerment Program.

The program provides vocational training, microloans, and business mentorship to women from impoverished backgrounds. We\'ve trained over 500 women in skills ranging from tailoring and handicrafts to food processing and small-scale farming.

Nasrin Akter\'s story exemplifies the program\'s impact. A widow with three children, she received training in tailoring and a small loan to buy a sewing machine. "I started by making school uniforms for neighborhood children," she recalls. "Now I employ five other women, and my children are all in school. I never imagined I could be a business owner."

The ripple effects are remarkable. Women in the program have achieved a 98% loan repayment rate, their household incomes have increased by an average of 150%, and their children\'s school attendance has improved significantly. Moreover, these women are becoming community leaders, inspiring others and challenging traditional gender norms.

The program also includes financial literacy training, helping women manage their earnings, save for the future, and make informed financial decisions. Many have opened bank accounts for the first time in their lives.

When you empower a woman, you empower an entire family and community. These women are not just earning income; they\'re gaining confidence, respect, and the power to shape their own destinies.',
                'author' => 'Fatima Ahmed',
                'image' => null,
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(10),
            ],
            [
                'title' => 'Emergency Response: How We Helped Communities After the Floods',
                'description' => 'When devastating floods hit Southeast Asia last month, our emergency response team was on the ground within 48 hours. The floods displaced over 100,000 people, destroyed homes and crops, and created an urgent humanitarian crisis.

Our rapid response included distributing emergency food packages, clean water, temporary shelter materials, and medical supplies to 15,000 affected families. We set up temporary health clinics treating flood-related illnesses and injuries, and established child-friendly spaces where traumatized children could play and receive psychosocial support.

David Martinez, our Emergency Response Coordinator, describes the situation: "The devastation was overwhelming, but so was the resilience of the affected communities. Our role was to provide immediate relief while helping people begin the recovery process."

Beyond immediate relief, we\'re now in the recovery phase. We\'re helping families rebuild their homes with flood-resistant designs, providing seeds and tools to restart farming, and offering cash-for-work programs that employ community members in reconstruction efforts while providing income.

We\'re also working on disaster preparedness, training community volunteers in first aid and emergency response, and helping communities develop early warning systems for future floods.

Sok Chea, a farmer who lost everything, says: "Christian Aid was here when we needed help most. They didn\'t just give us food and shelter; they\'re helping us rebuild stronger than before."

Disasters may be inevitable, but suffering doesn\'t have to be. With rapid response and community-centered recovery, we can help people not just survive crises, but emerge stronger.',
                'author' => 'David Martinez',
                'image' => null,
                'created_at' => now()->subDays(12),
                'updated_at' => now()->subDays(12),
            ],
            [
                'title' => 'Solar Power Lights Up Remote Villages in the Philippines',
                'description' => 'Imagine living without electricity in the 21st century. For millions in remote areas, this is daily reality. Our Renewable Energy Project is changing this by bringing solar power to off-grid communities in the Philippines.

In the village of Malitbog, 300 families now have electricity for the first time. Solar panels on rooftops power lights, charge phones, and run small appliances. The transformation is remarkable.

Roberto Santos, the project manager, explains: "We didn\'t just install solar panels; we created a sustainable energy ecosystem. We trained local technicians to maintain the systems, established a community energy committee, and connected households to a micro-grid that shares power efficiently."

The impact extends far beyond lighting. Children can now study after dark, improving their academic performance. The health center can refrigerate vaccines and operate at night for emergencies. Small businesses have emerged - phone charging stations, cold drink vendors, and evening markets.

Elena, a mother of three, shares: "My children\'s grades have improved because they can study at night. I can sew clothes in the evening, earning extra income. We feel connected to the modern world now."

The project is also environmentally sustainable, reducing reliance on kerosene lamps and diesel generators, which were expensive, polluting, and dangerous.

We\'re proving that renewable energy isn\'t just for wealthy nations. With the right approach, clean energy can reach the most remote communities, bringing light, opportunity, and hope.',
                'author' => 'Robert Santos',
                'image' => null,
                'created_at' => now()->subDays(15),
                'updated_at' => now()->subDays(15),
            ],
            [
                'title' => 'Youth Leadership Program Inspires Next Generation of Change-Makers',
                'description' => 'In communities across Southern Africa, young people are stepping up as leaders, innovators, and change-makers through our Youth Development Program. This initiative is investing in the next generation, providing them with skills, confidence, and opportunities to transform their communities.

The program brings together youth aged 15-25 for intensive leadership training, covering topics from project management and public speaking to social entrepreneurship and community organizing. Participants then design and implement their own community projects with our support.

Thabo, a 19-year-old from Soweto, led a project to create a community garden that now feeds 50 families and provides part-time employment for 10 youth. "The program taught me that I don\'t have to wait for someone else to solve our problems. I can be the solution," he says.

The results are inspiring: 200 youth have completed the program, implementing 45 community projects ranging from literacy programs and sports clubs to environmental conservation and small businesses. Many participants have gone on to university, secured employment, or started their own enterprises.

The program also includes mentorship from successful professionals, internship opportunities, and scholarships for higher education. We\'re creating pathways for youth to succeed while staying connected to their communities.

Nelson Mandela Jr., the program coordinator, reflects: "These young people are not just our future; they\'re our present. They\'re solving problems, creating opportunities, and inspiring others. Investing in youth is investing in lasting change."

When young people are empowered, entire communities benefit. These youth leaders are proving that age is no barrier to making a difference.',
                'author' => 'Nelson Mandela Jr.',
                'image' => null,
                'created_at' => now()->subDays(18),
                'updated_at' => now()->subDays(18),
            ],
            [
                'title' => 'Sustainable Farming Transforms Food Security in Ethiopia',
                'description' => 'In the drought-prone regions of Ethiopia, food insecurity has been a persistent challenge. Our Agricultural Training Program is changing this narrative by teaching farmers sustainable practices that increase yields while protecting the environment.

The program introduces farmers to modern techniques including crop rotation, composting, water conservation, and integrated pest management. We provide quality seeds, tools, and ongoing technical support. Most importantly, we establish demonstration farms where farmers can see these techniques in action.

Alemayehu, a farmer who participated in the program, shares his transformation: "I used to harvest barely enough to feed my family. After the training, my yields tripled. I now sell surplus at the market and can afford to send all my children to school."

The program has reached 2,000 farmers across 50 villages. Results include a 200% average increase in crop yields, improved soil health, better water management, and increased income for farming families. We\'ve also helped establish farmer cooperatives that negotiate better prices and access markets.

Beyond individual farms, the program is transforming entire communities. With improved food security, malnutrition rates have dropped, children attend school more regularly, and families have resources to invest in other needs like healthcare and housing.

John Kamau, the program manager, emphasizes: "Sustainable farming isn\'t just about producing more food; it\'s about building resilience. These farmers can now withstand droughts, adapt to climate change, and provide for their families year-round."

Food security is the foundation of development. By empowering farmers with knowledge and resources, we\'re building communities that can feed themselves and thrive.',
                'author' => 'John Kamau',
                'image' => null,
                'created_at' => now()->subDays(20),
                'updated_at' => now()->subDays(20),
            ],
            [
                'title' => 'Child Protection: Creating Safe Spaces in Conflict Zones',
                'description' => 'In areas affected by conflict, children are among the most vulnerable. Our Child Protection Program creates safe spaces where children can play, learn, and heal from trauma in some of the world\'s most dangerous places.

In a refugee camp in the Middle East, our child-friendly space serves 400 children daily. The bright, colorful facility offers a stark contrast to the harsh realities outside. Inside, children engage in structured play, receive education, and participate in art therapy and counseling.

Lisa Chen, who manages the program, explains: "These children have witnessed things no child should see. Our spaces provide normalcy, safety, and hope. We see traumatized children gradually smile again, make friends, and dream about the future."

The program goes beyond providing safe spaces. We offer case management for at-risk children, family tracing and reunification services, and work with communities to strengthen child protection systems. We train parents and caregivers on positive parenting and child rights.

Eight-year-old Amira, who lost her home to conflict, says: "I love coming here. I have friends, I learn new things, and I feel safe. The teachers are kind and help me when I\'m sad."

We\'ve served over 5,000 children across multiple conflict zones, providing not just safety but also education, psychosocial support, and hope for a better future. Many children who started in our programs are now thriving in school and showing remarkable resilience.

Every child deserves a childhood, even in the midst of crisis. Our safe spaces are proving that with care, support, and protection, children can heal and thrive despite the challenges they face.',
                'author' => 'Lisa Chen',
                'image' => null,
                'created_at' => now()->subDays(23),
                'updated_at' => now()->subDays(23),
            ],
            [
                'title' => 'Mental Health Matters: Breaking Stigma in Rural Communities',
                'description' => 'Mental health is often the forgotten aspect of healthcare, especially in developing countries where stigma and lack of services create a silent crisis. Our Community Mental Health Program is changing this by bringing mental health support to underserved communities in Central America.

The program trains community health workers in basic counseling, mental health first aid, and crisis intervention. We establish support groups, provide access to professional mental health services, and run awareness campaigns to reduce stigma.

Dr. Maria Rodriguez, a clinical psychologist leading the program, shares: "Mental health issues don\'t discriminate by income or geography, but access to care certainly does. We\'re bridging this gap by bringing services to communities and training local people to provide ongoing support."

In rural Guatemala, we\'ve trained 50 community health workers who now provide mental health support to their neighbors. Support groups for trauma survivors, people with depression, and those dealing with substance abuse meet regularly, creating safe spaces for healing and mutual support.

Carlos, who struggled with depression after losing his farm to drought, found help through the program: "I thought I was weak for feeling this way. The support group showed me I wasn\'t alone. With counseling and support, I\'m rebuilding my life and helping others who struggle."

The program has reached 10,000 people, providing counseling, support groups, and crisis intervention. We\'ve seen reduced suicide rates, improved family relationships, and better overall community wellbeing.

Mental health is health. By addressing mental health needs, we\'re helping individuals heal, families strengthen, and communities thrive. Breaking the stigma is the first step toward healing.',
                'author' => 'Dr. Maria Rodriguez',
                'image' => null,
                'created_at' => now()->subDays(25),
                'updated_at' => now()->subDays(25),
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }

        $this->command->info('✅ 10 blog posts created successfully!');
    }
}
