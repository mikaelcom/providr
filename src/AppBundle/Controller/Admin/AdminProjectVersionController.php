<?php
namespace AppBundle\Controller\Admin;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Component\HttpFoundation\Request;
use AppBundle\Entity\VersionCreation;
use AppBundle\Entity\Wsdl;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * @Route("/admin/project/{id}/version", requirements={"id":"\d+"})
 */
class AdminProjectVersionController extends AdminController
{
    /**
     * @Route("/{versionId}/delete", name="admin_delete_project_version", requirements={"versionId":"\d+"})
     * @Method({"DELETE"})
     */
    public function deleteAction(Request $request)
    {
        if ($this->validateDeleteForm($request, $request->attributes->getInt('versionId'))) {
            $version = $this->getWsdlVersionRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $this->getUser());
            if ($version->canBeDeleted()) {
                $this->getWsdlVersionRepository()->markAsToBeDeleted($version->getId());
            }
            return $this->redirectToRoute('admin_view_project', array(
                'id' => $request->attributes->getInt('id')
            ));
        }
    }
    /**
     * @param Wsdl $wsdl
     * @return FormInterface
     */
    protected function getNewVersionForm(Wsdl $wsdl)
    {
        $form = $this->createFormBuilder(new VersionCreation(), array(
            'csrf_protection' => true
        ))
            ->add('uri', TextType::class, array(
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.uri',
            'data' => $wsdl->getUri()
        ))
            ->add('name', TextType::class, array(
            'constraints' => new NotBlank(),
            'error_bubbling' => true,
            'invalid_message' => 'project.name'
        ))
            ->add('content', TextareaType::class, array(
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.content',
            'data' => $wsdl->getContent(),
            'attr' => array(
                'placeholder' => 'form.content.placeholder'
            )
        ))
            ->add('file', FileType::class, array(
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.file'
        ));
        $this->addOptionsToForm($form, null, $wsdl);
        return $form->getForm();
    }
    /**
     * @Route("/new", name="admin_new_project_version")
     * @Method({"GET","POST"})
     */
    public function newProjectVersionAction(Request $request)
    {
        $wsdl = $this->getWsdlRepository()->findOneByIdAndUser($request->attributes->getInt('id'), $this->getUser());
        $form = $this->getNewVersionForm($wsdl);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $versionCreation = $form->getData();
            if ($versionCreation instanceof VersionCreation) {
                /**
                 * Upload file
                 */
                if (!empty($versionCreation->file)) {
                    /** @var \Symfony\Component\HttpFoundation\File\UploadedFile $file */
                    $file = $versionCreation->file;
                    $fileName = sprintf('%s.%s', md5(uniqid()), $file->getClientOriginalExtension());
                    $file->move($this->getParameter('upload_directory'), $fileName);
                    $versionCreation->file = realpath(sprintf('%s/%s', $this->getParameter('upload_directory'), $fileName));
                }
                // Wsdl Version
                $em = $this->getDoctrine()->getManager();
                $em->persist($wsdlVersion = $versionCreation->hydrateVersion($wsdl));
                // Wsdl Package
                $em = $this->getDoctrine()->getManager();
                $em->persist($wsdlVersion->hydrateWsdlPackage());
                $em->flush();
            }
            return $this->redirectToRoute('admin_view_project', array(
                'id' => $request->attributes->getInt('id')
            ));
        }
        return $this->render('AppBundle:Admin:Project/new_project_version.html.twig', array(
            'entity' => $wsdl,
            'form' => $form->createView(),
            'options' => VersionCreation::getAllowedOptions(),
            'data' => $form->getData()
        ));
    }
    /**
     * @Route("/{versionId}", name="admin_view_project_version", requirements={"versionId":"\d+"})
     * @Method({"GET"})
     */
    public function viewAction(Request $request)
    {
        $version = $this->getWsdlVersionRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $this->getUser());
        $wsdl = $version->getWsdl();
        $package = $version->getLastPackage();
        return $this->renderProject($request, $wsdl, $version, $package);
    }
}
