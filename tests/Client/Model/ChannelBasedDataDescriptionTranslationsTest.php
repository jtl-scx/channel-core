<?php

namespace JTL\SCX\Lib\Channel\Client\Model;

use JTL\SCX\Lib\Channel\Client\AbstractApiModelTestCase;
use JTL\SCX\Lib\Channel\Client\ObjectSerializer;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(ChannelBasedDataDescriptionTranslations::class)]
class ChannelBasedDataDescriptionTranslationsTest extends AbstractApiModelTestCase
{
    /**
     * @return array
     */
    public static function expectedInterface(): array
    {
        return [
            'assert property en' => [
                'en',
                'string',
                'getEn',
                'setEn',
                true
            ],
        ];
    }

    #[DataProvider('expectedInterface')]
    #[Test]
    public function it_has_expected_interface(string $property, string $type, string $expectedGetter, string $expectedSetter, bool $isNullable): void
    {
        $sample = $this->buildSampleForDataType($type);
        $sut = new ChannelBasedDataDescriptionTranslations([$property => $sample]);

        $this->assertMethodExists($sut, $expectedGetter);
        $this->assertSame($sample, $sut->$expectedGetter());

        $this->assertArrayHasKey($property, $sut);
        $this->assertSame($sample, $sut[$property]);

        $newSample = $this->buildSampleForDataType($type);
        $this->assertMethodExists($sut, $expectedSetter);
        $sut->$expectedSetter($newSample);
        $this->assertSame($newSample, $sut[$property]);

        if ($isNullable) {
            $sut = new ChannelBasedDataDescriptionTranslations([$property => null]);
            $this->assertNull($sut->$expectedGetter());

            $sut->$expectedSetter(null);
            $this->assertNull($sut->$expectedGetter());
        }
    }

    #[Test]
    public function it_is_valid_without_an_english_text(): void
    {
        $sut = new ChannelBasedDataDescriptionTranslations();

        $this->assertTrue($sut->valid());
    }

    #[Test]
    public function it_accepts_an_english_text_of_1000_characters(): void
    {
        $sut = new ChannelBasedDataDescriptionTranslations(['en' => str_repeat('ä', 1000)]);

        $this->assertTrue($sut->valid());
    }

    #[Test]
    public function it_refuses_an_english_text_of_1001_characters(): void
    {
        $sut = new ChannelBasedDataDescriptionTranslations(['en' => str_repeat('a', 1001)]);

        $this->assertSame(
            ["invalid value for 'en', the character length must be smaller than or equal to 1000."],
            $sut->listInvalidProperties()
        );
    }

    #[Test]
    public function it_refuses_an_empty_english_text(): void
    {
        $sut = new ChannelBasedDataDescriptionTranslations(['en' => '']);

        $this->assertSame(
            ["invalid value for 'en', the character length must be bigger than or equal to 1."],
            $sut->listInvalidProperties()
        );
    }

    #[Test]
    #[DataProvider('channelModels')]
    public function it_reads_the_description_translations_of_a_channel_response(string $class): void
    {
        $json = json_encode([
            'description' => 'Verkaufen auf OTTO.',
            'descriptionTranslations' => ['en' => 'Sell on OTTO.'],
        ], JSON_THROW_ON_ERROR);

        $channel = ObjectSerializer::deserialize($json, $class);

        $this->assertSame('Verkaufen auf OTTO.', $channel->getDescription());
        $this->assertInstanceOf(ChannelBasedDataDescriptionTranslations::class, $channel->getDescriptionTranslations());
        $this->assertSame('Sell on OTTO.', $channel->getDescriptionTranslations()->getEn());
    }

    #[Test]
    #[DataProvider('channelModels')]
    public function it_reads_null_when_a_channel_response_has_no_description_translations(string $class): void
    {
        $channel = ObjectSerializer::deserialize(json_encode(['descriptionTranslations' => null], JSON_THROW_ON_ERROR), $class);

        $this->assertNull($channel->getDescriptionTranslations());
    }

    #[Test]
    public function it_writes_the_english_text_as_a_json_object(): void
    {
        $sut = new ChannelBasedDataDescriptionTranslations(['en' => 'Sell on OTTO.']);

        $this->assertSame('{"en":"Sell on OTTO."}', json_encode($sut));
    }

    public static function channelModels(): iterable
    {
        yield 'ChannelBasedData' => [ChannelBasedData::class];
        yield 'SalesChannelData' => [SalesChannelData::class];
        yield 'SalesChannel' => [SalesChannel::class];
    }
}
