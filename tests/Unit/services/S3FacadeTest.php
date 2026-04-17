<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\S3;

use League\Flysystem\Filesystem;
use Tests\TestCase;
use League\Flysystem\AwsS3v3\AwsS3Adapter;
use Aws\S3\S3Client;

class S3FacadeTest extends TestCase
{

    public function testTestAll()
    {
        $client = new S3Client(config('s3'));
        $adapter = new AwsS3Adapter($client, S3Facade::getBucket(), S3Facade::getPrefix());
        $s3Filesystem = new Filesystem($adapter);
        $service = new S3Facade($s3Filesystem);
        $this->assertIsString($service->getBucket());
        $this->assertIsString($service->getPrefix());
    }
}
