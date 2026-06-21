<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $certificates = Certificate::where('user_id', $request->user()->id)
            ->with('course:id,title,thumbnail')
            ->orderByDesc('issued_at')
            ->get();

        return $this->success($certificates);
    }

    public function download(Request $request, Certificate $certificate): JsonResponse
    {
        if ($certificate->user_id !== $request->user()->id) {
            return $this->error('Unauthorized', 403);
        }

        return $this->success([
            'certificate_code' => $certificate->certificate_code,
            'course' => $certificate->course->title,
            'issued_at' => $certificate->issued_at,
            'download_url' => $certificate->file_path
                ? url('storage/'.$certificate->file_path)
                : url("/api/v1/certificates/{$certificate->id}/pdf"),
        ]);
    }
}
