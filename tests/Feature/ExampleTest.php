<?php

// test('the application returns a successful response', function (): void {
//     $response = $this->get('/');

//     $response->assertStatus(200);
// });


test('example', function () {
    $page = visit('/ideas');
 
    $page->assertSee('Log in');
});