<?php

test('guest is redirected from home to login and auth pages display MySITA', function () {
    $this->get('/home')->assertRedirect('/login');

    $this->get('/login')
        ->assertOk()
        ->assertSee('Login ke MySITA')
        ->assertSee('Masuk ke MySITA')
        ->assertDontSee('iRiset')
        ->assertDontSee('MySita');

    $this->get('/register')
        ->assertOk()
        ->assertSee('Registrasi Akun - MySITA')
        ->assertDontSee('iRiset')
        ->assertDontSee('MySita');
});

test('unauthenticated api requests return 401 json', function () {
    $this->getJson('/api/dosen')->assertUnauthorized();
    $this->getJson('/api/topik')->assertUnauthorized();
    $this->getJson('/api/mahasiswa')->assertUnauthorized();
    $this->getJson('/api/ruangan')->assertUnauthorized();
});
