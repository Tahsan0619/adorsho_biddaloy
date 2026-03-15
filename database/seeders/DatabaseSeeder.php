<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, SchoolSetting, AcademicYear, ClassRoom, Section, Subject, Teacher, Student, Guardian, Enrollment, FeeCategory, SalaryGrade, ExamType, Notice, Gallery, GalleryImage, Achievement, Event};
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        $roles = ['super-admin', 'admin', 'teacher', 'student', 'guardian'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // School Settings
        SchoolSetting::firstOrCreate(['id' => 1], [
            'school_name' => 'আদর্শ মাধ্যমিক বিদ্যালয়',
            'school_name_bn' => 'আদর্শ মাধ্যমিক বিদ্যালয়',
            'eiin_number' => '123456',
            'address' => 'Mirpur-10, Dhaka-1216, Bangladesh',
            'phone' => '01712345678',
            'email' => 'info@school.edu.bd',
            'established_year' => '2000',
        ]);

        // Academic Year
        $academicYear = AcademicYear::firstOrCreate(
            ['name' => '2024'],
            ['start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'is_current' => true]
        );

        // Super Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@school.com'],
            [
                'name' => 'Super Admin',
                'phone' => '01700000001',
                'password' => Hash::make('Admin@123'),
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('super-admin');

        // Admin user
        $adminUser = User::firstOrCreate(
            ['email' => 'admin2@school.com'],
            [
                'name' => 'Admin User',
                'phone' => '01700000002',
                'password' => Hash::make('Admin@123'),
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $adminUser->assignRole('admin');

        // Classes
        $classes = [];
        foreach (['Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5', 'Class 6', 'Class 7', 'Class 8', 'Class 9', 'Class 10'] as $className) {
            $classes[] = ClassRoom::firstOrCreate(
                ['name' => $className],
                ['numeric_level' => (int) filter_var($className, FILTER_SANITIZE_NUMBER_INT)]
            );
        }

        // Sections per class
        $sections = [];
        foreach ($classes as $class) {
            foreach (['A', 'B'] as $sectionName) {
                $sections[] = Section::firstOrCreate(
                    ['name' => $sectionName, 'class_id' => $class->id],
                    ['capacity' => 40]
                );
            }
        }

        // Subjects per class (Bangladesh curriculum standard)
        $subjectDefs = [
            ['name' => 'Bangla 1st Paper', 'name_bn' => 'বাংলা ১ম পত্র', 'code_prefix' => 'BNG1'],
            ['name' => 'Bangla 2nd Paper', 'name_bn' => 'বাংলা ২য় পত্র', 'code_prefix' => 'BNG2'],
            ['name' => 'English 1st Paper', 'name_bn' => 'ইংরেজি ১ম পত্র', 'code_prefix' => 'ENG1'],
            ['name' => 'English 2nd Paper', 'name_bn' => 'ইংরেজি ২য় পত্র', 'code_prefix' => 'ENG2'],
            ['name' => 'Mathematics', 'name_bn' => 'গণিত', 'code_prefix' => 'MTH'],
            ['name' => 'Religion', 'name_bn' => 'ধর্ম ও নৈতিক শিক্ষা', 'code_prefix' => 'REL'],
            ['name' => 'BGS', 'name_bn' => 'বাংলাদেশ ও বিশ্বপরিচয়', 'code_prefix' => 'BGS'],
            ['name' => 'Science', 'name_bn' => 'বিজ্ঞান', 'code_prefix' => 'SCI'],
            ['name' => 'ICT', 'name_bn' => 'তথ্য ও যোগাযোগ প্রযুক্তি', 'code_prefix' => 'ICT'],
        ];
        foreach ($classes as $class) {
            $sort = 1;
            foreach ($subjectDefs as $sd) {
                Subject::firstOrCreate(
                    ['code' => $sd['code_prefix'] . '-' . $class->numeric_level],
                    [
                        'name' => $sd['name'],
                        'name_bn' => $sd['name_bn'],
                        'class_id' => $class->id,
                        'full_marks' => 100,
                        'pass_marks' => 33,
                        'is_optional' => false,
                        'sort_order' => $sort++,
                    ]
                );
            }
        }

        // Fee Categories
        foreach (['Tuition Fee', 'Admission Fee', 'Exam Fee', 'Library Fee', 'Transport Fee'] as $feeName) {
            FeeCategory::firstOrCreate(['name' => $feeName], ['description' => $feeName . ' for the academic year']);
        }

        // Salary Grades
        foreach ([
            ['name' => 'Grade 1', 'basic_salary' => 30000],
            ['name' => 'Grade 2', 'basic_salary' => 25000],
            ['name' => 'Grade 3', 'basic_salary' => 20000],
        ] as $grade) {
            SalaryGrade::firstOrCreate(
                ['name' => $grade['name']],
                ['basic_salary' => $grade['basic_salary'], 'house_allowance' => $grade['basic_salary'] * 0.5, 'medical_allowance' => 1500]
            );
        }

        // Teachers (10)
        $teacherNames = [
            ['name' => 'Md. Karim Ahmed', 'name_bn' => 'মো. করিম আহমেদ', 'designation' => 'Senior Teacher', 'department' => 'Science'],
            ['name' => 'Fatima Begum', 'name_bn' => 'ফাতেমা বেগম', 'designation' => 'Senior Teacher', 'department' => 'Mathematics'],
            ['name' => 'Abdul Rahman', 'name_bn' => 'আব্দুল রহমান', 'designation' => 'Assistant Teacher', 'department' => 'English'],
            ['name' => 'Nasreen Akter', 'name_bn' => 'নাসরীন আক্তার', 'designation' => 'Assistant Teacher', 'department' => 'Bangla'],
            ['name' => 'Md. Hasan Ali', 'name_bn' => 'মো. হাসান আলী', 'designation' => 'Assistant Teacher', 'department' => 'Social Science'],
            ['name' => 'Ayesha Siddiqua', 'name_bn' => 'আয়েশা সিদ্দিকা', 'designation' => 'Junior Teacher', 'department' => 'Science'],
            ['name' => 'Md. Rafiq Islam', 'name_bn' => 'মো. রফিক ইসলাম', 'designation' => 'Junior Teacher', 'department' => 'ICT'],
            ['name' => 'Salma Khatun', 'name_bn' => 'সালমা খাতুন', 'designation' => 'Junior Teacher', 'department' => 'Religion'],
            ['name' => 'Md. Jubayer Hossain', 'name_bn' => 'মো. জুবায়ের হোসেন', 'designation' => 'PT Teacher', 'department' => 'Physical Education'],
            ['name' => 'Rehana Parveen', 'name_bn' => 'রেহানা পারভীন', 'designation' => 'Head Teacher', 'department' => 'Administration'],
        ];

        foreach ($teacherNames as $i => $t) {
            $user = User::firstOrCreate(
                ['email' => 'teacher' . ($i + 1) . '@school.com'],
                [
                    'name' => $t['name'],
                    'phone' => '0171000' . str_pad($i + 10, 4, '0', STR_PAD_LEFT),
                    'password' => Hash::make('Teacher@123'),
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
            $user->assignRole('teacher');

            Teacher::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'teacher_id' => 'T' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                    'full_name' => $t['name'],
                    'designation' => $t['designation'],
                    'department' => $t['department'],
                    'joining_date' => '2020-01-01',
                    'qualification' => 'M.A., B.Ed.',
                ]
            );
        }

        // Guardian (10)
        $guardians = [];
        $guardianNames = [
            'Md. Shahidur Rahman', 'Jamal Uddin', 'Shafiqul Islam', 'Nurul Haque', 'Mizanur Rahman',
            'Kamal Hossain', 'Iqbal Ahmed', 'Tariqul Islam', 'Shariful Alam', 'Anwar Hossain',
        ];

        foreach ($guardianNames as $i => $gName) {
            $gUser = User::firstOrCreate(
                ['email' => 'guardian' . ($i + 1) . '@school.com'],
                [
                    'name' => $gName,
                    'phone' => '0181000' . str_pad($i + 10, 4, '0', STR_PAD_LEFT),
                    'password' => Hash::make('Guardian@123'),
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
            $gUser->assignRole('guardian');

            $guardians[] = Guardian::firstOrCreate(
                ['user_id' => $gUser->id],
                ['full_name' => $gName, 'relation' => 'father', 'occupation' => 'Business']
            );
        }

        // Students (50)
        $studentFirstNames = [
            'Arif', 'Ratul', 'Sadia', 'Tasnim', 'Farhan', 'Nusrat', 'Imran', 'Jannatul', 'Sakib', 'Raisa',
            'Tanvir', 'Mithila', 'Nahid', 'Sumaiya', 'Raihan', 'Lamia', 'Sabbir', 'Sharmin', 'Mahfuz', 'Nadia',
            'Ashikur', 'Fahmida', 'Rakib', 'Tanjina', 'Sohan', 'Mumtahina', 'Fahim', 'Taslima', 'Mehedi', 'Nusaiba',
            'Abir', 'Farzana', 'Shuvro', 'Mariam', 'Rifat', 'Laboni', 'Shimul', 'Jasmine', 'Tuhin', 'Afrin',
            'Rayhan', 'Shapla', 'Masud', 'Parvin', 'Limon', 'Tamanna', 'Emon', 'Rumana', 'Pavel', 'Shirin',
        ];

        for ($i = 0; $i < 50; $i++) {
            $classIndex = (int) floor($i / 5) % 10;
            $sectionIndex = ($classIndex * 2) + ($i % 2); // map to correct section for the class
            $guardianIndex = $i % 10;

            $sUser = User::firstOrCreate(
                ['email' => 'student' . ($i + 1) . '@school.com'],
                [
                    'name' => $studentFirstNames[$i] . ' ' . ($guardians[$guardianIndex]->user->name ?? 'Rahman'),
                    'phone' => '0191000' . str_pad($i + 10, 4, '0', STR_PAD_LEFT),
                    'password' => Hash::make('Student@123'),
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
            $sUser->assignRole('student');

            $student = Student::firstOrCreate(
                ['user_id' => $sUser->id],
                [
                    'student_id' => 'S' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                    'full_name' => $studentFirstNames[$i] . ' ' . ($guardians[$guardianIndex]->user->name ?? 'Rahman'),
                    'gender' => $i % 2 === 0 ? 'male' : 'female',
                    'father_name' => $guardians[$guardianIndex]->user->name ?? 'N/A',
                    'mother_name' => 'Mother of ' . $studentFirstNames[$i],
                    'class_id' => $classes[$classIndex]->id,
                    'section_id' => $sections[$sectionIndex]->id,
                    'roll_number' => $i % 5 + 1,
                    'guardian_id' => $guardians[$guardianIndex]->id,
                    'joined_date' => '2024-01-01',
                    'date_of_birth' => now()->subYears(rand(6, 16))->format('Y-m-d'),
                ]
            );

            Enrollment::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'class_id' => $classes[$classIndex]->id,
                    'academic_year_id' => $academicYear->id,
                ],
                [
                    'section_id' => $sections[$sectionIndex]->id,
                    'status' => 'active',
                ]
            );
        }

        // Exam Types
        foreach ([
            ['name' => '1st Term', 'short_name' => '1st', 'sort_order' => 1],
            ['name' => 'Half Yearly', 'short_name' => 'Half', 'sort_order' => 2],
            ['name' => 'Annual', 'short_name' => 'Annual', 'sort_order' => 3],
            ['name' => 'Test Exam', 'short_name' => 'Test', 'sort_order' => 4],
        ] as $et) {
            ExamType::firstOrCreate(['name' => $et['name']], $et);
        }

        // Notices
        foreach ([
            ['title' => 'বার্ষিক পরীক্ষার সূচি প্রকাশ', 'content' => 'বার্ষিক পরীক্ষা ২০২৪ এর সূচি প্রকাশিত হয়েছে। সকল শিক্ষার্থী ও অভিভাবকদের জানানো যাচ্ছে যে পরীক্ষা আগামী ডিসেম্বর মাসে অনুষ্ঠিত হবে।', 'category' => 'exam', 'audience' => 'all'],
            ['title' => 'শীতকালীন ছুটির নোটিশ', 'content' => 'আগামী ২০ ডিসেম্বর থেকে ৩১ ডিসেম্বর পর্যন্ত শীতকালীন ছুটি থাকবে। ১ জানুয়ারি থেকে ক্লাস শুরু হবে।', 'category' => 'holiday', 'audience' => 'all'],
            ['title' => 'ভর্তি বিজ্ঞপ্তি ২০২৫', 'content' => '২০২৫ শিক্ষাবর্ষের জন্য শ্রেণী ১ থেকে ১০ পর্যন্ত ভর্তি কার্যক্রম শুরু হয়েছে। আগ্রহী অভিভাবকগণ অনলাইনে আবেদন করতে পারবেন।', 'category' => 'admission', 'audience' => 'public'],
            ['title' => 'Annual Sports Day', 'content' => 'Our annual sports day will be held on 15th February 2025. All students are encouraged to participate in various events.', 'category' => 'event', 'audience' => 'all'],
            ['title' => 'ফলাফল প্রকাশিত - অর্ধবার্ষিক পরীক্ষা', 'content' => 'অর্ধবার্ষিক পরীক্ষা ২০২৪ এর ফলাফল প্রকাশিত হয়েছে। শিক্ষার্থীরা তাদের ড্যাশবোর্ড থেকে ফলাফল দেখতে পারবে।', 'category' => 'result', 'audience' => 'students'],
        ] as $notice) {
            Notice::firstOrCreate(
                ['title' => $notice['title']],
                array_merge($notice, ['is_published' => true, 'published_at' => now(), 'created_by' => $admin->id])
            );
        }

        // Gallery Albums
        foreach ([
            ['title' => 'বার্ষিক ক্রীড়া প্রতিযোগিতা ২০২৪', 'description' => 'আমাদের বিদ্যালয়ের বার্ষিক ক্রীড়া প্রতিযোগিতার আলোকচিত্র', 'category' => 'sports', 'event_date' => '2024-02-15'],
            ['title' => 'সরস্বতী পূজা ২০২৪', 'description' => 'সরস্বতী পূজা ও সাংস্কৃতিক অনুষ্ঠানের আলোকচিত্র', 'category' => 'cultural', 'event_date' => '2024-02-14'],
            ['title' => 'বিজ্ঞান মেলা ২০২৪', 'description' => 'বিদ্যালয়ের বিজ্ঞান মেলার আলোকচিত্র', 'category' => 'academic', 'event_date' => '2024-03-20'],
        ] as $gallery) {
            Gallery::firstOrCreate(
                ['title' => $gallery['title']],
                array_merge($gallery, ['is_published' => true])
            );
        }

        // Achievements
        foreach ([
            ['title' => 'জাতীয় বিজ্ঞান অলিম্পিয়াডে চ্যাম্পিয়ন', 'description' => 'আমাদের বিদ্যালয়ের শিক্ষার্থী জাতীয় বিজ্ঞান অলিম্পিয়াডে প্রথম স্থান অর্জন করেছে।', 'achievement_date' => '2024-06-15'],
            ['title' => 'আন্তঃস্কুল ক্রিকেট চ্যাম্পিয়নশিপ', 'description' => 'আন্তঃস্কুল ক্রিকেট প্রতিযোগিতায় আমাদের দল চ্যাম্পিয়ন হয়েছে।', 'achievement_date' => '2024-04-10'],
            ['title' => 'শতভাগ পাশের হার অর্জন', 'description' => 'এসএসসি পরীক্ষায় আমাদের বিদ্যালয় শতভাগ পাশের হার অর্জন করেছে।', 'achievement_date' => '2024-07-20'],
        ] as $ach) {
            Achievement::firstOrCreate(['title' => $ach['title']], array_merge($ach, ['is_published' => true]));
        }

        // Events
        foreach ([
            ['title' => 'বার্ষিক পুরষ্কার বিতরণী', 'description' => 'বার্ষিক পুরষ্কার বিতরণী ও সাংস্কৃতিক অনুষ্ঠান', 'event_type' => 'academic', 'start_date' => '2025-01-20', 'venue' => 'School Auditorium'],
            ['title' => 'স্বাধীনতা দিবস উদযাপন', 'description' => 'মহান স্বাধীনতা দিবস উদযাপন অনুষ্ঠান', 'event_type' => 'national', 'start_date' => '2025-03-26', 'venue' => 'School Ground'],
            ['title' => 'অভিভাবক সমাবেশ', 'description' => 'শিক্ষার্থীদের অগ্রগতি নিয়ে আলোচনা', 'event_type' => 'academic', 'start_date' => '2025-02-15', 'venue' => 'Conference Room'],
        ] as $event) {
            Event::firstOrCreate(['title' => $event['title']], array_merge($event, ['is_published' => true]));
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin: admin@school.com / Admin@123');
        $this->command->info('Teacher: teacher1@school.com / Teacher@123');
        $this->command->info('Student: student1@school.com / Student@123');
        $this->command->info('Guardian: guardian1@school.com / Guardian@123');
    }
}
