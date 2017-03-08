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
            ->add('name', TextType::class, array(
            'label' => 'entity.user.name',
        ))
            ->add('email', EmailType::class, array(
            'label' => 'entity.user.email',
        ))
            ->add('optin', CheckboxType::class, array(
            'label' => 'entity.user.optin',
        ))
            ->add('billingAddress', TextType::class, array(
            'label' => 'entity.user.billing.address',
        ))
            ->add('billingZip', TextType::class, array(
            'label' => 'entity.user.billing.zip',
        ))
            ->add('billingCity', TextType::class, array(
            'label' => 'entity.user.billing.city',
        ))
            ->add('billingCountry', CountryType::class, array(
            'label' => 'entity.user.billing.country',
        ))
            ->add('billingMethod', TextType::class, array(
            'label' => 'entity.user.billing.method',
        ))
            ->add('billingPlan', TextType::class, array(
            'label' => 'entity.user.billing.plan',
        ))
            ->add('billingPlanIsPaid', CheckboxType::class, array(
            'label' => 'entity.user.billing.plan.paid',
        ))
            ->add('billingPlanToken', TextType::class, array(
            'label' => 'entity.user.billing.plan.token',
        ))
            ->add('billingPlanEndAt', 'sonata_type_datetime_picker', array(
            'label' => 'entity.user.billing.plan.end',
        ))
            ->add('billingPeriodicity', TextType::class, array(
            'label' => 'entity.user.billing.plan.periodicity',
        ))
            ->add('stripeCustomerId', TextType::class, array(
            'label' => 'entity.user.stripe.customerid',
        ))
            ->add('payPalCustomerId', TextType::class, array(
            'label' => 'entity.user.paypal.customerid',
        ))
            ->end();
    }
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper->add('email', null, array(
            'label' => 'entity.user.email',
        ))->add('optin', null, array(
            'label' => 'entity.user.optin',
        ))->add('stripeCustomerId', null, array(
            'label' => 'entity.user.stripe.customerid',
        ))->add('payPalCustomerId', null, array(
            'label' => 'entity.user.stripe.customerid',
        ));
    }
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper->add('username', null, array(
            'label' => 'entity.user.username',
        ))->add('name', null, array(
            'label' => 'entity.user.name',
        ))
            ->add('email', null, array(
            'label' => 'entity.user.email',
        ))
            ->add('optin', null, array(
            'label' => 'entity.user.optin',
        ))
            ->add('createdAt', null, array(
            'label' => 'entity.createdAt',
        ))
            ->add('lastLogin', null, array(
            'label' => 'entity.user.lastlogin',
        ))
            ->add('stripeCustomerId', null, array(
            'label' => 'entity.user.stripe.customerid',
            'template' => 'AppBundle:Sonata:CRUD/list_stripe_customer.html.twig',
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
        $showMapper->with('entity.user')
            ->add('name', null, array(
            'label' => 'entity.user.name',
        ))
            ->add('email', null, array(
            'label' => 'entity.user.email',
        ))
            ->add('optin', null, array(
            'label' => 'entity.user.optin',
        ))
            ->add('billingAddress', null, array(
            'label' => 'entity.user.billing.address',
        ))
            ->add('billingZip', null, array(
            'label' => 'entity.user.billing.zip',
        ))
            ->add('billingCity', null, array(
            'label' => 'entity.user.billing.city',
        ))
            ->add('billingCountry', null, array(
            'label' => 'entity.user.billing.country',
        ))
            ->add('billingMethod', null, array(
            'label' => 'entity.user.billing.method',
        ))
            ->add('billingPlan', null, array(
            'label' => 'entity.user.billing.plan',
        ))
            ->add('billingPlanIsPaid', null, array(
            'label' => 'entity.user.billing.plan.paid',
        ))
            ->add('billingPlanToken', null, array(
            'label' => 'entity.user.billing.plan.token',
        ))
            ->add('billingPlanEndAt', null, array(
            'label' => 'entity.user.billing.plan.end',
        ))
            ->add('billingPeriodicity', null, array(
            'label' => 'entity.user.billing.plan.periodicity',
        ))
            ->add('stripeCustomerId', null, array(
            'label' => 'entity.user.stripe.customerid',
            'template' => 'AppBundle:Sonata:CRUD/show_stripe_customer.html.twig',
        ))
            ->add('payPalCustomerId', null, array(
            'label' => 'entity.user.paypal.customerid',
        ))
            ->end();
    }
}
