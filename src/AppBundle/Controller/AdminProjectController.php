<?php
namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Validator\Constraints\NotBlank;
use AppBundle\Generator\Options;
use AppBundle\Entity\ProjectCreation;
use AppBundle\Entity\Wsdl;
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\PackageCreation;

/**
 * @Route("/admin/projects")
 */
class AdminProjectController extends AdminController
{
    /**
     * @Route("/{id}/delete", name="admin_delete_project", requirements={"id":"\d+"})
     * @Method({"GET"})
     */
    public function deleteProjectAction(Request $request)
    {
        $wsdl = $this->getWsdlRepository()->findOneByIdAndUser($request->attributes->get('id'), $this->getUser());
        $this->getWsdlRepository()->markAsToBeDeleted($wsdl->getId());
        return $this->redirectToRoute('admin_projects');
    }
    /**
     * @Route("/{id}/edit/", name="admin_edit_project", requirements={"id":"\d+"})
     * @Method({"GET","POST"})
     */
    public function editProjectAction()
    {
        return $this->render('AppBundle:Admin:Project/edit_project.html.twig');
    }
    /**
     * @return FormInterface
     */
    protected function getNewProjectForm()
    {
        $form = $this->createFormBuilder(new ProjectCreation(), array(
            'csrf_protection' => true
        ))
            ->add('name', TextType::class, array(
            'constraints' => new NotBlank(),
            'error_bubbling' => true,
            'invalid_message' => 'project.name'
        ))
            ->add('updateDetection', CheckboxType::class, array(
            'required' => false,
            'error_bubbling' => true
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
        $this->addOptionsToForm($form);
        return $form->getForm();
    }
    /**
     * @Route("/new/", name="admin_new_project")
     * @Method({"GET","POST"})
     */
    public function newProjectAction(Request $request)
    {
        $form = $this->getNewProjectForm();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $projectCreation = $form->getData();
            if ($projectCreation instanceof ProjectCreation) {
                /**
                 * Upload file
                 */
                if (!empty($projectCreation->file)) {
                    /** @var \Symfony\Component\HttpFoundation\File\UploadedFile $file */
                    $file = $projectCreation->file;
                    $fileName = sprintf('%s.%s', md5(uniqid()), $file->getClientOriginalExtension());
                    $file->move($this->getParameter('upload_directory'), $fileName);
                    $projectCreation->file = realpath(sprintf('%s/%s', $this->getParameter('upload_directory'), $fileName));
                }
                $wsdl = $projectCreation->hydrateWsdl()->setUser($this->getUser());
                // Wsdl
                $em = $this->getDoctrine()->getManager();
                $em->persist($wsdl);
                // Wsdl Version
                $em = $this->getDoctrine()->getManager();
                $em->persist($wsdlVersion = $wsdl->hydrateWsdlVersion());
                // Wsdl Package
                $em = $this->getDoctrine()->getManager();
                $em->persist($wsdlVersion->hydrateWsdlPackage());
                $em->flush();
            }
            return $this->redirectToRoute('admin_view_project', array(
                'id' => $wsdl->getId()
            ));
        }
        return $this->render('AppBundle:Admin:Project/new_project.html.twig', array(
            'form' => $form->createView(),
            'options' => PackageCreation::getAllowedOptions(),
            'data' => $form->getData()
        ));
    }
    /**
     * @Route("", name="admin_projects")
     * @Method({"GET"})
     */
    public function projectsAction()
    {
        return $this->render('AppBundle:Admin:Project/projects.html.twig');
    }
    /**
     * @Route("/{id}", name="admin_view_project", requirements={"id":"\d+"})
     * @Method({"GET"})
     */
    public function viewProjectAction(Request $request)
    {
        $wsdl = $this->getWsdlRepository()->findOneByIdAndUser($request->attributes->get('id'), $this->getUser());
        $version = $wsdl->getLastVersion();
        $package = $version ? $version->getLastPackage() : null;
        return $this->renderProject($wsdl, $version, $package);
    }
}

