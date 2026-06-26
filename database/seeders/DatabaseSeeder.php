<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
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
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'fullname' => 'Admin ImpulsLabs',
                'email' => 'admin@impulslabs.test',
                'role' => 'admin',
                'password' => Hash::make('Admin#123'),
            ],
        );

        $author = User::updateOrCreate(
            ['username' => 'author'],
            [
                'fullname' => 'Author ImpulsLabs',
                'email' => 'author@impulslabs.test',
                'role' => 'author',
                'password' => Hash::make('Author#123'),
            ],
        );

        $guestAuthor = User::updateOrCreate(
            ['username' => 'editor'],
            [
                'fullname' => 'Editor Konten',
                'email' => 'editor@impulslabs.test',
                'role' => 'author',
                'password' => Hash::make('Editor#123'),
            ],
        );

        $categories = collect([
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => 'Artikel seputar teknologi, software, dan tools digital.',
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'description' => 'Insight bisnis, operasional, dan pertumbuhan produk.',
            ],
            [
                'name' => 'Design',
                'slug' => 'design',
                'description' => 'Pembahasan UI, UX, dan pengalaman pengguna.',
            ],
        ])->mapWithKeys(function (array $category) {
            $model = Category::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ],
            );

            return [$category['slug'] => $model];
        });

        $articles = collect([
            [
                'title' => 'Membangun Workflow Konten yang Lebih Rapi',
                'slug' => 'membangun-workflow-konten-yang-lebih-rapi',
                'description' => 'Panduan singkat membuat proses editorial yang konsisten dari ide sampai publikasi.',
                'content' => '<p>Workflow konten yang rapi membantu tim menulis, meninjau, dan menerbitkan artikel tanpa kehilangan konteks.</p><p>Mulailah dari kategori yang jelas, status draft dan published, lalu gunakan dashboard untuk memantau progres setiap artikel.</p>',
                'status' => 'published',
                'category' => 'business',
                'user' => $author,
            ],
            [
                'title' => 'Checklist Dasar Sebelum Artikel Dipublikasikan',
                'slug' => 'checklist-dasar-sebelum-artikel-dipublikasikan',
                'description' => 'Hal penting yang perlu dicek sebelum artikel tampil untuk pembaca.',
                'content' => '<p>Sebelum artikel dipublikasikan, pastikan judul jelas, slug mudah dibaca, kategori sesuai, dan ringkasan mewakili isi artikel.</p><ul><li>Periksa struktur heading.</li><li>Pastikan konten tidak kosong.</li><li>Cek kembali typo dan konsistensi istilah.</li></ul>',
                'status' => 'published',
                'category' => 'design',
                'user' => $guestAuthor,
            ],
            [
                'title' => 'Memakai API Artikel untuk Halaman Publik',
                'slug' => 'memakai-api-artikel-untuk-halaman-publik',
                'description' => 'Contoh penggunaan endpoint artikel published untuk halaman pembaca.',
                'content' => '<p>Halaman publik dapat memakai endpoint <strong>GET /api/v1/articles</strong> untuk menampilkan daftar artikel yang sudah published.</p><p>Gunakan parameter search, limit, dan page untuk membuat pengalaman browsing yang nyaman.</p>',
                'status' => 'published',
                'category' => 'technology',
                'user' => $author,
            ],
            [
                'title' => 'Draft Rencana Fitur Moderasi',
                'slug' => 'draft-rencana-fitur-moderasi',
                'description' => 'Draft internal untuk pengembangan fitur moderasi lanjutan.',
                'content' => '<p>Artikel ini masih berupa draft dan tidak muncul di halaman publik sampai statusnya diubah menjadi published.</p>',
                'status' => 'draft',
                'category' => 'technology',
                'user' => $admin,
            ],
        ])->map(function (array $article) use ($categories) {
            return Article::updateOrCreate(
                ['slug' => $article['slug']],
                [
                    'user_id' => $article['user']->id,
                    'category_id' => $categories[$article['category']]->id,
                    'title' => $article['title'],
                    'thumbnail' => null,
                    'description' => $article['description'],
                    'content' => $article['content'],
                    'status' => $article['status'],
                ],
            );
        });

        $publishedArticles = $articles->where('status', 'published')->values();

        $publishedArticles->each(function (Article $article, int $index) {
            Comment::where('article_id', $article->id)->whereIn('email', [
                'reader.one@example.test',
                'reader.two@example.test',
            ])->delete();

            Comment::create([
                'article_id' => $article->id,
                'name' => 'Reader One',
                'email' => 'reader.one@example.test',
                'message' => 'Artikelnya jelas dan mudah diikuti.',
            ]);

            if ($index < 2) {
                Comment::create([
                    'article_id' => $article->id,
                    'name' => 'Reader Two',
                    'email' => 'reader.two@example.test',
                    'message' => 'Bagian checklist-nya membantu untuk kebutuhan testing.',
                ]);
            }
        });
    }
}
