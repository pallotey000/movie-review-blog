<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;
use Illuminate\Support\Str;

class MovieSeeder extends Seeder
{
    public function run()
    {
        $samples = [
            [
                'title'=>'Inception',
                'description'=>'A skilled thief steals information by infiltrating the subconscious...',
                'genre'=>'Sci-Fi',
                'release_year'=>2010,
                'director'=>'Christopher Nolan',
                'duration'=>148,
                'rating'=>8.8,
                'poster'=>'posters/inception.jpg',
            ],
            [
                'title'=>'The Shawshank Redemption',
                'description'=>'Two imprisoned men bond over a number of years...',
                'genre'=>'Drama',
                'release_year'=>1994,
                'director'=>'Frank Darabont',
                'duration'=>142,
                'rating'=>9.3,
                'poster'=>'posters/shawshank.jpg',
            ],
            [
                'title'=>'The Dark Knight',
                'description'=>'When the menace known as the Joker wreaks havoc...',
                'genre'=>'Action',
                'release_year'=>2008,
                'director'=>'Christopher Nolan',
                'duration'=>152,
                'rating'=>9.0,
                'poster'=>'posters/darkknight.jpg',
            ],
            // add more samples as you like
        ];

        foreach ($samples as $s) {
            $slug = Str::slug($s['title']);
            $original = $slug; $i = 1;
            while (Movie::where('slug', $slug)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $s['slug'] = $slug;
            $s['user_id'] = 1; // make sure a user with id=1 exists or set to null
            Movie::create($s);
        }
    }
}
