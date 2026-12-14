<?php

$connection = @pg_connect(
    'host=localhost port=5433 dbname=soccer_chatbot user=postgres'
);

if ($connection === false) {
    throw new RuntimeException('Could not connect to PostgreSQL.');
}