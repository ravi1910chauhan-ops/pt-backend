<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Image;

use Tests\TestCase;
use Intervention\Image\Exception\InvalidArgumentException;

class ImageServiceTest extends TestCase
{
    private const DEFAULT_TEST_DIRECTORY = 'testDirectory';
    private const IMAGE_DATA_PNG = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAAAXNSR0IArs4c6QAAAA1JREFUGFdjeHg4+D8AB3cC96rQFgkAAAAASUVORK5CYII=';
    private const IMAGE_DATA_JPG = 'data:image/jpg;base64,/9j/4AAQSkZJRgABAQEBLAEsAAD//gATQ3JlYXRlZCB3aXRoIEdJTVD/4gKwSUNDX1BST0ZJTEUAAQEAAAKgbGNtcwQwAABtbnRyUkdCIFhZWiAH5QAMAAEADAA7ADZhY3NwQVBQTAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA9tYAAQAAAADTLWxjbXMAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA1kZXNjAAABIAAAAEBjcHJ0AAABYAAAADZ3dHB0AAABmAAAABRjaGFkAAABrAAAACxyWFlaAAAB2AAAABRiWFlaAAAB7AAAABRnWFlaAAACAAAAABRyVFJDAAACFAAAACBnVFJDAAACFAAAACBiVFJDAAACFAAAACBjaHJtAAACNAAAACRkbW5kAAACWAAAACRkbWRkAAACfAAAACRtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACQAAAAcAEcASQBNAFAAIABiAHUAaQBsAHQALQBpAG4AIABzAFIARwBCbWx1YwAAAAAAAAABAAAADGVuVVMAAAAaAAAAHABQAHUAYgBsAGkAYwAgAEQAbwBtAGEAaQBuAABYWVogAAAAAAAA9tYAAQAAAADTLXNmMzIAAAAAAAEMQgAABd7///MlAAAHkwAA/ZD///uh///9ogAAA9wAAMBuWFlaIAAAAAAAAG+gAAA49QAAA5BYWVogAAAAAAAAJJ8AAA+EAAC2xFhZWiAAAAAAAABilwAAt4cAABjZcGFyYQAAAAAAAwAAAAJmZgAA8qcAAA1ZAAAT0AAACltjaHJtAAAAAAADAAAAAKPXAABUfAAATM0AAJmaAAAmZwAAD1xtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAEcASQBNAFBtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEL/2wBDAAMCAgMCAgMDAwMEAwMEBQgFBQQEBQoHBwYIDAoMDAsKCwsNDhIQDQ4RDgsLEBYQERMUFRUVDA8XGBYUGBIUFRT/2wBDAQMEBAUEBQkFBQkUDQsNFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBT/wgARCAABAAEDAREAAhEBAxEB/8QAFAABAAAAAAAAAAAAAAAAAAAABf/EABQBAQAAAAAAAAAAAAAAAAAAAAL/2gAMAwEAAhADEAAAATUf/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABBQJ//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAwEBPwF//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAgEBPwF//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQAGPwJ//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPyF//9oADAMBAAIAAwAAABD/AP/EABQRAQAAAAAAAAAAAAAAAAAAAAD/2gAIAQMBAT8Qf//EABQRAQAAAAAAAAAAAAAAAAAAAAD/2gAIAQIBAT8Qf//EABQQAQAAAAAAAAAAAAAAAAAAAAD/2gAIAQEAAT8Qf//Z';
    
    private function createImage(string $type): string
    {
        $imageData = $type === 'png' ? self::IMAGE_DATA_PNG : self::IMAGE_DATA_JPG;
        $service = new ImageService();
        $path = $service->getTemporaryDirectory();
        $fileName = $path . DIRECTORY_SEPARATOR . 'temp.'.$type;
        $data = base64_decode(str_replace(' ', '+', str_replace('data:image/'.$type.';base64,', '', $imageData)));
        file_put_contents($fileName, $data);
        
        return $fileName;
    }
    
    private function deleteImage(string $fileName): void
    {
        if (is_writeable($fileName)) {
            unlink($fileName);
        }
    }
    
    private function deleteDirectory(): void
    {
        $service = new ImageService();
        $directoryName = $service->getTemporaryDirectory() . DIRECTORY_SEPARATOR . self::DEFAULT_TEST_DIRECTORY;
        if (is_writeable($directoryName)) {
            rmdir($directoryName);
        }
    }
    
    public function testSetTemporaryDirectory()
    {
        $result = (new ImageService())->setTemporaryDirectory(config('app.imageTemporaryDirectory'));

        $this->assertTrue($result);
        
        $result = (new ImageService())->setTemporaryDirectory(config('app.imageTemporaryDirectory') . DIRECTORY_SEPARATOR .'/test12345678');

        $this->assertFalse($result);
    }
    
    public function testGetTemporaryDirectory()
    {
        $result = (new ImageService())->getTemporaryDirectory();

        $this->assertIsString($result);
    }
    
    public function testImageGetType()
    {
        $service = new ImageService();
        $result = $service->imageGetType(config('app.imageTemporaryDirectory'));

        $this->assertNull($result);
        
        $fileName = $this->createImage('png');
        $result = $service->imageGetType($fileName);
        $this->deleteImage($fileName);
        $this->assertStringContainsString('png', $result);
        
        $fileName = $this->createImage('jpg');
        $result = $service->imageGetType($fileName);
        $this->deleteImage($fileName);
        $this->assertStringContainsString('jpg', $result);
        
        $this->expectException(InvalidArgumentException::class);
        $service->imageGetType($fileName.'123456');
    }
    
    public function testMakeTempFileName()
    {
        $service = new ImageService();
        $fileName = $this->createImage('png');
        $result = $service->makeTempFileName($fileName);
        $this->deleteImage($fileName);
        
        $fileName = $this->createImage('png');
        $directory = $service->getTemporaryDirectory() . DIRECTORY_SEPARATOR . self::DEFAULT_TEST_DIRECTORY;
        $result = $service->makeTempFileName($fileName, $directory);

        $this->deleteImage($fileName);
        $this->deleteDirectory();
        $this->assertIsString($result);
    }
    
    public function testResizeImage()
    {
        $service = new ImageService();
        $fileName = $this->createImage('png');
        $result = $service->resizeImage($fileName, 400, 400);
        $this->deleteImage($fileName);
        $this->deleteImage($result);
        $this->assertIsString($result);
        
        $fileName = $service->getTemporaryDirectory() . DIRECTORY_SEPARATOR . 'test12345678.txt';
        $file = fopen($fileName, 'w');  
        fwrite($file, '');
        fclose($file);
        $result = $service->resizeImage($fileName, 400, 400);
        $this->assertNull($result);
        if (is_writeable($fileName)) {
            unlink($fileName);
        }
    }
    
    public function testMakeFileName()
    {
        $fileName = $this->createImage('png');
        $service = new ImageService();
        $result = $service->makeFileName($fileName);
        $this->deleteImage($fileName);
        $this->assertIsString($result);
    }
    
    public function testGetLink()
    {
        $service = new ImageService();
        $result = $service->getLink('test');

        $this->assertIsString($result);
    }
}
