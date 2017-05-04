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
            ->add('user', EntityType::class, array(
            'class' => 'AppBundle\Entity\User',
            'label' => 'entity.email.user',
        ))
            ->add('recipient', EmailType::class, array(
            'label' => 'entity.email.recipient',
        ))
            ->add('sent', 'sonata_type_datetime_picker', array(
            'label' => 'entity.email.sent',
            'required' => false,
        ))
            ->add('subject', TextType::class, array(
            'label' => 'entity.email.subject',
        ))
            ->add('content', TextareaType::class, array(
            'label' => 'entity.email.content',
            'attr' => array(
                'rows' => 50,
            ),
        ))
            ->end();
    }
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper->add('user', null, array(
            'label' => 'entity.email.user',
        ));
    }
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper->add('user', null, array(
            'label' => 'entity.email.user',
            'route' => array(
                'name' => 'show',
            ),
        ))
            ->add('recipient', null, array(
            'label' => 'entity.email.recipient',
        ))
            ->add('subject', null, array(
            'label' => 'entity.email.subject',
        ))
            ->add('createdAt', null, array(
            'label' => 'entity.createdAt',
        ))
            ->add('sent', null, array(
            'label' => 'entity.email.sent',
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
        $showMapper->with('entity.email')
            ->add('createdAt', null, array(
            'label' => 'entity.createdAt',
        ))
            ->add('recipient', null, array(
            'label' => 'entity.email.recipient',
        ))
            ->add('subject', null, array(
            'label' => 'entity.email.subject',
        ))
            ->add('user', null, array(
            'label' => 'entity.email.user',
            'route' => array(
                'name' => 'show',
            ),
        ))
            ->add('sent', null, array(
            'label' => 'entity.email.sent',
        ))
            ->add('content', 'html', array(
            'label' => 'entity.email.content',
            'template' => 'AppBundle:Sonata:CRUD/show_html.html.twig',
        ))
            ->end();
    }
}
