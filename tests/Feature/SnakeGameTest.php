<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\get;

it('renders the snake game page', function () {
    get('/')
        ->assertStatus(200)
        ->assertSee('贪吃蛇游戏');
});

it('has the snake game canvas', function () {
    get('/')
        ->assertStatus(200)
        ->assertSee('gameCanvas');
});

it('has the configuration panel', function () {
    get('/')
        ->assertStatus(200)
        ->assertSee('选择皮肤');
});

it('has the game stats panel', function () {
    get('/')
        ->assertStatus(200)
        ->assertSee('游戏统计');
});

it('has the skin selection panel', function () {
    get('/')
        ->assertStatus(200)
        ->assertSee('skin-preview');
});

it('has the achievement system', function () {
    get('/')
        ->assertStatus(200)
        ->assertSee('成就系统');
});

it('responds to snake route', function () {
    if (Route::has('snake')) {
        get(route('snake'))
            ->assertStatus(200);
    }
});

it('contains game control buttons', function () {
    get('/')
        ->assertStatus(200)
        ->assertSee('pause-btn');
});