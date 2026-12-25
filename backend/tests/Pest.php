<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Los tests de Feature arrancan Laravel y empiezan con la base de datos vacía
pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');
