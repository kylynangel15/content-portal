<?php

namespace App\Http\Controllers;

use App\Jobs\SampleJob;
use App\Models\File;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Aws\S3\S3Client;
use Aws\Exception\AwsException;
use Illuminate\Support\Str;

class SampleController extends Controller
{

    public function initiateMultipartUpload(Request $request)
    {

        // Extract file details from the request
        $fileName = $request->input('file_name');
        $fileSize = $request->input('file_size'); // in bytes

        // Use AWS configuration from the environment file
        $s3 = new S3Client([
            'region'  => env('AWS_DEFAULT_REGION_TEMP'),
            'version' => 'latest', // S3 version
            'credentials' => [
                'key'    => env('AWS_ACCESS_KEY_ID_TEMP'),
                'secret' => env('AWS_SECRET_ACCESS_KEY_TEMP'),
            ],
        ]);

        try {
            // Initiate a multipart upload to S3
            $result = $s3->createMultipartUpload([
                'Bucket' => env('AWS_BUCKET_TEMP'),
                'Key'    => $fileName,           // Use the filename passed in the request
            ]);

            // Get the upload ID returned by S3
            $uploadId = $result['UploadId'];

            // Change the part size to 3MB (3 * 1024 * 1024 bytes)
            $partSize = 3 * 1024 * 1024; // 3MB
            $partCount = ceil($fileSize / $partSize); // Number of parts needed

            $parts = [];
            for ($partNumber = 1; $partNumber <= $partCount; $partNumber++) {
                $presignedUrl = $s3->createPresignedRequest(
                    $s3->getCommand('UploadPart', [
                        'Bucket' => env('AWS_BUCKET_TEMP'),
                        'Key'    => $fileName,
                        'PartNumber' => $partNumber,
                        'UploadId'   => $uploadId
                    ]),
                    '+20 minutes'  // Set an expiry for the URL
                );

                // Collect pre-signed URL and part number
                $parts[] = [
                    'part_number' => $partNumber,
                    'url'         => (string) $presignedUrl->getUri(),
                ];
            }

            // Respond with the upload_id and pre-signed URLs
            return response()->json([
                'upload_id' => $uploadId,
                'parts'     => $parts
            ]);

        } catch (AwsException $e) {
            // Handle the error if AWS SDK fails
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function generatePresignedUrl(Request $request)
    {
        $s3Client = new S3Client([
            'version'     => 'latest',
            'region'      => env('AWS_DEFAULT_REGION_TEMP'),
            'credentials' => [
                'key'    => env('AWS_ACCESS_KEY_ID_TEMP'),
                'secret' => env('AWS_SECRET_ACCESS_KEY_TEMP'),
            ],
        ]);

        $uploadId = $request->input('upload_id');
        $bucket = env('AWS_BUCKET_TEMP');
        $filePath = $request->input('file_path');
        $partNumber = $request->input('part_number'); // Client will specify part number (e.g., 1, 2, 3, etc.)

        try {
            // Generate presigned URL for a specific part
            $cmd = $s3Client->getCommand('UploadPart', [
                'Bucket'   => $bucket,
                'Key'      => $filePath,
                'UploadId' => $uploadId,
                'PartNumber' => $partNumber,
            ]);

            $presignedUrl = (string)$s3Client->createPresignedRequest($cmd, '+20 minutes')->getUri();

            return response()->json([
                'presigned_url' => $presignedUrl,
                'part_number' => $partNumber,
            ]);
        } catch (AwsException $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function completeMultipartUpload(Request $request)
    {
        $s3Client = new S3Client([
            'version'     => 'latest',
            'region'      => env('AWS_DEFAULT_REGION_TEMP'),
            'credentials' => [
                'key'    => env('AWS_ACCESS_KEY_ID_TEMP'),
                'secret' => env('AWS_SECRET_ACCESS_KEY_TEMP'),
            ],
        ]);

        try {
            // Collect the uploaded parts (you should track these parts in your application)
            $uploadedParts = $this->getUploadedParts($request->input('upload_id'));

            $result = $s3Client->completeMultipartUpload([
                'Bucket'   => env('AWS_BUCKET_TEMP'),
                'Key'      => $request->input('file_path'),
                'UploadId' => $request->input('upload_id'),
                'MultipartUpload' => [
                    'Parts' => $uploadedParts,
                ],
            ]);

            return response()->json(['message' => 'Multipart upload completed successfully']);
        } catch (AwsException $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    private function getUploadedParts($uploadId)
    {
        // Track and retrieve uploaded parts for the given upload ID.
        // You should store the ETags and part numbers in a database for tracking.
        return [
            ['PartNumber' => 1, 'ETag' => 'etag_value'],
            // Add all parts here.
        ];
    }



    public function index(Request $request)
    {
        
        SampleJob::dispatch();
    }

    public function show($id)
    {
        $file = File::find($id);
        $htmlString = $file->value;

        $dom = new \DOMDocument();
        @$dom->loadHTML($htmlString); // Suppress warnings for malformed HTML
        
        // Find the <img> tag
        foreach ($dom->getElementsByTagName('img') as $img) {
            // Get the current src attribute value
            $originalSrc = $img->getAttribute('src');
            preg_match('/\/output\/([^?]+)/', $originalSrc, $matches);

            if (isset($matches[1])) {
                $originalSrc = $matches[1];
            }

            // Modify the src value (example: appending "_modified" before the file extension)
            $s3Path = "output/{$originalSrc}";
            $tempUrl = Storage::disk('s3temp')->temporaryUrl(
                $s3Path,
                now()->addMinutes(10) // Set the expiration time as desired
            );

            // Set the modified src back to the <img> tag
            $img->setAttribute('src', $tempUrl);
        }

        $modified = $dom->saveHTML();
        $file->value = $modified;
        $file->save();
        $file->refresh();


        // if ($file->page == 1) {
        //     $htmlString = $file->value;
        //     $pattern = '/<h1>Document Outline<\/h1>\s*(<ul>.*<\/ul>)/is';

        //     if (preg_match($pattern, $htmlString, $matches)) {
        //         $ulContent = $matches[1];
        //     } else {
        //         $ulContent = null; // or handle the case where the <ul> is not found
        //     }

        //     dd($ulContent);
        // }


        $value = $this->watermark($file->value);

        return $value;
        
    }

    private function watermark($htmlString) 
    {
        $watermarkText = "INTELSAT CONTENT PORTAL - CONFIDENTIAL"; // Watermark text

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($htmlString);
        libxml_clear_errors();

        // Create watermark container
        $watermarkContainer = $dom->createElement('div');
        $watermarkContainer->setAttribute('class', 'watermark-container');
        $watermarkContainer->setAttribute('style', '
            position: absolute; 
            width: 58rem; 
            height: 74rem; 
            top: 1%; 
            z-index: 9999; 
            text-align: center; 
            display: flex; 
            justify-content: center; 
            align-items: center;'
        );

        // Create watermark content
        $watermarkContent = $dom->createElement('div');
        $watermarkContent->setAttribute('class', 'watermark-content');
        $watermarkContent->setAttribute('style', '
            transform: rotate(-45deg); 
            font-size: 72px;
            color: rgba(255, 0, 0, 0.3);'
        );

        // Add dynamic text to watermark content
        $watermarkContentText = $dom->createTextNode($watermarkText);
        $watermarkContent->appendChild($watermarkContentText);

        // Append watermark content to watermark container
        $watermarkContainer->appendChild($watermarkContent);

        // Find the body element and append the watermark container
        $body = $dom->getElementsByTagName('body')->item(0);
        $body->appendChild($watermarkContainer);

        // Save the modified HTML
        return $dom->saveHTML();
    }
}
