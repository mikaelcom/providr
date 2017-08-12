<?php

namespace AppBundle\Sonata\Admin;

use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Sonata\AdminBundle\Show\ShowMapper;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Sonata\CoreBundle\Form\Type\BooleanType;

class WsdlAdmin extends AbstractAdmin
{
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper->with(sprintf('entity.wsdl.%s', $this->getSubject() && $this->getSubject()
            ->getId() > 0 ? 'edit' : 'new'))
            ->add('user', EntityType::class, [
            'label' => 'entity.wsdl.user',
            'class' => 'AppBundle\Entity\User',
        ])
            ->add('name', TextType::class, [
            'label' => 'entity.wsdl.name',
        ])
            ->add('uri', UrlType::class, [
            'label' => 'entity.wsdl.uri',
        ])
            ->add('content', TextareaType::class, [
            'label' => 'entity.wsdl.content',
        ])
            ->add('file', TextType::class, [
            'label' => 'entity.wsdl.file',
        ])
            ->add('mode', NumberType::class, [
            'label' => 'entity.wsdl.mode',
        ])
            ->add('updateDetection', CheckboxType::class, [
            'label' => 'entity.wsdl.updatedetection',
        ])
            ->end();
    }
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper->add('name', null, [
            'label' => 'entity.wsdl.name',
        ])->add('uri', null, [
            'label' => 'entity.wsdl.uri',
        ])->add('user', null, [
            'label' => 'entity.wsdl.user',
        ]);
    }
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper->add('name', null, [
            'label' => 'entity.wsdl.name',
        ])
            ->add('uri', UrlType::class, [
            'label' => 'entity.wsdl.uri',
            'template' => 'SonataAdminBundle:CRUD:list_url.html.twig',
        ])
            ->add('mode', BooleanType::class, [
            'label' => 'entity.wsdl.mode',
            'template' => 'SonataAdminBundle:CRUD:list_boolean.html.twig',
        ])
            ->add('user', EntityType::class, [
            'label' => 'entity.wsdl.user',
            'route' => [
                'name' => 'show',
            ],
        ])
            ->add('createdAt', null, [
            'label' => 'entity.createdAt',
        ])
            ->add('updatedAt', null, [
            'label' => 'entity.updatedAt',
        ])
            ->add('toDelete', null, [
            'label' => 'entity.toDelete',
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
        $showMapper->with('entity.wsdl')
            ->add('createdAt', null, [
            'label' => 'entity.createdAt',
        ])
            ->add('name', null, [
            'label' => 'entity.wsdl.name',
        ])
            ->add('mode', BooleanType::class, [
            'label' => 'entity.wsdl.mode',
            'template' => 'SonataAdminBundle:CRUD:show_boolean.html.twig',
        ])
            ->add('uri', UrlType::class, [
            'label' => 'entity.wsdl.uri',
            'template' => 'SonataAdminBundle:CRUD:show_url.html.twig',
        ])
            ->add('content', null, [
            'label' => 'entity.wsdl.content',
        ])
            ->add('user', EntityType::class, [
            'label' => 'entity.wsdl.user',
            'route' => [
                'name' => 'show',
            ],
        ])
        ->end()
        ->with('entity.wsdl.versions')
        ->add('versions', 'sonata_type_collection', [], [
            'edit' => 'inline',
            'inline' => 'table',
            'sortable' => 'position',
        ])
        ->end();
    }
}
