<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use AppBundle\Entity\Wsdl;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Url;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\FileType;

/**
 * @Route("/admin/projects")
 */
class AdminProjectController extends AdminController
{
    /**
     * @Route("/", name="admin_projects")
     * @Method({"GET"})
     */
    public function userProjectsAction(Request $request)
    {
        return $this->render('AppBundle:Admin:projects.html.twig');
    }
    /**
     * @Route("/{id}/view/", name="admin_view_project", requirements={"id":"\d+"})
     * @Method({"GET"})
     */
    public function userViewProjectAction(Request $request)
    {
        return $this->render('AppBundle:Admin:view_project.html.twig');
    }
    /**
     * @Route("/{id}/edit/", name="admin_edit_project", requirements={"id":"\d+"})
     * @Method({"GET","POST"})
     */
    public function userEditProjectAction(Request $request)
    {
        return $this->render('AppBundle:Admin:edit_project.html.twig');
    }
    /**
     * @Route("/new/", name="admin_new_project")
     * @Method({"GET","POST"})
     */
    public function userNewProjectAction(Request $request)
    {
        $form = $this->getNewProjectForm();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            return $this->redirectToRoute('admin_projects');
        }
        return $this->render('AppBundle:Admin:new_project.html.twig', array(
            'form' => $form->createView()
        ));
    }
    /**
     * @return FormInterface
     */
    protected function getNewProjectForm()
    {
        $wsdl = new Wsdl();
        $form = $this->createFormBuilder($wsdl, array(
            'csrf_protection' => true
        ))
            ->add('name', TextType::class, array(
            'constraints' => new NotBlank(),
            'error_bubbling' => true,
            'invalid_message' => 'project.name'
        ))
            ->add('uri', TextType::class, array(
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.uri'
        ))
            ->add('content', TextareaType::class, array(
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.content'
        ))
            ->add('file', FileType::class, array(
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.file'
        ));
        return $form->getForm();
    }
}

