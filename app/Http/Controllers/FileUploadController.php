<?php

namespace App\Http\Controllers;

use App\Http\Resources\FileUploadResource;
use App\Services\FileUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FileUploadController extends Controller
{
    public function __construct(
        private FileUploadService $fileUploadService
    ) {}

    public function index()
    {
        return view('upload');
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:51200',
        ]);

        try {
            $fileUpload = $this->fileUploadService->uploadFile($request->file('file'));

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'data' => new FileUploadResource($fileUpload)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'File upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function list(): JsonResponse
    {
        $uploads = $this->fileUploadService->getUploadHistory();

        return response()->json([
            'data' => FileUploadResource::collection($uploads)
        ]);
    }

    public function show($id): JsonResponse
    {
        $upload = $this->fileUploadService->getUploadById($id);

        if (!$upload) {
            return response()->json([
                'message' => 'File upload not found'
            ], 404);
        }

        return response()->json([
            'data' => new FileUploadResource($upload)
        ]);
    }
}
