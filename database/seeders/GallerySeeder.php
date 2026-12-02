<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Location;
use App\Models\Photo;
use App\Models\Setting;
use App\Models\Video;
use App\Models\VideoComment;
use App\Models\VideoLike;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Seed the gallery with albums, locations, media, comments, and likes.
     */
    public function run(): void
    {
        $mainLocation = Location::firstOrCreate(
            ['name' => 'SMK TI Dwiguna'],
            [
                'address' => 'Kampus SMK TI Dwiguna',
                'maps_embed_url' => config('gallery.school.maps_embed_url'),
            ],
        );

        $computerLab = Location::firstOrCreate(
            ['name' => 'Lab Komputer'],
            ['address' => 'Gedung Utama, Lantai 2'],
        );

        $hall = Location::firstOrCreate(
            ['name' => 'Aula Sekolah'],
            ['address' => 'Gedung Serbaguna'],
        );

        $schoolYard = Location::firstOrCreate(
            ['name' => 'Lapangan Sekolah'],
            ['address' => 'Area terbuka sekolah'],
        );

        $studentActivities = Album::firstOrCreate(
            ['name' => 'Kegiatan Siswa'],
            ['description' => 'Dokumentasi praktik, diskusi, dan kegiatan belajar sehari-hari.'],
        );

        $schoolFacilities = Album::firstOrCreate(
            ['name' => 'Fasilitas Sekolah'],
            ['description' => 'Gedung, laboratorium, dan ruang belajar SMK TI Dwiguna.'],
        );

        $achievements = Album::firstOrCreate(
            ['name' => 'Prestasi & Wisuda'],
            ['description' => 'Momen pameran karya, wisuda, dan prestasi siswa.'],
        );

        $photos = [
            [
                'title' => 'Praktik Coding di Lab Komputer',
                'description' => 'Siswa jurusan Teknologi Informasi belajar membangun aplikasi web langsung di lab komputer. Fokus, kolaboratif, dan penuh ide baru.',
                'image_path' => 'images/gallery/computer-lab.jpg',
                'location_id' => $computerLab->id,
                'album' => $studentActivities,
                'comments' => [
                    ['Rina', 'seed-rina', 'Lab-nya keren banget, semangat terus teman-teman!'],
                    ['Bagas', 'seed-bagas', 'Praktik kayak gini bikin cepat paham materi. Mantap!'],
                ],
            ],
            [
                'title' => 'Gedung Sekolah yang Nyaman',
                'description' => 'Fasad gedung utama SMK TI Dwiguna. Lingkungan yang rapi dan nyaman untuk belajar setiap hari.',
                'image_path' => 'images/gallery/school-building.jpg',
                'location_id' => $mainLocation->id,
                'album' => $schoolFacilities,
                'comments' => [
                    ['Sinta', 'seed-sinta', 'Bangga jadi bagian dari sekolah ini.'],
                    ['Dimas', 'seed-dimas', 'Halamannya luas, enak buat kegiatan bareng.'],
                ],
            ],
            [
                'title' => 'Pameran Karya Teknologi Siswa',
                'description' => 'Proyek robotika, IoT, dan aplikasi karya siswa dipamerkan di aula sekolah. Kreativitas dan kerja sama tim jadi sorotan.',
                'image_path' => 'images/gallery/tech-expo.jpg',
                'location_id' => $hall->id,
                'album' => $achievements,
                'comments' => [
                    ['Fajar', 'seed-fajar', 'Proyek IoT-nya keren, semoga tahun depan makin banyak karya.'],
                    ['Nadia', 'seed-nadia', 'Kegiatannya seru, banyak ide baru yang bisa dicoba.'],
                    ['Raka', 'seed-raka', 'Bangga lihat karya teman-teman sekelas!'],
                ],
            ],
            [
                'title' => 'Wisuda Angkatan Terbaru',
                'description' => 'Momen bahagia pelepasan siswa angkatan terbaru. Selamat melanjutkan perjalanan, tetap jaga nama baik sekolah!',
                'image_path' => 'images/gallery/graduation.jpg',
                'location_id' => $hall->id,
                'album' => $achievements,
                'comments' => [
                    ['Ayu', 'seed-ayu', 'Selamat untuk semua lulusan!'],
                    ['Bima', 'seed-bima', 'Terharu lihat momen ini, sukses selalu alumni.'],
                ],
            ],
            [
                'title' => 'Suasana Belajar di Kelas',
                'description' => 'Pembelajaran kolaboratif di kelas dengan diskusi kelompok dan presentasi. Setiap siswa punya kesempatan untuk tampil.',
                'image_path' => 'images/gallery/classroom.jpg',
                'location_id' => $mainLocation->id,
                'album' => $studentActivities,
                'comments' => [
                    ['Citra', 'seed-citra', 'Suasana kelasnya hidup, diskusinya seru.'],
                    ['Yoga', 'seed-yoga', 'Belajar sambil praktik memang paling efektif.'],
                ],
            ],
            [
                'title' => 'Kegiatan di Lapangan Sekolah',
                'description' => 'Lapangan sekolah jadi tempat favorit untuk olahraga, upacara, dan kegiatan bersama. Ruang terbuka yang asri dan nyaman.',
                'image_path' => 'images/gallery/tech-expo.jpg',
                'location_id' => $schoolYard->id,
                'album' => $schoolFacilities,
                'comments' => [
                    ['Wulan', 'seed-wulan', 'Lapangan luas, cocok buat kegiatan bareng.'],
                ],
            ],
        ];

        foreach ($photos as $index => $data) {
            $photo = Photo::firstOrCreate(
                ['title' => $data['title']],
                [
                    'description' => $data['description'],
                    'image_path' => $data['image_path'],
                    'location_id' => $data['location_id'],
                    'album_id' => $data['album']->id,
                ],
            );

            if ($photo->album_id === null) {
                $photo->update(['album_id' => $data['album']->id]);
            }

            if ($photo->comments()->doesntExist()) {
                foreach ($data['comments'] as [$author, $token, $body]) {
                    Comment::create([
                        'photo_id' => $photo->id,
                        'author_name' => $author,
                        'visitor_token' => $token,
                        'body' => $body,
                    ]);
                }
            }

            if ($photo->likes()->doesntExist()) {
                foreach (range(1, 6 + ($index * 2)) as $likeIndex) {
                    Like::create([
                        'photo_id' => $photo->id,
                        'visitor_token' => "seed-like-{$photo->id}-{$likeIndex}",
                    ]);
                }
            }
        }

        $video = Video::firstOrCreate(
            ['title' => 'Sorotan Kegiatan Sekolah'],
            [
                'description' => 'Cuplikan singkat suasana belajar dan kegiatan seru di SMK TI Dwiguna.',
                'video_path' => 'videos/school-highlights.mp4',
                'location_id' => $mainLocation->id,
                'album_id' => $studentActivities->id,
            ],
        );

        if ($video->comments()->doesntExist()) {
            foreach ([
                ['Dinda', 'seed-video-dinda', 'Videonya bikin makin penasaran sama kegiatan sekolah.'],
                ['Rangga', 'seed-video-rangga', 'Keren! Suasananya hidup banget.'],
            ] as [$author, $token, $body]) {
                VideoComment::create([
                    'video_id' => $video->id,
                    'author_name' => $author,
                    'visitor_token' => $token,
                    'body' => $body,
                ]);
            }
        }

        if ($video->likes()->doesntExist()) {
            foreach (range(1, 8) as $likeIndex) {
                VideoLike::create([
                    'video_id' => $video->id,
                    'visitor_token' => "seed-video-like-{$video->id}-{$likeIndex}",
                ]);
            }
        }

        Setting::setMany([
            'school_name' => config('gallery.school.name'),
            'tagline' => config('gallery.school.tagline'),
            'address' => config('gallery.school.address'),
            'maps_embed_url' => config('gallery.school.maps_embed_url'),
            'maps_link' => config('gallery.school.maps_link'),
        ]);
    }
}
