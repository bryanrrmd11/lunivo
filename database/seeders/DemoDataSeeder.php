<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Team;
use App\Models\SocialAccount;
use App\Models\Post;
use App\Models\Analytics;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::where('email', 'admin@lunivo.com')->first();
        $member = User::where('email', 'budi@lunivo.com')->first();

        // Buat Team
        $team = Team::create([
            'owner_id'    => $owner->id,
            'name'        => 'Lunivo Agency',
            'slug'        => 'lunivo-agency',
            'description' => 'Tim digital marketing utama',
            'is_active'   => true,
        ]);

        // Tambah member ke tim
        $team->members()->attach($owner->id, [
            'role'      => 'admin',
            'joined_at' => now(),
        ]);
        $team->members()->attach($member->id, [
            'role'      => 'member',
            'joined_at' => now(),
        ]);

        // Buat Social Accounts
        $platforms = [
            ['platform' => 'instagram', 'account_name' => '@lunivo.id',      'followers_count' => 12500],
            ['platform' => 'twitter',   'account_name' => '@lunivo_official', 'followers_count' => 8200],
            ['platform' => 'linkedin',  'account_name' => 'Lunivo Agency',    'followers_count' => 3400],
            ['platform' => 'tiktok',    'account_name' => '@lunivo.viral',    'followers_count' => 45000],
        ];

        $accounts = [];
        foreach ($platforms as $p) {
            $accounts[] = SocialAccount::create([
                'user_id'          => $owner->id,
                'team_id'          => $team->id,
                'platform'         => $p['platform'],
                'account_name'     => $p['account_name'],
                'followers_count'  => $p['followers_count'],
                'is_active'        => true,
            ]);
        }

        // Buat Posts & Analytics demo
        $statuses = ['published', 'published', 'scheduled', 'draft'];
        $contents = [
            'Konsistensi adalah kunci kesuksesan di sosial media. Posting setiap hari bukan berarti tanpa strategi! 🚀 #DigitalMarketing #Lunivo',
            'Tahukah kamu? 80% keputusan pembelian dipengaruhi oleh konten media sosial. Pastikan brand kamu tampil profesional! 💡',
            'Tips Selasa: Gunakan hook yang kuat di 3 detik pertama videomu untuk menahan penonton lebih lama. 🎯 #ContentCreator',
            'Coming soon — sesuatu yang besar sedang kami siapkan untuk brand kamu. Stay tuned! 👀',
        ];

        foreach ($accounts as $i => $account) {
            $post = Post::create([
                'user_id'           => $owner->id,
                'team_id'           => $team->id,
                'social_account_id' => $account->id,
                'content'           => $contents[$i],
                'platform'          => $account->platform,
                'status'            => $statuses[$i],
                'scheduled_at'      => $statuses[$i] === 'scheduled' ? now()->addDays(2) : null,
                'published_at'      => $statuses[$i] === 'published' ? now()->subDays($i + 1) : null,
                'hashtags'          => '#lunivo #digitalmarketing',
            ]);

            if ($statuses[$i] === 'published') {
                // Buat analytics 7 hari terakhir
                for ($d = 6; $d >= 0; $d--) {
                    Analytics::create([
                        'post_id'           => $post->id,
                        'social_account_id' => $account->id,
                        'date'              => now()->subDays($d)->toDateString(),
                        'likes'             => rand(80, 500),
                        'comments'          => rand(10, 80),
                        'shares'            => rand(5, 60),
                        'reach'             => rand(500, 5000),
                        'impressions'       => rand(800, 8000),
                        'clicks'            => rand(20, 200),
                        'engagement_rate'   => round(rand(15, 65) / 10, 1),
                    ]);
                }
            }
        }
    }
}