<?php

namespace Tests\Security\Voter;

use Symfony\Component\BrowserKit\Client;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\Security\Core\Authentication\Token\AnonymousToken;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Tests\Entity\User;
use Tests\TestCase;

abstract class AbstractVoterTest extends TestCase
{
    /**
     * @var Client
     */
    protected $client;

    /**
     * {@inheritdoc}
     *
     * @see \Tests\TestCase::setUp()
     */
    public function setUp()
    {
        parent::setUp();
        $this->client = self::createClient();
    }

    /**
     * {@inheritdoc}
     *
     * @see \Tests\TestCase::getSection()
     */
    protected function getSection()
    {
        return 'security';
    }

    /**
     * @param string $attribute
     * @param mixed  $subject
     */
    protected function isGranted($attribute, $subject)
    {
        return $this->container->get('security.authorization_checker')->isGranted($attribute, $subject);
    }

    /**
     * @param string $plan
     * @param bool   $planPaid
     * @param bool   $planActive
     * @param bool   $anonymous
     *
     * @return User
     */
    private function logInWith($plan = User::PLAN_PUBLIC, $planPaid = false, $planActive = false, $anonymous = false)
    {
        $session = $this->container->get('session');
        // the firewall context (defaults to the firewall name)
        $firewall = 'main';
        $user = new User();
        $user->setBillingPlan($plan)->setBillingPlanIsPaid($planPaid)->setBillingPlanEndAt($planActive ? new \DateTime('now + 5 minute') : new \DateTime('now - 5 minute'));
        if ($anonymous) {
            $token = new AnonymousToken('secret', $user);
        } else {
            $token = new UsernamePasswordToken($user, null, $firewall);
        }
        $this->container->get('security.token_storage')->setToken($token);
        // $session->set('_security_' . $firewall, serialize($token));
        // $session->save();
        $cookie = new Cookie($session->getName(), $session->getId());
        $this->client->getCookieJar()->set($cookie);

        return $user;
    }

    /**
     * @return User
     */
    protected function logInWithPrivatePlan()
    {
        return $this->logInWith(User::PLAN_PRIVATE, true, true);
    }

    /**
     * @return User
     */
    protected function logInWithPublicPlan()
    {
        return $this->logInWith();
    }

    /**
     * @return User
     */
    protected function logInWithAnonymous()
    {
        return $this->logInWith(User::PLAN_PUBLIC, false, false, true);
    }
}
