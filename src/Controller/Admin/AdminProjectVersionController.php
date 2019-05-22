<?php

namespace App\Controller\Admin;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\VersionCreation;
use App\Entity\Wsdl;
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
     * @Route("/{versionId}/delete", name="admin_delete_project_version", requirements={"versionId":"\d+"}, methods={"DELETE"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function deleteAction(Request $request)
    {
        if ($this->validateDeleteForm($request, $request->attributes->getInt('versionId'))) {
            $version = $this->getVersion($request);
            if ($version->canBeDeleted()) {
                $this->getWsdlVersionRepository()->markAsToBeDeleted($version->getId());
            }

            return $this->redirectToRoute('admin_view_project', [
                'id' => $request->attributes->getInt('id'),
            ]);
        }
    }

    /**
     * @param Wsdl $wsdl
     *
     * @return \Symfony\Component\Form\FormInterface
     */
    protected function getNewVersionForm(Wsdl $wsdl)
    {
        $form = $this->createFormBuilder(new VersionCreation(), [
            'csrf_protection' => true,
        ])
            ->add('uri', TextType::class, [
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.uri',
            'data' => $wsdl->getUri(),
        ])
            ->add('name', TextType::class, [
            'constraints' => new NotBlank(),
            'error_bubbling' => true,
            'invalid_message' => 'project.name',
            'data' => $wsdl->displayName(),
        ])
            ->add('content', TextareaType::class, [
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.content',
            'data' => $wsdl->getContent(),
            'attr' => [
                'placeholder' => 'form.content.placeholder',
            ],
        ])
            ->add('file', FileType::class, [
            'required' => false,
            'error_bubbling' => true,
            'invalid_message' => 'project.file',
        ]);
        $this->addOptionsToForm($form, null, $wsdl);

        return $form->getForm();
    }

    /**
     * @Route("/new", name="admin_new_project_version", methods={"GET","POST"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|\Symfony\Component\HttpFoundation\Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function newProjectVersionAction(Request $request)
    {
        $wsdl = $this->getProject($request);
        $form = $this->getNewVersionForm($wsdl);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $versionCreation = $form->getData();
            if ($versionCreation instanceof VersionCreation) {
                /*
                 * Upload file
                 */
                if (!empty($versionCreation->file)) {
                    /** @var UploadedFile $file */
                    $file = $versionCreation->file;
                    $fileName = sprintf('%s.%s', md5(uniqid()), $file->getClientOriginalExtension());
                    $file->move($this->getParameter('upload_directory'), $fileName);
                    $versionCreation->file = realpath(sprintf('%s/%s', $this->getParameter('upload_directory'), $fileName));
                }
                $em = $this->getDoctrine()->getManager();
                $em->persist($wsdlVersion = $versionCreation->hydrateVersion($wsdl));
                $em->persist($wsdlVersion->hydrateWsdlPackage());
                $em->flush();
            }

            return $this->redirectToRoute('admin_view_project', [
                'id' => $request->attributes->getInt('id'),
            ]);
        }

        return $this->render('Admin/Project/new_project_version.html.twig', [
            'entity' => $wsdl,
            'form' => $form->createView(),
            'options' => VersionCreation::getAllowedOptions(),
            'data' => $form->getData(),
        ]);
    }

    /**
     * @Route("/{versionId}", name="admin_view_project_version", requirements={"versionId":"\d+"}, methods={"GET"})
     *
     * @param Request $request
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function viewAction(Request $request)
    {
        $version = $this->getVersion($request);
        $wsdl = $version->getWsdl();
        $package = $version->getLastPackage();

        return $this->renderProject($request, $wsdl, $version, $package);
    }
}
