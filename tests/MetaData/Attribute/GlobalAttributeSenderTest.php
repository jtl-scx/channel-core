<?php

declare(strict_types=1);
/**
 * This File is part of JTL-Software
 *
 * User: pkanngiesser
 * Date: 2021/03/15
 */

namespace JTL\SCX\Lib\Channel\MetaData\Attribute;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use JTL\SCX\Lib\Channel\Client\Api\Attribute\Request\CreateGlobalAttributesRequest;
use JTL\SCX\Lib\Channel\Client\Api\Attribute\Response\AttributesCreatedResponse;
use JTL\SCX\Lib\Channel\Helper\FileHandler;
use JTL\SCX\Lib\Channel\Client\Api\Attribute\AttributesApi;
use PHPUnit\Framework\TestCase;
use JTL\SCX\Lib\Channel\Client\Model\AttributeList as ClientAttributeList;

/**
 * Class GlobalAttributeSenderTest
 * @package JTL\SCX\Lib\Channel\MetaData\Attribute
 */
#[CoversClass(\JTL\SCX\Lib\Channel\MetaData\Attribute\GlobalAttributeSender::class)]
class GlobalAttributeSenderTest extends TestCase
{
    public function testCanSendAttributes(): void
    {
        $mapper = $this->createMock(AttributeMapper::class);
        $api = $this->createMock(AttributesApi::class);

        $attributeList = new AttributeList();
        $clientAttributeList = new ClientAttributeList();

        $mapper->expects($this->once())->method('map')->with($attributeList)->willReturn([]);
        $api->expects($this->once())->method('createGlobalAttributes');

        $sut = new GlobalAttributeSender($mapper, $api);
        $sut->send($attributeList);
    }

    #[Test]
    public function it_sends_the_limits_of_an_attribute_file_in_the_request_body(): void
    {
        $fileHandler = $this->createStub(FileHandler::class);
        $fileHandler->method('isFile')->willReturn(true);
        $fileHandler->method('readContent')->willReturn(
            '[{"attributeId":"title","displayName":"Title","maxLength":70,"maxItems":5,"minimum":0.5,"maximum":99.99},'
            . '{"attributeId":"plain","displayName":"Plain"}]'
        );
        $attributes = (new GlobalAttributeFileReader($fileHandler))->read('attributes.json');
        $sentRequest = null;
        $api = $this->createStub(AttributesApi::class);
        $api->method('createGlobalAttributes')->willReturnCallback(
            function (CreateGlobalAttributesRequest $request) use (&$sentRequest): AttributesCreatedResponse {
                $sentRequest = $request;
                return $this->createStub(AttributesCreatedResponse::class);
            }
        );

        (new GlobalAttributeSender(new AttributeMapper(), $api))->send($attributes);

        self::assertInstanceOf(CreateGlobalAttributesRequest::class, $sentRequest);
        $body = json_decode((string)$sentRequest->getBody(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame(70, $body['attributeList'][0]['maxLength']);
        self::assertSame(5, $body['attributeList'][0]['maxItems']);
        self::assertSame(0.5, $body['attributeList'][0]['minimum']);
        self::assertSame(99.99, $body['attributeList'][0]['maximum']);
        self::assertNull($body['attributeList'][0]['minLength'] ?? null);
        self::assertNull($body['attributeList'][1]['maxLength'] ?? null);
    }
}
