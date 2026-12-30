<?php

namespace MadeHQ\Cloudinary\FieldType;

use MadeHQ\Cloudinary\Forms\MultiImageField;
use SilverStripe\Forms\FormField;

class DBMultiImageResource extends DBMultiResource
{
    /**
     * {@inheritdoc}
     */
    public function scaffoldFormField(?string $title = null, array $params = []): ?FormField
    {
        return MultiImageField::create($this->name, $title);
    }

    /**
     * {@inheritdoc}
     */
    protected function getResourceType()
    {
        return MultiImageField::create('Dummy')->getResourceType();
    }
}
