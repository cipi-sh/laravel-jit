import { Head, router } from '@inertiajs/react';
import { Cpu, LoaderCircle, Play } from 'lucide-react';
import { useState } from 'react';

import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { AdminLayout } from '@/layouts/admin-layout';

interface Props {
    jit: { status: string; mode: string; buffer: string };
    result: { milliseconds: number; pixels: number; iterations: number; inside: number; jit: string } | null;
}

const numbers = new Intl.NumberFormat('en');

export default function Benchmark({ jit, result }: Props) {
    const [running, setRunning] = useState(false);
    const on = jit.status.startsWith('On');

    function run() {
        router.get(
            '/admin/benchmark',
            { run: 1 },
            {
                preserveScroll: true,
                onStart: () => setRunning(true),
                onFinish: () => setRunning(false),
            },
        );
    }

    return (
        <AdminLayout
            title="JIT benchmark"
            description="A CPU-bound workload, run by the PHP that serves this page."
            actions={
                <Button onClick={run} disabled={running}>
                    {running ? <LoaderCircle className="animate-spin" /> : <Play />}
                    {result ? 'Run again' : 'Run the benchmark'}
                </Button>
            }
        >
            <Head title="JIT benchmark" />

            <div className="grid gap-4 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle className="flex items-center gap-2">
                            <Cpu className="size-4" />
                            PHP JIT
                        </CardTitle>
                        <CardDescription>The OPcache JIT settings of this app's PHP-FPM pool.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <dl className="grid gap-3 text-sm">
                            <Row label="Status">
                                <Badge variant={on ? 'default' : 'outline'}>{jit.status}</Badge>
                            </Row>
                            <Row label="opcache.jit">{jit.mode}</Row>
                            <Row label="opcache.jit_buffer_size">{jit.buffer}</Row>
                        </dl>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Mandelbrot set</CardTitle>
                        <CardDescription>
                            480 × 320 pixels, up to 400 iterations each: tight loops of float arithmetic.
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        {result ? (
                            <div className="flex flex-col gap-4">
                                <p className="text-4xl font-semibold tracking-tight tabular-nums">
                                    {numbers.format(result.milliseconds)} <span className="text-lg">ms</span>
                                </p>
                                <dl className="grid gap-3 text-sm">
                                    <Row label="JIT during the run">{result.jit}</Row>
                                    <Row label="Pixels">{numbers.format(result.pixels)}</Row>
                                    <Row label="Iterations">{numbers.format(result.iterations)}</Row>
                                </dl>
                            </div>
                        ) : (
                            <p className="text-sm text-muted-foreground">
                                Run it once with the JIT off, turn it on with{' '}
                                <code className="font-mono">sudo cipi app jit blog on</code>, and run it again.
                            </p>
                        )}
                    </CardContent>
                </Card>
            </div>
        </AdminLayout>
    );
}

function Row({ label, children }: { label: string; children: React.ReactNode }) {
    return (
        <div className="flex items-center justify-between gap-4 border-b pb-2">
            <dt className="text-muted-foreground">{label}</dt>
            <dd className="font-medium">{children}</dd>
        </div>
    );
}
