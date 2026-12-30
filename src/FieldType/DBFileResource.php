<?php

namespace MadeHQ\Cloudinary\FieldType;

use MadeHQ\Cloudinary\Forms\FileField;
use SilverStripe\Forms\FormField;

class DBFileResource extends DBSingleResource
{
    /**
     * {@inheritdoc}
     */
    public function scaffoldFormField(?string $title = null, array $params = []): ?FormField
    {
        return FileField::create($this->name, $title);
    }

    /**
     * {@inheritdoc}
     */
    public function forTemplate(): string
    {
        $asset = $this->asset;

        $this->extend('onBeforeRender', $asset);

        return ($asset) ? $asset->toUrl() : '';
    }
}
