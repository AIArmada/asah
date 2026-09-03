<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use App\Models\TrainingCourse;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if ($adminPassword = env('ASAH_ADMIN_PASSWORD')) {
            User::query()->updateOrCreate(
                ['email' => 'admin@asah.test'],
                [
                    'name' => 'Asah Admin',
                    'password' => Hash::make($adminPassword),
                ],
            );
        }

        $courses = [
            [
                'slug' => 'ai-untuk-profesional',
                'title' => 'AI untuk Profesional',
                'category' => 'AI untuk kerja',
                'level' => 'beginner',
                'short_description' => 'Bina workflow kerja yang lebih pantas, kemas dan yakin dengan AI.',
                'description' => "Kenali cara menggunakan AI sebagai rakan kerja harian — daripada menulis prompt yang jelas sehingga menghasilkan output yang boleh terus digunakan.\n\nSesi ini praktikal, santai dan sesuai untuk profesional yang mahu mula dengan langkah yang betul.",
                'duration_hours' => 3,
                'price_per_pax' => 590,
                'hero_image_url' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1400&q=85',
                'is_featured' => true,
                'is_published' => true,
                'sessions' => [
                    ['mode' => 'online', 'starts_at' => now()->addDays(8)->setTime(9, 30), 'ends_at' => now()->addDays(8)->setTime(12, 30), 'location' => 'Online via Zoom', 'meeting_url' => 'https://zoom.us/j/123456789', 'capacity' => 30],
                    ['mode' => 'offline', 'starts_at' => now()->addDays(18)->setTime(9, 30), 'ends_at' => now()->addDays(18)->setTime(12, 30), 'location' => 'Bangsar, Kuala Lumpur', 'meeting_url' => null, 'capacity' => 18],
                ],
            ],
            [
                'slug' => 'prompting-yang-menjadi',
                'title' => 'Prompting Yang Menjadi',
                'category' => 'Produktiviti',
                'level' => 'beginner',
                'short_description' => 'Tukar soalan biasa menjadi arahan AI yang menghasilkan jawapan lebih berguna.',
                'description' => "Prompt yang baik bukan tentang ayat yang panjang — tetapi konteks yang tepat.\n\nKita akan bina prompt untuk kerja sebenar seperti research, email, ringkasan, idea dan semakan dokumen.",
                'duration_hours' => 2,
                'price_per_pax' => 390,
                'hero_image_url' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1400&q=85',
                'is_featured' => true,
                'is_published' => true,
                'sessions' => [
                    ['mode' => 'online', 'starts_at' => now()->addDays(11)->setTime(14, 0), 'ends_at' => now()->addDays(11)->setTime(16, 0), 'location' => 'Online via Zoom', 'meeting_url' => 'https://zoom.us/j/987654321', 'capacity' => 40],
                ],
            ],
            [
                'slug' => 'automasi-operasi-dengan-ai',
                'title' => 'Automasi Operasi Dengan AI',
                'category' => 'Automasi',
                'level' => 'intermediate',
                'short_description' => 'Cari kerja berulang yang boleh diautomasi dan reka proses yang lebih ringan.',
                'description' => "Bawa satu proses kerja sebenar dan kita pecahkan bersama. Anda akan pulang dengan peta automasi yang jelas serta langkah susulan yang realistik.\n\nSesuai untuk team operasi, admin dan pemilik bisnes.",
                'duration_hours' => 4,
                'price_per_pax' => 790,
                'hero_image_url' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1400&q=85',
                'is_featured' => true,
                'is_published' => true,
                'sessions' => [
                    ['mode' => 'offline', 'starts_at' => now()->addDays(15)->setTime(9, 0), 'ends_at' => now()->addDays(15)->setTime(13, 0), 'location' => 'Damansara Heights, Kuala Lumpur', 'meeting_url' => null, 'capacity' => 20],
                    ['mode' => 'online', 'starts_at' => now()->addDays(29)->setTime(9, 0), 'ends_at' => now()->addDays(29)->setTime(13, 0), 'location' => 'Online via Zoom', 'meeting_url' => 'https://zoom.us/j/222333444', 'capacity' => 30],
                ],
            ],
            [
                'slug' => 'ai-untuk-pemimpin-team',
                'title' => 'AI untuk Pemimpin Team',
                'category' => 'Leadership',
                'level' => 'intermediate',
                'short_description' => 'Bantu team bergerak lebih cepat dengan prinsip AI yang jelas dan selamat.',
                'description' => 'Bina budaya kerja yang bersedia untuk AI. Kita sentuh use case team, guardrail, kualiti output dan cara mengukur impak tanpa menambah kerumitan.',
                'duration_hours' => 3,
                'price_per_pax' => 690,
                'hero_image_url' => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1400&q=85',
                'is_featured' => false,
                'is_published' => true,
                'sessions' => [
                    ['mode' => 'offline', 'starts_at' => now()->addDays(22)->setTime(10, 0), 'ends_at' => now()->addDays(22)->setTime(13, 0), 'location' => 'Petaling Jaya', 'meeting_url' => null, 'capacity' => 16],
                ],
            ],
        ];

        foreach ($courses as $courseData) {
            $sessions = $courseData['sessions'];
            unset($courseData['sessions']);

            $course = TrainingCourse::query()->updateOrCreate(
                ['slug' => $courseData['slug']],
                $courseData,
            );

            foreach ($sessions as $session) {
                $course->sessions()->updateOrCreate(
                    ['starts_at' => $session['starts_at']],
                    $session,
                );
            }
        }

        $gallery = [
            ['title' => 'AI Sprint untuk Marketing Team', 'caption' => 'Team marketing bina workflow content yang lebih tersusun.', 'image_url' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1200&q=85'],
            ['title' => 'Hands-on Prompt Lab', 'caption' => 'Belajar melalui latihan yang dekat dengan kerja harian.', 'image_url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=85'],
            ['title' => 'AI untuk SME', 'caption' => 'Sesi santai, fokus dan penuh idea yang boleh dicuba terus.', 'image_url' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1200&q=85'],
            ['title' => 'Team Enablement Day', 'caption' => 'Satu hari untuk selaraskan cara team menggunakan AI.', 'image_url' => 'https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=1200&q=85'],
            ['title' => 'Workflow Clinic', 'caption' => 'Kita bedah proses kerja sebenar dan cari ruang untuk improve.', 'image_url' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=85'],
            ['title' => 'Founder Learning Circle', 'caption' => 'Perbualan praktikal tentang AI, bisnes dan masa depan kerja.', 'image_url' => 'https://images.unsplash.com/photo-1515169067868-5387ec356754?auto=format&fit=crop&w=1200&q=85'],
        ];

        foreach ($gallery as $index => $item) {
            GalleryItem::query()->updateOrCreate(
                ['title' => $item['title']],
                [...$item, 'event_date' => now()->subDays(($index + 1) * 21)->toDateString(), 'sort_order' => $index + 1],
            );
        }
    }
}
