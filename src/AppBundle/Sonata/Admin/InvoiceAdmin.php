<?php

namespace AppBundle\Sonata\Admin;

use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Sonata\AdminBundle\Show\ShowMapper;
use Symfony\Component\Form\Extension\Core\Type\NumberType;

class InvoiceAdmin extends AbstractAdmin
{
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper->with(sprintf('entity.invoice.%s', $this->getSubject() && $this->getSubject()
            ->getId() > 0 ? 'edit' : 'new'))
            ->add('user', EntityType::class, array(
            'class' => 'AppBundle\Entity\User',
            'label' => 'entity.invoice.user',
        ))
            ->add('plan', TextType::class, array(
            'label' => 'entity.invoice.plan',
            'required' => false,
        ))
            ->add('title', TextType::class, array(
            'label' => 'entity.invoice.title',
        ))
            ->add('description', TextareaType::class, array(
            'label' => 'entity.invoice.description',
            'required' => false,
        ))
            ->add('amount', NumberType::class, array(
            'label' => 'entity.invoice.amount',
            'translation_domain' => 'SonataAdminBundle',
            'attr' => array(
                'placeholder' => 'entity.invoice.amount.placeholder',
            ),
        ))
            ->add('token', TextType::class, array(
            'label' => 'entity.invoice.token',
            'required' => false,
        ))
            ->add('paymentMethod', TextType::class, array(
            'label' => 'entity.invoice.payment.method',
        ))
            ->add('payPaltoken', TextType::class, array(
            'label' => 'entity.invoice.paypal.token',
            'required' => false,
        ))
            ->end();
    }
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper->add('user', null, array(
            'label' => 'entity.invoice.user',
        ))->add('paymentMethod', null, array(
            'label' => 'entity.invoice.payment.method',
        ));
    }
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper->add('user', null, array(
            'label' => 'entity.invoice.user',
            'route' => array(
                'name' => 'show',
            ),
        ))
            ->add('plan', null, array(
            'label' => 'entity.invoice.plan',
        ))
            ->add('title', null, array(
            'label' => 'entity.invoice.title',
        ))
            ->add('description', null, array(
            'label' => 'entity.invoice.description',
        ))
            ->add('amount', null, array(
            'label' => 'entity.invoice.amount',
        ))
            ->add('status', null, array(
            'label' => 'entity.invoice.status',
        ))
            ->add('token', null, array(
            'label' => 'entity.invoice.token',
            'template' => 'AppBundle:Sonata:CRUD/list_invoice.html.twig',
        ))
            ->add('paymentMethod', null, array(
            'label' => 'entity.invoice.payment.method',
        ))
            ->add('payPalToken', null, array(
            'label' => 'entity.invoice.paypal.token',
        ))
            ->add('createdAt', null, array(
            'label' => 'entity.createdAt',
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
        $showMapper->with('entity.invoice')
            ->add('user', null, array(
            'label' => 'entity.invoice.user',
            'route' => array(
                'name' => 'show',
            ),
        ))
            ->add('plan', null, array(
            'label' => 'entity.invoice.plan',
        ))
            ->add('title', null, array(
            'label' => 'entity.invoice.title',
        ))
            ->add('description', null, array(
            'label' => 'entity.invoice.description',
        ))
            ->add('amount', null, array(
            'label' => 'entity.invoice.amount',
        ))
            ->add('status', null, array(
            'label' => 'entity.invoice.status',
        ))
            ->add('token', null, array(
            'label' => 'entity.invoice.token',
            'template' => 'AppBundle:Sonata:CRUD/show_invoice.html.twig',
        ))
            ->add('paymentMethod', null, array(
            'label' => 'entity.invoice.payment.method',
        ))
            ->add('payPalToken', null, array(
            'label' => 'entity.invoice.paypal.token',
        ))
            ->add('createdAt', null, array(
            'label' => 'entity.createdAt',
        ))
            ->end();
    }
}
