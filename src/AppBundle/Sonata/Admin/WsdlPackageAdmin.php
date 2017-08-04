<?php

namespace AppBundle\Sonata\Admin;

use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Show\ShowMapper;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

class WsdlPackageAdmin extends AbstractAdmin
{
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper->with(sprintf('entity.package.%s', $this->getSubject() && $this->getSubject()
            ->getId() > 0 ? 'edit' : 'new'))
            ->add('name', null, [
            'label' => 'entity.package.name',
        ])
            ->add('wsdlVersion', EntityType::class, [
            'class' => 'AppBundle\Entity\WsdlVersion',
            'label' => 'entity.package.name',
        ]);
        if ($this->getSubject() && $this->getSubject()->getId() > 0) {
            $formMapper->add('state', null, [
                'label' => 'entity.package.state',
            ]);
        }
        $formMapper->end();
    }
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper->add('name', null, [
            'label' => 'entity.package.name',
        ]);
    }
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('name', null, [
            'label' => 'entity.package.name',
        ])
            ->add('state', null, [
            'label' => 'entity.package.state',
        ])
            ->add('generationStartedAt', null, [
            'label' => 'entity.package.generation.started.at',
        ])
            ->add('generationEndedAt', null, [
            'label' => 'entity.package.generation.ended.at',
        ])
            ->add('generationDuration', 'integer', [
            'label' => 'entity.package.generation.duration',
        ])
            ->add('generatedFiles', null, [
            'label' => 'entity.package.generated.files',
        ])
            ->add('generatedFolders', null, [
            'label' => 'entity.package.generated.folders',
        ])
            ->add('generatedLines', null, [
            'label' => 'entity.package.generated.lines',
        ])
            ->add('generatedSize', null, [
            'label' => 'entity.package.generated.size',
        ])
            ->add('downloadCount', null, [
            'label' => 'entity.package.download.count',
        ])
            ->add('wsdlVersion', EntityType::class, [
            'label' => 'entity.package.version',
            'route' => [
                'name' => 'show',
            ],
        ])
            ->add('createdAt', null, [
            'label' => 'entity.createdAt',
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
        $showMapper->with('entity.package')
            ->add('name', null, [
            'label' => 'entity.package.name',
        ])
            ->add('state', null, [
            'label' => 'entity.package.state',
        ])
            ->add('trace', null, [
            'label' => 'entity.package.trace',
        ])
            ->add('generationStartedAt', null, [
            'label' => 'entity.package.generation.started.at',
        ])
            ->add('generationEndedAt', null, [
            'label' => 'entity.package.generation.ended.at',
        ])
            ->add('generationDuration', null, [
            'label' => 'entity.package.generation.duration',
        ])
            ->add('generatedFiles', null, [
            'label' => 'entity.package.generated.files',
        ])
            ->add('generatedFolders', null, [
            'label' => 'entity.package.generated.folders',
        ])
            ->add('generatedLines', null, [
            'label' => 'entity.package.generated.lines',
        ])
            ->add('generatedSize', null, [
            'label' => 'entity.package.generated.size',
        ])
            ->add('downloadCount', null, [
            'label' => 'entity.package.download.count',
        ])
            ->add('wsdlVersion', EntityType::class, [
            'label' => 'entity.package.version',
            'route' => [
                'name' => 'show',
            ],
        ])
            ->add('createdAt', null, [
            'label' => 'entity.createdAt',
        ])
            ->end();
    }
}
