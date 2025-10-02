<?php

namespace App\Contracts;

use Illuminate\Http\JsonResponse;

interface SearchInterface {
     public function __invoke(array $data): JsonResponse;
}