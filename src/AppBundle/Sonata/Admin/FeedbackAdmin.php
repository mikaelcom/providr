<?php

namespace AppBundle\Sonata\Admin;

use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Show\ShowMapper;

class FeedbackAdmin extends AbstractAdmin
{
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper->end();
    }
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper->add('user', null, [
            'label' => 'entity.feedback.user'
        ]);
    }
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper->add('user', null, [
            'label' => 'entity.feedback.user',
            'route' => [
                'name' => 'show',
            ]
        ])
            ->add('subject', null, [
            'label' => 'entity.feedback.subject',
        ])
            ->add('comment', 'text', [
            'label' => 'entity.feedback.comment',
        ])
            ->add('createdAt', null, [
            'label' => 'entity.createdAt',
        ])
            ->add('_action', 'actions', [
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
