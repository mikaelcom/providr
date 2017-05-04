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
            ->add('name', null, array(
            'label' => 'entity.package.name',
        ))
            ->add('wsdlVersion', EntityType::class, array(
            'class' => 'AppBundle\Entity\WsdlVersion',
            'label' => 'entity.package.name',
        ));
        if ($this->getSubject() && $this->getSubject()->getId() > 0) {
            $formMapper->add('state', null, array(
                'label' => 'entity.package.state',
            ));
        }
        $formMapper->end();
    }
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper->add('name', null, array(
            'label' => 'entity.package.name',
        ));
    }
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('name', null, array(
            'label' => 'entity.package.name',
        ))
            ->add('state', null, array(
            'label' => 'entity.package.state',
        ))
            ->add('generationStartedAt', null, array(
            'label' => 'entity.package.generation.started.at',
        ))
            ->add('generationEndedAt', null, array(
            'label' => 'entity.package.generation.ended.at',
        ))
            ->add('generationDuration', null, array(
            'label' => 'entity.package.generation.duration',
        ))
            ->add('generatedFiles', null, array(
            'label' => 'entity.package.generated.files',
        ))
            ->add('generatedFolders', null, array(
            'label' => 'entity.package.generated.folders',
        ))
            ->add('generatedLines', null, array(
            'label' => 'entity.package.generated.lines',
        ))
            ->add('generatedSize', null, array(
            'label' => 'entity.package.generated.size',
        ))
            ->add('downloadCount', null, array(
            'label' => 'entity.package.download.count',
        ))
            ->add('wsdlVersion', EntityType::class, array(
            'label' => 'entity.package.version',
            'route' => array(
                'name' => 'show',
            ),
        ))
            ->add('createdAt', null, array(
            'label' => 'entity.createdAt',
        ))
            ->add('toDelete', null, array(
            'label' => 'entity.toDelete',
        ))
            ->add('_action', 'actions', array(
            'actions' => array(
                'show' => array(),
                'edit' => array(),
                'delete' => array(),
            ),
            'label' => 'entities.action',
        ));
    }
    public function configureShowFields(ShowMapper $showMapper)
    {
        $showMapper->with('entity.package')
            ->add('name', null, array(
            'label' => 'entity.package.name',
        ))
            ->add('state', null, array(
            'label' => 'entity.package.state',
        ))
            ->add('trace', null, array(
            'label' => 'entity.package.trace',
        ))
            ->add('generationStartedAt', null, array(
            'label' => 'entity.package.generation.started.at',
        ))
            ->add('generationEndedAt', null, array(
            'label' => 'entity.package.generation.ended.at',
        ))
            ->add('generationDuration', null, array(
            'label' => 'entity.package.generation.duration',
        ))
            ->add('generatedFiles', null, array(
            'label' => 'entity.package.generated.files',
        ))
            ->add('generatedFolders', null, array(
            'label' => 'entity.package.generated.folders',
        ))
            ->add('generatedLines', null, array(
            'label' => 'entity.package.generated.lines',
        ))
            ->add('generatedSize', null, array(
            'label' => 'entity.package.generated.size',
        ))
            ->add('downloadCount', null, array(
            'label' => 'entity.package.download.count',
        ))
            ->add('wsdlVersion', EntityType::class, array(
            'label' => 'entity.package.version',
            'route' => array(
                'name' => 'show',
            ),
        ))
            ->add('createdAt', null, array(
            'label' => 'entity.createdAt',
        ))
            ->end();
    }
}
