<?php

namespace App\Http\Controllers;

use App\Services\Interfaces\StatusServiceInterface;
use Illuminate\Http\JsonResponse;

// Inheritance: mewarisi Controller, jadi bisa memakai $this->sukses() dari class induk.
class StatusController extends Controller
{
    public function __construct(private readonly StatusServiceInterface $status)
    {
    }

    public function index(): JsonResponse
    {
        return $this->sukses($this->status->semua());
    }
}
