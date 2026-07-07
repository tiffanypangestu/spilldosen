<?php

namespace Database\Seeders;

use App\Models\BalasanDiskusi;
use App\Models\Bookmark;
use App\Models\Diskusi;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Database\Seeder;

class DiscussionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'Mahasiswa')->get();
        $dosens = Dosen::all();
        $courses = MataKuliah::all();

        // 1. Create Discussion Threads
        for ($i = 0; $i < 40; $i++) {
            $discussion = Diskusi::factory()->create([
                'user_id' => $users->random()->id,
            ]);

            // 2. Create Replies for each thread (0 to 6 replies)
            $replyCount = fake()->numberBetween(0, 6);
            $replies = [];

            for ($j = 0; $j < $replyCount; $j++) {
                $reply = BalasanDiskusi::factory()->create([
                    'diskusi_id' => $discussion->id,
                    'user_id' => $users->random()->id,
                ]);
                $replies[] = $reply;

                // 30% chance to trigger an in-app notification to the discussion owner
                if (fake()->boolean(30) && $discussion->user_id !== $reply->user_id) {
                    Notifikasi::create([
                        'user_id' => $discussion->user_id,
                        'judul' => 'Balasan Baru di Diskusi Anda',
                        'pesan' => $reply->user->nama . ' membalas diskusi "' . $discussion->judul . '"',
                        'tipe' => 'discussion',
                        'url' => '/discussions/' . $discussion->slug,
                        'sudah_dibaca' => false,
                    ]);
                }
            }

            // 3. Create Threaded (child) Replies for some parent replies
            foreach ($replies as $parentReply) {
                if (fake()->boolean(40)) {
                    BalasanDiskusi::factory()->create([
                        'diskusi_id' => $discussion->id,
                        'user_id' => $users->random()->id,
                        'parent_id' => $parentReply->id,
                    ]);
                }
            }
        }

        $discussions = Diskusi::all();

        // 4. Create Bookmarks (saved lectures, courses, and discussions)
        foreach ($users as $user) {
            // bookmark a random lecturer
            if (fake()->boolean(50)) {
                Bookmark::create([
                    'user_id' => $user->id,
                    'dosen_id' => $dosens->random()->id,
                    'mata_kuliah_id' => null,
                    'diskusi_id' => null,
                ]);
            }
            
            // bookmark a random course
            if (fake()->boolean(50)) {
                Bookmark::create([
                    'user_id' => $user->id,
                    'dosen_id' => null,
                    'mata_kuliah_id' => $courses->random()->id,
                    'diskusi_id' => null,
                ]);
            }

            // bookmark a random discussion thread
            if (fake()->boolean(30)) {
                Bookmark::create([
                    'user_id' => $user->id,
                    'dosen_id' => null,
                    'mata_kuliah_id' => null,
                    'diskusi_id' => $discussions->random()->id,
                ]);
            }
        }
    }
}
