<?php

namespace MadeHQ\Cloudinary\FieldType;

use MadeHQ\Cloudinary\Forms\MultiMediaField;
use SilverStripe\Forms\FormField;

class DBMultiMediaResource extends DBMultiResource
{
    /**
     * {@inheritdoc}
     */
    public function scaffoldFormField(?string $title = null, array $params = []): ?FormField
    {
        return MultiMediaField::create($this->name, $title);
    }

    /**
     * {@inheritdoc}
     */
    protected function getResourceType()
    {
        return MultiMediaField::create('Dummy')->getResourceType();
    }
}
