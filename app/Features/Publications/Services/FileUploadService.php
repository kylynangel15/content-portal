<?php

namespace App\Features\Publications\Services;

use App\Features\Publications\Services\Interfaces\FileUploadServiceInterface;
use Aws\Credentials\Credentials;
use Aws\S3\S3Client;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpException;

class FileUploadService implements FileUploadServiceInterface
{
    public function createMultipartUpload(array $payload)
    {
        // TODO: consider other file extensions, add rendition_type validator that accepts pdf, zip, or docx
        $renditionType = 'pdf';

        $disk = config('shakewell-parser.s3');

        $credentials = new Credentials(
            config("filesystems.disks.{$disk}.key"), 
            config("filesystems.disks.{$disk}.secret")
        );

        $s3Client = new S3Client([
            $credentials,
            'region' => config("filesystems.disks.{$disk}.region"),
            'version' => 'latest',
        ]);

        $s3Bucket = config("filesystems.disks.{$disk}.bucket");
        $key = Str::uuid()->toString();
        $s3Key = "pdfs/{$key}.{$renditionType}";
        $s3Options = [];
        $result = [];

        try {
            $uploader = $s3Client->createMultipartUpload([
                'Bucket' => $s3Bucket,
                'Key' => $s3Key,
                'Metadata' => $s3Options,
                'Expires' => 3000
            ]);

            $uploadId = $uploader["UploadId"];
            $parts = (int) $payload['parts'];

            $result['upload_id'] = $uploadId;
            $result['file_key'] = $s3Key;

            foreach (range(1, $parts) as $part) {
                $command = $s3Client->getCommand('UploadPart', [
                    'Bucket' => $s3Bucket,
                    'Key' => $s3Key,
                    'MetaData' => $s3Options,
                    'UploadId' => $uploadId,
                    'PartNumber' => $part,
                ]);
                $request = $s3Client->createPresignedRequest($command, '+60 minutes');
                $url = (string) $request->getUri();

                $result['parts'][] = ['part_number' => $part, 'url' => $url];
            }

            return $result;
        } catch (Exception $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, __('exceptions.internal-server-error'));
        }
    }

    public function completeMultipartUpload(array $payload)
    {
        $disk = config('shakewell-parser.s3');

        $uploadId = $payload['upload_id'];
        $key = $payload['key'];
        $parts = $payload['parts'];

        $credentials = new Credentials(
            config("filesystems.disks.{$disk}.key"), 
            config("filesystems.disks.{$disk}.secret")
        );

        $s3Client = new S3Client([
            $credentials,
            'region' => config("filesystems.disks.{$disk}.region"),
            'version' => 'latest',
        ]);

        try {
            $completeUpload = $s3Client->completeMultipartUpload([
                'Bucket' => config("filesystems.disks.{$disk}.bucket"),
                'Key' => $key,
                'UploadId' => $uploadId,
                'MultipartUpload' => [
                    'Parts' => $parts
                ],
            ]);

            $locationUrl = $completeUpload["Location"];

            $parsedUrl = parse_url($locationUrl);
            $filePath = isset($parsedUrl['path']) ? 
                ltrim(urldecode($parsedUrl['path']), '/') : 
                null;

            return [
                "location" => $locationUrl,
                "file_path" => $filePath,
            ];
        } catch (Exception $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, __('exceptions.internal-server-error'));
        }
    }
}