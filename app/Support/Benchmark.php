<?php

namespace App\Support;

/**
 * A CPU-bound workload: the Mandelbrot set, computed pixel by pixel.
 *
 * Tight loops of float arithmetic are where PHP's JIT pays off; a page that
 * mostly waits on the database is not. Run it with the JIT off and on.
 */
class Benchmark
{
    /**
     * @return array{milliseconds: float, pixels: int, iterations: int, inside: int, jit: string}
     */
    public static function run(int $width = 480, int $height = 320, int $maxIterations = 400): array
    {
        $start = hrtime(true);
        $iterations = 0;
        $inside = 0;

        for ($y = 0; $y < $height; $y++) {
            $ci = $y / $height * 2.4 - 1.2;

            for ($x = 0; $x < $width; $x++) {
                $cr = $x / $width * 3.5 - 2.5;
                $zr = 0.0;
                $zi = 0.0;
                $i = 0;

                while ($i < $maxIterations && $zr * $zr + $zi * $zi <= 4.0) {
                    $next = $zr * $zr - $zi * $zi + $cr;
                    $zi = 2.0 * $zr * $zi + $ci;
                    $zr = $next;
                    $i++;
                }

                $iterations += $i;

                if ($i === $maxIterations) {
                    $inside++;
                }
            }
        }

        return [
            'milliseconds' => round((hrtime(true) - $start) / 1e6, 1),
            'pixels' => $width * $height,
            'iterations' => $iterations,
            'inside' => $inside,
            'jit' => Stack::jit(),
        ];
    }
}
