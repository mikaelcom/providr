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
            ->add('user', EntityType::class, [
            'class' => 'AppBundle\Entity\User',
            'label' => 'entity.invoice.user',
        ])
            ->add('plan', TextType::class, [
            'label' => 'entity.invoice.plan',
            'required' => false,
        ])
            ->add('title', TextType::class, [
            'label' => 'entity.invoice.title',
        ])
            ->add('description', TextareaType::class, [
            'label' => 'entity.invoice.description',
            'required' => false,
        ])
            ->add('amount', NumberType::class, [
            'label' => 'entity.invoice.amount',
            'translation_domain' => 'SonataAdminBundle',
            'attr' => [
                'placeholder' => 'entity.invoice.amount.placeholder',
            ],
        ])
            ->add('token', TextType::class, [
            'label' => 'entity.invoice.token',
            'required' => false,
        ])
            ->add('paymentMethod', TextType::class, [
            'label' => 'entity.invoice.payment.method',
        ])
            ->add('payPaltoken', TextType::class, [
            'label' => 'entity.invoice.paypal.token',
            'required' => false,
        ])
            ->end();
    }
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper->add('user', null, [
            'label' => 'entity.invoice.user',
        ])->add('paymentMethod', null, [
            'label' => 'entity.invoice.payment.method',
        ]);
    }
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper->add('user', null, [
            'label' => 'entity.invoice.user',
            'route' => [
                'name' => 'show',
            ],
        ])
            ->add('plan', null, [
            'label' => 'entity.invoice.plan',
        ])
            ->add('title', null, [
            'label' => 'entity.invoice.title',
        ])
            ->add('description', null, [
            'label' => 'entity.invoice.description',
        ])
            ->add('amount', null, [
            'label' => 'entity.invoice.amount',
        ])
            ->add('status', null, [
            'label' => 'entity.invoice.status',
        ])
            ->add('token', null, [
            'label' => 'entity.invoice.token',
            'template' => 'AppBundle:Sonata:CRUD/list_invoice.html.twig',
        ])
            ->add('paymentMethod', null, [
            'label' => 'entity.invoice.payment.method',
        ])
            ->add('payPalToken', null, [
            'label' => 'entity.invoice.paypal.token',
        ])
            ->add('createdAt', null, [
            'label' => 'entity.createdAt',
        ])
            ->add('updatedAt', null, [
            'label' => 'entity.updatedAt',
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
        $showMapper->with('entity.invoice')
            ->add('user', null, [
            'label' => 'entity.invoice.user',
            'route' => [
                'name' => 'show',
            ],
        ])
            ->add('plan', null, [
            'label' => 'entity.invoice.plan',
        ])
            ->add('title', null, [
            'label' => 'entity.invoice.title',
        ])
            ->add('description', null, [
            'label' => 'entity.invoice.description',
        ])
            ->add('amount', null, [
            'label' => 'entity.invoice.amount',
        ])
            ->add('status', null, [
            'label' => 'entity.invoice.status',
        ])
            ->add('token', null, [
            'label' => 'entity.invoice.token',
            'template' => 'AppBundle:Sonata:CRUD/show_invoice.html.twig',
        ])
            ->add('paymentMethod', null, [
            'label' => 'entity.invoice.payment.method',
        ])
            ->add('payPalToken', null, [
            'label' => 'entity.invoice.paypal.token',
        ])
            ->add('createdAt', null, [
            'label' => 'entity.createdAt',
        ])
            ->end();
    }
}
