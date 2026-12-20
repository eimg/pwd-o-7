<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::firstOrCreate(['email' => 'editor@fieldnotes.test'], ['name' => 'Alex Morgan', 'password' => bcrypt(Str::random(40))]);
        $stories = [
            'Travel' => ['The beauty of taking the slower road', 'A weekend with no destination'],
            'Design' => ['Finding inspiration in the everyday', 'Less, but a little more meaningful'],
            'Nature' => ['Where the mountains meet the morning', 'A quiet moment in the wild'],
            'Culture' => ['The places that bring us together', 'Small rituals, lasting connections'],
            'Living' => ['Making room for what matters', 'The art of a slower Sunday'],
            'Technology' => ['Building things with a human touch', 'A more thoughtful digital life'],
        ];
        foreach ($stories as $name => $titles) {
            $category = Category::firstOrCreate(['name' => $name]);
            foreach ($titles as $index => $title) {
                if (Post::where('title', $title)->exists()) {
                    continue;
                }
                $post = new Post(['title' => $title, 'category_id' => $category->id, 'feature_image' => 'https://picsum.photos/seed/'.strtolower($name).$index.'/1200/800', 'body' => "Sometimes the best discoveries happen when we pause long enough to notice what is already around us. A familiar path, a new conversation, a different way of looking at the everyday — each offers the beginning of a story.\n\nWe set out with curiosity and no particular expectations. Along the way, we found small details worth remembering: changing light, thoughtful gestures, and the quiet pleasure of being present.\n\nThis is an invitation to explore at your own pace. Take the long way home, ask another question, and leave a little space for something unexpected. The world has plenty of stories left to tell."]);
                $post->user()->associate($author);
                $post->save();
            }
        }
    }
}
