<?php

namespace MadeHQ\Cloudinary\FieldType;

use MadeHQ\Cloudinary\Forms\MultiFileField;
use SilverStripe\Forms\FormField;

class DBMultiFileResource extends DBMultiResource
{
    /**
     * {@inheritdoc}
     */
    public function scaffoldFormField(?string $title = null, array $params = []): ?FormField
    {
        return MultiFileField::create($this->name, $title);
    }

    /**
     * {@inheritdoc}
     */
    protected function getResourceType()
    {
        return MultiFileField::create('Dummy')->getResourceType();
    }
}
