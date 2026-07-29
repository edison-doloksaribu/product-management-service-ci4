<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PerformanceFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Memulai penghitungan waktu sebelum controller dieksekusi
        timer()->start('execution_time');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Menghentikan penghitungan waktu setelah controller selesai mengirim respons
        timer()->stop('execution_time');
        
        // Konversi durasi eksekusi ke milidetik (ms)
        $duration = timer()->getElapsedTime('execution_time') * 1000;
        $duration = round($duration, 2);

        $method = $request->getMethod();
        $uri    = $request->getUri()->getPath();
        $status = $response->getStatusCode();

        $logMessage = "[MONITORING] HTTP {$method} /{$uri} | Status: {$status} | Waktu Respons: {$duration}ms";

        // 1. Tulis otomatis ke berkas log bawaan CI4
        log_message('info', $logMessage);

        // 2. ALERT CRITICAL: Pemicu notifikasi jika performa lambat melebihi batas 300ms
        if ($duration > 300) {
            log_message('critical', "⚠️ ALERT PERFORMA LAMBAT: Akses /{$uri} membutuhkan waktu {$duration}ms!");
        }
    }
}
