<?php

namespace Database\Seeders;

use App\Models\CmsBlockItem;
use App\Models\HeroBanner;
use App\Models\Recruiter;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WebsiteCmsSeeder extends Seeder
{
    public function run(): void
    {
        // Replace old placeholder PIMR Bhopal hero slides with SRGI College of Pharmacy slides
        HeroBanner::where('subtitle', 'like', '%PIMR Bhopal%')
            ->orWhere('title', 'Top Placements Across Leading Pharma Organizations')
            ->delete();

        $heroSlides = [
            [
                'subtitle' => 'Welcome to SRGI College of Pharmacy',
                'title' => 'Shaping Future Pharmacists Through Excellence in Education, Research and Innovation',
                'description' => 'SR Group of Institutions (College of Pharmacy), Jhansi is committed to delivering quality pharmaceutical education, advanced research, industry-oriented training, and holistic student development. We prepare competent healthcare professionals equipped to meet the evolving needs of the pharmaceutical and healthcare sectors.',
                'image_url' => '/assets/Home page/banner_1.png',
                'features' => 'PCI Approved, 13+ Modern Labs, Experienced Faculty, 95%+ Placement Support, Hospital & Plant Training',
                'primary_btn_label' => 'Apply Now',
                'primary_btn_url' => '/admissions',
                'secondary_btn_label' => 'Explore Campus',
                'secondary_btn_url' => '/life-at-srgi',
                'sort_order' => 1,
            ],
            [
                'subtitle' => 'PCI-Compliant Laboratories & Research',
                'title' => 'Advanced Drug Discovery & Clinical Formulation Labs',
                'description' => 'Hands-on training in Pharmaceutics Machine Room, Pharmacognosy, Analytical Instrumentation, and Central Instrumentation Room at SRGI College of Pharmacy, Jhansi.',
                'image_url' => '/assets/Home page/banner_3.png',
                'features' => 'Modern Machine Room, Herbal Extraction Lab, Aseptic Microbiology, 100+ Herbal Species',
                'primary_btn_label' => 'Explore Labs',
                'primary_btn_url' => '/departments#labs',
                'secondary_btn_label' => 'Research Highlights',
                'secondary_btn_url' => '/research',
                'sort_order' => 2,
            ],
            [
                'subtitle' => 'Industry Placements & Career Growth',
                'title' => 'Top Placements Across Global Pharma Giants',
                'description' => "Over 95% placement track record with leading multinational corporations including Sun Pharma, Cipla, Dr. Reddy's, Lupin, Mankind, and Abbott with packages up to ₹12.5 LPA.",
                'image_url' => '/assets/Home page/campus_students.jpg',
                'features' => '₹12.5 LPA Highest Package, 50+ Recruiting Partners, Hospital Internships',
                'primary_btn_label' => 'Placement Records',
                'primary_btn_url' => '/placement',
                'secondary_btn_label' => 'Join SRGI Pharmacy',
                'secondary_btn_url' => '/admissions',
                'sort_order' => 3,
            ],
        ];
        foreach ($heroSlides as $slide) {
            HeroBanner::updateOrCreate(['title' => $slide['title']], array_merge($slide, ['is_active' => true]));
        }

        $testimonials = [
            [
                'student_name' => 'Aarav Shrivastava',
                'program_batch' => 'B.Pharm • Placed at Cipla Ltd.',
                'quote' => 'The modern pharmaceutics lab and constant guidance from our faculty at SRGI College of Pharmacy helped me crack my campus placement with strong practical confidence.',
                'sort_order' => 1,
            ],
            [
                'student_name' => 'Priyanka Verma',
                'program_batch' => 'D.Pharm • Hospital Pharmacist',
                'quote' => 'Clinical exposure, structured curriculum, and hands-on dispensing practice prepared me thoroughly for healthcare and hospital pharmacy practice.',
                'sort_order' => 2,
            ],
            [
                'student_name' => 'Rohan Deshmukh',
                'program_batch' => 'M.Pharm (Pharmaceutics) • GPAT Scholar',
                'quote' => 'Weekly seminars, digital library journals, and personal mentoring by our faculty made my research work and competitive exam preparation seamless.',
                'sort_order' => 3,
            ],
            [
                'student_name' => 'Priyanshu Verma',
                'program_batch' => 'B.Pharm • QC Analyst @ Sun Pharma',
                'quote' => 'SRGI College of Pharmacy provides world-class pharmaceutical laboratories and hands-on analytical instrumentation training.',
                'sort_order' => 4,
            ],
        ];
        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['student_name' => $t['student_name']], array_merge($t, ['is_active' => true]));
        }

        // Remove legacy mismatched logo->name pairs before seeding all 18 real assets
        Recruiter::whereIn('company_name', [
            'Pfizer Healthcare',
            'Sun Pharma',
            'Cipla Ltd.',
            'Dr. Reddy\'s Labs',
            'Lupin Limited',
            'Mankind Pharma',
        ])->delete();

        $recruiters = [
            ['company_name' => 'Pfizer', 'logo_url' => '/assets/comapanylogo1.png', 'package_info' => 'Up to ₹6.8 LPA', 'sort_order' => 1],
            ['company_name' => 'Boeing', 'logo_url' => '/assets/companylogo2.png', 'package_info' => 'Global Partner', 'sort_order' => 2],
            ['company_name' => 'Jaypee Group', 'logo_url' => '/assets/companylogo3.png', 'package_info' => 'Core Industry', 'sort_order' => 3],
            ['company_name' => 'Sony', 'logo_url' => '/assets/companylogo4.png', 'package_info' => 'MNC Partner', 'sort_order' => 4],
            ['company_name' => 'LG Electronics', 'logo_url' => '/assets/comapanylogo5.png', 'package_info' => 'Global MNC', 'sort_order' => 5],
            ['company_name' => 'Shell', 'logo_url' => '/assets/companylogo5.png', 'package_info' => 'Energy & Chem', 'sort_order' => 6],
            ['company_name' => 'KPMG', 'logo_url' => '/assets/companylogo7.png', 'package_info' => 'Advisory & Audit', 'sort_order' => 7],
            ['company_name' => 'Johnson Controls', 'logo_url' => '/assets/companylogo8.png', 'package_info' => 'Tech Systems', 'sort_order' => 8],
            ['company_name' => 'Sopra Steria', 'logo_url' => '/assets/companylogo10.png', 'package_info' => 'IT Consulting', 'sort_order' => 9],
            ['company_name' => 'Genpact', 'logo_url' => '/assets/companylogo11.png', 'package_info' => 'Healthcare & Ops', 'sort_order' => 10],
            ['company_name' => '99acres.com', 'logo_url' => '/assets/companylogo12.png', 'package_info' => 'Tech Platform', 'sort_order' => 11],
            ['company_name' => 'Wipro', 'logo_url' => '/assets/companylogo13.png', 'package_info' => 'Life Sciences IT', 'sort_order' => 12],
            ['company_name' => 'Paytm', 'logo_url' => '/assets/companylogog15.png', 'package_info' => 'Fintech Leader', 'sort_order' => 13],
            ['company_name' => 'Puma', 'logo_url' => '/assets/companylogo16.jpg', 'package_info' => 'Global Retail', 'sort_order' => 14],
            ['company_name' => 'Quick Heal', 'logo_url' => '/assets/companylogo18.png', 'package_info' => 'Cyber Security', 'sort_order' => 15],
            ['company_name' => 'Syntel', 'logo_url' => '/assets/companylogo19.png', 'package_info' => 'Healthcare Tech', 'sort_order' => 16],
            ['company_name' => 'IDBI Bank', 'logo_url' => '/assets/companylogo20.png', 'package_info' => 'Banking Sector', 'sort_order' => 17],
            ['company_name' => 'HCL', 'logo_url' => '/assets/companylogo21.png', 'package_info' => 'Global Enterprise', 'sort_order' => 18],
        ];
        foreach ($recruiters as $rec) {
            Recruiter::updateOrCreate(['company_name' => $rec['company_name']], array_merge($rec, ['is_active' => true]));
        }

        SiteSetting::setMany('about', [
            'about_heading' => 'About SRGI College of Pharmacy',
            'about_subheading' => 'Excellence in Pharmaceutical Education',
            'about_para_1' => 'The College of Pharmacy at SR Group of Institutions, Jhansi is dedicated to developing competent pharmacy professionals through quality education, practical training, ethical values, and research-driven learning. The institution provides a dynamic academic environment supported by experienced faculty, modern laboratories, digital learning resources, and strong industry interaction.',
            'about_para_2' => 'Our academic programs are carefully designed to build scientific knowledge, professional skills, critical thinking, and leadership qualities among students. Equal emphasis is placed on classroom teaching, laboratory practice, research activities, industrial exposure, and community healthcare services.',
            'about_para_3' => 'With a strong commitment to innovation and continuous improvement, the college strives to produce pharmacists who can contribute effectively to patient care, pharmaceutical industries, research organizations, regulatory bodies, and higher education.',
            'about_years' => '18+',
            'about_pills' => 'PCI Approved, 13+ Advanced Labs, 95% Placement Record',
            'chairman_name' => 'Shri Surendra Rai',
            'chairman_role' => 'Chairman',
            'chairman_message' => 'It gives me immense pleasure to welcome you to SR Group of Institutions (College of Pharmacy), Jhansi, an institution committed to excellence in pharmaceutical education, research, and professional development. Our vision is to create a learning environment where knowledge, innovation, discipline, and ethical values come together to shape competent healthcare professionals.',
            'director_name' => 'Dr. Vivek Tomar',
            'director_role' => 'Director',
            'director_message' => 'It gives me immense pleasure to welcome you to SR Group of Institutions (College of Pharmacy), Jhansi, an institution dedicated to academic excellence, innovation, and professional development in pharmaceutical education. Our mission is to create an inspiring learning environment where students acquire the knowledge, practical skills, and ethical values required to become competent healthcare professionals.',
        ]);

        SiteSetting::setMany('placement', [
            'placement_rate' => '95%',
            'placement_rate_label' => 'Placement Rate',
            'placement_highest_pkg' => '₹12.5 LPA',
            'placement_partners_count' => '50+ Partners',
            'placement_training_title' => 'Industry',
            'placement_training_subtitle' => 'Industrial Visits & Plant Training',
            'placement_skills_title' => 'Skills',
            'placement_skills_subtitle' => 'Soft Skill & Hospital Training',
        ]);

        SiteSetting::setMany('contact', [
            'contact_banner_subtitle' => 'Institutional Contact Details',
            'contact_banner_title' => 'CONTACT US',
            'contact_banner_tagline' => 'Connect with the Admission Helpdesk & Institutional Authorities',
            'contact_helpline_label' => 'Helpline :',
            'contact_helpline' => '+919889032645',
            'contact_tollfree' => '',
            'contact_email' => 'srgi.directorph@gmail.com',
            'contact_general_email' => '',
            'contact_address' => 'SR Group of Institutions (College of Pharmacy), NH-75, Gwalior Road, Jhansi (Uttar Pradesh) - 284419',
            'contact_map_url' => 'https://maps.google.com/?q=SR+Group+of+Institutions+College+of+Pharmacy+Jhansi',
            'contact_map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d115286.23098522302!2d78.50645065!3d25.4484257!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x397777174db14bc9%3A0x6a0a038f0d367468!2sJhansi%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1689000000000!5m2!1sen!2sin',
            'contact_facebook_url' => '#',
            'contact_instagram_url' => '#',
            'contact_linkedin_url' => '#',
            'contact_youtube_url' => '#',
            'contact_form_heading' => 'Send Us a Direct Message',
        ]);

        SiteSetting::setMany('life_srgi', [
            'life_hero_eyebrow' => 'Experience Learning Beyond Classrooms',
            'life_hero_title' => 'Life at SRGI',
            'life_section_label' => 'Campus Life at SRGI',
            'life_section_title' => 'A Journey Beyond Classrooms',
            'life_section_description' => 'At SRGI, student life is a vibrant fusion of academic rigor, cultural richness and personal growth. From exciting festivals to focused library hours, every corner of the campus creates an experience that is enriching, dynamic and memorable.',
            'life_panache_title' => 'PANACHE – Techno-Cultural & Management Fest',
            'life_panache_intro' => 'Every spring, the SRGI campus comes alive with Panache—our flagship annual fest celebrating talent, creativity and innovation. With a legacy spanning over 18 years, Panache is the heartbeat of campus life, attracting participation from institutions across the region.',
            'life_gallery_label' => 'Campus Moments',
            'life_gallery_title' => 'Explore Life at SRGI',
            'life_gallery_description' => 'A glimpse into the events, facilities, activities and everyday experiences that make our campus vibrant.',
            'life_cta_label' => 'Learn • Explore • Grow',
            'life_cta_title' => 'SRGI – A Campus Where Futures Take Shape',
            'life_cta_description' => 'Every experience at SRGI is designed to empower students academically, socially and professionally for a bright, confident and fulfilling future.',
        ]);

        self::seedHomeBlocksOnly();
    }

    public static function seedHomeBlocksOnly(): void
    {
        SiteSetting::setMany('home_sections', [
            'why_choose_heading' => 'Why Choose SRGI College of Pharmacy?',
            'approvals_heading' => 'Approvals & Affiliations',
            'research_heading' => 'Research & Innovation',
            'research_description' => 'Research forms an integral part of academic excellence at SRGI (College of Pharmacy). Students and faculty actively participate in multidisciplinary research, publications, conferences, patents, and innovation-driven projects. The institution promotes scientific inquiry through well-equipped laboratories, collaborative research, and industry engagement, creating an environment where ideas are transformed into practical healthcare solutions.',
            'research_btn_label' => 'View Research',
            'research_btn_url' => '/research',
            'achievements_banner_subtitle' => 'INSTITUTIONAL DISTINCTIONS & HONORS',
            'achievements_banner_title' => 'Awards & Recognition',
            'achievements_banner_tagline' => 'Celebrating Academic Excellence, GPAT Qualifiers, Student Laurels & Pharmaceutical Research Milestones',
            'achievements_feature_badge' => 'Premier Pharmacy Institution of Bundelkhand',
            'achievements_feature_title' => 'SR Group of Institutions (College of Pharmacy), Jhansi',
            'achievements_feature_lead' => 'Approved by the Pharmacy Council of India (PCI), New Delhi, affiliated to Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow (College Code: 114) and the Board of Technical Education (BTE), UP, and backed by a 25+ year legacy of pharmaceutical education excellence, advanced laboratories, GPAT & university rankers, and a consistent 95% placement record.',
            'achievements_feature_pills' => 'PCI Approved, AKTU & BTE UP Affiliated, GPAT & Merit Rankers, 95% Placement Record, 10+ Specialized Pharma Labs',
            'achievements_cta_heading' => 'Have an Achievement or Research Honor to Share?',
            'achievements_cta_description' => 'Students and faculty members can submit awards, GPAT ranks, patents, and contest laurels for institutional showcase.',
            'achievements_cta_btn_label' => 'Submit Achievement',
            'achievements_cta_btn_url' => '/contact',
            'campus_life_heading' => 'Campus Life',
            'gallery_heading' => 'Our Gallery',
            'gallery_description' => 'A visual journey through our pharmacy campus, academic achievements, labs, annual fests, and vibrant student life at SRGI Jhansi.',
            'gallery_btn_label' => 'View More',
            'gallery_btn_url' => '/life-at-srgi',
        ]);

        $whyChooseCards = [
            ['title' => 'Academic Excellence', 'description' => 'Outcome-based education with experienced faculty members and student-centered learning approaches.', 'icon' => 'fa-solid fa-graduation-cap', 'color_variant' => 'card-blue', 'sort_order' => 1],
            ['title' => 'Modern Laboratories', 'description' => 'State-of-the-art laboratories equipped with advanced pharmaceutical instruments.', 'icon' => 'fa-solid fa-flask-vial', 'color_variant' => 'card-green', 'sort_order' => 2],
            ['title' => 'Industry Exposure', 'description' => 'Industrial visits, internships, hospital training, and expert lectures from industry professionals.', 'icon' => 'fa-solid fa-industry', 'color_variant' => 'card-orange', 'sort_order' => 3],
            ['title' => 'Research & Innovation', 'description' => 'Opportunities for research projects, publications, patents, and innovation activities.', 'icon' => 'fa-solid fa-microchip', 'color_variant' => 'card-purple', 'sort_order' => 4],
            ['title' => 'Experienced Faculty', 'description' => 'Highly qualified faculty members with academic, research, and industrial experience.', 'icon' => 'fa-solid fa-user-doctor', 'color_variant' => 'card-royal', 'sort_order' => 5],
            ['title' => 'Excellent Placement Support', 'description' => 'Comprehensive training, placement assistance, and career guidance for every student.', 'icon' => 'fa-solid fa-briefcase', 'color_variant' => 'card-teal', 'sort_order' => 6],
        ];
        foreach ($whyChooseCards as $card) {
            CmsBlockItem::updateOrCreate(
                ['section' => 'why_choose', 'title' => $card['title']],
                array_merge($card, ['section' => 'why_choose', 'is_active' => true])
            );
        }

        $approvalCards = [
            ['title' => 'Pharmacy Council of India (PCI)', 'badge' => 'Statutory Regulatory Body', 'image_url' => '/assets/pci.png', 'icon' => 'fa-solid fa-certificate', 'sort_order' => 1],
            ['title' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU)', 'badge' => 'University Affiliation', 'image_url' => '/assets/aktu.png', 'icon' => 'fa-solid fa-building-columns', 'sort_order' => 2],
            ['title' => 'Uttar Pradesh Board of Technical Education', 'badge' => 'Diploma Board Affiliation', 'image_url' => '/assets/pci.png', 'icon' => 'fa-solid fa-award', 'sort_order' => 3],
        ];
        foreach ($approvalCards as $card) {
            CmsBlockItem::updateOrCreate(
                ['section' => 'approval', 'title' => $card['title']],
                array_merge($card, ['section' => 'approval', 'is_active' => true])
            );
        }

        $researchItems = [
            ['group_label' => 'View Research', 'badge' => 'Research & Innovation', 'title' => 'Multidisciplinary Research', 'description' => 'Students and faculty actively participate in multidisciplinary research and innovation-driven projects.', 'sort_order' => 1],
            ['group_label' => 'View Research', 'badge' => 'Scientific Inquiry', 'title' => 'Collaborative Research', 'description' => 'The institution promotes scientific inquiry through well-equipped laboratories, collaborative research, and industry engagement.', 'sort_order' => 2],
            ['group_label' => 'Publications', 'badge' => 'Research & Innovation', 'title' => 'Publications & Conferences', 'description' => 'Students and faculty actively participate in publications and conferences as part of the institution\'s research activities.', 'sort_order' => 3],
            ['group_label' => 'Patents', 'badge' => 'Research & Innovation', 'title' => 'Patents & Innovation', 'description' => 'Students and faculty actively participate in patents and innovation-driven projects, supporting practical healthcare solutions.', 'sort_order' => 4],
        ];
        foreach ($researchItems as $item) {
            CmsBlockItem::updateOrCreate(
                ['section' => 'research_item', 'title' => $item['title']],
                array_merge($item, [
                    'section' => 'research_item',
                    'group_key' => Str::slug($item['group_label']),
                    'is_active' => true,
                ])
            );
        }

        $campusLifeCards = [
            ['title' => 'Sports', 'icon' => 'fa-solid fa-futbol', 'image_url' => '/assets/Home%20page/campus_gym.webp', 'action_label' => 'Explore', 'action_url' => '/life-at-srgi', 'sort_order' => 1],
            ['title' => 'Cultural Activities', 'icon' => 'fa-solid fa-music', 'image_url' => '/assets/Home%20page/pillar_bootcamp.webp', 'action_label' => 'Explore', 'action_url' => '/life-at-srgi', 'sort_order' => 2],
            ['title' => 'Pharmacy Week', 'icon' => 'fa-solid fa-pills', 'image_url' => '/assets/Home%20page/campus_cop.webp', 'action_label' => 'Explore', 'action_url' => '/life-at-srgi', 'sort_order' => 3],
            ['title' => 'NSS', 'icon' => 'fa-solid fa-people-group', 'image_url' => '/assets/Home%20page/campus_students.jpg', 'action_label' => 'Explore', 'action_url' => '/life-at-srgi', 'sort_order' => 4],
            ['title' => 'Health Camps', 'icon' => 'fa-solid fa-heart-pulse', 'image_url' => '/assets/Home%20page/event_yoga.jpeg', 'action_label' => 'Explore', 'action_url' => '/life-at-srgi', 'sort_order' => 5],
            ['title' => 'Industrial Visits', 'icon' => 'fa-solid fa-industry', 'image_url' => '/assets/Home%20page/pillar_visit.webp', 'action_label' => 'Explore', 'action_url' => '/life-at-srgi', 'sort_order' => 6],
            ['title' => 'Community Outreach', 'icon' => 'fa-solid fa-hand-holding-heart', 'image_url' => '/assets/Home%20page/campus_smart_class.webp', 'action_label' => 'Explore', 'action_url' => '/life-at-srgi', 'sort_order' => 7],
            ['title' => 'Annual Fest', 'icon' => 'fa-solid fa-calendar-days', 'image_url' => '/assets/Home%20page/campus_library.webp', 'action_label' => 'Explore', 'action_url' => '/life-at-srgi', 'sort_order' => 8],
        ];
        foreach ($campusLifeCards as $card) {
            $existing = CmsBlockItem::query()
                ->where('section', 'campus_life')
                ->where('title', $card['title'])
                ->first();

            if ($existing) {
                $updates = ['is_active' => true];
                if (empty($existing->image_url) || str_contains((string) $existing->image_url, 'newsimg2.jpg')) {
                    $updates['image_url'] = $card['image_url'];
                }
                if (empty($existing->icon)) {
                    $updates['icon'] = $card['icon'];
                }
                $existing->update($updates);
            } else {
                CmsBlockItem::create(array_merge($card, ['section' => 'campus_life', 'is_active' => true]));
            }
        }

        $achievementCards = [
            [
                'group_key' => 'institute',
                'group_label' => 'Institutional',
                'badge' => '2026',
                'title' => 'Premier Pharmacy College of Bundelkhand Region',
                'description' => 'Recognized across Uttar Pradesh and Bundelkhand for delivering outcome-based pharmaceutical education, PCI-compliant laboratory infrastructure, and consistently high university pass percentages.',
                'icon' => 'fa-solid fa-ranking-star',
                'color_variant' => 'card-royal',
                'action_label' => 'SRGI Excellence 2026',
                'sort_order' => 1,
            ],
            [
                'group_key' => 'institute',
                'group_label' => 'Accreditation',
                'badge' => '2026',
                'title' => 'PCI Approved Pharmaceutical Institution',
                'description' => 'Approved by the Pharmacy Council of India (PCI), New Delhi under statutory norms, ensuring standardized B.Pharm, D.Pharm, and M.Pharm curricula aligned with clinical and industrial pharmacy practice.',
                'icon' => 'fa-solid fa-shield-halved',
                'image_url' => '/assets/pci.png',
                'color_variant' => 'card-blue',
                'action_label' => 'PCI, New Delhi',
                'sort_order' => 2,
            ],
            [
                'group_key' => 'institute',
                'group_label' => 'Affiliation',
                'badge' => '2026',
                'title' => 'AKTU & BTE UP Affiliated Excellence',
                'description' => 'Affiliated to AKTU Lucknow (College Code: 114) and BTE UP, consistently producing university merit toppers, academic rank holders, and distinction awardees in pharmacy programmes.',
                'icon' => 'fa-solid fa-graduation-cap',
                'image_url' => '/assets/aktu.png',
                'color_variant' => 'card-royal',
                'action_label' => 'AKTU / BTE UP',
                'sort_order' => 3,
            ],
            [
                'group_key' => 'student',
                'group_label' => 'National Merit',
                'badge' => '2026',
                'title' => 'GPAT Qualifiers & NIPER Fellowship Achievers',
                'description' => 'SRGI Pharmacy graduates qualify the Graduate Pharmacy Aptitude Test (GPAT) with competitive national ranks, earning prestigious AICTE/PCI postgraduate scholarships and admissions to premier institutes.',
                'icon' => 'fa-solid fa-pills',
                'color_variant' => 'card-green',
                'action_label' => 'GPAT / NBEMS',
                'sort_order' => 4,
            ],
            [
                'group_key' => 'placement',
                'group_label' => 'Placement',
                'badge' => '2026',
                'title' => '95% Placement Record & Leading Pharma Offers',
                'description' => 'Celebrated strong placement drives with premier pharmaceutical and healthcare recruiters including Sun Pharma, Cipla, Dr. Reddy\'s, Lupin, Mankind Pharma, and Apollo Pharmacy across QA/QC, R&D, and clinical roles.',
                'icon' => 'fa-solid fa-briefcase',
                'image_url' => '/assets/placement_records.png',
                'color_variant' => 'card-teal',
                'action_label' => 'T&P Cell Drives',
                'sort_order' => 5,
            ],
            [
                'group_key' => 'faculty',
                'group_label' => 'Research',
                'badge' => '2026',
                'title' => 'Peer-Reviewed Pharmaceutical Research & Patents',
                'description' => 'Faculty members and M.Pharm scholars publish high-impact research papers in Scopus, UGC-CARE, and international journals covering Novel Drug Delivery Systems (NDDS), Phytochemistry, and Pharmacology.',
                'icon' => 'fa-solid fa-file-lines',
                'color_variant' => 'card-blue',
                'action_label' => 'R&D Cell, SRGI',
                'sort_order' => 6,
            ],
            [
                'group_key' => 'institute',
                'group_label' => 'Infrastructure',
                'badge' => '2025',
                'title' => '10+ PCI-Compliant Specialized Pharma Labs',
                'description' => 'State-of-the-art laboratories across Pharmaceutics, Pharmacology, Pharmaceutical Chemistry, Pharmacognosy, Machine Room, and Instrumentation equipped with HPLC, UV-Vis Spectrophotometer, and tablet compression units.',
                'icon' => 'fa-solid fa-flask',
                'image_url' => '/assets/pharmacy_lab_modern.jpg',
                'color_variant' => 'card-royal',
                'action_label' => 'Pharmacy Block',
                'sort_order' => 7,
            ],
            [
                'group_key' => 'student',
                'group_label' => 'Championship',
                'badge' => '2025',
                'title' => 'National Pharmacy Week & Panache Laurels',
                'description' => 'Active celebration and inter-collegiate podium finishes during National Pharmacy Week (NPW), Pharma Poster Presentations, Patient Counselling contests, and Panache annual fest across Bundelkhand.',
                'icon' => 'fa-solid fa-trophy',
                'color_variant' => 'card-orange',
                'action_label' => 'SRGI Jhansi',
                'sort_order' => 8,
            ],
            [
                'group_key' => 'faculty',
                'group_label' => 'Academic FDP',
                'badge' => '2025',
                'title' => 'FDPs, Pharmacovigilance & Skill Certifications',
                'description' => 'Continuous faculty upskilling via AICTE/PCI Faculty Development Programmes (FDPs), MOOCs, clinical trial workshops, and national seminars on cGMP and regulatory affairs.',
                'icon' => 'fa-solid fa-certificate',
                'color_variant' => 'card-teal',
                'action_label' => 'IQAC / Pharmacy Cell',
                'sort_order' => 9,
            ],
            [
                'group_key' => 'placement',
                'group_label' => 'Corporate Link',
                'badge' => '2025',
                'title' => 'Pharma Industry MoUs & Hospital Training Tie-ups',
                'description' => 'Executed strategic tie-ups with pharmaceutical manufacturing plants, clinical hospitals, and formulation R&D units for compulsory B.Pharm & D.Pharm industrial and hospital internships.',
                'icon' => 'fa-solid fa-handshake',
                'image_url' => '/assets/comapanylogo1.png',
                'color_variant' => 'card-blue',
                'action_label' => 'Industry & Hospital Cell',
                'sort_order' => 10,
            ],
            [
                'group_key' => 'student',
                'group_label' => 'Innovation',
                'badge' => '2025',
                'title' => 'Herbal Formulation & Zonal Pharma Model Awards',
                'description' => 'Pharmacy students earned top honors in regional technical exhibitions for developing herbal cosmeceuticals, sustained-release formulations, and medicinal plant authentication models.',
                'icon' => 'fa-solid fa-lightbulb',
                'image_url' => '/assets/programimg.jpg',
                'color_variant' => 'card-green',
                'action_label' => 'Zonal Exhibition',
                'sort_order' => 11,
            ],
            [
                'group_key' => 'faculty',
                'group_label' => 'Pedagogy',
                'badge' => '2025',
                'title' => 'Excellence in Outcome-Based Pharmacy Education',
                'description' => 'Honored for implementing structured Outcome-Based Education (OBE), dedicated mentor-mentee academic support, GPAT preparation cells, and student healthcare outreach camps.',
                'icon' => 'fa-solid fa-chalkboard-user',
                'image_url' => '/assets/director_vivek_tomar.png',
                'color_variant' => 'card-purple',
                'action_label' => 'Academic Council',
                'sort_order' => 12,
            ],
        ];
        foreach ($achievementCards as $card) {
            CmsBlockItem::firstOrCreate(
                ['section' => 'achievement', 'title' => $card['title']],
                array_merge($card, ['section' => 'achievement', 'is_active' => true])
            );
        }

        $galleryItems = [
            ['group_key' => 'photo', 'group_label' => 'Photo Gallery', 'title' => 'Sports & Athletic Meets', 'image_url' => '/assets/Home%20page/campus_gym.webp', 'icon' => 'fa-solid fa-camera', 'sort_order' => 1],
            ['group_key' => 'photo', 'group_label' => 'Photo Gallery', 'title' => 'Advanced R&D Laboratories', 'image_url' => '/assets/Home%20page/campus_smart_class.webp', 'icon' => 'fa-solid fa-camera', 'sort_order' => 2],
            ['group_key' => 'photo', 'group_label' => 'Photo Gallery', 'title' => 'Digital Resource Library', 'image_url' => '/assets/Home%20page/campus_library.webp', 'icon' => 'fa-solid fa-camera', 'sort_order' => 3],
            ['group_key' => 'photo', 'group_label' => 'Photo Gallery', 'title' => 'College of Pharmacy Infrastructure', 'image_url' => '/assets/Home%20page/campus_cop.webp', 'icon' => 'fa-solid fa-camera', 'sort_order' => 4],
            ['group_key' => 'photo', 'group_label' => 'Photo Gallery', 'title' => 'Panache Annual Fest Star Night', 'image_url' => '/assets/Home%20page/pillar_bootcamp.webp', 'icon' => 'fa-solid fa-camera', 'sort_order' => 5],
            ['group_key' => 'photo', 'group_label' => 'Photo Gallery', 'title' => 'Annual Convocation & Campus Life', 'image_url' => '/assets/Home%20page/campus_students.jpg', 'icon' => 'fa-solid fa-camera', 'sort_order' => 6],
            ['group_key' => 'video', 'group_label' => 'Video Gallery', 'title' => 'SRGI Jhansi Campus Tour Walkthrough', 'image_url' => '/assets/Home%20page/campus_cop.webp', 'action_url' => 'https://www.youtube.com/embed/4UvvcVd9g8E', 'icon' => 'fa-solid fa-video', 'sort_order' => 7],
            ['group_key' => 'video', 'group_label' => 'Video Gallery', 'title' => 'Annual Cultural Fest Panache Highlights', 'image_url' => '/assets/Home%20page/pillar_bootcamp.webp', 'action_url' => 'https://www.youtube.com/embed/4UvvcVd9g8E', 'icon' => 'fa-solid fa-video', 'sort_order' => 8],
            ['group_key' => 'video', 'group_label' => 'Video Gallery', 'title' => 'National Pharmacy Week & Seminar', 'image_url' => '/assets/Home%20page/pillar_visit.webp', 'action_url' => 'https://www.youtube.com/embed/4UvvcVd9g8E', 'icon' => 'fa-solid fa-video', 'sort_order' => 9],
            ['group_key' => 'video', 'group_label' => 'Video Gallery', 'title' => 'International Yoga Sangam 2026', 'image_url' => '/assets/Home%20page/event_yoga.jpeg', 'action_url' => 'https://www.youtube.com/embed/4UvvcVd9g8E', 'icon' => 'fa-solid fa-video', 'sort_order' => 10],
        ];
        foreach ($galleryItems as $gal) {
            CmsBlockItem::firstOrCreate(
                ['section' => 'gallery', 'title' => $gal['title']],
                array_merge($gal, ['section' => 'gallery', 'is_active' => true])
            );
        }

        $lifeGalleryPhotos = [
            ['title' => 'Photo Gallery', 'image_url' => 'assets/efe at SRGI/Photo Gallery.jpg', 'sort_order' => 1],
            ['title' => 'Lab', 'image_url' => 'assets/efe at SRGI/Lab.jpg', 'sort_order' => 2],
            ['title' => 'Sports & Athletics Trophy', 'image_url' => 'assets/efe at SRGI/694fde4c2fce3.jpg', 'sort_order' => 3],
            ['title' => 'Cultural Stage Celebration', 'image_url' => 'assets/efe at SRGI/694fddf4ef6dd.jpg', 'sort_order' => 4],
            ['title' => 'Panache Awards Ceremony', 'image_url' => 'assets/efe at SRGI/694fdde312cb0.jpg', 'sort_order' => 5],
            ['title' => 'Gym', 'image_url' => 'assets/efe at SRGI/694fdf4a412b2.jpg', 'sort_order' => 6],
            ['title' => 'Library', 'image_url' => 'assets/efe at SRGI/694fcf7e0ef62.jpg', 'sort_order' => 7],
            ['title' => 'Common Room', 'image_url' => 'assets/efe at SRGI/694fd6ee4983f.jpg', 'sort_order' => 8],
            ['title' => 'Cafeteria', 'image_url' => 'assets/efe at SRGI/692008c47d6dd.jpg', 'sort_order' => 9],
            ['title' => 'Students', 'image_url' => 'assets/efe at SRGI/694fdc63979b9.jpg', 'sort_order' => 10],
            ['title' => 'Hostel', 'image_url' => 'assets/efe at SRGI/694fd2fca2202.jpeg', 'sort_order' => 11],
            ['title' => 'Transport', 'image_url' => 'assets/efe at SRGI/694fdf29b36a6.jpeg', 'sort_order' => 12],
            ['title' => 'Smart Class', 'image_url' => 'assets/efe at SRGI/694fda668c5e0.jpg', 'sort_order' => 13],
            ['title' => 'Program', 'image_url' => 'assets/efe at SRGI/694fd5dbb009d.jpg', 'sort_order' => 14],
        ];
        foreach ($lifeGalleryPhotos as $lPhoto) {
            CmsBlockItem::firstOrCreate(
                ['section' => 'life_gallery', 'image_url' => $lPhoto['image_url']],
                array_merge($lPhoto, ['section' => 'life_gallery', 'icon' => 'fa-solid fa-image', 'is_active' => true])
            );
        }

        HeroBanner::where('image_url', 'like', '%/assets/home%')->get()->each(function (HeroBanner $banner): void {
            $banner->update(['image_url' => str_ireplace(['/assets/home page/', '/assets/home%20page/'], ['/assets/Home page/', '/assets/Home%20page/'], (string) $banner->image_url)]);
        });

        CmsBlockItem::where('image_url', 'like', '%/assets/home%')->get()->each(function (CmsBlockItem $item): void {
            $item->update(['image_url' => str_ireplace(['/assets/home page/', '/assets/home%20page/'], ['/assets/Home page/', '/assets/Home%20page/'], (string) $item->image_url)]);
        });
    }
}
