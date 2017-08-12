<?php

namespace AppBundle\Sonata\Admin;

use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Sonata\AdminBundle\Show\ShowMapper;

class EmailAdmin extends AbstractAdmin
{
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper->with(sprintf('entity.email.%s', $this->getSubject() && $this->getSubject()
            ->getId() > 0 ? 'edit' : 'new'))
            ->add('user', EntityType::class, [
            'class' => 'AppBundle\Entity\User',
            'label' => 'entity.email.user',
        ])
            ->add('recipient', EmailType::class, [
            'label' => 'entity.email.recipient',
        ])
            ->add('sent', 'sonata_type_datetime_picker', [
            'label' => 'entity.email.sent',
            'required' => false,
        ])
            ->add('subject', TextType::class, [
            'label' => 'entity.email.subject',
        ])
            ->add('content', TextareaType::class, [
            'label' => 'entity.email.content',
            'attr' => [
                'rows' => 50,
            ],
        ])
            ->end();
    }
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper->add('user', null, [
            'label' => 'entity.email.user',
        ]);
    }
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper->add('user', null, [
            'label' => 'entity.email.user',
            'route' => [
                'name' => 'show',
            ],
        ])
            ->add('recipient', null, [
            'label' => 'entity.email.recipient',
        ])
            ->add('subject', null, [
            'label' => 'entity.email.subject',
        ])
            ->add('createdAt', null, [
            'label' => 'entity.createdAt',
        ])
            ->add('updatedAt', null, [
            'label' => 'entity.updatedAt',
        ])
            ->add('sent', null, [
            'label' => 'entity.email.sent',
        ])
            ->add('_action', 'actions', [
            'actions' => [
                'show' => [],
                'edit' => [],
                'delete' => [],
            ],
            'label' => 'entities.action',
        ]);
    }
    public function configureShowFields(ShowMapper $showMapper)
    {
        $showMapper->with('entity.email')
            ->add('createdAt', null, [
            'label' => 'entity.createdAt',
        ])
            ->add('recipient', null, [
            'label' => 'entity.email.recipient',
        ])
            ->add('subject', null, [
            'label' => 'entity.email.subject',
        ])
            ->add('user', null, [
            'label' => 'entity.email.user',
            'route' => [
                'name' => 'show',
            ],
        ])
            ->add('sent', null, [
            'label' => 'entity.email.sent',
        ])
            ->add('content', 'html', [
            'label' => 'entity.email.content',
            'template' => 'AppBundle:Sonata:CRUD/show_html.html.twig',
        ])
            ->end();
    }
}
