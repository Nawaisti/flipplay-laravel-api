<?php

namespace Database\Seeders;

use App\Models\Media;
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
        $user1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@flipplay.test',
            'password' => Hash::make('password123'),
        ]);

        $user2 = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@flipplay.test',
            'password' => Hash::make('password123'),
        ]);

        $anime = Media::create([
            'title' => 'Attack on Titan',
            'type' => 'Anime',
            'genre' => 'Action, Dark Fantasy',
            'release_year' => 2013,
            'episodes' => 89,
            'duration' => 24,
            'synopsis' => 'Umat manusia bertarung melawan raksasa pemakan manusia yang disebut Titan di balik tembok raksasa.',
        ]);

        $film = Media::create([
            'title' => 'Interstellar',
            'type' => 'Film',
            'genre' => 'Sci-Fi, Adventure, Drama',
            'release_year' => 2014,
            'episodes' => null,
            'duration' => 169,
            'synopsis' => 'Sekelompok penjelajah luar angkasa melewati lubang cacing untuk mencari planet baru bagi umat manusia.',
        ]);

        $kdrama = Media::create([
            'title' => 'Reply 1988',
            'type' => 'KDrama',
            'genre' => 'Comedy, Family, Romance',
            'release_year' => 2015,
            'episodes' => 20,
            'duration' => 90,
            'synopsis' => 'Kisah persahabatan lima keluarga yang tinggal di lingkungan Ssangmun-dong pada tahun 1988.',
        ]);

        // Contoh relasi awal koleksi
        $user1->media()->attach([$anime->id, $film->id]);
        $user2->media()->attach([$kdrama->id]);
    }
}
