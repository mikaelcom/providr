<?php

namespace AppBundle\Sonata\Admin;

use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Show\ShowMapper;

class VoteAdmin extends AbstractAdmin
{
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper->end();
    }
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper->add('type', null, [
            'label' => 'entity.vote.type',
        ]);
    }
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper->add('type', null, [
            'label' => 'entity.vote.type',
        ])->add('value', null, [
            'label' => 'entity.vote.value',
        ])->add('email', null, [
            'label' => 'entity.vote.email',
        ])->add('_action', 'actions', [
            'actions' => [
                'delete' => [],
            ],
            'label' => 'entities.action',
        ]);
    }
    public function configureShowFields(ShowMapper $showMapper)
    {
        $showMapper->end();
    }
}
