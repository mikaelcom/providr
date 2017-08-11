<?php

namespace AppBundle\Sonata\Admin;

use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Sonata\AdminBundle\Show\ShowMapper;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\CountryType;

class UserAdmin extends AbstractAdmin
{
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper->with(sprintf('entity.user.%s', $this->getSubject() && $this->getSubject()
            ->getId() > 0 ? 'edit' : 'new'))
            ->add('name', TextType::class, [
            'label' => 'entity.user.name',
        ])
            ->add('email', EmailType::class, [
            'label' => 'entity.user.email',
        ])
            ->add('optin', CheckboxType::class, [
            'label' => 'entity.user.optin',
        ])
            ->add('billingAddress', TextType::class, [
            'label' => 'entity.user.billing.address',
        ])
            ->add('billingZip', TextType::class, [
            'label' => 'entity.user.billing.zip',
        ])
            ->add('billingCity', TextType::class, [
            'label' => 'entity.user.billing.city',
        ])
            ->add('billingCountry', CountryType::class, [
            'label' => 'entity.user.billing.country',
        ])
            ->add('billingMethod', TextType::class, [
            'label' => 'entity.user.billing.method',
        ])
            ->add('billingPlan', TextType::class, [
            'label' => 'entity.user.billing.plan',
        ])
            ->add('billingPlanIsPaid', CheckboxType::class, [
            'label' => 'entity.user.billing.plan.paid',
        ])
            ->add('billingPlanToken', TextType::class, [
            'label' => 'entity.user.billing.plan.token',
        ])
            ->add('billingPlanEndAt', 'sonata_type_datetime_picker', [
            'label' => 'entity.user.billing.plan.end',
        ])
            ->add('billingPeriodicity', TextType::class, [
            'label' => 'entity.user.billing.plan.periodicity',
        ])
            ->add('stripeCustomerId', TextType::class, [
            'label' => 'entity.user.stripe.customerid',
        ])
            ->add('payPalCustomerId', TextType::class, [
            'label' => 'entity.user.paypal.customerid',
        ])
            ->end();
    }
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper->add('email', null, [
            'label' => 'entity.user.email',
        ])->add('optin', null, [
            'label' => 'entity.user.optin',
        ])->add('stripeCustomerId', null, [
            'label' => 'entity.user.stripe.customerid',
        ])->add('payPalCustomerId', null, [
            'label' => 'entity.user.stripe.customerid',
        ]);
    }
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper->add('username', null, [
            'label' => 'entity.user.username',
        ])->add('name', null, [
            'label' => 'entity.user.name',
        ])
            ->add('email', null, [
            'label' => 'entity.user.email',
        ])
            ->add('optin', null, [
            'label' => 'entity.user.optin',
        ])
            ->add('createdAt', null, [
            'label' => 'entity.createdAt',
        ])
            ->add('updatedAt', null, [
            'label' => 'entity.updatedAt',
        ])
            ->add('lastLogin', null, [
            'label' => 'entity.user.lastlogin',
        ])
            ->add('stripeCustomerId', null, [
            'label' => 'entity.user.stripe.customerid',
            'template' => 'AppBundle:Sonata:CRUD/list_stripe_customer.html.twig',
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
        $showMapper->with('entity.user')
            ->add('name', null, [
            'label' => 'entity.user.name',
        ])
            ->add('email', null, [
            'label' => 'entity.user.email',
        ])
            ->add('optin', null, [
            'label' => 'entity.user.optin',
        ])
            ->add('billingAddress', null, [
            'label' => 'entity.user.billing.address',
        ])
            ->add('billingZip', null, [
            'label' => 'entity.user.billing.zip',
        ])
            ->add('billingCity', null, [
            'label' => 'entity.user.billing.city',
        ])
            ->add('billingCountry', null, [
            'label' => 'entity.user.billing.country',
        ])
            ->add('billingMethod', null, [
            'label' => 'entity.user.billing.method',
        ])
            ->add('billingPlan', null, [
            'label' => 'entity.user.billing.plan',
        ])
            ->add('billingPlanIsPaid', null, [
            'label' => 'entity.user.billing.plan.paid',
        ])
            ->add('billingPlanToken', null, [
            'label' => 'entity.user.billing.plan.token',
        ])
            ->add('billingPlanEndAt', null, [
            'label' => 'entity.user.billing.plan.end',
        ])
            ->add('billingPeriodicity', null, [
            'label' => 'entity.user.billing.plan.periodicity',
        ])
            ->add('stripeCustomerId', null, [
            'label' => 'entity.user.stripe.customerid',
            'template' => 'AppBundle:Sonata:CRUD/show_stripe_customer.html.twig',
        ])
            ->add('payPalCustomerId', null, [
            'label' => 'entity.user.paypal.customerid',
        ])
        ->end()
        ->with('entity.user.projects')
        ->add('wsdls', 'sonata_type_collection', [], [
            'edit' => 'inline',
            'inline' => 'table',
            'sortable' => 'position',
        ])
        ->end();
    }
}
