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
            'label' => 'entity.feedback.user',
        ])->add('type', null, [
            'label' => 'entity.feedback.type',
        ]);
    }
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper->add('user', null, [
            'label' => 'entity.feedback.user',
            'route' => [
                'name' => 'show',
            ],
        ])
            ->add('type', null, [
            'label' => 'entity.feedback.type',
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
                'show' => [],
            ],
            'label' => 'entities.action',
        ]);
    }
    public function configureShowFields(ShowMapper $showMapper)
    {
        $showMapper->with('entity.feedback')
            ->add('user', null, [
            'label' => 'entity.feedback.user',
            'route' => [
                'name' => 'show',
            ],
        ])
            ->add('type', null, [
            'label' => 'entity.feedback.type',
        ])
            ->add('subject', null, [
            'label' => 'entity.feedback.subject',
        ])
            ->add('comment', null, [
            'label' => 'entity.feedback.comment',
        ])
            ->add('referer', null, [
            'label' => 'entity.feedback.referer',
        ])
            ->add('createdAt', null, [
            'label' => 'entity.createdAt',
        ])
            ->end();
    }
}
