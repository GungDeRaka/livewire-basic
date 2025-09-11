<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::create([
            'title' => 'The Journey Begins',
            'content' => 'Today marks the first day of my journey into blogging. I\'m filled with excitement...',
        ]);

        Post::create([
            'title' => 'A Stroll in the Park',
            'content' => 'I took a leisurely stroll in the park today. The sun was shining, birds were singing...',
        ]);

        Post::create([
            'title' => 'The Taste of Coffee',
            'content' => 'There\'s something magical about the first sip of coffee in the morning...',
        ]);

        Post::create([
            'title' => 'Moonlit Musings',
            'content' => 'Last night, I found myself gazing at the moon, lost in its silvery glow...',
        ]);

        Post::create([
            'title' => 'Rediscovering Art',
            'content' => 'Art has a profound way of touching the soul. Today, I revisited some of my favorite pieces...',
        ]);
    }
}
