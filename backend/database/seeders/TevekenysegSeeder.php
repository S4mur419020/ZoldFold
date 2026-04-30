<?php

namespace Database\Seeders;

use App\Models\tevekenyseg;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TevekenysegSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        tevekenyseg::insert([
            ['tevekenyseg_nev' => 'kerékpárral jöttem iskolába', 'pontszam' => 20],
            ['tevekenyseg_nev' => 'rollerrel jöttem iskolába', 'pontszam' => 30],
            ['tevekenyseg_nev' => '10 km-t gyalogoltam buszozás helyett ', 'pontszam' => 10],
            ['tevekenyseg_nev' => 'ültettem fát ', 'pontszam' => 30],
            ['tevekenyseg_nev' => 'ültettem virágot ', 'pontszam' => 50],
            ['tevekenyseg_nev' => 'ültettem egyéb növényt ', 'pontszam' => 50],
            ['tevekenyseg_nev' => 'kevesebb vizet használtam a fürdéshez ', 'pontszam' => 60],
            ['tevekenyseg_nev' => 'összeszedtem a szemetet egy közterületen, erdőben, stb ', 'pontszam' => 40],
            ['tevekenyseg_nev' => 'tartós szatyorba vásároltam, nem nylonba ', 'pontszam' => 20],
            ['tevekenyseg_nev' => 'nem használtam egyszer használatos műanyagot ', 'pontszam' => 20],
            ['tevekenyseg_nev' => 'tartós csomagolású terméket vásároltam - pl üvegbe vettem a tejet, nem használtam', 'pontszam' => 30],
            ['tevekenyseg_nev' => 'környezetbarát csomagolású terméket vásároltam ', 'pontszam' => 30],
            ['tevekenyseg_nev' => 'kevesebb húst ettem a héten ', 'pontszam' => 50],
            ['tevekenyseg_nev' => 'ökológiai gazdaságból származó élelmiszert vettem ', 'pontszam' => 60],
            ['tevekenyseg_nev' => 'kirándultam, szabadban töltöttem időt a héten ', 'pontszam' => 70],
            ['tevekenyseg_nev' => 'kevesebb ruhát/terméket vásároltam a héten, hogy fenntarthatóbb legyen a környezet', 'pontszam' => 50],
            ['tevekenyseg_nev' => 'önkénteskedtem a Greenpeace-nél, vagy más zöld szervezetnél', 'pontszam' => 30],
        ]);
    }
}
