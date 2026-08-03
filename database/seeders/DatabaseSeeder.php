<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Category::truncate();
        Post::truncate();
        Comment::truncate();
        Schema::enableForeignKeyConstraints();

        User::factory(100)->create();
        Category::factory(10)->create();
        Post::factory(50)
            ->recycle(User::all())
            ->recycle(Category::all())
            ->create();
        Comment::factory(100)
            ->recycle(User::all())
            ->recycle(Post::all())
            ->create();
    }
}
