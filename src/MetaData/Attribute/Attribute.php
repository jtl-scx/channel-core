<?php

declare(strict_types=1);
/**
 * This File is part of JTL-Software
 *
 * User: mbrandt
 * Date: 11/11/19
 */

namespace JTL\SCX\Lib\Channel\MetaData\Attribute;

class Attribute
{
    private string $attributeId;
    private string $displayName;
    private bool $isMultipleAllowed;
    private AttributeType $type;
    private ?string $attributeValueValidation;
    private ?ConditionalAttributeList $conditionalMandatoryBy;
    private ?ConditionalAttributeList $conditionalOptionalBy;
    private bool $required;
    private ?string $section;
    private ?int $sectionPosition;
    private ?string $subSection;
    private ?int $subSectionPosition;
    private ?string $description;
    private ?bool $isVariationDimension;
    private ?bool $recommended;
    private ?AttributeEnumValueList $values;
    private bool $isRepeatableSubSection;
    private ?int $minLength;
    private ?int $maxLength;
    private ?int $minItems;
    private ?int $maxItems;
    private ?float $minimum;
    private ?float $maximum;

    public function __construct(
        string $attributeId,
        string $displayName,
        string|null $description = null,
        bool $required = false,
        AttributeType|null $type = null,
        bool $isMultipleAllowed = false,
        string|null $attributeValueValidation = null,
        ConditionalAttributeList|null $conditionalMandatoryBy = null,
        ConditionalAttributeList|null $conditionalOptionalBy = null,
        string|null $section = null,
        int|null $sectionPosition = null,
        string|null $subSection = null,
        int|null $subSectionPosition = null,
        bool|null $isVariationDimension = null,
        bool|null $recommended = null,
        AttributeEnumValueList|null $values = null,
        bool $isRepeatableSubSection = false,
        int|null $minLength = null,
        int|null $maxLength = null,
        int|null $minItems = null,
        int|null $maxItems = null,
        float|null $minimum = null,
        float|null $maximum = null
    ) {
        $this->attributeId = $attributeId;
        $this->displayName = $displayName;
        $this->description = $description;
        $this->required = $required;

        $type = $type ?? AttributeType::SMALLTEXT();
        $this->type = $type;

        $this->isMultipleAllowed = $isMultipleAllowed;
        $this->attributeValueValidation = $attributeValueValidation;
        $this->conditionalMandatoryBy = $conditionalMandatoryBy;
        $this->conditionalOptionalBy = $conditionalOptionalBy;
        $this->section = $section;
        $this->sectionPosition = $sectionPosition;
        $this->subSection = $subSection;
        $this->subSectionPosition = $subSectionPosition;
        $this->isVariationDimension = $isVariationDimension;
        $this->recommended = $recommended;
        $this->values = $values;
        $this->isRepeatableSubSection = $isRepeatableSubSection;
        $this->minLength = $minLength;
        $this->maxLength = $maxLength;
        $this->minItems = $minItems;
        $this->maxItems = $maxItems;
        $this->minimum = $minimum;
        $this->maximum = $maximum;
    }

    public function getAttributeId(): string
    {
        return $this->attributeId;
    }

    public function getDisplayName(): string
    {
        return $this->displayName;
    }

    public function isMultipleAllowed(): bool
    {
        return $this->isMultipleAllowed;
    }

    public function getType(): AttributeType
    {
        return $this->type;
    }

    public function getAttributeValueValidation(): ?string
    {
        return $this->attributeValueValidation;
    }

    public function getConditionalMandatoryBy(): ?ConditionalAttributeList
    {
        return $this->conditionalMandatoryBy;
    }

    public function getConditionalOptionalBy(): ?ConditionalAttributeList
    {
        return $this->conditionalOptionalBy;
    }

    public function isRequired(): bool
    {
        return $this->required;
    }

    public function getSection(): ?string
    {
        return $this->section;
    }

    public function getSubSection(): ?string
    {
        return $this->subSection;
    }

    public function getSubSectionPosition(): ?int
    {
        return $this->subSectionPosition;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getSectionPosition(): ?int
    {
        return $this->sectionPosition;
    }

    public function isVariationDimension(): ?bool
    {
        return $this->isVariationDimension;
    }

    public function isRecommended(): ?bool
    {
        return $this->recommended;
    }

    public function getValues(): ?AttributeEnumValueList
    {
        return $this->values;
    }

    public function isRepeatableSubSection(): bool
    {
        return $this->isRepeatableSubSection;
    }

    public function getMinLength(): ?int
    {
        return $this->minLength;
    }

    public function getMaxLength(): ?int
    {
        return $this->maxLength;
    }

    public function getMinItems(): ?int
    {
        return $this->minItems;
    }

    public function getMaxItems(): ?int
    {
        return $this->maxItems;
    }

    public function getMinimum(): ?float
    {
        return $this->minimum;
    }

    public function getMaximum(): ?float
    {
        return $this->maximum;
    }
}
