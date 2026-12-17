<?php

test('the home page redirects to the product catalogue', function () {
    $this->get('/')->assertRedirect('/products');
});
