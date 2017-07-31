<?php

namespace AppBundle\Elastic;

use Elastica\Type as EsType;
use Elastica\Document as EsDocument;

class Type
{
    /**
     * @var EsType $index
     */
    protected $type;
    /**
     * @param IndexManager $index
     * @param bool $enabled
     */
    public function __construct(EsType $type, $enabled = true)
    {
        $this->type = $type;
        $this->enabled = $enabled;
    }
    /**
     * @param mixed $data
     * @param string|number $id
     * @return EsDocument
     */
    public function add($data, $id = '')
    {
        if ($this->enabled) {
            $document = new EsDocument($id, $data);
            $this->type->addDocument($document);
            $this->type->getIndex()->refresh();
            return $document;
        }
    }
    /**
     * @param string|number
     * @param mixed $data
     * @return EsDocument
     */
    public function update($id, $data)
    {
        if ($this->enabled) {
            $document = new EsDocument($id, $data);
            $this->type->updateDocument($document);
            $this->type->getIndex()->refresh();
            return $document;
        }
    }
}
