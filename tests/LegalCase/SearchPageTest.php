<?php

it('opens search page', function () {
   $client = static::createClient();

   $client->request('GET', '/');

   $this->assertResponseIsSuccessful();
   $this->assertSelectorTextSame('h1', 'Consulta Processual');
});
