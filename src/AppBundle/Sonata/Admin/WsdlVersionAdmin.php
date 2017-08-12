<?php

namespace AppBundle\Sonata\Admin;

use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Sonata\AdminBundle\Show\ShowMapper;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

class WsdlVersionAdmin extends AbstractAdmin
{
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper->with(sprintf('entity.version.%s', $this->getSubject() && $this->getSubject()
            ->getId() > 0 ? 'edit' : 'new'))
            ->add('wsdl', EntityType::class, [
            'label' => 'entity.wsdl.wsdl',
            'class' => 'AppBundle\Entity\Wsdl',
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
            ->end();
    }
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper->add('name', null, [
            'label' => 'entity.wsdl.name',
        ])->add('uri', null, [
            'label' => 'entity.wsdl.uri',
        ])->add('wsdl', null, [
            'label' => 'entity.wsdl.wsdl',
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
            ->add('wsdl', null, [
            'label' => 'entity.wsdl.wsdl',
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
            ->add('uri', UrlType::class, [
            'label' => 'entity.wsdl.uri',
            'template' => 'SonataAdminBundle:CRUD:show_url.html.twig',
        ])
            ->add('content', null, [
            'label' => 'entity.wsdl.content',
        ])
            ->end()
            ->with('entity.version.packages')
            ->add('packages', 'sonata_type_collection', [], [
            'edit' => 'inline',
            'inline' => 'table',
            'sortable' => 'position',
        ])
            ->end();
    }
}
