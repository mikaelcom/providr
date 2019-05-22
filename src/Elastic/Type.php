<?php

namespace App\Elastic;

use Elastica\Type as EsType;

class Type
{
    /**
     * @var EsType
     */
    protected $type;

    /**
     * @param EsType $type
     * @param bool   $enabled
     */
    public function __construct(EsType $type, $enabled = true)
    {
        $this->type = $type;
        $this->enabled = $enabled;
    }

    /**
     * @param mixed         $data
     * @param string|number $id
     *
     * @return Document
     *
     * @throws \Exception
     */
    public function add(array $data, $id = '')
    {
        if ($this->enabled) {
            $document = new Document($id, $data);
            $document->initTimestamp();
            $this->type->addDocument($document);
            $this->type->getIndex()->refresh();

            return $document;
        }
    }

    /**
     * @param string|number
     * @param mixed $data
     *
     * @return Document
     */
    public function update($id, array $data)
    {
        if ($this->enabled) {
            $document = new Document($id, $data);
            $this->type->updateDocument($document);
            $this->type->getIndex()->refresh();

            return $document;
        }
    }
}
