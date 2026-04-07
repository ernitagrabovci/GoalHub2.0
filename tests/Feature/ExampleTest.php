<?php

test('the root redirects to login when unauthenticated', function () {
    $response = $this->get('/');

    $response->assertRedirect('/login');
});
