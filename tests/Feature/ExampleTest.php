<?php

it('la pagina de bienvenida retorna 200', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('la ruta de health check retorna 200', function () {
    $response = $this->get('/up');

    $response->assertStatus(200);
});
