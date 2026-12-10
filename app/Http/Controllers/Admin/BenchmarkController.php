<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Benchmark;
use App\Support\Stack;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BenchmarkController extends Controller
{
    public function show(Request $request): Response
    {
        return Inertia::render('admin/benchmark', [
            'jit' => [
                'status' => Stack::jit(),
                'mode' => ini_get('opcache.jit') ?: 'disable',
                'buffer' => ini_get('opcache.jit_buffer_size') ?: '0',
            ],
            'result' => $request->boolean('run') ? Benchmark::run() : null,
        ]);
    }
}
